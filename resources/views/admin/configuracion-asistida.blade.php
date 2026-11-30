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
                {{-- Teléfono: país (con su prefijo) + número solo con cifras.
                     Alpine guarda el país elegido para:
                      - no dejar escribir nada que no sea una cifra (x-on:input
                        borra el resto, también si se pega «611 22 33 33») y
                        después cortar a las cifras del país. No se usa
                        maxlength: cortaría lo pegado ANTES de quitar los
                        espacios y se perderían cifras;
                      - poner un ejemplo con esa longitud (placeholder).
                     La comprobación de verdad la hace el servidor (controlador). --}}
                @php
                    $erroresTelefono = array_merge($errors->get('pais'), $errors->get('telefono'));
                @endphp
                <div x-data="{ pais: @js(old('pais', 'ES')), paises: @js($paises) }">
                    <label for="telefono" class="block mb-1.5 text-label-md text-on-surface">Teléfono de contacto</label>
                    <div class="flex gap-2">
                        {{-- Cerrado, el país se ve corto («ES +34»); abierto, la lista
                             trae el nombre de cada país. El <select> de verdad está
                             encima, transparente (opacity-0): se toca, se enfoca y se
                             envía como uno normal. El recuadro de debajo solo pinta
                             el país elegido (x-text) y el borde naranja al enfocar
                             (focus-within). --}}
                        <div @class([
                                'relative shrink-0 w-[7.5rem] min-h-[48px] flex items-center justify-between pl-3.5 pr-2.5 rounded border-[1.5px] bg-surface-container-lowest text-on-surface focus-within:border-primary-container focus-within:ring-1 focus-within:ring-primary-container',
                                'border-error' => $erroresTelefono,
                                'border-secondary-fixed-dim' => ! $erroresTelefono,
                            ])>
                            <span class="font-mono text-body-lg" aria-hidden="true" x-text="pais + ' ' + paises[pais].prefijo">ES +34</span>
                            <x-icono nombre="expand_more" class="text-xl text-secondary" />
                            <label for="pais" class="sr-only">País del teléfono</label>
                            <select id="pais" name="pais" x-model="pais" autocomplete="tel-country-code"
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                @foreach ($paises as $codigo => $datosPais)
                                    <option value="{{ $codigo }}" @selected(old('pais', 'ES') === $codigo)>{{ $datosPais['nombre'] }} ({{ $datosPais['prefijo'] }})</option>
                                @endforeach
                            </select>
                        </div>
                        <input id="telefono" name="telefono" type="tel" inputmode="numeric" autocomplete="tel-national" required
                               value="{{ old('telefono') }}"
                               x-on:input="$el.value = $el.value.replace(/\D/g, '').slice(0, paises[pais].max)"
                               x-bind:placeholder="'612345678901'.slice(0, paises[pais].min)"
                               @class([
                                   'block w-full min-w-0 min-h-[48px] py-3 px-4 rounded border-[1.5px] bg-surface-container-lowest text-on-surface font-mono text-body-lg placeholder:text-secondary/70 focus:border-primary-container focus:ring-1 focus:ring-primary-container',
                                   'border-error' => $erroresTelefono,
                                   'border-secondary-fixed-dim' => ! $erroresTelefono,
                               ]) />
                    </div>
                    <p class="mt-1.5 text-body-md text-secondary">
                        Solo cifras, sin el prefijo: <span class="font-mono" x-text="paises[pais].prefijo + ' · ' + (paises[pais].min === paises[pais].max ? paises[pais].min : paises[pais].min + ' a ' + paises[pais].max) + ' cifras'">+34 · 9 cifras</span>
                    </p>
                    @if ($erroresTelefono)
                        <ul class="mt-1.5 space-y-1 text-body-md text-error">
                            @foreach ($erroresTelefono as $mensaje)
                                <li>{{ $mensaje }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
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
