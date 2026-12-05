{{-- Laravel pide confirmar la contraseña antes de entrar en zonas sensibles --}}
<x-guest-layout>
    <x-slot name="cabecera">
        <h1 class="text-titulo">Confirma tu contraseña</h1>
        <p class="text-secondary">
            {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
        </p>
    </x-slot>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <x-campo-texto nombre="password" tipo="password" :etiqueta="__('Password')"
                       required autocomplete="current-password" />

        <div class="pt-2">
            <x-boton-primario class="w-full">{{ __('Confirm') }}</x-boton-primario>
        </div>
    </form>
</x-guest-layout>
