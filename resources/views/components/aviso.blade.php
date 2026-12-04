{{--
    Franja de aviso del rediseño v2: fondo claro de su color, un punto delante
    y el texto (punto + palabra, sin iconos). Es la misma forma que usa
    <x-mensajes-sesion />, pero para los avisos que pinta cada vista.

    tipo:
    - "error": algo ha fallado (errores de validación, sin conexión).
    - "aviso": hay que fijarse en algo (ámbar).
    - "exito": algo ha salido bien (verde).

    Uso:
        <x-aviso tipo="error" role="alert">No se ha podido guardar.</x-aviso>
    Los atributos que se pasen (role, x-show, x-cloak, class...) se añaden al div.
--}}
@props(['tipo' => 'aviso'])

@php
    // Fondo de la franja y color del punto de cada tipo (tailwind.config.js)
    $colores = [
        'error' => ['fondo' => 'bg-error-container', 'punto' => 'bg-error'],
        'aviso' => ['fondo' => 'bg-aviso-fondo', 'punto' => 'bg-aviso'],
        'exito' => ['fondo' => 'bg-exito-fondo', 'punto' => 'bg-exito'],
    ][$tipo] ?? ['fondo' => 'bg-aviso-fondo', 'punto' => 'bg-aviso'];
@endphp

<div {{ $attributes->merge(['class' => 'flex items-start gap-3 px-4 py-3 rounded text-on-surface-variant '.$colores['fondo']]) }}>
    {{-- El punto se alinea con la primera línea del texto --}}
    <span class="mt-[0.55em] w-2.5 h-2.5 shrink-0 rounded-full {{ $colores['punto'] }}" aria-hidden="true"></span>
    <div class="min-w-0">{{ $slot }}</div>
</div>
