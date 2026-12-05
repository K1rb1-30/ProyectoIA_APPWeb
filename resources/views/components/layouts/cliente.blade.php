{{--
    Layout del cliente que entra por el QR (móvil, sin login): cabecera con
    el restaurante y la mesa, contenido y barra de navegación inferior.

    Uso:
        <x-layouts.cliente restaurante="Bar La Plaza" :mesa="5" seccion="carta">
            ...contenido...
            <x-slot name="barraFija"> ...botón "Ver pedido"... </x-slot>
        </x-layouts.cliente>

    - restaurante y mesa: lo que se muestra en la cabecera.
    - seccion: pestaña activa (carta, pedido o cuenta).
    - slot "barraFija" (opcional): barra pegada encima de la navegación,
      pensada para el botón del carrito.

    Rediseño «Comanda impresa» (rama 23): la mesa va pequeña en letra de ticket
    y el nombre del restaurante, en grande, como la cabecera de una carta
    impresa. La pestaña activa se marca con una raya naranja arriba.

    Rediseño v2: el nombre del restaurante va pequeño arriba a la izquierda y
    la mesa, en un recuadro con su número en letra de ticket a la derecha.
    Cada pantalla pone su propio título (h1) debajo. La barra de abajo es solo
    texto: la pestaña activa en negrita con una raya de tinta encima.
--}}
@props(['restaurante' => null, 'mesa' => null, 'seccion' => 'carta', 'titulo' => null, 'enlaceCarta' => '#', 'enlacePedido' => '#'])

@php
    // Enlaces de las pestañas: carta (rama 8), "Mi pedido" (rama 9) y cuenta
    // (rama 10). Si la URL es de una mesa (/r/{slug}/mesa/{numero}/...), se
    // sacan de ella; si no, se usan los que se pasen (o "#").
    $rutaMesa = request()->route('slug') ? ['slug' => request()->route('slug'), 'numero' => request()->route('numero')] : null;

    $pestanas = [
        ['clave' => 'carta', 'texto' => 'Carta', 'enlace' => $rutaMesa ? route('cliente.carta', $rutaMesa) : $enlaceCarta],
        ['clave' => 'pedido', 'texto' => 'Mi pedido', 'enlace' => $rutaMesa ? route('cliente.pedido', $rutaMesa) : $enlacePedido],
        ['clave' => 'cuenta', 'texto' => 'Cuenta', 'enlace' => $rutaMesa ? route('cliente.cuenta', $rutaMesa) : '#'],
    ];
@endphp

<x-layouts.base :titulo="$titulo ?? $restaurante">
    {{-- 720 px es el ancho máximo de lectura que marca DESIGN.md.
         $attributes pasa aquí los atributos extra, como el x-data del carrito:
         así el contenido y la barra fija de abajo comparten el mismo carrito. --}}
    <div {{ $attributes->merge(['class' => 'min-h-screen max-w-[720px] mx-auto flex flex-col bg-background']) }}>
        {{-- Solo lo ve un admin que está probando la carta: franja para volver a su panel.
             El cliente real no inicia sesión, así que nunca la ve. --}}
        @if (Auth::user()?->esDesarrollador())
            <div class="flex justify-end px-margin py-1 bg-surface-container">
                <x-selector-vista />
            </div>
        @endif

        <header class="flex items-center justify-between gap-space-md px-5 pt-6 pb-2">
            <p class="text-leyenda text-secondary truncate">{{ $restaurante ?? config('app.name', 'MesaYa') }}</p>
            @if ($mesa)
                {{-- Recuadro de la mesa, como el número que se escribe en una comanda --}}
                <p class="flex flex-col items-center min-w-[64px] px-2.5 py-1.5 rounded border-[1.5px] border-on-surface bg-surface-container-lowest">
                    <span class="sr-only">Mesa {{ $mesa }}</span>
                    <span class="text-leyenda text-secondary" aria-hidden="true">MESA</span>
                    <span class="font-mono text-[21px] font-semibold leading-none" aria-hidden="true">{{ str_pad($mesa, 2, '0', STR_PAD_LEFT) }}</span>
                </p>
            @endif
        </header>

        {{-- pb-40 deja hueco para la barra fija y la navegación inferior --}}
        <main class="flex-1 px-5 pt-space-sm pb-40">
            {{ $slot }}
        </main>

        <div class="fixed bottom-0 inset-x-0 z-20">
            <div class="max-w-[720px] mx-auto">
                @isset($barraFija)
                    <div class="px-4 pb-space-sm">
                        {{ $barraFija }}
                    </div>
                @endisset

                <nav class="grid grid-cols-3 bg-surface-container-lowest border-t border-outline-variant" aria-label="Navegación del cliente">
                    @foreach ($pestanas as $pestana)
                        @php $activa = $pestana['clave'] === $seccion; @endphp
                        <a href="{{ $pestana['enlace'] }}"
                           @class([
                               'flex items-center justify-center min-h-[56px] text-cuerpo transition-colors',
                               'font-bold text-on-surface shadow-seleccion-arriba' => $activa,
                               'text-secondary hover:text-on-surface' => ! $activa,
                           ])
                           @if ($activa) aria-current="page" @endif>
                            {{ $pestana['texto'] }}
                        </a>
                    @endforeach
                </nav>
            </div>
        </div>
    </div>
</x-layouts.base>
