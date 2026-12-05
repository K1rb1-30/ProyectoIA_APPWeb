{{--
    Tablero de cocina (rama 6). Referencia: docs/design/DesignFrontend/cocina/pedidos.
    De la maqueta no están (no existen en la BD): pestañas por estación,
    comensales, marcar platos uno a uno, alerta sonora y prioridad urgente.

    Cómo funciona:
    - Las columnas se escriben aquí en Blade, pero las TARJETAS las pinta Alpine
      con <template x-for>. Así el HTML de una tarjeta está escrito una sola
      vez y sirve tanto para la primera carga como para cada refresco.
    - Polling: cada 5 s el navegador pide /cocina/pedidos/datos (JSON) y
      Alpine vuelve a pintar las tarjetas sin recargar la página.
    - Los botones envían un PATCH con fetch y refrescan el tablero al momento.

    Rediseño v2 (pantalla «Cocina · Pedidos» del lienzo): columnas separadas
    por aire, título a 34 px con su punto de color y el número de pedidos en
    letra de ticket; cada ticket con el número de mesa a 55 px, los platos a
    21 px y la nota en naranja claro. Arriba, la hora y cada cuánto se actualiza.
--}}
@php
    // Una entrada por columna. Las clases van escritas enteras (no montadas
    // con variables) porque Tailwind solo genera las que encuentra tal cual.
    // Rediseño «Comanda impresa»: el color del estado solo va en la raya gruesa
    // bajo el título de la columna; los tickets son todos blancos.
    $columnas = [
        [
            'estado' => 'pendiente', 'titulo' => 'Pendientes',
            'borde' => 'border-b-estado-pendiente', 'punto' => 'bg-estado-pendiente',
            // Empezar: botón de tinta, la acción más frecuente.
            'boton' => 'bg-on-surface text-surface-container-lowest hover:bg-on-surface-variant',
            'textoBoton' => 'Empezar a preparar',
        ],
        [
            'estado' => 'preparando', 'titulo' => 'Preparando',
            'borde' => 'border-b-estado-preparando', 'punto' => 'bg-estado-preparando',
            'boton' => 'bg-tertiary-container text-on-tertiary hover:bg-tertiary',
            'textoBoton' => 'Marcar como listo',
        ],
        [
            'estado' => 'listo', 'titulo' => 'Listos',
            'borde' => 'border-b-estado-listo', 'punto' => 'bg-estado-listo',
            // Servido: con borde, porque el pedido ya casi no necesita atención.
            'boton' => 'border-[1.5px] border-on-surface text-on-surface hover:bg-surface-container-low',
            'textoBoton' => 'Servido',
        ],
    ];
@endphp

<x-layouts.cocina titulo="Cocina">
    {{-- En la barra de tinta: cada cuánto se actualiza y la hora (la pone
         Alpine y la cambia cada 30 s, sin pedir nada al servidor). --}}
    <x-slot name="acciones">
        <span class="hidden sm:inline-flex items-center gap-2 text-leyenda text-neutro-300">
            <span class="w-2 h-2 rounded-full bg-tertiary-fixed-dim" aria-hidden="true"></span>
            Se actualiza cada 5 s
        </span>
        <span class="font-mono text-[21px] font-semibold"
              x-data="{ hora: '', poner() { this.hora = new Date().toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' }) } }"
              x-init="poner(); setInterval(() => poner(), 30000)" x-text="hora"></span>
    </x-slot>
    <script>
        /*
         * Componente de Alpine del tablero. Se define aquí, antes de que
         * arranque Alpine (app.js se carga después, como módulo).
         *
         *   pedidosIniciales: los pedidos que ya trae la página desde PHP.
         *   urlDatos:         endpoint JSON que se consulta cada 5 s.
         *   urlEstado:        URL para cambiar el estado, con "__ID__" en el
         *                     sitio del id del pedido.
         */
        function tableroCocina(pedidosIniciales, urlDatos, urlEstado) {
            return {
                pedidos: pedidosIniciales,
                cargando: false,      // hay una petición del polling en marcha
                sinConexion: false,   // la última petición ha fallado
                enviandoId: null,     // pedido cuyo botón se acaba de pulsar
                error: '',            // mensaje cuando el servidor rechaza un cambio

                // Alpine llama a init() solo al arrancar el componente.
                init() {
                    // Cada 5000 ms (5 s) pedimos los datos otra vez.
                    setInterval(() => this.cargar(), 5000);
                },

                // Pedidos de una columna.
                deEstado(estado) {
                    return this.pedidos.filter((pedido) => pedido.estado === estado);
                },

                // Pide el JSON y sustituye los pedidos. Alpine repinta solo.
                async cargar() {
                    // Si la anterior aún no ha vuelto (red lenta), no lanzamos
                    // otra: así no se acumulan peticiones.
                    if (this.cargando) return;
                    this.cargando = true;

                    try {
                        const respuesta = await fetch(urlDatos, {
                            headers: { 'Accept': 'application/json' },
                        });

                        // 401/419: la sesión ha caducado. Recargando, Laravel
                        // manda al login.
                        // 403 (rama 24): el restaurante ya no tiene la suscripción
                        // activa; al recargar sale «Restaurante no disponible».
                        if (respuesta.status === 401 || respuesta.status === 403 || respuesta.status === 419) {
                            window.location.reload();
                            return;
                        }
                        if (! respuesta.ok) throw new Error('Respuesta ' + respuesta.status);

                        const datos = await respuesta.json();
                        this.pedidos = datos.pedidos;
                        this.sinConexion = false;
                    } catch (e) {
                        // Sin red o servidor caído: dejamos los últimos datos
                        // en pantalla y avisamos. El siguiente intento es en 5 s.
                        this.sinConexion = true;
                    } finally {
                        this.cargando = false;
                    }
                },

                // Botón de la tarjeta: pasa el pedido a su siguiente estado.
                async avanzar(pedido) {
                    this.enviandoId = pedido.id;
                    this.error = '';

                    try {
                        const respuesta = await fetch(urlEstado.replace('__ID__', pedido.id), {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                // Laravel pide este token en todo lo que no
                                // sea GET. Está en una <meta> del layout base.
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: JSON.stringify({ estado: pedido.siguiente_estado }),
                        });

                        // 422: el servidor no deja el cambio (por ejemplo, otro
                        // cocinero ya había movido ese pedido).
                        if (respuesta.status === 422) {
                            this.error = (await respuesta.json()).mensaje;
                        } else if (! respuesta.ok) {
                            this.error = 'No se ha podido cambiar el pedido. Inténtalo otra vez.';
                        }
                    } catch (e) {
                        this.error = 'Sin conexión con el servidor. Inténtalo otra vez.';
                    }

                    this.enviandoId = null;
                    // Refrescamos ya, sin esperar al siguiente ciclo de 5 s.
                    // Si el polling estaba a medias, esperamos a que acabe.
                    while (this.cargando) await new Promise((listo) => setTimeout(listo, 100));
                    await this.cargar();
                },

                // "ahora" o "hace 3 min".
                tiempo(minutos) {
                    return minutos < 1 ? 'ahora' : 'hace ' + minutos + ' min';
                },
            };
        }
    </script>

    {{-- @js pasa los datos de PHP a JavaScript de forma segura --}}
    <div x-data="tableroCocina(@js($pedidos), @js(route('cocina.pedidos.datos')), @js(route('cocina.pedidos.estado', '__ID__')))">
        {{-- Avisos: sin conexión (polling) y cambio rechazado --}}
        <div x-cloak x-show="sinConexion" role="status"
             class="flex items-center gap-3 mx-8 mt-6 px-4 py-3 rounded bg-aviso-fondo text-on-surface-variant">
            <span class="w-2.5 h-2.5 shrink-0 rounded-full bg-aviso" aria-hidden="true"></span>
            Sin conexión con el servidor. Reintentando cada 5 segundos…
        </div>
        <div x-cloak x-show="error" role="alert"
             class="flex items-center justify-between gap-3 mx-8 mt-6 px-4 py-3 rounded bg-error-container text-on-surface-variant">
            <span class="flex items-center gap-3"><span class="w-2.5 h-2.5 shrink-0 rounded-full bg-error" aria-hidden="true"></span> <span x-text="error"></span></span>
            <button type="button" x-on:click="error = ''" aria-label="Cerrar aviso" class="w-11 h-11 inline-flex items-center justify-center text-[21px]">×</button>
        </div>

        {{-- Tres columnas separadas por aire; en pantallas estrechas se apilan --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 px-5 md:px-8 py-6 items-start">
            @foreach ($columnas as $columna)
                <section class="flex flex-col" aria-labelledby="columna-{{ $columna['estado'] }}">
                    {{-- Cabecera: título y número de pedidos en grande, raya gruesa del color del estado --}}
                    <header class="flex items-baseline justify-between gap-2 pb-2.5 border-b-4 {{ $columna['borde'] }}">
                        <h2 id="columna-{{ $columna['estado'] }}" class="flex items-center gap-2.5 text-subtitulo">
                            <span class="w-3 h-3 rounded-full {{ $columna['punto'] }}" aria-hidden="true"></span>
                            {{ $columna['titulo'] }}
                        </h2>
                        <span class="font-mono text-subtitulo !font-semibold tabular-nums" x-text="deEstado('{{ $columna['estado'] }}').length">0</span>
                    </header>

                    <div class="flex flex-col gap-3 pt-3 min-h-[160px]">
                        {{-- Una tarjeta-ticket por pedido. :key ayuda a Alpine a saber qué tarjeta es cuál al repintar --}}
                        <template x-for="pedido in deEstado('{{ $columna['estado'] }}')" :key="pedido.id">
                            <article class="flex flex-col gap-3 px-[18px] pt-4 pb-[18px] bg-surface-container-lowest border border-outline-variant rounded">
                                <div class="flex items-baseline justify-between gap-3 pb-2.5 border-b-[1.5px] border-dashed border-secondary-fixed-dim">
                                    <h3 class="flex items-baseline gap-2">
                                        <span class="text-leyenda text-secondary">Mesa</span>
                                        <span class="font-mono text-[55px] leading-none font-semibold" x-text="pedido.mesa"></span>
                                    </h3>
                                    {{-- El tiempo sale en rojo cuando el pedido lleva 10 minutos o más esperando --}}
                                    <p class="text-right font-mono tabular-nums shrink-0"
                                       :class="pedido.minutos >= 10 ? 'text-error' : 'text-secondary'">
                                        <span class="block text-[21px]" x-text="tiempo(pedido.minutos)"></span>
                                        <span class="block text-leyenda font-normal text-secondary">#<span x-text="pedido.id"></span> · <span x-text="pedido.hora"></span></span>
                                    </p>
                                </div>

                                {{-- Platos (cantidad en letra de ticket); la nota, resaltada en naranja claro --}}
                                <ul class="flex flex-col gap-1.5">
                                    <template x-for="(linea, indice) in pedido.lineas" :key="indice">
                                        <li class="text-[21px] leading-snug">
                                            <span class="inline-block min-w-[30px] font-mono font-semibold" x-text="linea.cantidad + '×'"></span>
                                            <span class="font-semibold" x-text="linea.plato"></span>
                                            <p x-show="linea.notas"
                                               class="mt-1.5 px-3 py-2.5 rounded-sm bg-primary-fixed text-on-primary-fixed">
                                                <strong class="font-bold">Nota:</strong> <span x-text="linea.notas"></span>
                                            </p>
                                        </li>
                                    </template>
                                </ul>

                                <button type="button" x-on:click="avanzar(pedido)" :disabled="enviandoId === pedido.id"
                                        class="pulsable w-full inline-flex items-center justify-center min-h-[52px] px-4 rounded text-[21px] font-bold transition-colors disabled:opacity-50 {{ $columna['boton'] }}">
                                    {{ $columna['textoBoton'] }}
                                </button>
                            </article>
                        </template>

                        <p x-show="deEstado('{{ $columna['estado'] }}').length === 0"
                           class="py-space-lg text-secondary">Sin pedidos</p>
                    </div>
                </section>
            @endforeach
        </div>
    </div>
</x-layouts.cocina>
