{{--
    Logo de MesaYa: cuadrado de tinta con una "M" y un punto pimentón en la
    esquina de abajo a la derecha (como en la hoja de diseño v2).
    Uso: <x-logo />  ·  <x-logo class="w-12 h-12 text-xl" />
    Es decorativo (aria-hidden): el nombre "MesaYa" ya va escrito al lado.
--}}
<span {{ $attributes->merge(['class' => 'relative inline-flex shrink-0 items-center justify-center w-10 h-10 rounded-sm bg-on-surface text-surface text-lg font-extrabold']) }} aria-hidden="true">M<span class="absolute -right-1 -bottom-1 w-2.5 h-2.5 rounded-full bg-primary-container"></span></span>
