{{--
    Layout del panel de administración (escritorio): menú lateral a la
    izquierda y contenido a la derecha.

    Uso:
        <x-layouts.admin titulo="Carta">
            <x-slot name="acciones"> <x-boton-primario>Añadir plato</x-boton-primario> </x-slot>
            <x-slot name="subtitulo">24 platos</x-slot>   (opcional)
            ...contenido de la página...
        </x-layouts.admin>

    - "acciones" (opcional) pone botones a la derecha del título.
    - "subtitulo" (opcional) pone una línea pequeña debajo del título.

    Rediseño «Comanda impresa» (rama 22): el título de la página va en grande
    encima del contenido (antes iba en una barra superior), el menú es solo
    texto (sin iconos) y la opción activa es un bloque de tinta.

    Rediseño v2: la opción activa es blanca con una raya de tinta a la
    izquierda (shadow-seleccion-izq) y en negrita; las demás, iguales entre sí
    (ley de semejanza). El título lleva debajo la línea gruesa de tinta.
    El slot "antetitulo" (opcional) pone una frase pequeña encima del título.
--}}
@props(['titulo' => 'Panel'])

@php
    // Opciones del menú lateral. "ruta" es el nombre de la ruta de Laravel.
    $menu = [
        ['texto' => 'Panel', 'ruta' => 'panel'],
        ['texto' => 'Carta', 'ruta' => 'admin.carta'],
        ['texto' => 'Alérgenos', 'ruta' => 'admin.alergenos'],
        ['texto' => 'Mesas y QR', 'ruta' => 'admin.mesas'],
        ['texto' => 'Personal', 'ruta' => 'admin.personal'],
        ['texto' => 'Dispositivos', 'ruta' => 'admin.dispositivos'],
        ['texto' => 'Estadísticas', 'ruta' => 'admin.estadisticas'],
        // Rama 26: la cuenta de Stripe del restaurante para cobrar a sus clientes.
        ['texto' => 'Integraciones', 'ruta' => 'admin.integraciones'],
        // Rama 24: estado de la suscripción mensual y portal de Stripe.
        ['texto' => 'Suscripción', 'ruta' => 'admin.suscripcion'],
    ];
    $usuario = Auth::user();
    // Rama 29: las cuentas del equipo ven las configuraciones asistidas de todos.
    if ($usuario?->puedeCambiarDeRestaurante()) {
        $menu[] = ['texto' => 'Config. asistidas', 'ruta' => 'admin.configuraciones-asistidas'];
    }
@endphp

<x-layouts.base :titulo="$titulo">
    <div class="min-h-screen lg:flex">
        {{-- Menú lateral. En pantallas pequeñas se queda arriba y las opciones bajan de línea.
             En escritorio (lg) queda fijo: sticky + top-0 lo pega arriba al hacer scroll,
             h-screen le da el alto de la pantalla (así «Cerrar sesión» se ve siempre abajo)
             y overflow-y-auto deja que el menú haga scroll solo en pantallas muy bajas. --}}
        <aside class="lg:w-[264px] lg:shrink-0 lg:sticky lg:top-0 lg:h-screen lg:overflow-y-auto flex flex-col gap-space-xl px-space-lg py-space-xl border-b lg:border-b-0 lg:border-r border-outline-variant">
            <div class="px-3">
                <a href="{{ route('panel') }}" class="text-cuerpo font-extrabold tracking-tight">{{ config('app.name', 'MesaYa') }}<span class="text-primary-container">.</span></a>
                {{-- Las cuentas que pueden cambiar de restaurante ven un desplegable;
                     el resto, solo el nombre de su restaurante. --}}
                @if ($usuario?->puedeCambiarDeRestaurante())
                    <x-selector-restaurante class="mt-1" />
                @elseif ($usuario?->restaurante)
                    <p class="mt-0.5 text-leyenda text-secondary">{{ $usuario->restaurante->nombre }}</p>
                @endif
            </div>

            <nav class="flex flex-row flex-wrap lg:flex-col" aria-label="Menú principal">
                @foreach ($menu as $opcion)
                    @php
                        // La opción está activa si estamos en su ruta o en una de sus subrutas.
                        $activa = request()->routeIs($opcion['ruta'].'*');
                    @endphp
                    <a href="{{ route($opcion['ruta']) }}"
                       @class([
                           'flex items-center min-h-[44px] px-3 text-cuerpo transition-colors',
                           'bg-surface-container-lowest shadow-seleccion-izq font-bold text-on-surface' => $activa,
                           'text-secondary hover:text-on-surface' => ! $activa,
                       ])
                       @if ($activa) aria-current="page" @endif>
                        {{ $opcion['texto'] }}
                    </a>
                @endforeach
                {{-- Rama 28: vuelve a abrir la guía en esta misma página (sin recargar) --}}
                <button type="button" x-data x-on:click="$dispatch('abrir-primeros-pasos')"
                        class="flex items-center min-h-[44px] px-3 text-cuerpo text-left text-secondary hover:text-on-surface transition-colors">
                    {{ __('primeros-pasos.titulo_menu') }}
                </button>
            </nav>

            {{-- Parte de abajo: quién eres, vista, perfil y cerrar sesión --}}
            <div class="lg:mt-auto px-3 pt-space-md border-t border-outline-variant text-leyenda font-normal">
                @if ($usuario)
                    <p class="font-semibold">{{ $usuario->name }} · Administración</p>
                @endif
                <div class="mt-space-sm">
                    {{-- apilado: en los 240 px del menú no caben la etiqueta y el desplegable en una fila --}}
                    <x-selector-vista apilado />
                </div>
                <div class="mt-space-sm flex flex-wrap items-center gap-x-3">
                    <a href="{{ route('perfil.editar') }}" class="inline-flex items-center min-h-[44px] text-secondary hover:text-on-surface">Perfil</a>
                    <span class="text-outline-variant" aria-hidden="true">·</span>
                    {{-- Cerrar sesión va por POST (con @csrf) para que nadie pueda cerrarla con un simple enlace --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center min-h-[44px] text-secondary hover:text-on-surface">Cerrar sesión</button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Contenido: ancho máximo de 1180 px --}}
        <main class="flex-1 min-w-0 px-5 sm:px-8 lg:px-12 pt-space-xl lg:pt-10 pb-16">
            <div class="max-w-[1080px]">
                {{-- Título de la página en grande y, a la derecha, sus acciones --}}
                <header class="flex flex-wrap items-end justify-between gap-space-md pb-5 mb-space-xl border-b-2 border-on-surface">
                    <div class="flex flex-col gap-1.5">
                        @isset($antetitulo)
                            <p class="text-secondary">{{ $antetitulo }}</p>
                        @endisset
                        <h1 class="text-titulo">{{ $titulo }}</h1>
                        @isset($subtitulo)
                            <p class="text-secondary">{{ $subtitulo }}</p>
                        @endisset
                    </div>
                    @isset($acciones)
                        {{-- flex-wrap: en el móvil los botones bajan a otra línea en vez de salirse de la pantalla --}}
                        <div class="flex flex-wrap items-center gap-space-sm">
                            {{ $acciones }}
                        </div>
                    @endisset
                </header>

                <x-mensajes-sesion />
                {{ $slot }}
            </div>
        </main>
    </div>

    {{-- Guía de primeros pasos (rama 28). Se abre sola solo en el Panel y solo
         si el admin aún no la ha visto; si no, espera al botón del menú. --}}
    @if ($usuario)
        <x-modal-primeros-pasos :abierto="request()->routeIs('panel') && $usuario->debeVerPrimerosPasos()" />
    @endif
</x-layouts.base>
