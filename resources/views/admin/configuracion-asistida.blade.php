{{--
    «Configuración asistida» del admin (rama 29). Pantalla nueva: sigue la
    estructura de admin/suscripcion.blade.php (estado en grande con punto +
    palabra, filas con línea y un solo botón naranja).
    Variables:
      $restaurante     el del admin logueado
      $solicitud       su SolicitudConfiguracion, o null si no la ha contratado
      $precioCentimos  pago único, de config (CONFIGURACION_ASISTIDA_PRECIO_CENTIMOS)

    Los textos (reuniones, 24 h, 3 días) son los que confirmó el equipo:
    no añadir promesas nuevas sin preguntar.
--}}
@php
    $explicaciones = [
        'solicitada' => 'Hemos recibido el pago. Nuestro equipo te contactará para preparar tu restaurante y acordar la primera reunión.',
        'en_curso' => 'Estamos preparando tu restaurante: carta, alérgenos, mesas y QR, equipo, dispositivos y Stripe.',
        'entregada' => 'Tu restaurante está listo. Si necesitas algo más, escríbenos.',
    ];
    $incluye = [
        'Subimos tu carta completa con fotos, precios y alérgenos a partir de tu carta en papel o PDF.',
        'Creamos tus mesas y te dejamos los QR listos para imprimir.',
        'Damos de alta a tu equipo y emparejamos la tablet de cocina y los móviles.',
        'Te ayudamos a conectar tu cuenta de Stripe.',
        'Las reuniones que necesites, de 1 hora, por Google Meet: una para conocer tu local y las de formación para tu equipo.',
        'Atención preferente: respondemos en menos de 24 horas.',
        'Te lo dejamos listo en 3 días.',
    ];
    $correoEquipo = config('services.configuracion_asistida.correo_equipo');
@endphp

<x-layouts.admin titulo="Configuración asistida">
    <x-slot name="subtitulo">{{ $restaurante->nombre }}</x-slot>

    <div class="max-w-2xl">
        @if ($solicitud)
            <section aria-label="Estado de la configuración asistida" class="pb-space-lg border-b-2 border-on-surface">
                <p class="text-label-lg text-secondary">Estado</p>
                <x-chip-estado :estado="$solicitud->estado" class="mt-2 !text-headline-lg !gap-3" />
                <p class="mt-space-md text-body-lg text-on-surface-variant">{{ $explicaciones[$solicitud->estado] ?? '' }}</p>
            </section>

            <dl class="divide-y divide-outline-variant border-b border-outline-variant">
                <div class="flex items-baseline justify-between gap-space-md py-space-md">
                    <dt class="text-body-md text-secondary">Pagado</dt>
                    <dd class="text-price-display"><x-precio :centimos="$solicitud->importe_centimos" class="font-mono" /> <span class="text-body-md text-secondary">el <span class="font-mono">{{ $solicitud->pagada_en->format('d/m/Y') }}</span></span></dd>
                </div>
                <div class="flex flex-wrap items-baseline justify-between gap-x-space-md gap-y-1 py-space-md">
                    <dt class="text-body-md text-secondary">Te llamamos al</dt>
                    <dd class="font-mono text-label-lg">{{ $solicitud->telefono ?: '—' }}</dd>
                </div>
                <div class="flex flex-wrap items-baseline justify-between gap-x-space-md gap-y-1 py-space-md">
                    <dt class="text-body-md text-secondary">Horario preferido</dt>
                    <dd class="text-label-lg">{{ $solicitud->horario_preferido ?: '—' }}</dd>
                </div>
                <div class="flex flex-wrap items-baseline justify-between gap-x-space-md gap-y-1 py-space-md">
                    <dt class="text-body-md text-secondary">Contacto con el equipo</dt>
                    <dd class="flex-[1_1_280px] sm:text-right text-body-md">
                        @if ($correoEquipo)
                            <a href="mailto:{{ $correoEquipo }}" class="underline underline-offset-2 hover:text-primary">{{ $correoEquipo }}</a> ·
                        @endif
                        respondemos en menos de 24 horas.
                    </dd>
                </div>
            </dl>
        @else
            <section aria-label="Precio de la configuración asistida" class="pb-space-lg border-b-2 border-on-surface">
                <p class="text-label-lg text-secondary">Te lo dejamos listo</p>
                <p class="mt-2 font-mono text-headline-lg"><x-precio :centimos="$precioCentimos" /> <span class="font-sans text-body-lg text-secondary">pago único</span></p>
                <p class="mt-space-md text-body-lg text-on-surface-variant">Nuestro equipo prepara tu restaurante por ti. Va aparte de la suscripción mensual.</p>
            </section>

            <ul class="divide-y divide-outline-variant border-b border-outline-variant">
                @foreach ($incluye as $linea)
                    <li class="py-space-md text-body-md">{{ $linea }}</li>
                @endforeach
            </ul>

            <form method="POST" action="{{ route('admin.configuracion-asistida.contratar') }}" class="mt-space-lg space-y-space-md">
                @csrf
                <x-campo-texto nombre="telefono" tipo="tel" etiqueta="Teléfono de contacto"
                               :value="old('telefono')" autocomplete="tel" placeholder="600 000 000" required />
                <x-campo-texto nombre="horario_preferido" etiqueta="¿Cuándo te va bien la primera reunión?"
                               :value="old('horario_preferido')" placeholder="Por ejemplo: mañanas de 10 a 12" maxlength="100" required />
                <div class="pt-space-sm">
                    <x-boton-primario type="submit">Contratar por <x-precio :centimos="$precioCentimos" /></x-boton-primario>
                </div>
                <p class="text-body-md text-secondary">
                    El pago se hace en Stripe (modo de prueba: tarjeta <span class="font-mono">4242 4242 4242 4242</span>).
                    Usamos el teléfono y el horario solo para organizar las reuniones.
                </p>
            </form>
        @endif
    </div>
</x-layouts.admin>
