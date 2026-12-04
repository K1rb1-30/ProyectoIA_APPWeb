{{--
    Los 3 pasos del alta de un restaurante (rama 25). Los textos están solo
    aquí, así la landing y el registro dicen siempre lo mismo.

    Uso:
        <x-pasos-alta />                        grande, en la landing (como «Cómo funciona»)
        <x-pasos-alta compacto :actual="1" />    pequeño, encima del formulario de registro

    - compacto: una fila de tres pasos cortos, en letra pequeña.
    - actual:   el paso en el que está la persona (1, 2 o 3). Va en tinta y
                con aria-current; los demás, en gris.

    «Comanda impresa»: lista numerada 01, 02, 03 en letra de ticket, con líneas
    entre pasos (la misma estructura que «Cómo funciona» de inicio.blade.php).
--}}
@props(['compacto' => false, 'actual' => null])

@php
    // Rama 27: con prueba gratuita, en Stripe se da la tarjeta pero no se cobra aún.
    $diasPrueba = (int) config('services.stripe.suscripcion_dias_prueba');

    $pasos = [
        [
            'titulo' => 'Datos del restaurante',
            'corto' => 'Tus datos',
            'texto' => 'Nombre del restaurante, tu nombre, tu correo y una contraseña. Con ese correo entrarás después como administrador.',
        ],
        [
            'titulo' => $diasPrueba > 0 ? 'Tarjeta en Stripe' : 'Pago en Stripe',
            'corto' => $diasPrueba > 0 ? 'Tarjeta' : 'Pago',
            'texto' => $diasPrueba > 0
                ? "Das la tarjeta en la página de pago de Stripe. No se cobra nada hasta que acaban los {$diasPrueba} días de prueba. Los datos de la tarjeta no pasan por MesaYa."
                : 'Pagas la suscripción en la página de pago de Stripe. Los datos de la tarjeta no pasan por MesaYa.',
        ],
        [
            'titulo' => 'Carta, mesas y equipo',
            'corto' => 'Preparar',
            'texto' => 'Desde tu panel creas la carta, las mesas con su QR, las cuentas de tus camareros y emparejas las tablets de cocina.',
        ],
    ];
@endphp

@if ($compacto)
    {{-- Rediseño v2: cada paso con una raya encima (gruesa y de tinta en el actual).
         Las rayas seguidas hacen de línea que une los pasos (ley de dirección común). --}}
    <ol {{ $attributes->merge(['class' => 'flex flex-wrap gap-y-2']) }} aria-label="Pasos del alta">
        @foreach ($pasos as $indice => $paso)
            @php $esActual = $actual === $indice + 1; @endphp
            <li @class([
                'flex-[1_1_200px] flex flex-col gap-2 pt-3 border-t-[3px]',
                'border-on-surface text-on-surface' => $esActual,
                'border-outline-variant text-secondary' => ! $esActual,
            ]) @if ($esActual) aria-current="step" @endif>
                <span class="font-mono text-leyenda">{{ $esActual ? 'PASO '.($indice + 1).' DE '.count($pasos) : 'PASO '.($indice + 1) }}</span>
                <span @class(['font-bold' => $esActual])>{{ $paso['titulo'] }}</span>
            </li>
        @endforeach
    </ol>
@else
    <ol {{ $attributes }}>
        @foreach ($pasos as $indice => $paso)
            <li @class([
                'flex flex-wrap gap-x-8 gap-y-2 py-6 border-t',
                'border-on-surface' => $loop->first,
                'border-outline-variant' => ! $loop->first,
                'border-b border-b-outline-variant' => $loop->last,
            ])>
                {{-- Número del paso en letra de ticket: 01, 02, 03 --}}
                <span class="w-16 font-mono text-subtitulo font-semibold text-primary-container">{{ sprintf('%02d', $indice + 1) }}</span>
                <div class="flex-[1_1_320px]">
                    <h3 class="text-headline-sm">{{ $paso['titulo'] }}</h3>
                    <p class="mt-1.5 text-body-md text-on-surface-variant">{{ $paso['texto'] }}</p>
                </div>
            </li>
        @endforeach
    </ol>
@endif
