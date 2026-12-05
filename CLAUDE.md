# MesaYa — Instrucciones para Claude Code

## Quiénes somos y qué es esto
Práctica de clase **DAW M0617 – Vibe Coding I**, hecha por parejas. **Presentación con demo en vivo: semana del 7/12/2026.**

**MesaYa** es un SaaS de comandas para bares y restaurantes:
- El cliente escanea el QR de su mesa, ve la carta y pide.
- La cocina recibe el pedido al momento.
- La cuenta se divide por persona y se paga con tarjeta (Stripe test) o en efectivo.
- Cada restaurante se da de alta solo en `/registro` y paga una suscripción mensual (con prueba gratuita).

**Estado (05/12/2026):** el MVP (v0.1) y la v1.0 están terminados, etiquetados y en `main`, con 383 tests en verde. Después entró el rediseño v2 (v1.1 en `CHANGELOG.md`, sin etiqueta). Lo que queda es preparar la demo y los arreglos que salgan. Las funcionalidades añadidas después de la propuesta están en la sección «Funcionalidades».

La propuesta completa está en `docs/01-proposta.md`, los requisitos en `docs/02-requisits.md` y el diseño en `docs/03-disseny.md`. **Léelos antes de implementar una funcionalidad.**

## Cómo tienes que trabajar con nosotros
1. **Responde siempre en castellano.**
2. **Explica todo el código que generes**: qué hace cada parte y por qué. Es una práctica evaluada y la regla del profe es que **no entra en `main` ningún código que alguno de los dos no sepa explicar**. Si algo es complejo, prefiere la solución sencilla aunque sea menos elegante.
3. **Pasos pequeños.** Cada cambio tiene que caber en una rama y una PR. Antes de un cambio grande, propón el plan y espera el OK.
4. **Sigue el stack y las tablas de este documento.** No añadas librerías ni tablas nuevas sin preguntar.
5. Si no sabes algo del proyecto, **pregunta**; no te lo inventes.

## TODO en castellano (obligatorio)
Todo lo que escribamos nosotros va en castellano:
- **Base de datos:** nombres de tablas, columnas, valores de estados y roles.
- **Código:** modelos, controladores, variables, métodos, rutas, vistas, migraciones, seeders y tests.
- **Comentarios** en el código.
- **La web:** todos los textos que ve el usuario (botones, menús, formularios, mensajes de error y de validación, correos). Eso incluye las vistas que genera Breeze: hay que traducirlas.
- **Commits, ramas, PR y documentación.**

Normas para los nombres:
- **Sin tildes ni ñ** en identificadores: `categorias`, `alergenos`, `anio`, `contrasena`. En los textos de la web, sí con tildes y ñ.
- Tablas en plural y `snake_case` (`lineas_pedido`), modelos en singular y `PascalCase` (`LineaPedido`), variables y métodos en `camelCase` (`$precioTotal`, `calcularTotal()`).
- **En cada modelo declara siempre `protected $table = '...';`**, porque Laravel pluraliza en inglés y se equivocaría (por ejemplo, `LineaPedido` → `linea_pedidos`).
- Ramas: `feature/<nombre-en-castellano>`, por ejemplo `feature/gestion-carta`. El prefijo `feature/` se mantiene porque lo pide el profe.

**Única excepción:** lo que ya trae Laravel de serie se queda como está, porque renombrarlo rompe el framework y Breeze. Eso incluye las tablas `users`, `sessions`, `cache`, `jobs`, `migrations` y `password_reset_tokens`, el modelo `User`, los métodos propios de Laravel (`index`, `store`, `hasMany`…) y las columnas de serie de `users` (`name`, `email`, `password`). Las columnas que **añadamos** a `users` sí van en castellano (`rol`, `restaurante_id`).

Configura `APP_LOCALE=es` y `APP_FAKER_LOCALE=es_ES` en `.env.example`. Para traducir los mensajes de validación, crea los archivos en `lang/es/`. Si propones un paquete de traducciones, pregunta antes.

## Seguridad: normas que no se saltan nunca
- **No leas, muestres, edites ni copies** `.env` ni ningún archivo con contraseñas, claves API, tokens o certificados. Están bloqueados en `.claude/settings.json`; no intentes rodearlo con `cat`, `grep`, `tinker`, `config:show` ni nada parecido.
- Si necesitas una variable de entorno nueva, **añádela a `.env.example` con un valor vacío o de ejemplo** y dinos que la rellenemos nosotros en nuestro `.env`.
- **Nunca escribas claves ni contraseñas en el código**: siempre `env()` en `config/*.php` y `config()` en el resto.
- **Stripe siempre en modo test.** Tarjeta de prueba `4242 4242 4242 4242`. Nunca claves `sk_live_` ni `pk_live_`.
- **No uses datos personales reales** en seeders ni en ejemplos. Usa Faker (en `es_ES`) o nombres inventados.
- **El repositorio es público:** no escribas en la documentación (README, `docs/`) las cuentas, contraseñas ni PIN de desarrollo. Solo están en los seeders.
- Las claves de Stripe que pega cada restaurante en «Integraciones» se guardan **cifradas** (cast `encrypted`) y nunca se vuelven a enseñar. PIN, contraseñas y códigos de dispositivo, solo como hash.
- Si tocas dependencias, pasa `composer audit` y `npm audit --omit=dev` (en la revisión de seguridad del 30/11 salieron avisos de Symfony).
- Antes de cada commit, comprueba que no se cuela ningún secreto en el diff.

## Stack
- **Backend:** Laravel 13 + Breeze (autenticación)
- **Frontend:** Blade + Tailwind CSS + Alpine.js
- **BD:** **MySQL siempre**, tanto en local como en producción. Nada de SQLite.
- **Pagos:** Stripe Checkout en modo test (`stripe/stripe-php`, sin Cashier). **Todo** lo que habla con Stripe está en `App\Servicios\PasarelaStripe`, que en los tests se simula. Hay dos cuentas:
  - **la de cada restaurante** (sus claves en «Integraciones»): cobros a sus clientes (cuenta de la mesa y pagar al pedir). Sin claves, el restaurante solo cobra en efectivo;
  - **la de la plataforma** (`STRIPE_KEY` / `STRIPE_SECRET` del `.env`): suscripción mensual, portal de cliente y configuración asistida.

  El pago se confirma consultando la sesión al volver de Stripe. Para la suscripción hay además un **webhook firmado** (`/stripe/webhook`, `STRIPE_WEBHOOK_SECRET`).
- **Tiempo real:** polling con JS cada ~5 s (sin WebSockets salvo que lo pidamos)
- **QR:** `simplesoftwareio/simple-qrcode`
- **Gráficos:** `chart.js` por npm (solo en Estadísticas)
- **Despliegue:** aparcado; la demo se hace en local. Qué haría falta, en `docs/04-installacio.md`.

### Variables de entorno propias
Están en `.env.example` (con valores de ejemplo) y explicadas en `docs/04-installacio.md`: `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET`, `STRIPE_SUSCRIPCION_PRECIO_CENTIMOS`, `STRIPE_SUSCRIPCION_DIAS_PRUEBA`, `CONFIGURACION_ASISTIDA_PRECIO_CENTIMOS` y `CORREO_EQUIPO`. Los precios y los días se leen siempre con `config()`, nunca escritos a mano en el código ni en las vistas.

### MySQL
- Base de datos de desarrollo: `proyectoIA`. Base de datos de tests: `proyectoIA_test`. (El nombre de la app aún no es definitivo; las bases de datos no se renombran con él.)
- En `.env.example`: `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=proyectoIA`, `DB_USERNAME=root` y `DB_PASSWORD=` vacío.
- En `phpunit.xml`, los tests usan MySQL con `DB_DATABASE=proyectoIA_test`. Quita las líneas que ponen SQLite en memoria. No pongas contraseñas en `phpunit.xml`.
- Cotejamiento `utf8mb4_unicode_ci` para que funcionen tildes, ñ y emojis.
- Si no puedes conectar con MySQL, **no cambies a SQLite**: avísanos.

### PHP en local (`php.ini`)
En Windows el archivo suele ser `C:\php\php.ini` (compruébalo con `php --ini`). Son cambios del equipo de cada uno, no del proyecto: **no los hagas tú**; dinos qué línea cambiar y lo hacemos nosotros.
- **Extensión GD activada:** la línea `;extension=gd` tiene que quedar como `extension=gd` (sin el `;`). `simplesoftwareio/simple-qrcode` la exige: sin ella `composer install` falla con *"requires ext-gd"*. Compruébalo con `php -m` (tiene que salir `gd`).
- **OPcache desactivado en local:** la línea `;opcache.enable=1` tiene que quedar como `opcache.enable=0`. Con PHP 8.5.7, GD y OPcache a la vez, el servidor web (`php artisan serve` / `composer run dev`) da **error 500** en todas las páginas con *"Target class [config] does not exist"*, aunque `php artisan test` y la consola funcionen bien. El error real (`imagecreate()` llamado desde `mb_convert_encoding`) no llega al log de Laravel.
- Después de cambiar `php.ini`, reinicia `composer run dev` y abre una terminal nueva.
- Si los estilos no cargan y `public/hot` existe sin que Vite esté arrancado, ese archivo es un resto de un `npm run dev` anterior: se puede borrar (Git lo ignora).

## Roles
| Rol (`users.rol`) | Login | Puede |
|---|---|---|
| `admin` | Correo y contraseña | Carta, alérgenos, mesas y QR, personal, dispositivos, estadísticas, integraciones (Stripe), suscripción y configuración asistida |
| `camarero` | Nombre + PIN de 4 cifras en un dispositivo emparejado (sin correo) | Comandas, avisos de plato listo, cobrar en efectivo, cerrar mesa |
| Cocina *(no es una cuenta)* | Tablet emparejada en «Dispositivos» | Ver pedidos y cambiar su estado |
| Cliente | No | Carta por QR, pedir, dividir la cuenta, pagar |

**Desarrolladores:** las cuentas del equipo y del profesor son `admin` con `puede_cambiar_restaurante`. Pueden cambiar de restaurante y entrar en todas las pantallas con «Ver como». El admin de un restaurante, no.

Protege las rutas con un middleware por rol (`ComprobarRol`). Las rutas de cocina y camarero llevan también `dispositivo` (`IdentificarDispositivo`), y las de admin, camarero, cocina y QR, `suscripcion` (`ComprobarSuscripcion`).

- La tablet de cocina no es un usuario: es un `Dispositivo` que entra con el guard `dispositivo` y cuyo rol es `cocina` (por eso las rutas de cocina siguen siendo `rol:cocina`). El valor `cocina` de `users.rol` ya no lo usa nadie, pero se ha decidido **no quitarlo**.
- Un camarero solo sigue dentro desde el dispositivo de camarero con el que entró. En los tests, `actingAs()` con un camarero ya le empareja un dispositivo (`tests/TestCase.php`).
- Las cuentas de desarrollador (`User::esDesarrollador()`) pasan todos los roles y la suscripción, y no salen en «Personal».

## Multi-restaurante (muy importante)
- Todas las tablas de negocio llevan `restaurante_id`.
- Usa **global scopes** o filtra siempre por el restaurante del usuario logueado.
- **El restaurante A nunca puede ver ni tocar datos del restaurante B.** Hay un test que lo comprueba.
- `User` y `Dispositivo` no usan el trait: se filtran a mano (`where` y `Route::bind`).
- En las pantallas públicas (QR) no hay usuario: se quita el filtro y se filtra a mano por el restaurante de la mesa de la URL. Las partes de la cuenta se buscan siempre con `ParteCuenta::deLaMesa()`.

## Base de datos
| Tabla | Modelo | Columnas clave |
|---|---|---|
| `restaurantes` | `Restaurante` | nombre, slug · suscripción: stripe_cliente_id, stripe_suscripcion_id, suscripcion_estado, suscripcion_fin_en, prueba_empezada_en · Stripe propio: stripe_cobros_clave_publicable, stripe_cobros_clave_secreta (cifrada), stripe_cobros_final_clave, stripe_cobros_comprobada_en. Ninguna de estas está en `Fillable` |
| `users` *(de Laravel)* | `User` | + `rol`, `restaurante_id`, `pin`, `puede_cambiar_restaurante`, `primeros_pasos_vistos_en` (email y password opcionales: los camareros no tienen) |
| `mesas` | `Mesa` | restaurante_id, numero, estado (`libre` / `ocupada`) |
| `categorias` | `Categoria` | restaurante_id, nombre, orden |
| `platos` | `Plato` | restaurante_id, categoria_id, nombre, descripcion, precio_centimos, foto, disponible |
| `alergenos` | `Alergeno` | nombre, icono |
| `alergeno_plato` | *(pivote)* | alergeno_id, plato_id |
| `pedidos` | `Pedido` | restaurante_id, mesa_id, user_id (nullable si pide el cliente), cuenta_id, estado |
| `lineas_pedido` | `LineaPedido` | pedido_id, plato_id, cantidad, precio_centimos, notas |
| `cuentas` | `Cuenta` | restaurante_id, mesa_id, total_centimos, estado |
| `partes_cuenta` | `ParteCuenta` | cuenta_id, pedido_id (si se pagó al pedir), persona (nullable: lo pagado al pedir no cuenta como persona), importe_centimos, metodo (`tarjeta` / `efectivo`), estado |
| `pagos` | `Pago` | parte_cuenta_id, user_id (quién cobró), importe_centimos, metodo, referencia_stripe |
| `dispositivos` | `Dispositivo` | restaurante_id, tipo (`cocina` / `camarero`), nombre, codigo_hash, codigo_caduca_en, token_hash, emparejado_en, ultimo_uso_en |
| `solicitudes_configuracion` | `SolicitudConfiguracion` | restaurante_id (única), estado (`solicitada` → `en_curso` → `entregada`), telefono (con prefijo: `+34 611222333`), horario_preferido, importe_centimos, referencia_stripe, pagada_en |
| *(extra)* `reservas` | `Reserva` | restaurante_id, mesa_id, fecha, hora, personas |

Reglas:
- **Dinero siempre en céntimos (enteros)**, nunca `float`. Columnas acabadas en `_centimos`. Ejemplo: `precio_centimos = 1250` equivale a 12,50 €. En la web se muestra como `12,50 €`.
- `lineas_pedido.precio_centimos` guarda el precio en el momento del pedido, para que un cambio de carta no altere pedidos ya hechos.
- Al dividir una cuenta, **la suma de las partes tiene que ser exactamente el total.** El céntimo que sobra va a la primera parte.
- Estados de pedido: `pendiente` → `preparando` → `listo` (→ `servido`). **No se puede saltar de `pendiente` a `listo`.**
- Estados de una parte de la cuenta: `pendiente` → `pendiente_efectivo` → `pagado` (en efectivo) o `pendiente` → `pagado` (con tarjeta).
- Una mesa solo se cierra cuando todas sus partes están pagadas.
- El pedido que hace el cliente desde el QR **se paga con tarjeta al hacerlo**: no llega a cocina hasta que Stripe confirma el pago, y en la cuenta sale como una parte ya pagada.
- Estados de la suscripción: `pendiente` → `prueba` → `activa` → `impagada` / `cancelada`. Solo `prueba` y `activa` dejan usar la aplicación.
- Los 14 alérgenos legales van en un seeder (`AlergenosSeeder`).
- URL fija del QR: `/r/{slug}/mesa/{numero}`.

## Diseño visual (obligatorio para cualquier vista)
La web sigue el sistema de diseño **«Comanda impresa»** (rediseño de noviembre de 2026, ramas 19 a 23, y su versión 2 de diciembre, rama 30). **Manda `docs/design/DesignFrontend/DESIGN.md`**.
- **Antes de crear o modificar una vista Blade**, lee `docs/design/DesignFrontend/DESIGN.md` (colores, tipografía, jerarquía y componentes) y mira una vista ya rediseñada del mismo rol para copiar su estructura.
- Las carpetas `<rol>/<pantalla>/` de `docs/design/DesignFrontend/` (con `screen.png` y `code.html`) son del **diseño anterior** de Google Stitch: sirven para saber **qué contenido** lleva cada pantalla, **no su aspecto**. No copies sus clases.
- Normas que no se saltan: un solo botón naranja (`bg-primary-container`) por pantalla; un dato principal en grande; listas en filas con líneas en vez de tarjetas apiladas; títulos alineados a la izquierda; estados con punto + palabra; sin iconos decorativos, pastillas-etiqueta, degradados ni brillos.
- Usa los componentes de `resources/views/components/` (`x-boton-primario`, `x-chip-estado`, `x-precio`, `x-campo-texto`...) y las clases de `tailwind.config.js`. Las cifras de ticket (precios destacados, totales, números de mesa, horas) van con `font-mono`.
- Los colores y tamaños se definen una vez en `tailwind.config.js` (Tailwind 3). No escribas colores sueltos (`#...`) en las vistas.
- Si una pantalla es nueva, sigue el estilo de la vista rediseñada más parecida y avisa.

## Funcionalidades y prioridad
🟢 **MVP (v0.1) ✅:** login y roles, multi-restaurante, carta (CRUD + foto + disponibilidad), alérgenos, mesas y QR en PDF, comanda del camarero, pantalla de cocina, aviso de plato listo.
🔵 **v1.0 ✅:** carta pública por QR, autopedido, dividir la cuenta, pago con Stripe, pago en efectivo, cerrar mesa, estadísticas (Chart.js).
🟠 **Añadido después de la propuesta ✅** (está en `docs/02-requisits.md`, RF30 a RF43):
- dividir por platos con platos para «Todos» y unidades separadas, y pagar al pedir;
- panel del admin, gestión del personal, dispositivos emparejados y camareros con PIN;
- desarrolladores con cambio de restaurante y «Ver como»;
- alta de restaurantes con suscripción mensual, prueba gratuita y webhook; Stripe de cada restaurante («Integraciones»);
- guía de primeros pasos y configuración asistida (pago único);
- página de inicio pública y rediseño «Comanda impresa».

🟣 **Extras (solo si lo pedimos):** reservas, reserva con plato, plano de mesas, ticket PDF, modo oscuro de cocina. Ninguno empezado.

No empieces nada 🟣 por tu cuenta.

## Tests (golden tests)
Ejecutar: `php artisan test` (contra la base de datos MySQL `proyectoIA_test`). Ahora hay **383 tests**; dónde está cada golden test, en `docs/06-proves.md`.
1. Enviar una comanda crea el `pedido` con sus `lineas_pedido` y aparece en cocina.
2. No se puede pasar de `pendiente` a `listo` sin pasar por `preparando`.
3. Dividir la cuenta: la suma de las partes es exactamente el total (probar a dividir entre 3).
4. Pagos mixtos: la mesa solo se cierra cuando todo está pagado.
5. Un plato no disponible no aparece en la carta del QR y no se puede pedir.
6. Aislamiento SaaS: el restaurante A no ve datos del B.

Los tests también van en castellano: `test_no_se_puede_pasar_de_pendiente_a_listo()`. Cuando implementes una de estas partes, escribe o actualiza su test.

En los tests Stripe nunca se llama de verdad: se simula `PasarelaStripe` con `$this->mock()` o `Tests\Fakes\PasarelaStripeFalsa`.

## Git y GitHub
- **Nunca hagas commits ni push a `main`.** Una rama por funcionalidad: `feature/<nombre-corto>`.
- Commits pequeños, con mensajes en castellano y en imperativo, por ejemplo: `Añade CRUD de platos`.
- **No hagas `git push` sin preguntar**, y nunca `--force`.
- Todo entra en `main` por pull request revisada por el compañero.

## Registro de IA (obligatorio, lo evalúa el profe)
Al terminar cada tarea, **añade una entrada al final de `docs/registre-ia.md`**, numerada siguiendo la última:

```
### Entrada N
- **Fecha y autor:** DD/MM/AAAA – (pregunta quién está trabajando si no lo sabes)
- **Herramienta:** Claude Code
- **Objetivo:** qué se pedía, en una frase
- **Prompt:** el prompt del usuario (resumido si es largo)
- **Resultado:** qué has generado o cambiado · ¿funcionó?: PENDIENTE DE REVISAR
- **Enlace:** hash del commit si lo has hecho tú; si no, PENDIENTE
```

Nosotros revisamos la entrada, decidimos si funcionó y ponemos el enlace a la PR.

## Documentación del repo
`README.md` · `docs/01-proposta.md` · `docs/02-requisits.md` · `docs/03-disseny.md` · `docs/04-installacio.md` · `docs/05-manual-usuari.md` · `docs/06-proves.md` (tests, pruebas manuales y revisión de seguridad) · `docs/plan-de-trabajo.md` · `docs/registre-ia.md` · `CHANGELOG.md` (v0.1, v1.0 y v1.1) · capturas en `docs/capturas/`

Si un cambio afecta a la instalación, a la API o al uso, avisa de qué documento hay que actualizar.

**Plan de trabajo:** `docs/plan-de-trabajo.md` tiene el orden de las ramas, quién lleva cada una y su estado. Antes de empezar una rama, léelo; al terminarla, actualiza su fila (estado y PR).

## Grafo del proyecto (graphify)
El proyecto tiene un grafo de conocimiento en `graphify-out/` (archivos, clases y relaciones entre ellos). Unos hooks de `.claude/settings.json` lo recuerdan antes de cada búsqueda o lectura.
- El comando se ejecuta siempre como `python -m graphify ...` (el ejecutable `graphify` puede no estar en el PATH). Requiere `pip install graphifyy`.
- Si existe `graphify-out/graph.json`, **antes de buscar o leer código para responder una pregunta sobre el proyecto**, ejecuta `python -m graphify query "<pregunta>"`. Para relaciones, `python -m graphify path "<A>" "<B>"`; para un concepto, `python -m graphify explain "<concepto>"`. Lee los archivos solo en las líneas que el grafo haya señalado. Incluye esta norma en los prompts de los subagentes que exploren código.
- Lee `graphify-out/GRAPH_REPORT.md` solo para una visión general de la arquitectura.
- **Después de modificar código**, ejecuta `python -m graphify update .` para actualizar el grafo (análisis local, sin coste).
- `graphify-out/graph.json` se reescribe entero en cada actualización: un diff grande en una PR es normal.
- `.graphifyignore` impide que graphify lea `.env`, `vendor/`, `node_modules/` y las maquetas. No quites esas líneas.

## Comandos útiles
```bash
composer install && npm install
php artisan migrate --seed
composer run dev          # servidor + vite
php artisan test
composer audit            # avisos de seguridad de las dependencias
```

Después de cada `git pull`: `composer install`, `npm install` y `php artisan migrate`.
