{{--
    Alta de un restaurante nuevo (rama 24, textos de la rama 25). Pantalla sin
    maqueta: sigue el estilo del login (mismo layout partido, campos sin
    iconos y un solo botón naranja).

    Al enviar se crea el restaurante y su admin, se inicia sesión y se va a
    Stripe a pagar la suscripción mensual (RegistroRestauranteController).

    Rama 25: encima, los 3 pasos del alta en pequeño (estás en el 1); debajo
    del botón, las condiciones: cobro mensual, cancelar, qué pasa si se cierra
    Stripe sin pagar, y que el pago es de prueba.

    Rediseño v2 (pantalla «Registro del restaurante» del lienzo): pasos
    arriba, título a la izquierda y el formulario en dos grupos con título.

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
    <x-slot name="enlaceCabecera">¿Ya tienes cuenta? <a href="{{ route('login') }}" class="font-bold text-on-surface underline underline-offset-4 hover:text-primary">Entrar</a></x-slot>

    {{-- Rediseño v2: los 3 pasos del alta, unidos por la raya de arriba --}}
    <x-slot name="pasos">
        <x-pasos-alta compacto :actual="1" />
    </x-slot>

    <x-slot name="cabecera">
        <h1 class="text-titulo">Da de alta tu restaurante</h1>
        <p class="max-w-[40ch] text-secondary">
            @if ($diasPrueba > 0)
                <span class="font-mono text-on-surface">{{ $diasPrueba }}</span> días gratis y después <x-precio :centimos="$precio" class="font-mono text-on-surface" /> al mes.
                No se cobra nada hasta que acaba la prueba.
            @else
                Suscripción: <x-precio :centimos="$precio" class="font-mono text-on-surface" /> al mes.
            @endif
        </p>
    </x-slot>

    <form method="POST" action="{{ route('registro.guardar') }}" class="space-y-8">
        @csrf

        {{-- Rediseño v2: los campos van en dos grupos con su título (ley de
             proximidad): 20 px entre campos y 32 px entre grupos. --}}
        <fieldset class="space-y-5">
            <legend class="w-full pb-2.5 mb-1 border-b-2 border-on-surface text-subtitulo">El restaurante</legend>
            <x-campo-texto nombre="nombre_restaurante" etiqueta="Nombre del restaurante"
                           :value="old('nombre_restaurante')" placeholder="Bar Ejemplo"
                           required autofocus maxlength="100" autocomplete="organization" />
        </fieldset>

        <fieldset class="pt-3">
            <legend class="w-full pb-2.5 mb-5 border-b-2 border-on-surface text-subtitulo">Tus datos de acceso</legend>
            <div class="grid sm:grid-cols-2 gap-x-4 gap-y-5">
                <x-campo-texto nombre="name" etiqueta="Tu nombre"
                               :value="old('name')" required autocomplete="name" />

                <x-campo-texto nombre="email" tipo="email" etiqueta="Correo electrónico"
                               :value="old('email')" placeholder="nombre@restaurante.es"
                               required autocomplete="username" />

                <x-campo-texto nombre="password" tipo="password" etiqueta="Contraseña"
                               required autocomplete="new-password" />

                <x-campo-texto nombre="password_confirmation" tipo="password" etiqueta="Repite la contraseña"
                               required autocomplete="new-password" />
            </div>
        </fieldset>

        <x-boton-primario class="w-full min-h-[52px] !mt-10">
            {{ $diasPrueba > 0 ? 'Empezar la prueba gratuita' : 'Continuar al pago' }}
        </x-boton-primario>

        {{-- Condiciones: lo que hace la aplicación de verdad (ramas 24 y 27) --}}
        <ul class="pt-5 border-t border-outline-variant space-y-2 text-leyenda font-normal text-secondary">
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

</x-guest-layout>
