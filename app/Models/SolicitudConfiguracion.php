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

    /**
     * Países que se pueden elegir en el teléfono de contacto, con su prefijo
     * y cuántas cifras tiene un número de ese país SIN el prefijo
     * (mínimo y máximo). España va primero porque es el país por defecto.
     *
     * La clave es el código ISO del país (ES, PT...): es lo que manda el
     * formulario y lo que se ve en el desplegable junto al prefijo.
     */
    public const PAISES = [
        'ES' => ['nombre' => 'España', 'prefijo' => '+34', 'min' => 9, 'max' => 9],
        'PT' => ['nombre' => 'Portugal', 'prefijo' => '+351', 'min' => 9, 'max' => 9],
        'FR' => ['nombre' => 'Francia', 'prefijo' => '+33', 'min' => 9, 'max' => 9],
        'IT' => ['nombre' => 'Italia', 'prefijo' => '+39', 'min' => 6, 'max' => 11],
        'DE' => ['nombre' => 'Alemania', 'prefijo' => '+49', 'min' => 6, 'max' => 11],
        'GB' => ['nombre' => 'Reino Unido', 'prefijo' => '+44', 'min' => 10, 'max' => 10],
        'IE' => ['nombre' => 'Irlanda', 'prefijo' => '+353', 'min' => 7, 'max' => 9],
        'NL' => ['nombre' => 'Países Bajos', 'prefijo' => '+31', 'min' => 9, 'max' => 9],
        'BE' => ['nombre' => 'Bélgica', 'prefijo' => '+32', 'min' => 8, 'max' => 9],
        'CH' => ['nombre' => 'Suiza', 'prefijo' => '+41', 'min' => 9, 'max' => 9],
        'AD' => ['nombre' => 'Andorra', 'prefijo' => '+376', 'min' => 6, 'max' => 6],
        'MA' => ['nombre' => 'Marruecos', 'prefijo' => '+212', 'min' => 9, 'max' => 9],
        'US' => ['nombre' => 'Estados Unidos', 'prefijo' => '+1', 'min' => 10, 'max' => 10],
        'MX' => ['nombre' => 'México', 'prefijo' => '+52', 'min' => 10, 'max' => 10],
        'AR' => ['nombre' => 'Argentina', 'prefijo' => '+54', 'min' => 10, 'max' => 11],
        'CO' => ['nombre' => 'Colombia', 'prefijo' => '+57', 'min' => 10, 'max' => 10],
        'CL' => ['nombre' => 'Chile', 'prefijo' => '+56', 'min' => 9, 'max' => 9],
        'PE' => ['nombre' => 'Perú', 'prefijo' => '+51', 'min' => 9, 'max' => 9],
        'VE' => ['nombre' => 'Venezuela', 'prefijo' => '+58', 'min' => 10, 'max' => 10],
        'EC' => ['nombre' => 'Ecuador', 'prefijo' => '+593', 'min' => 8, 'max' => 9],
        'UY' => ['nombre' => 'Uruguay', 'prefijo' => '+598', 'min' => 8, 'max' => 8],
    ];

    protected function casts(): array
    {
        return ['pagada_en' => 'datetime'];
    }
}
