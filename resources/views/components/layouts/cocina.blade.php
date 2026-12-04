{{--
    Layout de cocina (tablet en horizontal): una barra oscura arriba y todo el
    ancho de la pantalla para el tablero de pedidos.

    Uso:
        <x-layouts.cocina titulo="Pedidos">
            <x-slot name="acciones"> ...contadores, botones... </x-slot>
            ...columnas del tablero...
        </x-layouts.cocina>

    Rediseño «Comanda impresa»: la barra es de tinta (oscura) para que el
    tablero, con los tickets en blanco, sea lo que más destaque.
    Rediseño v2: «Cocina» a 21 px en negrita y el nombre de la tablet en leyenda.
--}}
@props(['titulo' => 'Pedidos'])

@php
    // En una tablet de cocina emparejada, el "usuario" es el dispositivo
    // (IdentificarDispositivo): no hay sesión que cerrar.
    $dispositivo = Auth::user() instanceof \App\Models\Dispositivo ? Auth::user() : null;
@endphp

<x-layouts.base :titulo="$titulo">
    <div class="min-h-screen flex flex-col">
        <header class="flex flex-wrap items-center justify-between gap-space-lg px-8 py-4 bg-inverse-surface text-inverse-on-surface">
            <div class="flex items-baseline gap-4">
                <h1 class="text-[21px] font-extrabold tracking-tight">{{ $titulo }}</h1>
                <p class="text-leyenda text-neutro-400">{{ $dispositivo ? $dispositivo->nombre : 'Cocina' }}</p>
            </div>

            <div class="flex items-center gap-space-lg">
                {{ $acciones ?? '' }}

                {{-- Solo lo ven los desarrolladores. Va sobre fondo claro porque el selector es de color oscuro. --}}
                @if (Auth::user()?->esDesarrollador())
                    <div class="rounded bg-surface-container-lowest text-on-surface px-2">
                        <x-selector-vista />
                    </div>
                @endif

                {{-- «Salir» solo para quien ha iniciado sesión; la tablet emparejada no lo necesita --}}
                @unless ($dispositivo)
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="pulsable inline-flex items-center gap-2 min-h-[48px] px-4 rounded border-[1.5px] border-inverse-on-surface/60 text-[16px] font-bold hover:bg-inverse-on-surface/10">
                            Salir
                        </button>
                    </form>
                @endunless
            </div>
        </header>

        {{-- Sin ancho máximo: el tablero aprovecha toda la tablet --}}
        <main class="flex-1 bg-surface-container">
            {{ $slot }}
        </main>
    </div>
</x-layouts.base>
