{{-- Elegir una contraseña nueva. Se llega aquí desde el enlace del correo de recuperación --}}
<x-guest-layout>
    <x-slot name="cabecera">
        <h1 class="text-titulo">Elige una contraseña nueva</h1>
        <p class="text-secondary">Escríbela dos veces para confirmar que no hay errores.</p>
    </x-slot>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf

        {{-- Token del enlace del correo: demuestra que la petición es legítima --}}
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <x-campo-texto nombre="email" tipo="email" :etiqueta="__('Email')"
                       :value="old('email', $request->email)" required autofocus autocomplete="username" />

        <x-campo-texto nombre="password" tipo="password" :etiqueta="__('Password')"
                       required autocomplete="new-password" />

        <x-campo-texto nombre="password_confirmation" tipo="password" :etiqueta="__('Confirm Password')"
                       required autocomplete="new-password" />

        <div class="pt-2">
            <x-boton-primario class="w-full">{{ __('Reset Password') }}</x-boton-primario>
        </div>
    </form>
</x-guest-layout>
