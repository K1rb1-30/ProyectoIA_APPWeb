<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\RestauranteFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

// Las columnas de la suscripción (rama 24) NO están en Fillable a propósito:
// ningún formulario las puede rellenar. Solo cambian con activarSuscripcion()
// después de preguntar a Stripe. Lo mismo con las claves de Stripe del
// restaurante (rama 26): solo se guardan con guardarClavesStripe().
#[Fillable(['nombre', 'slug'])]
class Restaurante extends Model
{
    /** @use HasFactory<RestauranteFactory> */
    use HasFactory;

    // Estados de la suscripción. PRUEBA y ACTIVA dejan usar la aplicación.
    public const SUSCRIPCION_PENDIENTE = 'pendiente';   // se ha dado de alta y aún no ha pagado

    public const SUSCRIPCION_PRUEBA = 'prueba';         // prueba gratuita (rama 27); en Stripe, "trialing"

    public const SUSCRIPCION_ACTIVA = 'activa';         // pagada

    public const SUSCRIPCION_IMPAGADA = 'impagada';     // Stripe no ha podido cobrar el mes

    public const SUSCRIPCION_CANCELADA = 'cancelada';   // cancelada desde el portal de Stripe

    // Rama 27: el panel avisa cuando quedan estos días (o menos) de prueba.
    // Son los mismos que usa Stripe para su aviso trial_will_end.
    public const DIAS_AVISO_FIN_PRUEBA = 3;

    // Laravel pluralizaría en inglés ("restaurantes" acierta por casualidad),
    // pero lo dejamos escrito como pide CLAUDE.md.
    protected $table = 'restaurantes';

    // Rama 26: la clave secreta NUNCA sale del modelo al convertirlo en array
    // o JSON (respuestas, logs, dd()...). Solo la lee PasarelaStripe.
    protected $hidden = ['stripe_cobros_clave_secreta'];

    protected function casts(): array
    {
        return [
            'suscripcion_fin_en' => 'datetime',
            'prueba_empezada_en' => 'datetime',
            // "encrypted": Laravel cifra la clave con APP_KEY (AES-256) al
            // guardar y la descifra al leer $restaurante->stripe_cobros_clave_secreta.
            // En la base de datos solo hay texto ilegible. Si cambia APP_KEY,
            // ya no se puede descifrar y hay que volver a pegar la clave.
            'stripe_cobros_clave_secreta' => 'encrypted',
            'stripe_cobros_comprobada_en' => 'datetime',
        ];
    }

    /**
     * El personal (admin, camareros y cocina) del restaurante.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Las mesas del restaurante.
     */
    public function mesas(): HasMany
    {
        return $this->hasMany(Mesa::class);
    }

    /**
     * La configuración asistida, si la ha contratado (rama 29). null si no.
     */
    public function solicitudConfiguracion(): HasOne
    {
        return $this->hasOne(SolicitudConfiguracion::class);
    }

    /**
     * True si el restaurante puede usar la aplicación (rama 24): con la
     * suscripción pagada o durante la prueba gratuita (rama 27).
     */
    public function tieneSuscripcionActiva(): bool
    {
        return in_array($this->suscripcion_estado, [self::SUSCRIPCION_ACTIVA, self::SUSCRIPCION_PRUEBA], true);
    }

    /**
     * True si está en la prueba gratuita (rama 27).
     */
    public function estaEnPrueba(): bool
    {
        return $this->suscripcion_estado === self::SUSCRIPCION_PRUEBA;
    }

    /**
     * True si aún le toca prueba gratuita al pagar la suscripción (rama 27).
     * Solo una por restaurante: no la ha empezado nunca y nunca ha sido
     * cliente de Stripe (un restaurante que pagó y canceló no la repite).
     */
    public function puedeTenerPrueba(): bool
    {
        return $this->prueba_empezada_en === null && $this->stripe_cliente_id === null;
    }

    /**
     * Días que le quedan de prueba, contando hoy como día que queda si acaba
     * más tarde (acaba mañana → 1). null si no está en prueba o no hay fecha.
     */
    public function diasDePruebaRestantes(): ?int
    {
        return $this->estaEnPrueba() ? $this->diasHastaElCobro() : null;
    }

    /**
     * Días que faltan para el próximo cobro de Stripe (el primero, si está en
     * prueba). null si no hay cobro previsto: pendiente, impagada o cancelada.
     */
    public function diasHastaElCobro(): ?int
    {
        if (! $this->tieneSuscripcionActiva() || $this->suscripcion_fin_en === null) {
            return null;
        }

        // startOfDay: cuenta días del calendario, no periodos de 24 horas.
        return max(0, (int) now()->startOfDay()->diffInDays($this->suscripcion_fin_en->copy()->startOfDay(), false));
    }

    /**
     * True si el próximo cobro es dentro de DIAS_AVISO_FIN_PRUEBA días o menos.
     */
    public function cobroCercano(): bool
    {
        $dias = $this->diasHastaElCobro();

        return $dias !== null && $dias <= self::DIAS_AVISO_FIN_PRUEBA;
    }

    /**
     * True si está en prueba y quedan DIAS_AVISO_FIN_PRUEBA días o menos.
     */
    public function pruebaAcabaPronto(): bool
    {
        $dias = $this->diasDePruebaRestantes();

        return $dias !== null && $dias <= self::DIAS_AVISO_FIN_PRUEBA;
    }

    /**
     * Marca la suscripción como en marcha con los datos que ha confirmado
     * Stripe. Solo se llama después de consultar la sesión en Stripe (nunca
     * con datos que lleguen en la URL).
     *
     * Rama 27: el estado lo decide Stripe. Si la suscripción está en prueba
     * ("trialing"), queda en PRUEBA y se apunta que ya la ha usado; $finEn es
     * entonces el último día de la prueba (el del primer cobro).
     */
    public function activarSuscripcion(string $clienteId, ?string $suscripcionId, ?CarbonInterface $finEn, string $estado = self::SUSCRIPCION_ACTIVA): void
    {
        // forceFill: estas columnas no están en Fillable (ver arriba).
        $this->forceFill([
            'stripe_cliente_id' => $clienteId,
            'stripe_suscripcion_id' => $suscripcionId,
            'suscripcion_estado' => $estado,
            'suscripcion_fin_en' => $finEn,
        ]);

        if ($estado === self::SUSCRIPCION_PRUEBA && $this->prueba_empezada_en === null) {
            $this->forceFill(['prueba_empezada_en' => now()]);
        }

        $this->save();
    }

    /**
     * True si el restaurante tiene su propia cuenta de Stripe para cobrar a
     * sus clientes (rama 26). Mira las 4 últimas cifras y no la clave, para
     * no descifrarla sin necesidad.
     */
    public function tieneStripeConfigurado(): bool
    {
        return $this->stripe_cobros_final_clave !== null;
    }

    /**
     * Guarda las claves de Stripe del restaurante (rama 26). Solo se llama
     * DESPUÉS de comprobar con Stripe que la clave secreta funciona.
     */
    public function guardarClavesStripe(?string $publicable, string $secreta): void
    {
        // forceFill: estas columnas no están en Fillable (ver arriba).
        $this->forceFill([
            'stripe_cobros_clave_publicable' => $publicable,
            'stripe_cobros_clave_secreta' => $secreta,   // el cast la cifra
            'stripe_cobros_final_clave' => substr($secreta, -4),
            'stripe_cobros_comprobada_en' => now(),
        ])->save();
    }

    /**
     * Quita las claves: el restaurante pasa a cobrar solo en efectivo.
     */
    public function quitarClavesStripe(): void
    {
        $this->forceFill([
            'stripe_cobros_clave_publicable' => null,
            'stripe_cobros_clave_secreta' => null,
            'stripe_cobros_final_clave' => null,
            'stripe_cobros_comprobada_en' => null,
        ])->save();
    }

    /**
     * Cambia el estado de la suscripción con lo que avisa Stripe por el
     * webhook (rama 24, PR 2). Si no llega fecha, se deja la que había.
     */
    public function cambiarEstadoSuscripcion(string $estado, ?CarbonInterface $finEn = null): void
    {
        $this->forceFill(['suscripcion_estado' => $estado]);

        if ($finEn !== null) {
            $this->forceFill(['suscripcion_fin_en' => $finEn]);
        }

        $this->save();
    }

    /**
     * Traduce el estado de una suscripción de Stripe al nuestro:
     *  - active (pagada)                         → activa
     *  - trialing (prueba gratuita, rama 27)     → prueba
     *  - past_due (Stripe sigue reintentando el cobro) y unpaid → impagada
     *  - canceled e incomplete_expired           → cancelada
     * Devuelve null con los estados que no nos cambian nada (por ejemplo,
     * incomplete: el primer pago aún no ha terminado).
     */
    public static function estadoDesdeStripe(?string $estadoStripe): ?string
    {
        return match ($estadoStripe) {
            'active' => self::SUSCRIPCION_ACTIVA,
            'trialing' => self::SUSCRIPCION_PRUEBA,
            'past_due', 'unpaid' => self::SUSCRIPCION_IMPAGADA,
            'canceled', 'incomplete_expired' => self::SUSCRIPCION_CANCELADA,
            default => null,
        };
    }

    /**
     * Slug único a partir del nombre: "Bar Pepe" → "bar-pepe". Si ya existe,
     * prueba "bar-pepe-2", "bar-pepe-3"... El slug sale en la URL del QR.
     */
    public static function slugUnico(string $nombre): string
    {
        // Si el nombre no tiene letras ni números (por ejemplo "¡¡¡"), Str::slug
        // da una cadena vacía: usamos "restaurante".
        $base = Str::slug($nombre) ?: 'restaurante';
        $slug = $base;

        for ($n = 2; static::where('slug', $slug)->exists(); $n++) {
            $slug = $base.'-'.$n;
        }

        return $slug;
    }
}
