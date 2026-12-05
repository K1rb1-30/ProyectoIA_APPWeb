{{--
    Mesas del camarero (rama 5, rediseño en la rama 20).
    Cada mesa ocupada enlaza a su detalle (cuenta, cobro en efectivo y cierre)
    y a añadir un pedido; cada mesa libre, a abrirla con una comanda.

    Rediseño «Comanda impresa»: los contadores van en una sola línea y el
    protagonista es el mapa. Las mesas ocupadas son de tinta (oscuras) y las
    libres, blancas con borde: se distinguen de un vistazo por la claridad,
    no solo por el color.

    Rediseño v2 (pantalla «Camarero · Mesas» del lienzo): los contadores van a
    la derecha del título y cada mesa lleva su número en letra de ticket a
    34 px, con el estado escrito al lado.
--}}
<x-layouts.camarero titulo="Mesas" seccion="mesas">
    {{-- Contadores de mesas ocupadas y libres, a la derecha del título --}}
    <x-slot name="acciones">
        <p class="text-secondary whitespace-nowrap">
            <span class="font-mono font-semibold text-on-surface">{{ $ocupadas }}</span> {{ $ocupadas === 1 ? 'ocupada' : 'ocupadas' }} ·
            <span class="font-mono font-semibold text-on-surface">{{ $libres }}</span> {{ $libres === 1 ? 'libre' : 'libres' }}
        </p>
    </x-slot>

    <x-mensajes-sesion />

    @if ($mesas->isEmpty())
        <p class="py-space-md text-secondary">Todavía no hay mesas. El administrador las crea en «Mesas y QR».</p>
    @else
        <h2 class="sr-only">Mapa de mesas</h2>
        <div class="grid grid-cols-2 gap-2">
            @foreach ($mesas as $mesa)
                @php $libre = $mesa->estado === 'libre'; @endphp
                <article @class([
                    'flex flex-col gap-2.5 p-3.5 rounded',
                    'bg-surface-container-lowest border-[1.5px] border-secondary-fixed-dim' => $libre,
                    'bg-inverse-surface text-inverse-on-surface' => ! $libre,
                ])>
                    {{-- Número (con dos cifras, como en un ticket) y estado en la misma línea --}}
                    <div class="flex justify-between items-baseline gap-2">
                        <h3 class="font-mono text-[34px] leading-none font-semibold">
                            {{-- El lector de pantalla lee «Mesa 3»; a la vista sale «03» --}}
                            <span class="sr-only">Mesa {{ $mesa->numero }}</span><span aria-hidden="true">{{ str_pad($mesa->numero, 2, '0', STR_PAD_LEFT) }}</span>
                        </h3>
                        <span @class(['text-leyenda', 'text-secondary' => $libre, 'text-neutro-300' => ! $libre])>{{ $libre ? 'Libre' : 'Ocupada' }}</span>
                    </div>

                    @if ($libre)
                        <span class="text-leyenda font-normal text-secondary">Sin pedidos</span>
                        <a href="{{ route('camarero.comanda.crear', $mesa) }}"
                           class="pulsable mt-auto flex items-center justify-center min-h-[48px] px-3 rounded border-[1.5px] border-on-surface font-bold hover:bg-surface-container-low">
                            Abrir mesa
                        </a>
                    @else
                        {{-- Rama 12: detalle con la cuenta, el cobro en efectivo y el cierre --}}
                        <a href="{{ route('camarero.mesas.detalle', $mesa) }}"
                           class="pulsable mt-auto flex items-center justify-center min-h-[48px] px-3 rounded bg-surface text-on-surface font-bold hover:bg-surface-container">
                            Cuenta y cobro
                        </a>
                        <a href="{{ route('camarero.comanda.crear', $mesa) }}"
                           class="flex items-center justify-center min-h-[44px] text-leyenda underline underline-offset-4 decoration-inverse-on-surface/40 hover:decoration-inverse-on-surface">
                            Añadir pedido
                        </a>
                    @endif
                </article>
            @endforeach
        </div>
    @endif
</x-layouts.camarero>
