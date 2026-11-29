<?php

/*
 * Textos de la guía de primeros pasos del panel (rama 28).
 * Los pinta resources/views/components/modal-primeros-pasos.blade.php.
 *
 * Cada página puede llevar:
 *  - titulo: corto, va como título del modal (aria-labelledby).
 *  - texto: 1-3 frases sencillas.
 *  - texto_prueba: sustituye a "texto" si el restaurante está en la prueba
 *    gratuita. :fecha se cambia por el día del primer cobro.
 *  - destacado: la idea principal de la página, en grande.
 *  - pasos: lista numerada 01, 02, 03...
 *  - imagen + alt: captura de public/img/primeros-pasos/ y lo que se ve en ella.
 *  - esquema: true → en vez de imagen, el recorrido de un servicio (ver la vista).
 *  - enlace + enlace_texto: nombre de una ruta de Laravel para «Ir a …».
 *
 * Si cambia lo que hace una pantalla, cambiad aquí su página.
 */
return [
    'titulo_menu' => 'Primeros pasos',
    'siguiente' => 'Siguiente',
    'anterior' => 'Anterior',
    'saltar' => 'Saltar la introducción (no recomendable)',
    'empezar' => 'Empezar a preparar mi restaurante',

    'paginas' => [
        [
            'titulo' => 'Bienvenido a MesaYa',
            'texto' => 'Con MesaYa tus clientes ven la carta en el móvil, piden desde su mesa y pagan sin esperar. En esta guía vas a preparar tu restaurante paso a paso: son unos minutos.',
            'pasos' => ['Tu suscripción', 'Tu cuenta de Stripe', 'La carta', 'Las mesas y sus QR', 'Tu equipo', 'Los dispositivos del bar'],
        ],
        [
            'titulo' => 'Tu suscripción',
            'texto' => 'Tu suscripción está activa. Desde «Suscripción» ves su estado y, con «Gestionar en Stripe», cambias la tarjeta o la cancelas.',
            'texto_prueba' => 'Estás en la prueba gratuita: no se te cobra nada hasta el día del primer cobro.',
            'pasos' => [
                'En «Suscripción» ves los días que te quedan y la fecha del cobro.',
                'Con «Gestionar en Stripe» cambias la tarjeta o cancelas.',
                'Si cancelas antes de que acabe la prueba, no pagas nada.',
            ],
            'imagen' => 'suscripcion.webp',
            'alt' => 'Pantalla Suscripción: estado «Prueba», los días que quedan, la fecha del primer cobro y el botón «Gestionar en Stripe».',
            'enlace' => 'admin.suscripcion',
            'enlace_texto' => 'Ir a Suscripción',
        ],
        [
            'titulo' => 'Conecta tu Stripe',
            'texto' => 'Para que tus clientes paguen con tarjeta, el dinero va a tu propia cuenta de Stripe. Sin conectarla, solo pueden pagar en efectivo y, si piden desde el QR, se les dice que llamen al camarero.',
            'pasos' => [
                'En Stripe, activa el modo de prueba.',
                'Entra en Desarrolladores → Claves de API.',
                'Copia la clave publicable (pk_test_…) y crea una clave restringida (rk_test_…).',
                'Pégalas en «Integraciones» y pulsa Guardar.',
            ],
            'imagen' => 'integraciones.webp',
            'alt' => 'Pantalla Integraciones, apartado «Cambiar las claves»: dónde se sacan las claves en Stripe, los campos «Clave publicable» y «Clave secreta nueva» y el botón «Guardar».',
            'enlace' => 'admin.integraciones',
            'enlace_texto' => 'Ir a Integraciones',
        ],
        [
            'titulo' => 'Tu carta',
            'texto' => 'Primero crea las categorías (Tapas, Bebidas…) con un número de orden, que decide cuál sale antes. Después, los platos con su foto, su precio y sus alérgenos: los 14 obligatorios ya están cargados, solo tienes que marcarlos.',
            'destacado' => 'Si un plato se acaba, desmarca «Disponible»: deja de salir en la carta del QR al momento.',
            'imagen' => 'carta.webp',
            'alt' => 'Pantalla Carta: lista de platos con su categoría, sus alérgenos, su precio y el interruptor «Disponible».',
            'enlace' => 'admin.carta',
            'enlace_texto' => 'Ir a la carta',
        ],
        [
            'titulo' => 'Mesas y QR',
            'texto' => 'Cada mesa tiene su propio código QR. Al escanearlo, el cliente ve la carta y pide desde esa mesa.',
            'pasos' => [
                'Crea tus mesas con su número.',
                'Pulsa «Descargar QR en PDF» y elige «Guardar como PDF» o imprímelo.',
                'Pon cada QR en su mesa.',
            ],
            'imagen' => 'mesas-qr.webp',
            'alt' => 'Pantalla Mesas y QR: lista de mesas con su número, su estado y su código QR, y el botón «Descargar QR en PDF».',
            'enlace' => 'admin.mesas',
            'enlace_texto' => 'Ir a Mesas y QR',
        ],
        [
            'titulo' => 'Tu equipo',
            'texto' => 'Los camareros no necesitan correo: los creas con su nombre y un PIN de 4 cifras, y entran con él en un móvil del bar. También puedes crear otro administrador, que entra con correo y contraseña.',
            'destacado' => 'La cocina no es una persona: es una tablet que emparejas en «Dispositivos».',
            'imagen' => 'personal.webp',
            'alt' => 'Pantalla Personal: el administrador entra con su correo y el camarero, con «Entra con PIN».',
            'enlace' => 'admin.personal',
            'enlace_texto' => 'Ir a Personal',
        ],
        [
            'titulo' => 'Dispositivos',
            'texto' => 'La tablet de la cocina y los móviles de los camareros se emparejan una vez con un código, y después se quedan conectados.',
            'pasos' => [
                'Ponle un nombre («Tablet de la barra») y elige si es de cocina o de camarero.',
                'En ese aparato, abre la dirección que te enseña la pantalla y escribe el código.',
                'El código vale 10 minutos y sirve una sola vez. Si caduca, pide uno nuevo.',
            ],
            'imagen' => 'dispositivos.webp',
            'alt' => 'Pantalla Dispositivos: el formulario «Emparejar dispositivo» y la lista de dispositivos emparejados.',
            'enlace' => 'admin.dispositivos',
            'enlace_texto' => 'Ir a Dispositivos',
        ],
        [
            'titulo' => 'Así va un servicio',
            'texto' => 'Un pedido puede llegar de dos formas. Después, el recorrido es el mismo.',
            'esquema' => true,
            'esquema_inicio' => [
                ['quien' => 'Cliente', 'que' => 'Escanea el QR, pide y paga con tarjeta al enviarlo.'],
                ['quien' => 'Camarero', 'que' => 'O apunta él la comanda en su móvil.'],
            ],
            'esquema_pasos' => [
                ['quien' => 'Cocina', 'que' => 'Lo pasa de pendiente a preparando y a listo.'],
                ['quien' => 'Camarero', 'que' => 'Recibe el aviso de «listo» y lo sirve.'],
                ['quien' => 'Mesa', 'que' => 'Al final, la cuenta se divide entre los comensales.'],
                ['quien' => 'Cada uno', 'que' => 'Paga con tarjeta o en efectivo al camarero.'],
                ['quien' => 'Camarero', 'que' => 'Con todo pagado, cierra la mesa y queda libre.'],
            ],
        ],
        [
            'titulo' => 'Estadísticas',
            'texto' => 'Cada día ves las ventas cobradas, las comandas y el ticket medio. Y de los últimos 30 días, los platos más pedidos y cuánto se paga con tarjeta frente a efectivo.',
            'imagen' => 'estadisticas.webp',
            'alt' => 'Pantalla Estadísticas: las ventas del día en grande, el gráfico de ventas por día y los platos más pedidos.',
            'enlace' => 'admin.estadisticas',
            'enlace_texto' => 'Ir a Estadísticas',
        ],
        [
            'titulo' => 'Gracias',
            'destacado' => 'Gracias por confiar en MesaYa. Que cada mesa salga redonda.',
            'texto' => 'Tú pon la cocina y el buen trato; de las comandas nos encargamos nosotros. Si algo no queda claro, esta guía está siempre en el menú, en «Primeros pasos».',
        ],
    ],
];
