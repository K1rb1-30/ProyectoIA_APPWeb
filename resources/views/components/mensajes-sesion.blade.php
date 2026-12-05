{{--
    Mensajes de una sola vez que deja el controlador con ->with(...):
    - "estado": algo ha salido bien (verde).
    - "aviso":  algo no se ha podido hacer (ámbar).
    Uso: <x-mensajes-sesion />  (ya está puesto en el layout de admin)

    Rediseño v2: franja con el fondo claro de su color y un punto delante
    (punto + palabra, sin iconos), como los avisos de la hoja de diseño.
--}}
@if (session('estado'))
    <p role="status" class="flex items-center gap-3 mb-space-lg px-4 py-3 rounded bg-exito-fondo text-on-surface-variant text-cuerpo">
        <span class="w-2.5 h-2.5 shrink-0 rounded-full bg-exito" aria-hidden="true"></span>
        <span>{{ session('estado') }}</span>
    </p>
@endif

@if (session('aviso'))
    <p role="alert" class="flex items-center gap-3 mb-space-lg px-4 py-3 rounded bg-aviso-fondo text-on-surface-variant text-cuerpo">
        <span class="w-2.5 h-2.5 shrink-0 rounded-full bg-aviso" aria-hidden="true"></span>
        <span>{{ session('aviso') }}</span>
    </p>
@endif
