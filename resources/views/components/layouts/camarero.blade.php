{{--
    Layout del camarero (móvil): cabecera fija arriba, contenido en una
    columna y barra de navegación fija abajo.

    Uso:
        <x-layouts.camarero titulo="Mesas" seccion="mesas">
            ...contenido...
        </x-layouts.camarero>

    "seccion" marca qué pestaña de abajo está activa: mesas, avisos o cobros.

    El div principal lleva el componente Alpine "avisosCamarero" (rama 7): cada
    5 s pide los pedidos listos y pinta el contador de la pestaña «Avisos».
    Como todo el contenido está dentro, la pantalla de avisos usa esos mismos
    datos sin hacer otra consulta.
    El slot "acciones" (opcional) pone botones a la derecha de la cabecera.

    Rediseño «Comanda impresa»: el título de la pantalla va en grande (es lo
    primero que se lee) y la pestaña activa se marca con una raya naranja
    arriba, en vez de un bloque de color.

    Rediseño v2: barra de tinta arriba con el logo y quién está trabajando;
    debajo, el título de la pantalla con la línea gruesa de tinta. La barra de
    abajo es solo texto: la pestaña activa va en negrita con una raya de tinta
    encima (shadow-seleccion-arriba). Los contadores son cifras en un
    cuadradito: verde en «Avisos» (platos listos) y ámbar en «Cobros».
--}}
@props(['titulo' => 'Mesas', 'seccion' => 'mesas'])

@php
    // Pestañas de la barra inferior.
    $pestanas = [
        ['clave' => 'mesas', 'texto' => 'Mesas', 'ruta' => 'camarero.mesas'],
        ['clave' => 'avisos', 'texto' => 'Avisos', 'ruta' => 'camarero.avisos'],
        ['clave' => 'cobros', 'texto' => 'Cobros', 'ruta' => 'camarero.cobros'],
    ];

    // Un camarero (entra con su PIN en el dispositivo) tiene «Cambiar» para
    // dejar el dispositivo al siguiente. Un desarrollador con «Ver como» tiene
    // «Panel» para volver a la administración.
    $esCamarero = Auth::user()?->rol === 'camarero';

    // Globo de «Cobros»: partes que esperan el cobro en efectivo. Se cuenta al
    // cargar la página (sin polling). Con login, el filtro del trait deja solo
    // las del restaurante del camarero.
    $esperandoEfectivo = Auth::check() ? \App\Models\ParteCuenta::esperandoEfectivo()->count() : 0;
@endphp

<x-layouts.base :titulo="$titulo">
    {{-- max-w-md centra la columna si se abre en una pantalla grande --}}
    <div class="min-h-screen max-w-md mx-auto flex flex-col bg-background"
         x-data="avisosCamarero({ urlDatos: @js(route('camarero.avisos.datos')), urlServido: @js(route('camarero.avisos.servido', '__ID__')) })">
        {{-- Solo lo ven los desarrolladores: una franja encima de la cabecera para volver al panel o ir a otra vista --}}
        @if (Auth::user()?->esDesarrollador())
            <div class="flex justify-end px-margin py-1 bg-surface-container">
                <x-selector-vista />
            </div>
        @endif

        {{-- Barra de tinta: logo y quién está trabajando --}}
        <div class="flex items-center justify-between gap-3 px-margin py-4 bg-inverse-surface text-inverse-on-surface">
            <span class="text-[21px] font-extrabold tracking-tight">MesaYa<span class="text-inverse-primary">.</span></span>
            @auth
                <span class="text-leyenda text-neutro-300 truncate">{{ Auth::user()->name }} · Camarero</span>
            @endauth
        </div>

        {{-- Rediseño v2: franja verde «Listo para servir» con la mesa del primer
             pedido listo. Usa los datos del polling (pedidos) que ya pide el
             componente avisosCamarero; en la pantalla de avisos no hace falta. --}}
        @if ($seccion !== 'avisos')
            <a href="{{ route('camarero.avisos') }}" x-show="pedidos.length > 0" x-cloak role="status"
               class="flex items-center gap-3 px-margin py-3.5 bg-exito-fondo border-b border-outline-variant">
                <span class="w-2.5 h-2.5 shrink-0 rounded-full bg-exito" aria-hidden="true"></span>
                <span class="flex-1"><strong class="font-bold text-exito">Listo para servir</strong> · Mesa <span class="font-mono font-semibold" x-text="pedidos[0]?.mesa"></span><span x-show="pedidos.length > 1" x-text="' y ' + (pedidos.length - 1) + ' más'"></span></span>
                <span class="text-leyenda underline underline-offset-[3px]">Ver</span>
            </a>
        @endif

        {{-- pb-24 deja hueco para que la barra inferior no tape el final --}}
        <main class="flex-1 px-margin pt-space-lg pb-24">
            <header class="flex items-end justify-between gap-space-sm pb-3 mb-space-md border-b-2 border-on-surface">
                <h1 class="text-titulo truncate">{{ $titulo }}</h1>
                <div class="flex items-center gap-space-sm shrink-0">
                    {{ $acciones ?? '' }}
                </div>
            </header>

            {{ $slot }}
        </main>

        <nav class="fixed bottom-0 inset-x-0 z-20 bg-surface-container-lowest border-t border-outline-variant" aria-label="Navegación del camarero">
            <div class="max-w-md mx-auto grid grid-cols-4">
                @foreach ($pestanas as $pestana)
                    @php $activa = $pestana['clave'] === $seccion; @endphp
                    <a href="{{ $pestana['ruta'] ? route($pestana['ruta']) : '#' }}"
                       @class([
                           'flex items-center justify-center gap-1.5 min-h-[60px] text-cuerpo transition-colors',
                           'font-bold text-on-surface shadow-seleccion-arriba' => $activa,
                           'text-secondary hover:text-on-surface' => ! $activa,
                       ])
                       @if ($activa) aria-current="page" @endif>
                        {{ $pestana['texto'] }}
                        @if ($pestana['clave'] === 'avisos')
                            <span x-show="pedidos.length > 0" x-cloak x-text="pedidos.length"
                                  class="px-1.5 rounded-sm bg-exito text-on-tertiary font-mono text-leyenda"
                                  aria-label="Pedidos listos para servir"></span>
                        @endif
                        @if ($pestana['clave'] === 'cobros' && $esperandoEfectivo > 0)
                            <span class="px-1.5 rounded-sm bg-aviso text-on-tertiary font-mono text-leyenda"
                                  aria-label="Personas esperando para pagar en efectivo">{{ $esperandoEfectivo }}</span>
                        @endif
                    </a>
                @endforeach

                @if ($esCamarero)
                    {{-- POST: cierra la sesión del camarero y vuelve a la lista de nombres del dispositivo --}}
                    <form method="POST" action="{{ route('dispositivo.salir') }}" class="contents">
                        @csrf
                        <button type="submit" class="flex items-center justify-center min-h-[60px] text-cuerpo text-secondary hover:text-on-surface">
                            Cambiar
                        </button>
                    </form>
                @else
                    <a href="{{ route('panel') }}" class="flex items-center justify-center min-h-[60px] text-cuerpo text-secondary hover:text-on-surface">
                        Panel
                    </a>
                @endif
            </div>
        </nav>
    </div>
</x-layouts.base>
