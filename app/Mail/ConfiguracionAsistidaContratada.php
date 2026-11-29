<?php

namespace App\Mail;

use App\Models\Restaurante;
use App\Models\SolicitudConfiguracion;
use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Aviso al equipo (CORREO_EQUIPO) de que un restaurante ha pagado la
 * configuración asistida (rama 29). Correo de texto, sin plantilla.
 */
class ConfiguracionAsistidaContratada extends Mailable
{
    public function __construct(
        public SolicitudConfiguracion $solicitud,
        public Restaurante $restaurante,
        public User $admin,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Configuración asistida contratada: '.$this->restaurante->nombre);
    }

    public function content(): Content
    {
        return new Content(text: 'correos.configuracion-asistida-contratada');
    }
}
