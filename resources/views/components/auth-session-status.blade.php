{{--
    Aviso verde con un mensaje de estado (por ejemplo, "Te hemos enviado el enlace").
    Uso: <x-auth-session-status :status="session('status')" />
    Si no hay mensaje, no pinta nada.
    Rediseño v2: fondo verde claro y punto + texto, igual que x-mensajes-sesion.
--}}
@props(['status'])

@if ($status)
    <p {{ $attributes->merge(['class' => 'flex items-center gap-3 px-4 py-3 rounded bg-exito-fondo text-cuerpo text-on-surface-variant']) }} role="status">
        <span class="w-2.5 h-2.5 shrink-0 rounded-full bg-exito" aria-hidden="true"></span>
        <span>{{ $status }}</span>
    </p>
@endif
