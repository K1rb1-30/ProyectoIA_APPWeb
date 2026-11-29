{{--
    «Suscripción» del restaurante (rol admin, rama 24). Pantalla nueva, sin
    maqueta: sigue el estilo de las vistas de admin rediseñadas (Dispositivos).
    Variables:
      $restaurante     el del admin logueado (nunca otro)
      $precioCentimos  importe mensual, de config (STRIPE_SUSCRIPCION_PRECIO_CENTIMOS)

    Es también «Tu suscripción»: el middleware ComprobarSuscripcion manda aquí
    al admin cuando la suscripción no está activa.

    «Comanda impresa»: el estado es el dato principal (punto + palabra, en
    grande); el resto en filas con línea; un solo botón naranja, que cambia
    según el estado: pagar, reactivar, pagar la factura pendiente (impagada)
    o gestionar en Stripe. Pagar y reactivar abren Checkout; los otros dos, el portal.

    Rama 27: en «prueba» dice los días que quedan y la fecha del primer cobro
    (suscripcion_fin_en, la que dio Stripe). El botón es «Gestionar en Stripe».
--}}
@php
    $activa = $restaurante->tieneSuscripcionActiva();
    $estado = $restaurante->suscripcion_estado;
    $enPrueba = $restaurante->estaEnPrueba();
    // Días hasta el próximo cobro (en prueba, el primero). null si no hay cobro previsto.
    $diasQuedan = $restaurante->diasHastaElCobro();
    $primerCobro = $restaurante->suscripcion_fin_en?->format('d/m/Y');

    $explicaciones = [
        'pendiente' => 'Tu restaurante está dado de alta, pero falta pagar la suscripción. Hasta entonces, ni tú ni tu personal ni tus clientes podéis usar MesaYa.',
        'activa' => 'Todo en marcha. Stripe cobra la suscripción cada mes con la tarjeta que diste.',
        'prueba' => 'Estás en la prueba gratuita. Al acabar, Stripe cobra la primera cuota con la tarjeta que diste y después cada mes. Si la cancelas antes desde el portal de Stripe, no se te cobra nada.',
        'impagada' => 'Stripe no ha podido cobrar el último mes y lo seguirá intentando. Mientras no se pague, el restaurante no está disponible. Actualiza la tarjeta y paga la factura pendiente en el portal de Stripe.',
        'cancelada' => 'La suscripción está cancelada y el restaurante no está disponible. Puedes reactivarla cuando quieras.',
    ];
@endphp

<x-layouts.admin titulo="Suscripción">
    <x-slot name="subtitulo">{{ $restaurante->nombre }}</x-slot>

    <div class="max-w-2xl">
        <section aria-label="Estado de la suscripción" class="pb-space-lg border-b-2 border-on-surface">
            <p class="text-label-lg text-secondary">Estado</p>
            <x-chip-estado :estado="$estado" class="mt-2 !text-headline-lg !gap-3" />
            <p class="mt-space-md text-body-lg text-on-surface-variant">{{ $explicaciones[$estado] ?? '' }}</p>
            {{-- Aviso cuando el cobro está cerca: el mismo umbral que el panel --}}
            @if ($restaurante->cobroCercano())
                <p role="status" class="mt-space-sm text-body-lg text-on-surface">
                    Se te cobrará <x-precio :centimos="$precioCentimos" class="font-mono" />
                    {{ $diasQuedan === 0 ? 'hoy,' : 'el' }}
                    <span class="font-mono">{{ $primerCobro }}</span>.
                </p>
            @endif
        </section>

        <dl class="divide-y divide-outline-variant border-b border-outline-variant">
            <div class="flex items-baseline justify-between gap-space-md py-space-md">
                <dt class="text-body-md text-secondary">Importe</dt>
                <dd class="text-price-display"><x-precio :centimos="$precioCentimos" class="font-mono" /> <span class="text-body-md text-secondary">al mes</span></dd>
            </div>
            @if ($diasQuedan !== null)
                <div class="flex items-baseline justify-between gap-space-md py-space-md">
                    <dt class="text-body-md text-secondary">{{ $enPrueba ? 'Quedan de prueba' : 'Faltan para el cobro' }}</dt>
                    <dd class="text-label-lg"><span class="font-mono">{{ $diasQuedan }}</span> {{ $diasQuedan === 1 ? 'día' : 'días' }}</dd>
                </div>
            @endif
            <div class="flex items-baseline justify-between gap-space-md py-space-md">
                <dt class="text-body-md text-secondary">{{ $enPrueba ? 'Primer cobro' : ($activa ? 'Próximo cobro' : 'Pagada hasta') }}</dt>
                <dd class="font-mono text-label-lg">
                    {{ $restaurante->suscripcion_fin_en ? $restaurante->suscripcion_fin_en->format('d/m/Y') : '—' }}
                </dd>
            </div>
            {{-- Rama 25: qué incluye (lo mismo que la sección «Suscripción» de la portada) --}}
            <div class="flex flex-wrap items-baseline justify-between gap-x-space-md gap-y-1 py-space-md">
                <dt class="text-body-md text-secondary">Incluye</dt>
                <dd class="flex-[1_1_320px] sm:text-right text-body-md">Carta y QR, cocina, camareros, cuenta dividida y pagos, y estadísticas.</dd>
            </div>
        </dl>

        <div class="mt-space-lg">
            @if ($activa)
                {{-- Cambiar la tarjeta, ver facturas o cancelar: lo hace Stripe en su portal --}}
                <form method="POST" action="{{ route('admin.suscripcion.portal') }}">
                    @csrf
                    <x-boton-primario>Gestionar en Stripe</x-boton-primario>
                </form>
                <p class="mt-space-sm text-body-md text-secondary">
                    En el portal de Stripe puedes cambiar la tarjeta, descargar las facturas o cancelar la suscripción.
                </p>
            @elseif ($estado === 'impagada')
                {{-- La suscripción sigue viva en Stripe: NO se abre otro Checkout
                     (sería una segunda suscripción). Se paga la factura pendiente en el portal. --}}
                <form method="POST" action="{{ route('admin.suscripcion.portal') }}">
                    @csrf
                    <x-boton-primario>Actualizar la tarjeta y pagar</x-boton-primario>
                </form>
                <p class="mt-space-sm text-body-md text-secondary">
                    En el portal de Stripe cambias la tarjeta y pagas la factura pendiente. Cuando Stripe cobre, la suscripción vuelve a estar activa sola.
                </p>
            @else
                <form method="POST" action="{{ route('admin.suscripcion.pagar') }}">
                    @csrf
                    <x-boton-primario>{{ $estado === 'pendiente' ? 'Pagar la suscripción' : 'Reactivar la suscripción' }}</x-boton-primario>
                </form>
                <p class="mt-space-sm text-body-md text-secondary">
                    El pago se hace en Stripe (modo de prueba: tarjeta <span class="font-mono">4242 4242 4242 4242</span>).
                </p>
            @endif
        </div>

        {{-- Rama 29: configuración asistida. Solo con la app en marcha, porque
             su página está detrás del middleware de la suscripción. --}}
        @if ($activa)
            @php $solicitud = $restaurante->solicitudConfiguracion; @endphp
            <section aria-labelledby="titulo-configuracion" class="mt-space-xl pt-space-md border-t border-outline-variant">
                <h2 id="titulo-configuracion" class="text-headline-sm">Configuración asistida</h2>
                @if ($solicitud)
                    <p class="mt-2 flex flex-wrap items-center gap-x-space-sm text-body-md">
                        <x-chip-estado :estado="$solicitud->estado" />
                        <a href="{{ route('admin.configuracion-asistida') }}" class="underline underline-offset-2 hover:text-primary">Ver el estado y cómo contactar con el equipo</a>
                    </p>
                @else
                    <p class="mt-2 text-body-md text-secondary">
                        ¿Prefieres que te lo preparemos nosotros?
                        <a href="{{ route('admin.configuracion-asistida') }}" class="text-on-surface underline underline-offset-2 hover:text-primary">Te lo dejamos listo por <x-precio :centimos="(int) config('services.configuracion_asistida.precio_centimos')" class="font-mono" /></a>.
                    </p>
                @endif
            </section>
        @endif
    </div>
</x-layouts.admin>
