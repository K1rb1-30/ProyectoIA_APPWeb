{{--
    Layout de las páginas sin sesión iniciada: login, alta del restaurante,
    recuperar contraseña, restablecerla, confirmarla, verificar el correo y
    emparejar un dispositivo.

    Se usa con <x-guest-layout> (lo trae Breeze: app/View/Components/GuestLayout.php).

    Rediseño v2 (pantalla «Registro del restaurante» del lienzo):
    - Arriba, una cabecera fina con el logo y, a la derecha, un enlace
      (slot "enlaceCabecera", por ejemplo «¿Ya tienes cuenta? Entrar»).
    - Opcional, los pasos numerados del alta (slot "pasos").
    - Debajo, dos columnas: a la izquierda el título y la explicación (slot
      "cabecera") y a la derecha el formulario en una hoja blanca ($slot).
      En el móvil la columna del título queda encima del formulario.

    Uso:
        <x-guest-layout>
            <x-slot name="cabecera">
                <h1 class="text-titulo">Acceso del personal</h1>
                <p class="text-secondary">Administración del restaurante.</p>
            </x-slot>
            <form>...</form>
        </x-guest-layout>
--}}
<x-layouts.base>
    <div class="min-h-screen flex flex-col">
        <header class="border-b border-outline-variant">
            <div class="max-w-[1040px] mx-auto flex flex-wrap items-center justify-between gap-x-space-md gap-y-1 px-6 min-h-[72px]">
                <a href="{{ route('inicio') }}" class="text-[21px] font-extrabold tracking-tight">{{ config('app.name', 'MesaYa') }}<span class="text-primary-container">.</span></a>
                @isset($enlaceCabecera)
                    <p class="text-secondary">{{ $enlaceCabecera }}</p>
                @endisset
            </div>
        </header>

        <main class="flex-1 w-full max-w-[1040px] mx-auto px-6 pt-10 md:pt-12 pb-16 md:pb-[72px] flex flex-col gap-10">
            {{ $pasos ?? '' }}

            <div class="flex flex-wrap items-start gap-x-16 gap-y-10">
                <div class="flex-[1_1_300px] flex flex-col gap-3">
                    {{ $cabecera ?? '' }}
                    {{-- Recordatorio para los clientes, que nunca necesitan cuenta --}}
                    <p class="mt-space-md text-leyenda font-normal text-secondary">
                        ¿Eres cliente? No necesitas cuenta: escanea el QR de tu mesa.
                    </p>
                </div>

                {{-- Formulario de cada vista, en una hoja blanca --}}
                <div class="flex-[2_1_460px] min-w-0 p-6 md:p-8 bg-surface-container-lowest border border-outline-variant rounded">
                    {{ $slot }}
                </div>
            </div>
        </main>
    </div>
</x-layouts.base>
