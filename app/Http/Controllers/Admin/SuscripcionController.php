<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Restaurante;
use App\Servicios\PasarelaStripe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

/**
 * Pantalla «Suscripción» del admin (rama 24): ver el estado, pagar o
 * reactivar con Stripe Checkout y abrir el portal de cliente de Stripe.
 *
 * Aislamiento: el restaurante es SIEMPRE el del admin logueado
 * ($request->user()->restaurante). No hay ningún id en la URL, así que un
 * admin no puede ver ni tocar la suscripción de otro restaurante.
 *
 * El flujo del pago es el mismo que en la rama 11:
 *  1. pagar()   → sesión de Stripe Checkout (mode 'subscription') y a Stripe.
 *  2. exito()   → Stripe vuelve con ?session_id=... y PREGUNTAMOS a Stripe.
 *                 Solo si está pagada y es de ESTE restaurante, se activa.
 *  3. cancelada() → ha pulsado "volver" en Stripe: no se toca nada.
 */
class SuscripcionController extends Controller
{
    // En los tests se cambia por una simulada con $this->mock(PasarelaStripe::class).
    public function __construct(private PasarelaStripe $pasarela) {}

    /**
     * La pantalla: estado, próxima fecha de cobro, importe y el botón.
     */
    public function show(Request $request): View
    {
        return view('admin.suscripcion', [
            'restaurante' => $this->restaurante($request),
            'precioCentimos' => (int) config('services.stripe.suscripcion_precio_centimos'),
        ]);
    }

    /**
     * Pagar (o reactivar) la suscripción: manda al admin a Stripe Checkout.
     * Solo para «pendiente» (nunca ha pagado) y «cancelada» (no queda ninguna
     * suscripción viva en Stripe). «Impagada» se arregla en el portal.
     */
    public function pagar(Request $request): RedirectResponse
    {
        $restaurante = $this->restaurante($request);

        // Ya activa: no se abre otra sesión (crearía una segunda suscripción
        // y se cobraría dos veces cada mes).
        if ($restaurante->tieneSuscripcionActiva()) {
            return redirect()->route('admin.suscripcion')->with('estado', $this->textoYaEnMarcha($restaurante));
        }

        // Impagada: la suscripción de siempre sigue viva en Stripe (past_due) y
        // Stripe sigue reintentando el cobro. Un Checkout nuevo crearía una
        // SEGUNDA suscripción y se cobraría dos veces. Lo que toca es pagar la
        // factura pendiente en el portal; cuando se pague, el webhook
        // (customer.subscription.updated → active) la vuelve a poner activa.
        if ($restaurante->suscripcion_estado === Restaurante::SUSCRIPCION_IMPAGADA) {
            return redirect()->route('admin.suscripcion')
                ->with('aviso', 'Tienes un pago pendiente: actualiza la tarjeta y paga la factura en el portal de Stripe.');
        }

        return $this->irAStripe($restaurante, $this->pasarela);
    }

    /**
     * Vuelta de Stripe después de pagar.
     *
     * Llegar aquí NO demuestra nada (la URL se puede escribir a mano). Por eso
     * preguntamos a Stripe por la sesión y comprobamos dos cosas:
     *  - que está pagada;
     *  - que el restaurante_id de sus metadatos es el del admin logueado. Así
     *    la sesión pagada de otro restaurante no sirve para activar este.
     */
    public function exito(Request $request): RedirectResponse
    {
        $restaurante = $this->restaurante($request);
        $idSesion = (string) $request->query('session_id', '');

        // Recargar la página cuando ya está activa (o en prueba) no hace nada.
        if ($restaurante->tieneSuscripcionActiva()) {
            return redirect()->route('admin.suscripcion')->with('estado', $this->textoYaEnMarcha($restaurante));
        }

        $sesion = $idSesion !== '' ? $this->pasarela->consultarSesionSuscripcion($idSesion) : null;

        $valida = $sesion !== null
            && $sesion['pagada']
            && $sesion['restaurante_id'] === $restaurante->id
            && $sesion['cliente_id'] !== null;

        if (! $valida) {
            return redirect()->route('admin.suscripcion')
                ->with('aviso', 'No hemos podido confirmar el pago con Stripe. La suscripción no se ha activado.');
        }

        // Rama 27: el estado lo dice Stripe. 'trialing' → prueba (y la fecha
        // que guardamos es el fin de la prueba, el día del primer cobro).
        $enPrueba = ($sesion['estado_stripe'] ?? null) === 'trialing';
        $estado = $enPrueba ? Restaurante::SUSCRIPCION_PRUEBA : Restaurante::SUSCRIPCION_ACTIVA;
        $finEn = $enPrueba ? ($sesion['prueba_fin_en'] ?? $sesion['fin_en']) : $sesion['fin_en'];

        $restaurante->activarSuscripcion($sesion['cliente_id'], $sesion['suscripcion_id'], $finEn, $estado);

        $bienvenida = $enPrueba && $finEn
            ? 'Prueba gratuita en marcha hasta el '.$finEn->format('d/m/Y').'. ¡Bienvenido a MesaYa! Empieza por la carta y las mesas.'
            : 'Suscripción activada. ¡Bienvenido a MesaYa! Empieza por la carta y las mesas.';

        // Rama 29: se dio de alta desde «Te lo dejamos listo» de la portada.
        $destino = $request->session()->pull('quiere_configuracion_asistida') ? 'admin.configuracion-asistida' : 'panel';

        return redirect()->route($destino)->with('estado', $bienvenida);
    }

    /**
     * Vuelta de Stripe sin pagar: la suscripción sigue como estaba.
     */
    public function cancelada(): RedirectResponse
    {
        return redirect()->route('admin.suscripcion')->with('aviso', 'No se ha hecho ningún cobro. Tu cuenta está guardada: puedes pagar cuando quieras desde esta pantalla.');
    }

    /**
     * Portal de cliente de Stripe: cambiar la tarjeta, ver facturas o cancelar.
     */
    public function portal(Request $request): RedirectResponse
    {
        $restaurante = $this->restaurante($request);

        // Sin cliente en Stripe (nunca ha pagado) no hay portal que abrir.
        if (! $restaurante->stripe_cliente_id) {
            return redirect()->route('admin.suscripcion')->with('aviso', 'Todavía no hay ninguna suscripción pagada.');
        }

        try {
            $url = $this->pasarela->crearSesionPortal($restaurante, route('admin.suscripcion'));
        } catch (Throwable $error) {
            report($error);

            return redirect()->route('admin.suscripcion')->with('aviso', 'Ahora mismo no se puede abrir el portal de Stripe. Inténtalo más tarde.');
        }

        return redirect()->away($url);
    }

    /**
     * Crea la sesión de Checkout y redirige a Stripe. Es pública y estática
     * para que la use también el registro (RegistroRestauranteController).
     * Si Stripe falla, el restaurante se queda como está y se vuelve a
     * «Tu suscripción», donde el botón permite reintentarlo.
     */
    public static function irAStripe(Restaurante $restaurante, PasarelaStripe $pasarela): RedirectResponse
    {
        // {CHECKOUT_SESSION_ID} se añade a mano (sin route()) para que las llaves
        // no se codifiquen: Stripe busca ese texto tal cual y lo cambia por el id.
        $urlExito = route('admin.suscripcion.exito').'?session_id={CHECKOUT_SESSION_ID}';

        try {
            // Rama 27: prueba gratuita solo si aún no la ha usado (y nunca ha
            // pagado). Los días salen de config (STRIPE_SUSCRIPCION_DIAS_PRUEBA).
            $diasPrueba = $restaurante->puedeTenerPrueba() ? (int) config('services.stripe.suscripcion_dias_prueba') : 0;

            $sesion = $pasarela->crearSesionSuscripcion($restaurante, $urlExito, route('admin.suscripcion.cancelada'), $diasPrueba);
        } catch (Throwable $error) {
            report($error);

            return redirect()->route('admin.suscripcion')
                ->with('aviso', 'Ahora mismo no se puede abrir el pago con Stripe. Inténtalo de nuevo en unos minutos.');
        }

        // away(): redirección a una web externa (la página de pago de Stripe).
        return redirect()->away($sesion['url']);
    }

    private function textoYaEnMarcha(Restaurante $restaurante): string
    {
        return $restaurante->estaEnPrueba() ? 'La prueba gratuita ya está en marcha.' : 'La suscripción ya está activa.';
    }

    private function restaurante(Request $request): Restaurante
    {
        return $request->user()->restaurante;
    }
}
