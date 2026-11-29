<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ConfiguracionAsistidaContratada;
use App\Models\SolicitudConfiguracion;
use App\Servicios\PasarelaStripe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

/**
 * «Configuración asistida» del admin (rama 29): pago único para que el
 * equipo de MesaYa prepare el restaurante.
 *
 * Mismo flujo que la suscripción (rama 24):
 *  1. contratar() → guarda el teléfono y el horario en la SESIÓN (aún no en
 *                   la base de datos) y manda a Stripe Checkout (mode 'payment').
 *  2. exito()     → pregunta a Stripe. Solo si está pagada, es de este
 *                   servicio y de ESTE restaurante, se crea la solicitud y se
 *                   avisa al equipo. La URL de éxito sola no basta.
 *  3. cancelada() → no se crea nada.
 *
 * Aislamiento: el restaurante es siempre el del admin logueado (sin id en la
 * URL) y SolicitudConfiguracion filtra por restaurante (PerteneceARestaurante).
 */
class ConfiguracionAsistidaController extends Controller
{
    public function __construct(private PasarelaStripe $pasarela) {}

    public function show(Request $request): View
    {
        return view('admin.configuracion-asistida', [
            'restaurante' => $request->user()->restaurante,
            'solicitud' => SolicitudConfiguracion::first(),
            'precioCentimos' => (int) config('services.configuracion_asistida.precio_centimos'),
        ]);
    }

    public function contratar(Request $request): RedirectResponse
    {
        if (SolicitudConfiguracion::exists()) {
            return redirect()->route('admin.configuracion-asistida')->with('estado', 'Ya tienes contratada la configuración asistida.');
        }

        $datos = $request->validate([
            'telefono' => ['required', 'string', 'max:20', 'regex:/^[0-9 +()-]{9,20}$/'],
            'horario_preferido' => ['required', 'string', 'max:100'],
        ], [], ['telefono' => 'teléfono', 'horario_preferido' => 'horario preferido']);

        // Se guardan al confirmar el pago: sin pago, no queda nada guardado.
        $request->session()->put('configuracion_asistida', $datos);

        $urlExito = route('admin.configuracion-asistida.exito').'?session_id={CHECKOUT_SESSION_ID}';

        try {
            $sesion = $this->pasarela->crearSesionConfiguracion($request->user()->restaurante, $urlExito, route('admin.configuracion-asistida.cancelada'));
        } catch (Throwable $error) {
            report($error);

            return redirect()->route('admin.configuracion-asistida')
                ->with('aviso', 'Ahora mismo no se puede abrir el pago con Stripe. Inténtalo de nuevo en unos minutos.');
        }

        return redirect()->away($sesion['url']);
    }

    public function exito(Request $request): RedirectResponse
    {
        $restaurante = $request->user()->restaurante;

        // Recargar la página después de pagar no crea otra solicitud.
        if (SolicitudConfiguracion::exists()) {
            return redirect()->route('admin.configuracion-asistida');
        }

        $idSesion = (string) $request->query('session_id', '');
        $sesion = $idSesion !== '' ? $this->pasarela->consultarSesionConfiguracion($idSesion) : null;

        $valida = $sesion !== null
            && $sesion['pagada']
            && $sesion['tipo'] === 'configuracion_asistida'
            && $sesion['restaurante_id'] === $restaurante->id;

        // Una misma sesión pagada no sirve dos veces (referencia_stripe es única).
        if (! $valida || SolicitudConfiguracion::withoutGlobalScope('restaurante')->where('referencia_stripe', $idSesion)->exists()) {
            return redirect()->route('admin.configuracion-asistida')
                ->with('aviso', 'No hemos podido confirmar el pago con Stripe. No se ha contratado nada.');
        }

        $contacto = $request->session()->pull('configuracion_asistida', []);

        $solicitud = new SolicitudConfiguracion;
        $solicitud->forceFill([
            'restaurante_id' => $restaurante->id,
            'estado' => 'solicitada',
            // Si la sesión se ha perdido (otro navegador), el equipo contacta por el correo del admin.
            'telefono' => $contacto['telefono'] ?? '',
            'horario_preferido' => $contacto['horario_preferido'] ?? '',
            'importe_centimos' => $sesion['importe_centimos'],
            'referencia_stripe' => $idSesion,
            'pagada_en' => now(),
        ])->save();

        $correoEquipo = config('services.configuracion_asistida.correo_equipo');
        if ($correoEquipo) {
            // Si el correo falla, el pago ya está guardado: lo apuntamos en el log y seguimos.
            rescue(fn () => Mail::to($correoEquipo)->send(new ConfiguracionAsistidaContratada($solicitud, $restaurante, $request->user())));
        }

        return redirect()->route('admin.configuracion-asistida')
            ->with('estado', 'Pago confirmado. Nuestro equipo te contactará para preparar tu restaurante.');
    }

    public function cancelada(Request $request): RedirectResponse
    {
        $request->session()->forget('configuracion_asistida');

        return redirect()->route('admin.configuracion-asistida')->with('aviso', 'No se ha hecho ningún cobro.');
    }
}
