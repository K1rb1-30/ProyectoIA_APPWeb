<?php

namespace App\Models;

use App\Models\Concerns\PerteneceARestaurante;
use Illuminate\Database\Eloquent\Model;

/**
 * Configuración asistida contratada por un restaurante (rama 29).
 *
 * Usa PerteneceARestaurante: un admin solo ve la solicitud de SU restaurante.
 * El listado del equipo (desarrolladores) quita ese filtro a propósito.
 *
 * Sin Fillable: las filas solo las crea el controlador después de que Stripe
 * confirme el pago, nunca un formulario directamente.
 */
class SolicitudConfiguracion extends Model
{
    use PerteneceARestaurante;

    protected $table = 'solicitudes_configuracion';

    public const ESTADOS = ['solicitada', 'en_curso', 'entregada'];

    protected function casts(): array
    {
        return ['pagada_en' => 'datetime'];
    }
}
