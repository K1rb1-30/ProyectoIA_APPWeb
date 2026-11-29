<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Guía de primeros pasos del panel (rama 28).
 *
 * El modal (x-modal-primeros-pasos) llama aquí con un POST (con @csrf) al
 * terminar la guía, al saltarla o al pulsar un «Ir a …». Se apunta la fecha
 * en el USUARIO LOGUEADO (nunca un id de la URL), así que solo le afecta a él.
 * Si ya tenía fecha, se deja la primera: así sabemos cuándo la vio de verdad.
 */
class PrimerosPasosController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $usuario = $request->user();

        if ($usuario->primeros_pasos_vistos_en === null) {
            // forceFill: la columna no está en Fillable a propósito.
            $usuario->forceFill(['primeros_pasos_vistos_en' => now()])->save();
        }

        // 204 = «hecho, sin nada que enseñar»: el modal lo pide con fetch y
        // no cambia de página.
        return response()->noContent();
    }
}
