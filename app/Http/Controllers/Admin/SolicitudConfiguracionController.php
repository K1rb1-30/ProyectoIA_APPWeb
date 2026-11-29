<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SolicitudConfiguracion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Listado de las configuraciones asistidas de TODOS los restaurantes (rama 29),
 * solo para el equipo (cuentas con puede_cambiar_restaurante). Un admin
 * normal recibe 403.
 *
 * Es el único sitio que quita el filtro por restaurante
 * (withoutGlobalScope), y por eso comprueba el permiso en cada método.
 */
class SolicitudConfiguracionController extends Controller
{
    public function index(Request $request): View
    {
        $this->soloEquipo($request);

        return view('admin.configuraciones-asistidas', [
            'solicitudes' => SolicitudConfiguracion::withoutGlobalScope('restaurante')
                ->with('restaurante.users')
                ->latest('pagada_en')
                ->get(),
        ]);
    }

    public function actualizar(Request $request, int $solicitud): RedirectResponse
    {
        $this->soloEquipo($request);

        $datos = $request->validate(['estado' => ['required', Rule::in(SolicitudConfiguracion::ESTADOS)]]);

        $fila = SolicitudConfiguracion::withoutGlobalScope('restaurante')->findOrFail($solicitud);
        $fila->forceFill(['estado' => $datos['estado']])->save();

        return redirect()->route('admin.configuraciones-asistidas')->with('estado', 'Estado actualizado.');
    }

    private function soloEquipo(Request $request): void
    {
        abort_unless($request->user()->puedeCambiarDeRestaurante(), 403);
    }
}
