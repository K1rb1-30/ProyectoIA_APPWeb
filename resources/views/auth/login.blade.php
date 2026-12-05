{{--
    Pantalla de inicio de sesión (rediseño en la rama 21; v2 con el layout de
    dos columnas: título a la izquierda y formulario en una hoja blanca).
    El título dice para quién es (el personal) en vez de un saludo genérico,
    y los campos no llevan iconos: la etiqueta ya dice lo que hay que escribir.
--}}
<x-guest-layout>
    <x-slot name="enlaceCabecera">¿Aún no usas MesaYa? <a href="{{ route('registro') }}" class="font-bold text-on-surface underline underline-offset-4 hover:text-primary">Da de alta tu restaurante</a></x-slot>

    <x-slot name="cabecera">
        <h1 class="text-titulo">Acceso del personal</h1>
        {{-- Rama 25: desde los PIN y los dispositivos, en /login solo entra la administración --}}
        <p class="text-secondary">Administración del restaurante.</p>
    </x-slot>

    {{-- Mensaje de estado, por ejemplo tras cambiar la contraseña --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        {{-- @csrf añade el token que protege el formulario contra envíos falsos --}}
        @csrf

        <x-campo-texto nombre="email" tipo="email" etiqueta="Correo electrónico"
                       :value="old('email')" placeholder="nombre@restaurante.es"
                       required autofocus autocomplete="username" />

        <x-campo-texto nombre="password" tipo="password" etiqueta="Contraseña"
                       required autocomplete="current-password">
            {{-- El enlace sale a la derecha de la etiqueta "Contraseña" --}}
            <x-slot name="accion">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-label-md font-normal text-secondary underline underline-offset-2 hover:text-on-surface">
                        ¿La has olvidado?
                    </a>
                @endif
            </x-slot>
        </x-campo-texto>

        <label for="remember_me" class="flex items-center gap-3 min-h-[44px] text-on-surface-variant cursor-pointer select-none">
            <input id="remember_me" name="remember" type="checkbox"
                   class="h-[22px] w-[22px] rounded-sm border-secondary-fixed-dim text-on-surface focus:ring-on-surface cursor-pointer">
            Mantener la sesión iniciada en este dispositivo
        </label>

        <x-boton-primario class="w-full min-h-[52px]">
            Entrar
        </x-boton-primario>
    </form>

    {{-- Las tablets y móviles del bar no inician sesión aquí: se emparejan con un código --}}
    <p class="mt-space-lg pt-5 border-t border-outline-variant text-secondary">
        ¿Es la tablet o el móvil del bar?
        <a href="{{ route('dispositivo') }}" class="text-on-surface underline underline-offset-2 hover:text-primary">Emparejar dispositivo</a>
    </p>
</x-guest-layout>
