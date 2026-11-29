{{--
    Guía de primeros pasos del panel del admin (rama 28).

    Uso (ya está en components/layouts/admin.blade.php):
        <x-modal-primeros-pasos :abierto="true" />

    - "abierto": si se abre sola al cargar la página. El layout lo pone a true
      solo en el Panel y solo si User::debeVerPrimerosPasos().
    - Se vuelve a abrir desde el menú con el evento «abrir-primeros-pasos».
    - Los textos están en lang/es/primeros-pasos.php (no aquí).

    Cómo funciona (Alpine.js, sin librerías):
    - "pagina" es el número de la página que se ve (0 = la primera). Todas las
      páginas están en el HTML y x-show enseña solo la actual.
    - Al terminar, saltar, pulsar Esc o un «Ir a …», marcarVista() envía con
      fetch el formulario oculto (lleva @csrf) a admin.primeros-pasos.
      keepalive: true hace que la petición acabe aunque cambiemos de página.
    - Foco atrapado: al pulsar Tab desde el último elemento vuelve al primero
      (y al revés con Mayús+Tab). Es la misma idea que el x-modal de Breeze,
      pero contando solo lo visible (las otras páginas también tienen enlaces).
    - Mientras está abierta, body lleva overflow-hidden: la página de detrás
      no hace scroll.

    Capturas (public/img/primeros-pasos/*.webp): son de la app de verdad con
    los datos del seeder. Si cambia una pantalla, hay que rehacer la suya:
      1. php artisan migrate:fresh --seed y php artisan serve.
      2. Entrar como admin@la-tasca.test (contraseña de desarrollo «password»).
         La de Suscripción, como admin@bar-recien-llegado.test (en prueba).
      3. Ventana de 1280 px de ancho; captura de la parte de arriba de la
         pantalla (título y primera parte de la lista), unos 1200 × 750 px.
      4. Pasarla a WebP de 900 px de ancho, por ejemplo con ffmpeg:
         ffmpeg -i captura.png -vf scale=900:-1 -quality 80 carta.webp
      El script que se usó (Edge sin ventana + ffmpeg) está explicado en la
      entrada 55 de docs/registre-ia.md.
--}}
@props(['abierto' => false])

@php
    $paginas = __('primeros-pasos.paginas');
    $total = count($paginas);
    $restaurante = Auth::user()?->restaurante;
    // Página 2: si está en la prueba gratuita, la fecha del primer cobro.
    $fechaCobro = $restaurante?->estaEnPrueba() ? $restaurante->suscripcion_fin_en?->format('d/m/Y') : null;
    // Número de página con dos cifras, como en un ticket: 1 → "01".
    $dosCifras = fn (int $n) => str_pad((string) $n, 2, '0', STR_PAD_LEFT);
@endphp

<div
    x-data="{
        abierto: @js($abierto),
        pagina: 0,
        total: {{ $total }},
        origen: null,
        abrir() {
            this.origen = document.activeElement;
            this.pagina = 0;
            this.abierto = true;
            this.$nextTick(() => this.$refs.caja.focus());
        },
        cerrar() {
            this.marcarVista();
            this.abierto = false;
            // El foco vuelve a donde estaba (por ejemplo, el botón del menú).
            this.origen?.focus();
        },
        marcarVista() {
            fetch(this.$refs.formulario.action, {
                method: 'POST',
                body: new FormData(this.$refs.formulario),
                headers: { 'Accept': 'application/json' },
                keepalive: true,
            }).catch(() => {});
        },
        irA(url) {
            this.marcarVista();
            window.location = url;
        },
        siguiente() { if (this.pagina < this.total - 1) this.pagina++; },
        anterior() { if (this.pagina > 0) this.pagina--; },
        visibles() {
            return [...this.$refs.caja.querySelectorAll('a, button')]
                .filter(el => ! el.disabled && el.offsetParent !== null);
        },
        atraparFoco(evento) {
            const lista = this.visibles();
            if (lista.length === 0) return;
            const primero = lista[0], ultimo = lista[lista.length - 1];
            if (evento.shiftKey && (document.activeElement === primero || document.activeElement === this.$refs.caja)) {
                evento.preventDefault(); ultimo.focus();
            } else if (! evento.shiftKey && document.activeElement === ultimo) {
                evento.preventDefault(); primero.focus();
            }
        },
    }"
    x-init="if (abierto) { abierto = false; abrir(); }"
    x-effect="document.body.classList.toggle('overflow-hidden', abierto)"
    x-on:abrir-primeros-pasos.window="abrir()"
    x-on:keydown.escape.window="abierto && cerrar()"
    x-on:keydown.arrow-right.window="abierto && siguiente()"
    x-on:keydown.arrow-left.window="abierto && anterior()"
>
    {{-- El POST que apunta que ya la vio. Solo se envía desde Alpine (fetch). --}}
    <form x-ref="formulario" method="POST" action="{{ route('admin.primeros-pasos') }}" class="hidden">
        @csrf
    </form>

    <div x-show="abierto" x-cloak class="fixed inset-0 z-50 flex items-stretch sm:items-center justify-center sm:p-space-lg">
        {{-- Fondo: la tinta de tailwind.config.js con opacidad. Al pulsarlo no se cierra, para no saltarla sin querer. --}}
        <div class="absolute inset-0 bg-on-surface/60" aria-hidden="true"></div>

        <div
            x-ref="caja"
            role="dialog"
            aria-modal="true"
            x-bind:aria-labelledby="'primeros-pasos-titulo-' + pagina"
            tabindex="-1"
            x-on:keydown.tab="atraparFoco($event)"
            class="relative flex flex-col w-full h-full sm:h-auto sm:max-h-[90vh] sm:max-w-5xl bg-surface-container-lowest sm:border sm:border-outline-variant sm:rounded-lg shadow-nivel-2 focus:outline-none"
        >
            {{-- Arriba: «03 / 10» y la barra de páginas (una línea por página, hechas en tinta) --}}
            <div class="px-space-md sm:px-space-xl pt-space-md sm:pt-space-lg">
                <div class="flex items-center justify-between gap-space-md">
                    <p class="font-mono text-label-md text-secondary">
                        <span class="sr-only">Página</span>
                        <span x-text="String(pagina + 1).padStart(2, '0') + ' / ' + String(total).padStart(2, '0')">01 / {{ $dosCifras($total) }}</span>
                    </p>
                    <p class="text-label-md text-secondary">{{ __('primeros-pasos.titulo_menu') }}</p>
                </div>
                <div class="mt-space-sm flex gap-1" aria-hidden="true">
                    @for ($i = 0; $i < $total; $i++)
                        <span class="h-0.5 flex-1" x-bind:class="pagina >= {{ $i }} ? 'bg-on-surface' : 'bg-outline-variant'"></span>
                    @endfor
                </div>
            </div>

            {{-- Las páginas. Solo se ve la actual; en el móvil el contenido hace scroll dentro del modal. --}}
            <div class="flex-1 overflow-y-auto px-space-md sm:px-space-xl py-space-lg">
                @foreach ($paginas as $i => $p)
                    @php
                        $tieneVisual = isset($p['imagen']) || ! empty($p['esquema']);
                        $texto = ($fechaCobro && isset($p['texto_prueba'])) ? $p['texto_prueba'] : ($p['texto'] ?? null);
                    @endphp
                    <section x-show="pagina === {{ $i }}" @if ($i > 0) x-cloak @endif
                             @class(['grid gap-space-lg items-start', 'lg:grid-cols-[1.25fr_1fr] lg:gap-space-xl' => $tieneVisual])>

                        {{-- Imagen (arriba en el móvil, a la izquierda en escritorio) --}}
                        @isset($p['imagen'])
                            <figure class="border border-outline-variant rounded overflow-hidden bg-background">
                                <img src="{{ asset('img/primeros-pasos/'.$p['imagen']) }}" alt="{{ $p['alt'] }}"
                                     loading="lazy" width="900" height="560" class="block w-full h-auto">
                            </figure>
                        @endisset

                        {{-- Página 8: el recorrido de un servicio, en estilo ticket (como la comanda de la portada) --}}
                        @if (! empty($p['esquema']))
                            <figure class="bg-background border border-outline-variant rounded p-space-lg font-mono text-body-md">
                                <figcaption class="sr-only">Recorrido de un pedido, paso a paso</figcaption>
                                <p class="text-label-md font-normal text-secondary">EL PEDIDO LLEGA</p>
                                <ol class="mt-2 space-y-2">
                                    @foreach ($p['esquema_inicio'] as $j => $fila)
                                        <li class="flex gap-3">
                                            <span class="text-secondary">{{ $j === 0 ? 'A' : 'B' }}</span>
                                            <span><span class="font-semibold">{{ $fila['quien'] }}</span> · <span class="font-sans">{{ $fila['que'] }}</span></span>
                                        </li>
                                    @endforeach
                                </ol>
                                <ol class="mt-3.5 pt-3.5 border-t-[1.5px] border-dashed border-secondary-fixed-dim space-y-2.5">
                                    @foreach ($p['esquema_pasos'] as $j => $fila)
                                        <li class="flex gap-3">
                                            <span class="text-secondary">{{ $dosCifras($j + 1) }}</span>
                                            <span><span class="font-semibold">{{ $fila['quien'] }}</span> · <span class="font-sans">{{ $fila['que'] }}</span></span>
                                        </li>
                                    @endforeach
                                </ol>
                                <div class="mt-3.5 pt-3.5 border-t-[1.5px] border-dashed border-secondary-fixed-dim flex justify-between">
                                    <span>Mesa</span>
                                    <x-chip-estado estado="libre" />
                                </div>
                            </figure>
                        @endif

                        <div>
                            <h2 id="primeros-pasos-titulo-{{ $i }}" class="text-headline-lg tracking-tight">{{ $p['titulo'] }}</h2>

                            @isset($p['destacado'])
                                <p class="mt-space-md text-headline-md">{{ $p['destacado'] }}</p>
                            @endisset

                            @if ($texto)
                                <p class="mt-space-md text-body-lg text-secondary">{{ $texto }}</p>
                            @endif

                            {{-- Página 2 en prueba: el dato principal es la fecha del primer cobro --}}
                            @if ($fechaCobro && isset($p['texto_prueba']))
                                <div class="mt-space-md pt-space-sm border-t-2 border-on-surface">
                                    <p class="text-label-md text-secondary">Primer cobro</p>
                                    <p class="font-mono text-headline-lg">{{ $fechaCobro }}</p>
                                </div>
                            @endif

                            @isset($p['pasos'])
                                <ol class="mt-space-md border-t border-outline-variant">
                                    @foreach ($p['pasos'] as $j => $paso)
                                        <li class="flex gap-3 py-3 border-b border-outline-variant text-body-md">
                                            <span class="font-mono text-secondary">{{ $dosCifras($j + 1) }}</span>
                                            <span>{{ $paso }}</span>
                                        </li>
                                    @endforeach
                                </ol>
                            @endisset

                            @isset($p['enlace'])
                                <a href="{{ route($p['enlace']) }}" x-on:click="marcarVista()"
                                   class="mt-space-md inline-flex items-center min-h-[44px] text-label-lg text-primary underline underline-offset-4 hover:text-on-surface">
                                    {{ $p['enlace_texto'] }} →
                                </a>
                            @endisset
                        </div>
                    </section>
                @endforeach
            </div>

            {{-- Abajo: saltar a la izquierda; Anterior y Siguiente (o Empezar) a la derecha --}}
            <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-space-sm px-space-md sm:px-space-xl py-space-md border-t border-outline-variant">
                <button type="button" x-show="pagina < total - 1" x-on:click="cerrar()"
                        class="inline-flex items-center justify-center min-h-[44px] text-label-md font-medium text-secondary underline underline-offset-4 hover:text-on-surface">
                    {{ __('primeros-pasos.saltar') }}
                </button>
                <span x-show="pagina === total - 1" x-cloak></span>

                <div class="flex gap-space-sm">
                    <x-boton-secundario x-show="pagina > 0" x-cloak x-on:click="anterior()" class="flex-1 sm:flex-none">
                        {{ __('primeros-pasos.anterior') }}
                    </x-boton-secundario>
                    {{-- Un solo botón naranja: «Siguiente» y, en la última página, «Empezar…», que lleva a la carta --}}
                    <x-boton-primario type="button" class="flex-1 sm:flex-none"
                                      x-on:click="pagina < total - 1 ? siguiente() : irA(@js(route('admin.carta')))"
                                      x-text="pagina < total - 1 ? @js(__('primeros-pasos.siguiente')) : @js(__('primeros-pasos.empezar'))">
                        {{ __('primeros-pasos.siguiente') }}
                    </x-boton-primario>
                </div>
            </div>
        </div>
    </div>
</div>
