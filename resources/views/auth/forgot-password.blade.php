{{-- Recuperar contraseña: se pide el correo y se envía un enlace para elegir una nueva --}}
<x-guest-layout>
    <x-slot name="cabecera">
        <h1 class="text-titulo">Recuperar la contraseña</h1>
        <p class="text-secondary">
            {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
        </p>
    </x-slot>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <x-campo-texto nombre="email" tipo="email" :etiqueta="__('Email')"
                       :value="old('email')" required autofocus />

        <div class="pt-2 space-y-3">
            <x-boton-primario class="w-full">
                {{ __('Email Password Reset Link') }}
            </x-boton-primario>

            <a href="{{ route('login') }}" class="flex items-center justify-center min-h-[44px] text-label-md text-secondary underline underline-offset-2 hover:text-on-surface">
                Volver al inicio de sesión
            </a>
        </div>
    </form>
</x-guest-layout>
