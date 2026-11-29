{{--
    Alta de un restaurante nuevo (rama 24, textos de la rama 25). Pantalla sin
    maqueta: sigue el estilo del login (mismo layout partido, campos sin
    iconos y un solo botón naranja).

    Al enviar se crea el restaurante y su admin, se inicia sesión y se va a
    Stripe a pagar la suscripción mensual (RegistroRestauranteController).

    Rama 25: encima, los 3 pasos del alta en pequeño (estás en el 1); debajo
    del botón, las condiciones: cobro mensual, cancelar, qué pasa si se cierra
    Stripe sin pagar, y que el pago es de prueba.

    Rama 27: con prueba gratuita (días de config) el botón es «Empezar la
    prueba gratuita» y debajo se dice el día del primer cobro. Esa fecha es
    hoy + los días de prueba, lo mismo que calcula Stripe con trial_period_days.
--}}
@php
    $precio = (int) config('services.stripe.suscripcion_precio_centimos');
    $diasPrueba = (int) config('services.stripe.suscripcion_dias_prueba');
    $primerCobro = now()->addDays($diasPrueba);
@endphp
<x-guest-layout>
    <x-slot name="frase">
        @if ($diasPrueba > 0)
            Para el dueño del bar o restaurante: te das de alta, pruebas MesaYa {{ $diasPrueba }} días gratis y preparas tu carta, tus mesas y tu equipo.
        @else
            Para el dueño del bar o restaurante: te das de alta, pagas la suscripción y preparas tu carta, tus mesas y tu equipo.
        @endif
    </x-slot>

    <x-pasos-alta compacto :actual="1" class="mb-8" />

    <div class="mb-10">
        <h1 class="text-headline-lg">Da de alta tu restaurante</h1>
        <p class="mt-2 text-body-lg text-secondary">
            @if ($diasPrueba > 0)
                <span class="font-mono text-on-surface">{{ $diasPrueba }}</span> días gratis y después <x-precio :centimos="$precio" class="font-mono text-on-surface" /> al mes
            @else
                Suscripción: <x-precio :centimos="$precio" class="font-mono text-on-surface" /> al mes
            @endif
        </p>
    </div>

    <form method="POST" action="{{ route('registro.guardar') }}" class="space-y-5">
        @csrf

        <x-campo-texto nombre="nombre_restaurante" etiqueta="Nombre del restaurante"
                       :value="old('nombre_restaurante')" placeholder="Bar Ejemplo"
                       required autofocus maxlength="100" autocomplete="organization" />

        <x-campo-texto nombre="name" etiqueta="Tu nombre"
                       :value="old('name')" required autocomplete="name" />

        <x-campo-texto nombre="email" tipo="email" etiqueta="Correo electrónico"
                       :value="old('email')" placeholder="nombre@restaurante.es"
                       required autocomplete="username" />

        <x-campo-texto nombre="password" tipo="password" etiqueta="Contraseña"
                       required autocomplete="new-password" />

        <x-campo-texto nombre="password_confirmation" tipo="password" etiqueta="Repite la contraseña"
                       required autocomplete="new-password" />

        <x-boton-primario class="w-full min-h-[52px]">
            {{ $diasPrueba > 0 ? 'Empezar la prueba gratuita' : 'Continuar al pago' }}
        </x-boton-primario>

        {{-- Condiciones: lo que hace la aplicación de verdad (ramas 24 y 27) --}}
        <ul class="pt-space-md border-t border-outline-variant space-y-2 text-body-md text-secondary">
            @if ($diasPrueba > 0)
                <li>
                    Ahora no se cobra nada. El primer cobro, de <x-precio :centimos="$precio" class="font-mono text-on-surface" />,
                    será el <span class="font-mono text-on-surface whitespace-nowrap">{{ $primerCobro->format('d/m/Y') }}</span>, al acabar la prueba.
                </li>
                <li>Si la cancelas desde el portal de Stripe antes de esa fecha, no se te cobra nada. Lo abres desde la pantalla «Suscripción» de tu panel.</li>
            @endif
            <li>El cobro se repite cada mes. La cancelas cuando quieras desde tu panel.</li>
            <li>Si cierras Stripe sin pagar, tu cuenta se guarda: entra con tu correo y paga cuando quieras.</li>
            <li>
                Stripe está en modo de prueba: no se cobra nada de verdad. Usa la tarjeta
                <span class="font-mono text-on-surface whitespace-nowrap">4242 4242 4242 4242</span>.
            </li>
        </ul>
    </form>

    <p class="mt-space-lg pt-space-md border-t border-outline-variant text-body-md text-secondary">
        ¿Tu restaurante ya usa MesaYa?
        <a href="{{ route('login') }}" class="text-on-surface underline underline-offset-2 hover:text-primary">Entra con tu cuenta</a>
    </p>
</x-guest-layout>
