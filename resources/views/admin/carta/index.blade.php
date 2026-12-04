{{--
    Lista de platos de la carta (rediseño en la rama 22).
    Variables: $platos, $categorias, $categoriaElegida, $totalPlatos, $totalAgotados.

    Rediseño «Comanda impresa»: el resumen va como subtítulo; el filtro de
    categorías son pestañas con una raya naranja (no cápsulas); la tabla no
    tiene caja ni fondo de cabecera, solo líneas entre filas.

    Rediseño v2 (pantalla «Admin · Carta» del lienzo): la pestaña elegida va
    en negrita con raya de tinta; la tabla, en una hoja blanca con la línea
    gruesa bajo la cabecera; los alérgenos como texto; el interruptor verde
    con la palabra «Disponible» o «Agotado», y el plato agotado tachado.
--}}
<x-layouts.admin titulo="Carta">
    <x-slot name="subtitulo">
        <span class="font-mono">{{ $totalPlatos - $totalAgotados }}</span> platos disponibles ·
        <span @class(['font-mono', 'text-error font-semibold' => $totalAgotados > 0])>{{ $totalAgotados }}</span> agotados
    </x-slot>
    <x-slot name="acciones">
        {{-- Son enlaces con el mismo aspecto que los botones (un <button> dentro de un <a> no es HTML válido) --}}
        <a href="{{ route('admin.carta.categorias') }}"
           class="pulsable inline-flex items-center justify-center min-h-[48px] px-5 rounded border-[1.5px] border-on-surface font-bold hover:bg-surface-container-lowest">
            Categorías
        </a>
        <a href="{{ route('admin.carta.crear') }}"
           class="pulsable inline-flex items-center justify-center min-h-[48px] px-6 rounded bg-primary-container text-on-primary shadow-boton font-bold hover:bg-primary">
            Nuevo plato
        </a>
    </x-slot>

    {{-- Filtro por categoría: un enlace por categoría con ?categoria=id --}}
    <nav class="flex gap-x-space-lg overflow-x-auto mb-space-lg" aria-label="Filtrar por categoría">
        @php
            // La pestaña elegida va en negrita con una raya de tinta debajo
            // (shadow-seleccion); las demás, iguales entre sí y en gris.
            $clase = 'shrink-0 inline-flex items-center min-h-[44px]';
            $activa = 'font-bold text-on-surface shadow-seleccion';
            $inactiva = 'text-secondary hover:text-on-surface';
        @endphp
        <a href="{{ route('admin.carta') }}" class="{{ $clase }} {{ $categoriaElegida ? $inactiva : $activa }}"
           @unless ($categoriaElegida) aria-current="true" @endunless>
            Todos <span class="ml-1.5 font-mono font-normal">{{ $totalPlatos }}</span>
        </a>
        @foreach ($categorias as $categoria)
            <a href="{{ route('admin.carta', ['categoria' => $categoria->id]) }}"
               class="{{ $clase }} {{ $categoriaElegida === $categoria->id ? $activa : $inactiva }}"
               @if ($categoriaElegida === $categoria->id) aria-current="true" @endif>
                {{ $categoria->nombre }} <span class="ml-1.5 font-mono font-normal">{{ $categoria->platos_count }}</span>
            </a>
        @endforeach
    </nav>

    {{-- Tabla de platos. "relative" hace que los textos sr-only (position: absolute) de la
         tabla se queden dentro de esta caja con scroll; sin él ensanchaban toda la página en el móvil --}}
    <div class="relative overflow-x-auto bg-surface-container-lowest border border-outline-variant rounded">
        @if ($platos->isEmpty())
            <div class="py-space-xl text-center">
                <p class="text-secondary">Todavía no hay platos aquí.</p>
                <a href="{{ route('admin.carta.crear') }}" class="mt-space-md inline-flex items-center min-h-[48px] px-6 rounded border-[1.5px] border-on-surface font-bold hover:bg-surface-container-lowest">Añadir el primero</a>
            </div>
        @else
            <table class="w-full min-w-[760px] text-left">
                <thead class="text-leyenda text-secondary">
                    <tr class="border-b-2 border-on-surface">
                        <th scope="col" class="py-3.5 pl-6 pr-4 font-semibold">Plato</th>
                        <th scope="col" class="py-3.5 px-3 font-semibold">Alérgenos</th>
                        <th scope="col" class="py-3.5 px-3 font-semibold text-right">Precio</th>
                        <th scope="col" class="py-3.5 px-3 font-semibold">En la carta</th>
                        <th scope="col" class="py-3.5 pr-6 pl-3"><span class="sr-only">Acciones</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($platos as $plato)
                        <tr class="align-middle border-t border-outline-variant">
                            {{-- Miniatura (o un hueco gris si no hay foto), nombre y descripción --}}
                            <td class="py-3 pl-6 pr-4">
                                <div class="flex items-center gap-space-md">
                                    @if ($plato->urlFoto())
                                        <img src="{{ $plato->urlFoto() }}" alt="" class="w-11 h-11 shrink-0 rounded-sm object-cover">
                                    @else
                                        <div class="w-11 h-11 shrink-0 rounded-sm bg-surface-container" aria-hidden="true"></div>
                                    @endif
                                    <div class="min-w-0 max-w-xs">
                                        <p @class(['font-semibold', 'text-secondary line-through' => ! $plato->disponible])>{{ $plato->nombre }}</p>
                                        {{-- La categoría, debajo del nombre y en pequeño --}}
                                        <p class="text-leyenda font-normal text-secondary">{{ $plato->categoria->nombre }}</p>
                                    </div>
                                </div>
                            </td>
                            {{-- Alérgenos como texto, separados por comas --}}
                            <td class="py-3 px-3 text-leyenda font-normal text-on-surface-variant">
                                {{ $plato->alergenos->isEmpty() ? '—' : $plato->alergenos->pluck('nombre')->implode(', ') }}
                            </td>
                            <td class="py-3 px-3 text-right">
                                <x-precio :centimos="$plato->precio_centimos" class="font-mono" />
                            </td>
                            <td class="py-3 px-3">
                                {{-- Interruptor: es un formulario que cambia disponible/agotado --}}
                                <form method="POST" action="{{ route('admin.carta.disponibilidad', $plato) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" role="switch" aria-checked="{{ $plato->disponible ? 'true' : 'false' }}"
                                            aria-label="Disponible: {{ $plato->nombre }}"
                                            class="inline-flex items-center gap-2.5 min-h-[44px] text-leyenda">
                                        <span @class([
                                            'relative inline-block w-11 h-6 rounded-full transition-colors',
                                            'bg-exito' => $plato->disponible,
                                            'bg-secondary-fixed-dim' => ! $plato->disponible,
                                        ])>
                                            <span @class([
                                                'absolute top-0.5 w-5 h-5 rounded-full bg-white transition-all',
                                                'left-[22px]' => $plato->disponible,
                                                'left-0.5' => ! $plato->disponible,
                                            ])></span>
                                        </span>
                                        <span @class(['text-exito' => $plato->disponible, 'text-error' => ! $plato->disponible])>{{ $plato->disponible ? 'Disponible' : 'Agotado' }}</span>
                                    </button>
                                </form>
                            </td>
                            <td class="py-3 pr-6 pl-3">
                                <div class="flex items-center justify-end gap-4">
                                    <a href="{{ route('admin.carta.editar', $plato) }}"
                                       class="inline-flex items-center min-h-[44px] font-semibold underline underline-offset-[3px] hover:text-primary">
                                        Editar<span class="sr-only"> {{ $plato->nombre }}</span>
                                    </a>
                                    {{-- confirm() pide confirmación en el navegador antes de borrar --}}
                                    <form method="POST" action="{{ route('admin.carta.borrar', $plato) }}"
                                          onsubmit="return confirm('¿Seguro que quieres eliminar «{{ $plato->nombre }}»?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center min-h-[44px] text-leyenda font-normal text-secondary underline underline-offset-[3px] hover:text-error">
                                            Eliminar<span class="sr-only"> {{ $plato->nombre }}</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</x-layouts.admin>
