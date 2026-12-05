{{--
    Carta pública del QR (cliente, móvil, sin login). Rediseño en la rama 23.
    Variables: $restaurante, $mesa y $categorias (cada una con sus platos
    disponibles y los alérgenos de cada plato).
    El carrito (rama 9) es el componente Alpine "carrito" (resources/js/carrito.js):
    cada plato tiene "Añadir" o el contador −/+, y abajo sale "Ver pedido".

    Los platos agotados NO salen (golden test nº 5).

    Rediseño «Comanda impresa»: se lee como una carta impresa. Cada categoría
    es un título grande y cada plato una fila con una línea de puntos entre el
    nombre y el precio. Los alérgenos van como texto («Contiene: ...»).

    Rediseño v2: título «Carta» en grande; la categoría elegida va en negrita
    con una raya de tinta debajo (las demás, iguales entre sí). La fila de
    categorías se corta en el borde del móvil para que se note que hay más
    al deslizar (ley de continuidad).
--}}
@php
    $rutaMesa = ['slug' => $restaurante->slug, 'numero' => $mesa->numero];

    // Datos para el carrito: clave de localStorage (una por restaurante y mesa)
    // y precio de cada plato disponible { id: céntimos }.
    // Js::from convierte el array de PHP en un objeto de JavaScript seguro.
    $datosCarrito = 'carrito('.\Illuminate\Support\Js::from([
        'clave' => 'carrito-'.$restaurante->slug.'-'.$mesa->numero,
        'precios' => $categorias->flatMap->platos->pluck('precio_centimos', 'id'),
    ]).')';
@endphp

<x-layouts.cliente :restaurante="$restaurante->nombre" :mesa="$mesa->numero" seccion="carta"
                   :enlace-carta="route('cliente.carta', $rutaMesa)"
                   :enlace-pedido="route('cliente.pedido', $rutaMesa)"
                   :titulo="'Carta · '.$restaurante->nombre"
                   :x-data="$datosCarrito">
    <h1 class="text-titulo mb-space-md">Carta</h1>

    @if ($categorias->isEmpty())
        <div class="py-space-xl">
            <p class="text-headline-sm">La carta todavía no está disponible.</p>
            <p class="mt-1 text-body-md text-secondary">Pregunta al camarero, te atenderá enseguida.</p>
        </div>
    @else
        {{-- Categorías: enlaces que bajan a su sección (#categoria-3).
             Se quedan pegadas arriba al bajar; scroll-mt deja hueco para que no tapen el título. --}}
        {{-- "activa" (Alpine) guarda la categoría que se ha tocado la última; al
             principio, la primera. :class y :aria-current cambian con ella. --}}
        <nav class="sticky top-0 z-10 -mx-5 pl-5 flex gap-space-lg overflow-x-auto bg-background border-b border-outline-variant" aria-label="Categorías de la carta"
             x-data="{ activa: {{ $categorias->first()->id }} }">
            @foreach ($categorias as $categoria)
                <a href="#categoria-{{ $categoria->id }}" x-on:click="activa = {{ $categoria->id }}"
                   x-bind:class="activa === {{ $categoria->id }} ? 'font-bold text-on-surface shadow-seleccion' : 'text-secondary'"
                   x-bind:aria-current="activa === {{ $categoria->id }} ? 'true' : null"
                   class="shrink-0 inline-flex items-center min-h-[48px] hover:text-on-surface">
                    {{ $categoria->nombre }}
                </a>
            @endforeach
        </nav>

        @foreach ($categorias as $categoria)
            <section id="categoria-{{ $categoria->id }}" class="scroll-mt-16 pt-space-lg" aria-labelledby="titulo-categoria-{{ $categoria->id }}">
                <h2 id="titulo-categoria-{{ $categoria->id }}" class="text-subtitulo">{{ $categoria->nombre }}</h2>

                <ul class="mt-1">
                    @foreach ($categoria->platos as $plato)
                        <li class="flex gap-space-md py-4 border-b border-outline-variant">
                            <div class="flex-1 min-w-0">
                                {{-- Nombre ····· precio, como en una carta impresa --}}
                                <div class="flex items-baseline gap-2.5">
                                    <h3 class="text-headline-sm">{{ $plato->nombre }}</h3>
                                    <span class="flex-1 min-w-[16px] border-b-[1.5px] border-dotted border-secondary-fixed-dim -translate-y-1" aria-hidden="true"></span>
                                    <x-precio :centimos="$plato->precio_centimos" class="font-mono font-semibold" />
                                </div>
                                @if ($plato->descripcion)
                                    <p class="mt-1.5 text-secondary">{{ $plato->descripcion }}</p>
                                @endif
                                @if ($plato->alergenos->isNotEmpty())
                                    <p class="mt-1.5 text-leyenda font-normal text-secondary">
                                        Contiene:
                                        @foreach ($plato->alergenos as $alergeno)
                                            <span class="font-semibold text-on-surface">{{ $alergeno->nombre }}</span>@if (! $loop->last) · @endif
                                        @endforeach
                                    </p>
                                @endif

                                <div class="mt-3 flex items-center justify-between gap-space-md">
                                    {{-- Si el plato no está en el carrito: botón "Añadir".
                                         Si ya está: contador −/+ (x-show elige cuál se ve). --}}
                                    <button type="button" x-show="cantidad({{ $plato->id }}) === 0" x-on:click="sumar({{ $plato->id }})"
                                            class="pulsable inline-flex items-center min-h-[44px] px-[18px] rounded border-[1.5px] border-on-surface font-bold hover:bg-surface-container-lowest">
                                        Añadir
                                        <span class="sr-only">{{ $plato->nombre }}</span>
                                    </button>
                                    <div x-show="cantidad({{ $plato->id }}) > 0" x-cloak
                                         class="inline-flex items-center rounded border-[1.5px] border-on-surface overflow-hidden">
                                        <button type="button" x-on:click="restar({{ $plato->id }})" aria-label="Quitar una unidad de {{ $plato->nombre }}"
                                                class="w-11 h-11 text-[21px]">−</button>
                                        <span class="w-8 text-center font-mono font-semibold tabular-nums" x-text="cantidad({{ $plato->id }})"></span>
                                        <button type="button" x-on:click="sumar({{ $plato->id }})" aria-label="Añadir una unidad de {{ $plato->nombre }}"
                                                class="w-11 h-11 bg-on-surface text-surface-container-lowest text-[21px]">+</button>
                                    </div>
                                </div>
                            </div>

                            {{-- Foto a la derecha, solo si el plato tiene --}}
                            @if ($plato->urlFoto())
                                <img src="{{ $plato->urlFoto() }}" alt="{{ $plato->nombre }}"
                                     class="w-[76px] h-[76px] shrink-0 rounded-sm object-cover" loading="lazy">
                            @endif
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach

        {{-- Aviso de intolerancias --}}
        <p class="mt-space-xl py-space-md border-t border-outline-variant text-leyenda font-normal text-secondary">
            <span class="font-semibold text-on-surface">¿Intolerancias o peticiones especiales?</span>
            Puedes indicarlo con una nota en cada plato al revisar tu pedido.
        </p>
    @endif

    {{-- Barra "Ver pedido": solo sale cuando hay algo en el carrito --}}
    <x-slot name="barraFija">
        <a href="{{ route('cliente.pedido', $rutaMesa) }}" x-show="articulos() > 0" x-cloak
           class="pulsable flex items-center justify-between gap-space-md min-h-[56px] px-5 rounded bg-primary-container text-on-primary shadow-boton hover:bg-primary">
            <span class="font-bold">Ver pedido · <span class="font-mono" x-text="articulos()"></span></span>
            <span class="font-mono font-bold" x-text="euros(totalCentimos())"></span>
        </a>
    </x-slot>
</x-layouts.cliente>
