{{--
    Página de inicio pública de MesaYa (rama 16, rediseño en la rama 21).
    Variables: $urlCartaDemo  URL de la carta de la mesa 1 de "la-tasca", o null
                              si no existe (entonces no sale el botón).

    Solo cuenta lo que la aplicación hace de verdad (ver docs/registre-ia.md,
    entrada 30): nada de cifras ni funciones inventadas.

    Rediseño «Comanda impresa»:
    - Portada alineada a la izquierda con un título grande de tres frases y, al
      lado, una comanda impresa de ejemplo con la cuenta dividida entre 3
      (los platos y precios del ticket son de ejemplo, escritos aquí a mano).
    - «Cómo funciona» es una lista numerada con líneas, no tres tarjetas.
    - Los roles van en columnas con una raya gruesa encima, sin iconos.
    - El panel del restaurante va en una franja oscura.

    Rediseño v2 (pantalla «Público · Inicio» del lienzo):
    - Tamaños de Fibonacci: portada en Display (89), secciones en Título (55).
    - Franjas alternas papel / blanco separadas por filetes; cada sección
      lleva su título con la línea gruesa de tinta.
    - La comanda de ejemplo lleva la nota del cliente en naranja claro y el
      estado con punto + palabra, como en la pantalla de cocina.
    - «Cómo funciona» son pasos numerados unidos por una línea (ley de
      dirección común). Los roles van en columnas separadas por filetes.
    - Un solo botón naranja (el alta, en la portada). La llamada final va en
      una franja de tinta con un botón claro.

    Secciones (anclas del menú): #inicio, #como-funciona, #cocina-y-sala, #panel
    y #suscripcion (rama 25: precio, qué incluye, alta en 3 pasos y condiciones)
    y #configuracion-asistida (rama 29: pago único para que lo preparemos nosotros).
--}}
@php
    $usuario = Auth::user();

    // Líneas del ticket de ejemplo (precio de la línea en céntimos).
    $lineasTicket = [
        ['cantidad' => 2, 'plato' => 'Croquetas caseras', 'centimos' => 1700, 'nota' => null],
        ['cantidad' => 1, 'plato' => 'Patatas bravas', 'centimos' => 600, 'nota' => null],
        ['cantidad' => 1, 'plato' => 'Tortilla de patatas', 'centimos' => 750, 'nota' => 'sin cebolla'],
        ['cantidad' => 1, 'plato' => 'Pan', 'centimos' => 50, 'nota' => null],
    ];
    $totalTicket = array_sum(array_column($lineasTicket, 'centimos')); // 3100 = 31,00 €

    // Reparto entre 3 con la misma regla que la aplicación: el céntimo que
    // sobra va a la primera parte (31,00 € → 10,34 + 10,33 + 10,33).
    $base = intdiv($totalTicket, 3);
    $partesTicket = [$base + ($totalTicket - $base * 3), $base, $base];

    // Tres pasos de "Cómo funciona".
    $pasos = [
        [
            'titulo' => 'Carta por QR y autopedido',
            'texto' => 'Cada mesa tiene su QR. El cliente lo escanea con la cámara, ve la carta con fotos, precios y los alérgenos de cada plato, y envía su pedido a cocina sin instalar nada. Los platos agotados no aparecen y no se pueden pedir.',
        ],
        [
            'titulo' => 'Cocina y sala conectadas',
            'texto' => 'Los pedidos del QR y las comandas del camarero llegan a la pantalla de cocina al momento. Cocina los pasa de pendiente a preparando y a listo, y el camarero recibe el aviso. Las pantallas se actualizan solas cada pocos segundos.',
        ],
        [
            'titulo' => 'Cuenta dividida y pago',
            'texto' => 'La mesa divide la cuenta a partes iguales, por platos o con platos compartidos, y la suma de las partes es siempre el total exacto. Cada persona paga con tarjeta (Stripe) o en efectivo, y la mesa se libera cuando todo está cobrado.',
        ],
    ];

    // Una pantalla para cada rol (tabla de roles de CLAUDE.md).
    $roles = [
        ['rol' => 'Cliente', 'texto' => 'Sin cuenta ni contraseña: carta por QR, pedir, ver el estado, dividir la cuenta y pagar.'],
        ['rol' => 'Camarero', 'texto' => 'Mapa de mesas, comandas, avisos de plato listo, cobro en efectivo o con TPV y cierre de mesa.'],
        ['rol' => 'Cocina', 'texto' => 'Tablero con los pedidos por estado y las notas de cada plato. Un toque para avanzar.'],
        ['rol' => 'Administración', 'texto' => 'Carta, alérgenos, mesas y QR, personal, dispositivos, estadísticas de ventas y la suscripción.'],
    ];

    // Rama 25: sección «Suscripción». El precio sale de config, nunca escrito a mano.
    $precioSuscripcion = (int) config('services.stripe.suscripcion_precio_centimos');
    // Rama 27: días de prueba gratuita, también de config. Con 0 no hay prueba
    // y la portada vuelve a hablar solo de la suscripción.
    $diasPrueba = (int) config('services.stripe.suscripcion_dias_prueba');

    // Qué incluye: solo lo que ya cuenta esta página (y hace la aplicación).
    $incluye = [
        ['titulo' => 'Carta y QR', 'texto' => 'Carta con fotos, precios y alérgenos, platos agotados que no se pueden pedir y un QR por mesa listo para imprimir.'],
        ['titulo' => 'Cocina', 'texto' => 'Tablero con los pedidos por estado en las tablets de cocina, que se actualiza solo.'],
        ['titulo' => 'Camareros', 'texto' => 'Mapa de mesas, comandas, avisos de plato listo y cobro en la mesa, cada uno con su nombre y su PIN.'],
        ['titulo' => 'Cuenta y pagos', 'texto' => 'Cuenta dividida a partes iguales, por platos o con platos compartidos, y pago con tarjeta o en efectivo.'],
        ['titulo' => 'Estadísticas', 'texto' => 'Ventas por día, platos más pedidos y tarjeta frente a efectivo.'],
    ];

    // Condiciones: lo que hace la aplicación con la suscripción (rama 24).
    $condiciones = array_values(array_filter([
        $diasPrueba > 0
            ? "Los primeros {$diasPrueba} días son gratis. Al acabar, se cobra la primera cuota con la tarjeta que des al darte de alta, y después cada mes."
            : 'Se cobra cada mes, con la tarjeta que des al darte de alta.',
        $diasPrueba > 0
            ? "Si la cancelas desde el portal de Stripe antes de que acaben los {$diasPrueba} días, no se te cobra nada."
            : null,
        'La cancelas cuando quieras desde el portal de Stripe, en la pantalla «Suscripción» de tu panel.',
        'Si un cobro falla o la cancelas, tu restaurante deja de estar disponible para tu personal y tus clientes hasta que vuelvas a pagar. La carta, las mesas y las cuentas se conservan.',
    ]));

    // Rama 29: «Te lo dejamos listo». Precio de config; los textos son los
    // que confirmó el equipo (reuniones de 1 h por Google Meet, respuesta en
    // menos de 24 h y listo en 3 días). No añadir promesas sin preguntar.
    $precioConfiguracion = (int) config('services.configuracion_asistida.precio_centimos');
    $comparacion = [
        ['tarea' => 'Carta, fotos y alérgenos', 'tu' => 'Plato a plato, desde tu panel.', 'nosotros' => 'La subimos a partir de tu carta en papel o PDF.'],
        ['tarea' => 'Mesas y QR', 'tu' => 'Creas cada mesa e imprimes sus QR.', 'nosotros' => 'Te dejamos los QR listos para imprimir.'],
        ['tarea' => 'Equipo y dispositivos', 'tu' => 'Das de alta a cada persona y emparejas cada dispositivo.', 'nosotros' => 'Damos de alta a tu equipo y emparejamos la tablet de cocina y los móviles.'],
        ['tarea' => 'Stripe', 'tu' => 'Lo conectas desde «Integraciones».', 'nosotros' => 'Te ayudamos a conectar tu cuenta.'],
        ['tarea' => 'Reuniones', 'tu' => 'Por tu cuenta, con la guía de primeros pasos.', 'nosotros' => 'Las que necesites, de 1 hora, por Google Meet. También para formar a tu equipo.'],
        ['tarea' => 'Atención', 'tu' => 'Por tu cuenta.', 'nosotros' => 'Preferente: respondemos en menos de 24 horas.'],
        ['tarea' => 'Listo para abrir', 'tu' => 'Cuando termines.', 'nosotros' => 'En 3 días.'],
    ];
    $pasosConfiguracion = [
        ['titulo' => 'Lo contratas', 'texto' => 'Al darte de alta, o después desde la pantalla «Suscripción» de tu panel. Nos dejas un teléfono y cuándo te va bien hablar.'],
        ['titulo' => 'Nos reunimos y nos mandas tu carta', 'texto' => 'En una reunión por Google Meet conocemos tu local. Nos pasas tu carta en papel o PDF y la lista de tu equipo.'],
        ['titulo' => 'Te lo entregamos listo', 'texto' => 'Carta, mesas y QR, equipo, dispositivos y Stripe preparados. Y formamos a tu equipo para que abra con MesaYa.'],
    ];
    // Ilustración «parte de trabajo»: tareas de ejemplo, escritas a mano.
    $parteTrabajo = ['Carta y alérgenos', 'Mesas y QR', 'Equipo', 'Tablet de cocina', 'Stripe', 'Formación'];
    // Enlace para contratar: al registro (y de ahí a contratarla) o, si ya es
    // admin, directo a su página. Al resto de usuarios no se le enseña.
    $urlConfiguracion = match (true) {
        $usuario === null => route('registro', ['configuracion_asistida' => 1]),
        $usuario->rol === 'admin' => route('admin.configuracion-asistida'),
        default => null,
    };

    // Lo que tiene el panel del restaurante.
    $panel = [
        ['titulo' => 'Carta con fotos', 'texto' => 'Platos por categorías, con foto, precio, alérgenos y un interruptor de «agotado».'],
        ['titulo' => 'Mesas y QR', 'texto' => 'Cada mesa con su código QR, listo para imprimir o guardar en PDF desde el navegador.'],
        ['titulo' => 'Estadísticas', 'texto' => 'Ventas por día, platos más pedidos y tarjeta frente a efectivo.'],
        ['titulo' => 'Varios restaurantes', 'texto' => 'Cada restaurante tiene sus datos separados: nunca ve los de otro.'],
    ];
@endphp

<x-layouts.publico titulo="Comandas y cartas QR para bares y restaurantes">

    {{-- ===================== Portada ===================== --}}
    {{-- El título (Display, 89 px) ocupa todo el ancho; debajo, el texto y
         los botones a la izquierda y la comanda de ejemplo a la derecha. --}}
    <section id="inicio" class="max-w-[1240px] mx-auto px-6 py-16 md:py-[89px] flex flex-col gap-10">
        <p class="-mb-5 font-semibold text-secondary">Pide desde tu mesa, sin esperas.</p>
        <h1 class="text-display !leading-[0.98]">
            La mesa pide.<br>La cocina se entera.<br><span class="text-primary-container">La cuenta cuadra.</span>
        </h1>

        <div class="flex flex-wrap items-start gap-x-[89px] gap-y-14">
        <div class="flex-[3_1_480px] min-w-0 flex flex-col gap-8">
            <p class="max-w-[40ch] text-secondary">
                El cliente escanea el QR de su mesa, ve la carta con los alérgenos y pide. La cocina recibe el pedido al
                momento y, al acabar, la cuenta se divide por persona y se paga con tarjeta o en efectivo.
            </p>

            {{-- Rama 25: el único botón naranja de la página es el alta, porque
                 sale siempre (la carta de ejemplo depende de los datos de prueba).
                 Con sesión no sale: /registro es solo para quien no ha entrado. --}}
            {{-- Arriba el botón principal y, debajo, los dos enlaces juntos en una fila --}}
            <div class="flex flex-col items-start gap-3">
                @guest
                    <a href="{{ route('registro') }}"
                       class="pulsable inline-flex items-center justify-center min-h-[55px] px-8 rounded bg-primary-container text-on-primary shadow-boton font-bold hover:bg-primary">
                        Da de alta tu restaurante
                    </a>
                @endguest
                <div class="flex flex-wrap items-center gap-x-8 gap-y-1">
                    @if ($urlCartaDemo)
                        <a href="{{ $urlCartaDemo }}" class="inline-flex items-center min-h-[44px] font-semibold underline underline-offset-[5px] hover:text-primary">Ver una carta de ejemplo</a>
                    @endif
                    <a href="#como-funciona" class="inline-flex items-center min-h-[44px] font-semibold underline underline-offset-[5px] hover:text-primary">Cómo funciona</a>
                </div>
            </div>
            <p class="pt-5 border-t border-outline-variant text-leyenda text-secondary">
                @if ($diasPrueba > 0)
                    <span class="font-mono text-on-surface">{{ $diasPrueba }}</span> días gratis y después <x-precio :centimos="$precioSuscripcion" class="font-mono text-on-surface" /> al mes ·
                @else
                    Suscripción mensual de <x-precio :centimos="$precioSuscripcion" class="font-mono text-on-surface" /> ·
                @endif
                sin instalar nada · <a href="#suscripcion" class="text-on-surface underline underline-offset-2 hover:text-primary">mira qué incluye</a>
            </p>
        </div>

        {{-- Ilustración: una comanda impresa. aria-hidden porque es decorativa
             (los datos son de ejemplo, no de la base de datos). --}}
        <figure class="flex-[2_1_320px] flex justify-center" aria-hidden="true">
            <div class="w-full max-w-[380px] flex flex-col gap-3 p-8 bg-surface-container-lowest border border-outline-variant shadow-ticket -rotate-[1.5deg] font-mono text-leyenda font-normal">
                <div class="flex justify-between text-secondary"><span>LA TASCA · COMANDA</span><span>21:14</span></div>
                <p class="text-[55px] leading-none font-semibold tracking-[-0.03em]">MESA 04</p>
                <div class="border-t-[1.5px] border-dashed border-secondary-fixed-dim"></div>
                @foreach ($lineasTicket as $linea)
                    <div class="flex justify-between gap-3 text-[16px]">
                        <span>{{ $linea['cantidad'] }}× {{ $linea['plato'] }}</span>
                        <span>{{ number_format($linea['centimos'] / 100, 2, ',', '.') }}</span>
                    </div>
                    @if ($linea['nota'])
                        <div class="px-3 py-2 bg-primary-fixed text-on-primary-fixed">NOTA: {{ $linea['nota'] }}</div>
                    @endif
                @endforeach
                <div class="border-t-[1.5px] border-dashed border-secondary-fixed-dim"></div>
                <div class="flex justify-between items-baseline">
                    <span class="text-secondary">TOTAL</span>
                    <x-precio :centimos="$totalTicket" class="text-[34px] font-semibold" />
                </div>
                <div class="flex justify-between text-secondary">
                    <span>ENTRE 3</span>
                    <span class="text-on-surface">{{ collect($partesTicket)->map(fn ($c) => number_format($c / 100, 2, ',', '.'))->implode(' + ') }}</span>
                </div>
                <x-chip-estado estado="pendiente" class="font-sans text-[16px]" />
            </div>
        </figure>
        </div>
    </section>

    {{-- ===================== Cómo funciona ===================== --}}
    <section id="como-funciona" class="scroll-mt-20 bg-surface-container-lowest border-y border-outline-variant">
        <div class="max-w-[1240px] mx-auto px-6 py-16 md:py-[89px] flex flex-col gap-14">
            <div class="flex flex-wrap justify-between items-end gap-x-14 gap-y-5 pb-5 border-b-2 border-on-surface">
                <h2 class="max-w-[16ch] text-titulo">De la mesa a la cocina, y de vuelta a la cuenta.</h2>
                <p class="max-w-[40ch] text-secondary">Tres pasos, y cada persona del local ve solo lo que necesita.</p>
            </div>

            {{-- Pasos numerados unidos por una línea (el último sin flecha) --}}
            <ol class="grid gap-8 md:grid-cols-3">
                @foreach ($pasos as $indice => $paso)
                    <li class="flex flex-col gap-3">
                        <span class="flex items-center gap-3" aria-hidden="true">
                            <span @class(['font-mono text-[55px] leading-none font-semibold', 'text-primary-container' => $loop->first])>{{ $indice + 1 }}</span>
                            <span @class(['flex-1 h-0.5', 'bg-on-surface' => ! $loop->last, 'bg-outline-variant' => $loop->last])></span>
                            @unless ($loop->last)
                                <span>→</span>
                            @endunless
                        </span>
                        <h3 class="font-bold">{{ $paso['titulo'] }}</h3>
                        <p class="text-secondary">{{ $paso['texto'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ===================== Cocina y sala (roles) ===================== --}}
    <section id="cocina-y-sala" class="scroll-mt-20">
        <div class="max-w-[1240px] mx-auto px-6 py-16 md:py-[89px] flex flex-col gap-14">
            <div class="flex flex-wrap justify-between items-end gap-x-14 gap-y-5 pb-5 border-b-2 border-on-surface">
                <h2 class="max-w-[18ch] text-titulo">Cada persona del equipo entra directa a lo suyo.</h2>
                <p class="max-w-[40ch] text-secondary">El cliente no necesita cuenta: le basta con el QR de la mesa.</p>
            </div>

            {{-- Columnas separadas por filetes; en el móvil, filas --}}
            <div class="grid sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($roles as $indice => $rol)
                    <article @class([
                        'flex flex-col gap-3 py-6 lg:py-0',
                        'lg:pr-8' => $loop->first,
                        'border-t border-outline-variant sm:border-t-0 lg:border-l lg:px-8' => ! $loop->first,
                        'lg:pr-0' => $loop->last,
                    ])>
                        <span @class(['font-mono text-leyenda', 'text-primary-container' => $loop->first, 'text-secondary' => ! $loop->first])>{{ sprintf('%02d', $indice + 1) }} · {{ mb_strtoupper($rol['rol']) }}</span>
                        <h3 class="text-subtitulo">{{ $rol['rol'] }}</h3>
                        <p class="text-secondary">{{ $rol['texto'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== Panel del restaurante ===================== --}}
    <section id="panel" class="scroll-mt-20 bg-surface-container-lowest border-y border-outline-variant">
        <div class="max-w-[1240px] mx-auto px-6 py-16 md:py-[89px] flex flex-col gap-14">
            <div class="flex flex-wrap justify-between items-end gap-x-14 gap-y-5 pb-5 border-b-2 border-on-surface">
                <div class="flex flex-col gap-3">
                    <span class="font-mono text-leyenda text-primary-container">PARA TI</span>
                    <h2 class="max-w-[18ch] text-titulo">Todo el restaurante, desde un panel.</h2>
                </div>
                <p class="max-w-[40ch] text-secondary">El administrador prepara la carta y las mesas, y ve cómo van las ventas.</p>
            </div>
            <dl class="grid md:grid-cols-2 gap-x-[89px]">
                @foreach ($panel as $elemento)
                    <div class="flex flex-col gap-2 py-5 border-b border-outline-variant">
                        <dt class="font-bold">{{ $elemento['titulo'] }}</dt>
                        <dd class="text-secondary">{{ $elemento['texto'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    {{-- ===================== Suscripción (rama 25) =====================
         El dato principal es el precio, que sale de config
         (STRIPE_SUSCRIPCION_PRECIO_CENTIMOS): nunca a mano. Hay un solo plan,
         así que va en una sola hoja con borde de tinta (como en el lienzo). --}}
    <section id="suscripcion" class="scroll-mt-20">
        <div class="max-w-[1240px] mx-auto px-6 py-16 md:py-[89px] flex flex-col gap-16">
            <div class="flex flex-wrap items-start gap-x-[89px] gap-y-12">
                <div class="flex-[1_1_420px] flex flex-col gap-5">
                    <h2 class="text-titulo">Una suscripción al mes. Todo incluido.</h2>
                    <p class="max-w-[40ch] text-secondary">Sin límite de mesas, platos, personal ni dispositivos.</p>
                    {{-- Condiciones: solo lo que hace la aplicación de verdad --}}
                    <ul class="border-t-2 border-on-surface">
                        @foreach ($condiciones as $condicion)
                            <li class="py-3 border-b border-outline-variant text-on-surface-variant">{{ $condicion }}</li>
                        @endforeach
                    </ul>
                </div>

                <div class="flex-[1_1_420px] flex flex-col bg-surface-container-lowest border-2 border-on-surface rounded">
                    <div class="flex flex-col gap-2 p-6 md:p-8">
                        <span class="text-leyenda text-secondary">Suscripción mensual</span>
                        <span class="flex flex-wrap items-baseline gap-3">
                            <x-precio :centimos="$precioSuscripcion" class="font-mono text-display font-semibold !tracking-[-0.04em]" />
                            <span class="text-secondary">al mes</span>
                        </span>
                        {{-- Rama 27: la prueba va debajo del precio, que sigue siendo el dato principal --}}
                        @if ($diasPrueba > 0)
                            <span><span class="font-mono">{{ $diasPrueba }}</span> días gratis al darte de alta.</span>
                        @endif
                    </div>
                    <h3 class="px-6 md:px-8 pb-2 font-bold">Qué incluye</h3>
                    <dl class="px-6 md:px-8">
                        @foreach ($incluye as $elemento)
                            <div class="py-3 border-t border-outline-variant">
                                <dt class="font-bold">{{ $elemento['titulo'] }}</dt>
                                <dd class="text-leyenda font-normal text-secondary">{{ $elemento['texto'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    <div class="px-6 md:px-8 pt-5 pb-6 md:pb-8">
                        <a href="{{ route('registro') }}" class="pulsable flex items-center justify-center min-h-[55px] rounded bg-on-surface text-surface font-bold hover:bg-on-surface-variant">Crear la cuenta del restaurante</a>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-5">
                <h3 class="pb-3 border-b-2 border-on-surface text-subtitulo">Cómo darte de alta</h3>
                <x-pasos-alta />
            </div>
        </div>
    </section>

    {{-- ===================== Te lo dejamos listo (rama 29) =====================
         Franja blanca: título y precio (dato principal, de config) a la
         izquierda y la comparación en filas a la derecha. Debajo, en papel, los
         3 pasos y un «parte de trabajo» decorativo (como la comanda de la portada).
         Sin botón naranja: el único de la página es el de la portada. --}}
    <section id="configuracion-asistida" class="scroll-mt-20 bg-surface-container-lowest border-y border-outline-variant">
        <div class="max-w-[1240px] mx-auto px-6 py-16 md:py-[89px] flex flex-wrap items-start gap-x-16 gap-y-12">
            <div class="flex-[1_1_300px] flex flex-col gap-3">
                <span class="font-mono text-leyenda text-primary-container">CONFIGURACIÓN ASISTIDA</span>
                <h2 class="text-titulo">¿Sin tiempo? Te lo dejamos listo.</h2>
                <p class="text-secondary">Nuestro equipo prepara tu restaurante por ti, de la carta a la tablet de cocina.</p>
                <p class="mt-5 font-mono text-display font-semibold !tracking-[-0.04em]">
                    <x-precio :centimos="$precioConfiguracion" />
                </p>
                <p class="font-bold">pago único</p>
                <p class="text-leyenda font-normal text-secondary">
                    Aparte de la suscripción de <x-precio :centimos="$precioSuscripcion" class="font-mono" /> al mes.
                </p>
                @if ($urlConfiguracion)
                    <a href="{{ $urlConfiguracion }}" class="mt-3 inline-flex items-center min-h-[44px] font-semibold underline underline-offset-[5px] hover:text-primary">
                        {{ $usuario ? 'Contrata la configuración asistida' : 'Date de alta y te lo dejamos listo' }}
                    </a>
                @endif
            </div>

            {{-- Comparación: en el móvil cada fila pasa a una columna y cada
                 dato lleva su etiqueta («Lo preparas tú» / «Lo preparamos nosotros»).
                 En pantallas anchas, la etiqueta solo la oyen los lectores de pantalla. --}}
            <div class="flex-[999_1_600px] min-w-0">
                <div class="hidden sm:grid grid-cols-[minmax(0,0.8fr)_minmax(0,1fr)_minmax(0,1fr)] gap-x-6 pb-3 text-leyenda text-secondary" aria-hidden="true">
                    <span></span><span>Lo preparas tú</span><span class="text-on-surface">Lo preparamos nosotros</span>
                </div>
                <dl class="border-t-2 border-on-surface">
                    @foreach ($comparacion as $fila)
                        <div class="grid sm:grid-cols-[minmax(0,0.8fr)_minmax(0,1fr)_minmax(0,1fr)] gap-x-6 gap-y-1.5 py-4 border-b border-outline-variant">
                            <dt class="font-bold">{{ $fila['tarea'] }}</dt>
                            <dd class="text-secondary"><span class="sm:sr-only text-leyenda">Lo preparas tú: </span>{{ $fila['tu'] }}</dd>
                            <dd class="font-semibold"><span class="sm:sr-only text-leyenda text-secondary">Lo preparamos nosotros: </span>{{ $fila['nosotros'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </section>

    {{-- Segunda parte de la configuración asistida: los pasos numerados y el
         parte de trabajo de ejemplo. --}}
    <section aria-labelledby="titulo-pasos-configuracion">
        <div class="max-w-[1240px] mx-auto px-6 py-16 md:py-[89px] flex flex-wrap-reverse items-center gap-x-[89px] gap-y-14">
            {{-- Ilustración: un parte de trabajo con las tareas tachadas.
                 aria-hidden porque es decorativa (datos de ejemplo). --}}
            <figure class="flex-[1_1_320px] flex justify-center" aria-hidden="true">
                <div class="w-full max-w-[360px] flex flex-col gap-3 p-8 bg-surface-container-lowest border border-outline-variant shadow-ticket font-mono text-leyenda font-normal">
                    <div class="flex justify-between text-secondary"><span>PARTE DE TRABAJO</span><span>MESAYA</span></div>
                    <p class="text-[34px] leading-none font-semibold tracking-[-0.03em]">Tu restaurante</p>
                    <div class="border-t-[1.5px] border-dashed border-secondary-fixed-dim"></div>
                    <ul class="space-y-2 text-[16px]">
                        @foreach ($parteTrabajo as $tarea)
                            <li class="flex justify-between gap-3"><span class="line-through decoration-primary-container decoration-2">{{ $tarea }}</span><span class="text-exito">hecho</span></li>
                        @endforeach
                    </ul>
                    <div class="border-t-[1.5px] border-dashed border-secondary-fixed-dim"></div>
                    <div class="flex justify-between items-baseline">
                        <span class="text-secondary">TOTAL · PAGO ÚNICO</span>
                        <x-precio :centimos="$precioConfiguracion" class="text-[21px] font-semibold" />
                    </div>
                </div>
            </figure>

            <div class="flex-[1_1_440px] flex flex-col gap-5">
                <h2 id="titulo-pasos-configuracion" class="text-titulo">En tres días, tu restaurante listo.</h2>
                <p class="text-secondary">Así funciona la configuración asistida.</p>
                <ol class="border-t border-outline-variant">
                    @foreach ($pasosConfiguracion as $indice => $paso)
                        <li class="flex gap-5 py-5 border-b border-outline-variant">
                            {{-- Número del paso en letra de ticket: 01, 02, 03 --}}
                            <span @class(['w-10 shrink-0 font-mono font-semibold', 'text-primary-container' => $loop->first])>{{ sprintf('%02d', $indice + 1) }}</span>
                            <div>
                                <h3 class="font-bold">{{ $paso['titulo'] }}</h3>
                                <p class="mt-1.5 text-secondary">{{ $paso['texto'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- ===================== Llamada final =====================
         Rama 25: habla al dueño (precio y alta). El personal ya no tiene
         cuenta propia (los camareros entran con PIN y la cocina con su tablet):
         por eso «Acceso del personal» solo lo usa el administrador.
         Rediseño v2: franja de tinta; el botón es claro para no repetir el naranja. --}}
    <section class="bg-inverse-surface text-inverse-on-surface">
        <div class="max-w-[1240px] mx-auto px-6 py-16 md:py-[89px] flex flex-wrap items-center justify-between gap-x-14 gap-y-8">
            <div class="flex-[1_1_500px] flex flex-col gap-3">
                <h2 class="max-w-[18ch] text-titulo">¿Quieres MesaYa en tu restaurante?</h2>
                <p class="text-neutro-300">
                    ¿Tu restaurante ya lo usa? El administrador entra con su correo; los camareros y la cocina, desde los dispositivos del bar.
                </p>
            </div>
            <div class="flex flex-col items-start gap-3">
                @guest
                    <a href="{{ route('registro') }}" class="pulsable inline-flex items-center min-h-[55px] px-8 rounded bg-surface text-on-surface font-bold hover:bg-surface-container">Da de alta tu restaurante</a>
                    <a href="{{ route('login') }}" class="inline-flex items-center min-h-[44px] font-semibold underline underline-offset-[5px] hover:text-primary-fixed">Acceso del personal</a>
                @else
                    <a href="{{ route($usuario->rutaDeInicio()) }}" class="pulsable inline-flex items-center min-h-[55px] px-8 rounded bg-surface text-on-surface font-bold hover:bg-surface-container">Ir a mi pantalla</a>
                @endguest
                <span class="text-leyenda text-neutro-400">Sin permanencia · la cancelas cuando quieras</span>
            </div>
        </div>
    </section>
</x-layouts.publico>
