{{--
    Layout de las páginas públicas de MesaYa (rama 16, rediseño en la rama 21):
    inicio, privacidad y cookies.
    No se usa el de invitado porque ese es la pantalla partida del login.

    Uso: <x-layouts.publico titulo="Privacidad"> ...contenido... </x-layouts.publico>

    - Cabecera con el nombre, las anclas de la página de inicio (se ocultan
      en el móvil para que no haya scroll horizontal) y el botón de acceso.
    - Botón de acceso: sin sesión lleva al login; con sesión, a la pantalla de
      cada rol (User::rutaDeInicio()).
    - Pie con las páginas legales.
    Los enlaces usan route('inicio').'#ancla' para que funcionen también desde
    privacidad y cookies.

    Rediseño «Comanda impresa»: el logo es solo texto («MesaYa.» con el punto
    naranja) y la cabecera no lleva fondo ni sombra: se integra en la página.
    Rediseño v2: cabecera más alta (89 px, de la escala de Fibonacci), logo a
    34 px y pie en tinta (oscuro), que cierra la página como el final de un ticket.
--}}
@props(['titulo' => null])

@php
    $anclas = [
        ['texto' => 'Cómo funciona', 'ancla' => 'como-funciona'],
        ['texto' => 'Cocina y sala', 'ancla' => 'cocina-y-sala'],
        ['texto' => 'Panel', 'ancla' => 'panel'],
        // Rama 25: precio, qué incluye y cómo darse de alta.
        ['texto' => 'Suscripción', 'ancla' => 'suscripcion'],
        // Rama 29: el pago único de la configuración asistida.
        ['texto' => 'Te lo dejamos listo', 'ancla' => 'configuracion-asistida'],
    ];
    $usuario = Auth::user();
@endphp

<x-layouts.base :titulo="$titulo">
    <div class="min-h-screen flex flex-col overflow-x-hidden">
        <header class="sticky top-0 z-30 bg-background/95 backdrop-blur border-b border-outline-variant">
            <div class="max-w-[1240px] mx-auto flex items-center gap-8 px-6 min-h-[72px] md:min-h-[89px]">
                <a href="{{ route('inicio') }}" class="text-subtitulo">MesaYa<span class="text-primary-container">.</span></a>

                {{-- Rama 29: desde lg (con 5 anclas, en md se partían en dos líneas) --}}
                <nav class="hidden lg:flex items-center gap-8 flex-1 whitespace-nowrap" aria-label="Secciones">
                    @foreach ($anclas as $ancla)
                        <a href="{{ route('inicio') }}#{{ $ancla['ancla'] }}" class="font-medium hover:text-primary">{{ $ancla['texto'] }}</a>
                    @endforeach
                </nav>

                <x-boton-acceso :usuario="$usuario" class="ml-auto shrink-0" />
            </div>
        </header>

        <main class="flex-1">
            {{ $slot }}
        </main>

        <footer class="bg-inverse-surface text-neutro-400">
            <div class="max-w-[1240px] mx-auto flex flex-wrap items-center gap-x-8 gap-y-2 px-6 py-8 text-leyenda font-normal">
                <span class="flex-1 min-w-[220px]">MesaYa<span class="text-inverse-primary">.</span> · © {{ date('Y') }} · práctica de DAW (M0617 – Vibe Coding I)</span>
                <a href="{{ route('legal.privacidad') }}" class="inline-flex items-center min-h-[44px] text-neutro-300 underline underline-offset-4 hover:text-surface">Privacidad</a>
                <a href="{{ route('legal.cookies') }}" class="inline-flex items-center min-h-[44px] text-neutro-300 underline underline-offset-4 hover:text-surface">Cookies</a>
            </div>
        </footer>
    </div>
</x-layouts.base>
