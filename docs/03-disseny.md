# Diseño técnico de MesaYa

Cómo está construida la aplicación: arquitectura, base de datos, rutas y [diseño visual](#diseno-visual).

Estado a 05/12/2026: ramas 1 a 30 en `main` (hasta la PR #64).

---

## 1. Arquitectura

| Capa | Tecnología | Dónde está |
|---|---|---|
| Rutas | Laravel 13 | `routes/web.php` (aplicación) y `routes/auth.php` (login de Breeze) |
| Controladores | Uno por pantalla y rol | `app/Http/Controllers/{Admin,Camarero,Cocina,Cliente}/` |
| Validación | Form Requests | `app/Http/Requests/` |
| Lógica de negocio | Clases «acción» | `app/Acciones/` (`CrearPedido`, `DividirCuenta`, `PagarPedido`) |
| Modelos | Eloquent | `app/Models/` |
| Aislamiento | Trait con *global scope* | `app/Models/Concerns/PerteneceARestaurante.php` |
| Roles | Middleware `rol:...` | `app/Http/Middleware/ComprobarRol.php` |
| Suscripción | Middleware `suscripcion` (rama 24) | `app/Http/Middleware/ComprobarSuscripcion.php` |
| Vistas | Blade + Tailwind 3 + Alpine.js | `resources/views/` (componentes en `components/`) |
| JavaScript | Alpine, polling con `fetch` y Chart.js | `resources/js/` (`carrito.js`, `avisos-camarero.js`, `estadisticas.js`) |
| Base de datos | MySQL | `database/migrations/`, `database/seeders/` |

### Decisiones importantes

- **Aislamiento por restaurante.** Los modelos de negocio (`Categoria`, `Plato`, `Mesa`, `Pedido`, `Cuenta`, `SolicitudConfiguracion`) usan el trait `PerteneceARestaurante`: si hay alguien logueado, todas las consultas añaden `where restaurante_id = <el suyo>` y, al crear, se rellena solo. `LineaPedido` y `ParteCuenta` no tienen `restaurante_id`: quedan aisladas a través de su pedido o su cuenta.
- **Pantallas públicas del cliente.** Ahí no hay nadie logueado (o puede haber un admin de otro restaurante probando), así que el trait no sirve: se quita con `withoutGlobalScope('restaurante')` y se filtra **a mano** por el restaurante del slug de la URL (`Mesa::delQr()`).
- **Un solo sitio para las reglas de dinero y pedidos.** `CrearPedido` (comanda del camarero y autopedido) y `DividirCuenta` (reparto de la cuenta) trabajan dentro de transacciones: o se guarda todo, o nada.
- **Dinero en céntimos** (enteros) en todas las columnas `_centimos`.
- **Tiempo real con polling:** las pantallas de cocina, avisos del camarero y estado del pedido piden datos JSON cada ~5 s.
- **Estadísticas con consultas agregadas** (`App\Estadisticas\EstadisticasRestaurante`): un método por gráfico, cada uno con una consulta `SUM` / `COUNT` / `GROUP BY`. `pagos` no tiene `restaurante_id`, así que se llega al restaurante con `pagos → partes_cuenta → cuentas` y se filtra a mano por `cuentas.restaurante_id` (el global scope no actúa en consultas con `DB::table()` y joins). Ventas = pagos. Zona horaria `Europe/Madrid`.
- **Carrito del cliente en `localStorage`:** la base de datos no se toca hasta que se envía el pedido.
- **QR en PDF con página imprimible** (`/admin/mesas/imprimir` y «Guardar como PDF» del navegador), sin librerías de PDF.

---

## 2. Base de datos

### Diagrama entidad-relación

```mermaid
erDiagram
    restaurantes ||--o{ users : "tiene personal"
    restaurantes ||--o{ mesas : tiene
    restaurantes ||--o{ categorias : tiene
    restaurantes ||--o{ platos : tiene
    restaurantes ||--o{ pedidos : tiene
    restaurantes ||--o{ cuentas : tiene
    categorias ||--o{ platos : agrupa
    platos }o--o{ alergenos : "alergeno_plato"
    mesas ||--o{ pedidos : recibe
    users |o--o{ pedidos : "toma (camarero)"
    pedidos ||--|{ lineas_pedido : contiene
    platos ||--o{ lineas_pedido : "se pide en"
    mesas ||--o{ cuentas : "se cobra en"
    cuentas |o--o{ pedidos : incluye
    cuentas ||--|{ partes_cuenta : "se divide en"
    partes_cuenta ||--o{ pagos : "se paga con"
    users |o--o{ pagos : "cobra (camarero)"
    restaurantes ||--o{ dispositivos : empareja
    restaurantes ||--o| solicitudes_configuracion : contrata
    pedidos |o--o| partes_cuenta : "pagado al pedir"

    restaurantes {
        bigint id PK
        string nombre
        string slug UK
        string stripe_cliente_id "UK, nullable"
        string stripe_suscripcion_id "UK, nullable"
        string suscripcion_estado "pendiente|prueba|activa|impagada|cancelada"
        timestamp suscripcion_fin_en "nullable"
        timestamp prueba_empezada_en "nullable"
        string stripe_cobros_clave_publicable "nullable"
        text stripe_cobros_clave_secreta "cifrada, nullable"
        string stripe_cobros_final_clave "4 caracteres, nullable"
        timestamp stripe_cobros_comprobada_en "nullable"
    }
    users {
        bigint id PK
        string name
        string email "UK, nullable (camareros sin correo)"
        string password "nullable"
        string pin "cifrado, nullable (solo camareros)"
        enum rol "admin|camarero|cocina (cocina ya no se usa)"
        bigint restaurante_id FK
        bool puede_cambiar_restaurante "cuentas de desarrollador"
        timestamp primeros_pasos_vistos_en "nullable"
    }
    mesas {
        bigint id PK
        bigint restaurante_id FK
        smallint numero "único por restaurante"
        enum estado "libre|ocupada"
    }
    categorias {
        bigint id PK
        bigint restaurante_id FK
        string nombre "único por restaurante"
        int orden
    }
    platos {
        bigint id PK
        bigint restaurante_id FK
        bigint categoria_id FK
        string nombre
        text descripcion "nullable"
        int precio_centimos
        string foto "nullable"
        bool disponible
    }
    alergenos {
        bigint id PK
        string nombre UK
        string icono
    }
    pedidos {
        bigint id PK
        bigint restaurante_id FK
        bigint mesa_id FK
        bigint user_id FK "nullable: lo pide el cliente"
        bigint cuenta_id FK "nullable hasta dividir"
        enum estado "pendiente|preparando|listo|servido"
    }
    lineas_pedido {
        bigint id PK
        bigint pedido_id FK
        bigint plato_id FK
        int cantidad
        int precio_centimos "precio del momento"
        string notas "nullable"
    }
    cuentas {
        bigint id PK
        bigint restaurante_id FK
        bigint mesa_id FK
        int total_centimos
        enum estado "abierta|cerrada"
    }
    partes_cuenta {
        bigint id PK
        bigint cuenta_id FK
        bigint pedido_id FK "nullable: pedido pagado al pedir"
        tinyint persona "única por cuenta, nullable (pagado al pedir)"
        int importe_centimos
        enum metodo "tarjeta|efectivo, nullable"
        enum estado "pendiente|pendiente_efectivo|pagado"
    }
    pagos {
        bigint id PK
        bigint parte_cuenta_id FK
        bigint user_id FK "quién cobró, nullable"
        int importe_centimos
        enum metodo "tarjeta|efectivo"
        string referencia_stripe "única, nullable"
    }
    dispositivos {
        bigint id PK
        bigint restaurante_id FK
        enum tipo "cocina|camarero"
        string nombre
        string codigo_hash "UK, nullable"
        timestamp codigo_caduca_en "nullable"
        string token_hash "UK, nullable"
        timestamp emparejado_en "nullable"
        timestamp ultimo_uso_en "nullable"
    }
    solicitudes_configuracion {
        bigint id PK
        bigint restaurante_id FK "única"
        string estado "solicitada|en_curso|entregada"
        string telefono "con prefijo"
        string horario_preferido
        int importe_centimos
        string referencia_stripe UK
        timestamp pagada_en
    }
```

`restaurantes`, `users` y el resto de tablas tienen además las columnas de Laravel (`created_at`, `updated_at`…).

### Tablas

| Tabla | Modelo | Rama | Notas |
|---|---|---|---|
| `restaurantes` | `Restaurante` | 1 | El `slug` sale en la URL del QR, por eso es único. Rama 24: `stripe_cliente_id`, `stripe_suscripcion_id` (los dos únicos), `suscripcion_estado` y `suscripcion_fin_en` (próxima fecha de cobro). Estas columnas no están en `Fillable`: solo cambian con `activarSuscripcion()`, después de preguntar a Stripe. Rama 26: `stripe_cobros_clave_publicable`, `stripe_cobros_clave_secreta` (cifrada con el cast `encrypted` y oculta), `stripe_cobros_final_clave` y `stripe_cobros_comprobada_en`: la cuenta de Stripe con la que el restaurante cobra a sus clientes. Rama 27: `prueba_empezada_en` (una sola prueba gratuita por restaurante). |
| `users` | `User` | Laravel + 1 | Se añaden `rol` y `restaurante_id`, y después `pin`. Los camareros no tienen `email` ni `password` (son opcionales): entran con su PIN en un dispositivo. Ya no hay cuentas de cocina. Desde la rama 18 los crea el admin en Personal; el filtro por restaurante se escribe a mano (`Route::bind('empleado')` y `where`). No usa el trait (Laravel la consulta para saber quién está logueado). Rama 28: `primeros_pasos_vistos_en` (vacío = la guía de primeros pasos se abre sola en el panel). |
| `categorias` | `Categoria` | 3 | No se puede borrar si tiene platos. |
| `platos` | `Plato` | 3 | Foto en `storage/app/public/platos`. |
| `alergenos` | `Alergeno` | 3 | Los 14 legales, **comunes a todos los restaurantes** (sin `restaurante_id`). Los crea `AlergenosSeeder`. |
| `alergeno_plato` | *(pivote)* | 3 | Clave primaria doble (alergeno_id, plato_id). |
| `mesas` | `Mesa` | 4 | Número único por restaurante. |
| `pedidos` | `Pedido` | 5 | `user_id` vacío si pide el cliente. `cuenta_id` se añade en la rama 10. |
| `lineas_pedido` | `LineaPedido` | 5 | Guarda el precio del momento del pedido. |
| `cuentas` | `Cuenta` | 10 | Pasa a `cerrada` con `Cuenta::cerrar()`, que solo cierra si todas las partes están pagadas y no hay pedidos fuera de la cuenta (rama 12). |
| `partes_cuenta` | `ParteCuenta` | 10 | `metodo` vacío hasta pagar. Los cambios de estado solo se hacen con `pedirEfectivo()`, `confirmarEfectivo()` y `pagarConTarjeta()` (rama 12). |
| `dispositivos` | `Dispositivo` | PR #43 | Tablets y móviles del bar. Solo guarda **hashes** del código de emparejar (10 minutos, un solo uso) y del token de la cookie. `Dispositivo` extiende `Authenticatable`: las tablets de cocina «inician sesión» con el guard `dispositivo` (`config/auth.php`) y el middleware `IdentificarDispositivo`. No usa el trait (como `User`); el admin filtra a mano. |
| `solicitudes_configuracion` | `SolicitudConfiguracion` | 29 | Configuración asistida (pago único). Una por restaurante (`restaurante_id` único), con el trait. `estado`: `solicitada` → `en_curso` → `entregada`; `telefono`, `horario_preferido`, `importe_centimos`, `referencia_stripe` (única) y `pagada_en`. Solo se crea cuando Stripe confirma el pago. |
| `pagos` | `Pago` | 11 | `user_id`: el camarero que cobró (vacío si pagó el cliente con Stripe). Sin `restaurante_id`: queda aislada por parte → cuenta. `referencia_stripe` es el id de la sesión de Stripe Checkout y es **única** (la misma sesión no se registra dos veces). No se puede borrar una parte con pagos. |

### Estados y reglas

- **Pedido:** `pendiente` → `preparando` → `listo` → `servido`. Solo se avanza un paso cada vez (`Pedido::cambiarEstado()`); **no se puede saltar de `pendiente` a `listo`**.
- **Mesa:** `libre` → `ocupada` al hacer el primer pedido → `libre` cuando el camarero cierra la cuenta (botón «Cerrar mesa y liberar», rama 12).
- **Suscripción del restaurante (rama 24):** `pendiente` (dado de alta, sin pagar) → `prueba` (rama 27: días gratis, `trialing` en Stripe) → `activa` (Stripe ha confirmado el pago) → `impagada` / `cancelada` (avisos del webhook `/stripe/webhook`: `invoice.payment_failed`, `customer.subscription.updated` y `.deleted`; rama 24b). Solo `prueba` y `activa` dejan usar la app: el middleware `suscripcion` manda al admin a «Tu suscripción» y a camarero, cocina y QR les enseña «Restaurante no disponible» (403). Los desarrolladores no se bloquean.
- **Parte de la cuenta:** `pendiente` → `pagado` (tarjeta) o `pendiente` → `pendiente_efectivo` → `pagado` (efectivo). El cliente solo puede llegar a `pendiente_efectivo`; el `pagado` en efectivo lo pone el camarero. Si el camarero cobra en efectivo en la mesa sin que el cliente haya elegido nada (`cobrarEfectivoEnMesa()`), hace los dos pasos seguidos. El TPV del bar (`pagarConTpv()`) va de `pendiente` a `pagado` con `metodo = tarjeta` y un `Pago` **sin** `referencia_stripe`: así se distingue de Stripe. Una parte pagada no se vuelve a cobrar.
- **Pedidos después de dividir:** si la cuenta ya tiene pagos, `DividirCuenta` solo divide lo nuevo y añade partes detrás de las que había (personas 4, 5…). Mientras haya pedidos fuera de la cuenta, la mesa no se puede cerrar.
- **Reparto a partes iguales:** división entera y el céntimo que sobra a la primera parte. Ejemplo: 31,00 € entre 3 → 10,34 + 10,33 + 10,33.
- **La suma de las partes es siempre exactamente el total** (`DividirCuenta` lo comprueba antes de guardar).

---

## 3. Rutas

### Públicas (sin login)

Desde la rama 24, las rutas `/r/{slug}/…` llevan el middleware `suscripcion`, menos las dos vueltas de Stripe (`cliente.pedido.pagado` y `cliente.pago.exito`): un pago ya hecho se registra siempre.

| Método | URL | Nombre | Qué hace |
|---|---|---|---|
| GET | `/` | `inicio` | Página de inicio pública de MesaYa (rama 16) |
| GET | `/privacidad` · `/cookies` | `legal.privacidad` · `legal.cookies` | Páginas legales simples (rama 16) |
| POST | `/stripe/webhook` | `stripe.webhook` | Avisos de Stripe sobre la suscripción (rama 24b). Sin CSRF: se comprueba la firma con `STRIPE_WEBHOOK_SECRET`. Firma mala → 400 |
| GET · POST | `/registro` | `registro` · `registro.guardar` | Alta de un restaurante nuevo (rama 24, solo sin sesión, POST máx. 5/min): crea el restaurante y su admin, inicia sesión y va a pagar la suscripción a Stripe |
| GET | `/r/{slug}/mesa/{numero}` | `cliente.carta` | Carta del QR (solo platos disponibles) |
| GET | `/r/{slug}/mesa/{numero}/pedido` | `cliente.pedido` | «Mi pedido» (carrito) |
| POST | `/r/{slug}/mesa/{numero}/pedido` | `cliente.pedido.enviar` | Abre el pago con Stripe del pedido (máx. 10/min). Rama 15 |
| GET | `/r/{slug}/mesa/{numero}/pedido/pagado` | `cliente.pedido.pagado` | Vuelta de Stripe: si está pagado, crea el pedido (llega a cocina) y su parte pagada en la cuenta |
| GET | `/r/{slug}/mesa/{numero}/pedido/cancelado` | `cliente.pedido.cancelado` | Vuelta de Stripe sin pagar: no se crea nada |
| GET | `/r/{slug}/mesa/{numero}/estado` | `cliente.estado` | Estado de los pedidos del cliente |
| GET | `/r/{slug}/mesa/{numero}/estado/datos` | `cliente.estado.datos` | JSON para el polling |
| GET | `/r/{slug}/mesa/{numero}/cuenta` | `cliente.cuenta` | Ver y dividir la cuenta |
| POST | `/r/{slug}/mesa/{numero}/cuenta` | `cliente.cuenta.dividir` | Divide la cuenta (máx. 20/min) |
| GET | `/r/{slug}/mesa/{numero}/cuenta/partes/{parte}/tarjeta` | `cliente.pago.tarjeta` | Resumen de la parte antes de pagar con tarjeta |
| POST | `/r/{slug}/mesa/{numero}/cuenta/partes/{parte}/tarjeta` | `cliente.pago.pagar` | Crea la sesión de Stripe Checkout y redirige a Stripe (máx. 10/min) |
| GET | `/r/{slug}/mesa/{numero}/cuenta/partes/{parte}/pagado` | `cliente.pago.exito` | Vuelta de Stripe: consulta la sesión y, si está pagada, guarda el pago |
| GET | `/r/{slug}/mesa/{numero}/cuenta/partes/{parte}/cancelado` | `cliente.pago.cancelado` | Vuelta de Stripe sin pagar: la parte sigue pendiente |
| POST | `/r/{slug}/mesa/{numero}/cuenta/partes/{parte}/efectivo` | `cliente.pago.efectivo.elegir` | El cliente elige efectivo: `pendiente` → `pendiente_efectivo` (máx. 10/min) |
| GET | `/r/{slug}/mesa/{numero}/cuenta/partes/{parte}/efectivo` | `cliente.pago.efectivo` | Pantalla «Avisa al camarero, vendrá a cobrarte» |

### Admin (`auth` + `rol:admin`)

Todas llevan también `suscripcion` (rama 24) menos las de `/admin/suscripcion…`, que son adonde se manda al admin cuando no está activa, y `admin.primeros-pasos`. Máximo 10 por minuto en `admin.suscripcion.pagar`, `admin.suscripcion.portal` y `admin.configuracion-asistida.contratar`.

| Método | URL | Nombre |
|---|---|---|
| GET | `/panel` | `panel` (panel del admin, rama 17) |
| GET | `/dashboard` | — (redirige a `/panel`) |
| POST | `/panel/restaurante` | `panel.restaurante` (cambiar de restaurante: solo desarrolladores; el resto recibe 403) |
| GET | `/admin/carta` | `admin.carta` |
| GET · POST | `/admin/carta/platos/crear` · `/admin/carta/platos` | `admin.carta.crear` · `admin.carta.guardar` |
| GET · PUT · DELETE | `/admin/carta/platos/{plato}/editar` · `/admin/carta/platos/{plato}` | `admin.carta.editar` · `.actualizar` · `.borrar` |
| PATCH | `/admin/carta/platos/{plato}/disponibilidad` | `admin.carta.disponibilidad` |
| GET · POST · PUT · DELETE | `/admin/carta/categorias[/{categoria}]` | `admin.carta.categorias[.guardar/.actualizar/.borrar]` |
| GET | `/admin/alergenos` | `admin.alergenos` |
| GET | `/admin/estadisticas` | `admin.estadisticas` |
| GET · POST · PUT · DELETE | `/admin/mesas[/crear, /{mesa}, /{mesa}/editar]` | `admin.mesas[.crear/.guardar/.editar/.actualizar/.borrar]` |
| GET | `/admin/mesas/imprimir` | `admin.mesas.imprimir` |
| GET · POST | `/admin/dispositivos` | `admin.dispositivos` · `admin.dispositivos.guardar` (emparejar: tipo y nombre → código) |
| POST · DELETE | `/admin/dispositivos/{dispositivo}/codigo` · `/admin/dispositivos/{dispositivo}` | `admin.dispositivos.codigo` (código nuevo) · `admin.dispositivos.borrar` (desvincular). `{dispositivo}` se busca con `Route::bind` filtrando por el restaurante del admin |
| GET · POST | `/admin/suscripcion` · `/admin/suscripcion/pagar` | `admin.suscripcion` · `admin.suscripcion.pagar` (rama 24). El restaurante es siempre el del admin logueado |
| GET | `/admin/suscripcion/pagada` · `/admin/suscripcion/cancelada` | `admin.suscripcion.exito` (consulta la sesión en Stripe y solo activa si está pagada y es de este restaurante) · `admin.suscripcion.cancelada` |
| POST | `/admin/suscripcion/portal` | `admin.suscripcion.portal` (portal de cliente de Stripe) |
| GET · PUT · DELETE | `/admin/integraciones` · `/admin/integraciones/stripe` | `admin.integraciones` · `admin.integraciones.stripe.guardar` · `.quitar` (rama 26: claves de Stripe del restaurante, solo de test) |
| POST | `/admin/primeros-pasos` | `admin.primeros-pasos` (rama 28: marca la guía como vista para el usuario logueado) |
| GET · POST | `/admin/configuracion-asistida` | `admin.configuracion-asistida` · `.contratar` (rama 29: Checkout de pago único con la cuenta de la plataforma) |
| GET | `/admin/configuracion-asistida/pagada` · `/cancelada` | `admin.configuracion-asistida.exito` (solo crea la solicitud si Stripe confirma el pago) · `.cancelada` |
| GET · PATCH | `/admin/configuraciones-asistidas[/{solicitud}]` | `admin.configuraciones-asistidas` · `.actualizar` (rama 29: solo desarrolladores; cambiar el estado) |
| GET · POST · PUT · DELETE | `/admin/personal[/crear, /{empleado}, /{empleado}/editar]` | `admin.personal[.crear/.guardar/.editar/.actualizar/.borrar]` (rama 18). `{empleado}` se busca con `Route::bind` filtrando por el restaurante del admin: el de otro restaurante da 404 |

### Dispositivos (sin login)

| Método | URL | Nombre |
|---|---|---|
| GET | `/dispositivo` | `dispositivo`: sin emparejar, pide el código; de cocina, va al tablero; de camarero, lista de nombres y PIN |
| POST | `/dispositivo/emparejar` | `dispositivo.emparejar` (`throttle:5,1`) |
| POST | `/dispositivo/entrar` | `dispositivo.entrar` (`throttle:30,1`): nombre + PIN de un camarero (5 fallos → esperar un minuto) |
| POST | `/dispositivo/salir` | `dispositivo.salir`: «Cambiar de camarero» |

### Camarero (`dispositivo` + `auth` + `rol:camarero` + `suscripcion`)

| Método | URL | Nombre |
|---|---|---|
| GET | `/camarero/mesas` | `camarero.mesas` |
| GET · POST | `/camarero/mesas/{mesa}/comanda` | `camarero.comanda.crear` · `camarero.comanda.guardar` |
| GET | `/camarero/avisos` · `/camarero/avisos/datos` | `camarero.avisos` · `camarero.avisos.datos` |
| PATCH | `/camarero/avisos/{pedido}/servido` | `camarero.avisos.servido` |
| GET | `/camarero/mesas/{mesa}` | `camarero.mesas.detalle` |
| PATCH | `/camarero/mesas/{mesa}/partes/{parte}/cobrar` | `camarero.mesas.cobrar` |
| POST | `/camarero/mesas/{mesa}/cerrar` | `camarero.mesas.cerrar` |
| POST | `/camarero/mesas/{mesa}/dividir` | `camarero.mesas.dividir` |
| GET | `/camarero/cobros` | `camarero.cobros` |

### Cocina (`dispositivo` + `auth` + `rol:cocina` + `suscripcion`)

| Método | URL | Nombre |
|---|---|---|
| GET | `/cocina/pedidos` · `/cocina/pedidos/datos` | `cocina.pedidos` · `cocina.pedidos.datos` |
| PATCH | `/cocina/pedidos/{pedido}/estado` | `cocina.pedidos.estado` |

### Acceso y perfil

| Método | URL | Nombre | Middleware |
|---|---|---|---|
| GET · POST | `/login` | `login` | `guest` |
| GET · POST | `/forgot-password` | `password.request` · `password.email` | `guest` |
| GET · POST | `/reset-password/{token}` · `/reset-password` | `password.reset` · `password.store` | `guest` |
| POST | `/logout` | `logout` | `auth` |
| PUT | `/password` | `password.update` | `auth` |
| GET · POST | `/confirm-password` | `password.confirm` | `auth` |
| GET | `/verify-email` | `verification.notice` | `auth` |
| GET | `/verify-email/{id}/{hash}` | `verification.verify` | `auth`, `signed`, `throttle:6,1` |
| POST | `/email/verification-notification` | `verification.send` | `auth`, `throttle:6,1` |
| GET · PATCH | `/perfil` | `perfil.editar` · `perfil.actualizar` | `auth`, `rol:admin` (`/profile` redirige) |

Son las rutas de Breeze, traducidas. Los camareros no tienen correo ni contraseña, así que no pueden usar `/login`. Las de verificación de correo vienen de Breeze y la aplicación no las usa (`User` no implementa `MustVerifyEmail`). **No hay registro del personal** (`/register` da 404): las cuentas las crea el admin. El alta de un restaurante nuevo es `/registro` (rama 24).

> Los desarrolladores (admins con `puede_cambiar_restaurante`) pasan siempre el middleware `rol:...`, así que también entran en las pantallas de camarero y cocina. El admin de un restaurante, no.

---

## 4. Estructura de carpetas (lo nuestro)

```
app/
  Acciones/             CrearPedido, DividirCuenta, PagarPedido
  Servicios/            PasarelaStripe (único sitio que habla con Stripe)
  Estadisticas/         EstadisticasRestaurante (cálculos de las estadísticas)
  Http/Controllers/     Admin/, Camarero/, Cocina/, Cliente/
  Http/Middleware/      ComprobarRol, IdentificarDispositivo, ComprobarSuscripcion
  Http/Requests/        validación de cada formulario
  Mail/                 ConfiguracionAsistidaContratada (aviso al equipo)
  Models/               modelos + Concerns/PerteneceARestaurante
  View/Components/      AppLayout, GuestLayout (de Breeze)
database/
  factories/            datos falsos para los tests
  migrations/           tablas y cambios de columnas
  seeders/              Restaurantes, UsuariosAdmin, Alergenos, Carta, Mesas,
                        VentasDemo, PedidosEnCurso, RestaurantePrueba
lang/es/                textos de validación, acceso y primeros pasos
resources/
  css/app.css           Tailwind, fuentes locales y escala de tamaños
  js/                   app.js, carrito.js, avisos-camarero.js, estadisticas.js
  views/                admin/, auth/, camarero/, cliente/, cocina/, correos/,
                        dispositivo/, layouts/, legal/, profile/, components/
tests/
  Feature/              un archivo por funcionalidad
  Unit/                 reparto de la cuenta
```

---

<a id="diseno-visual"></a>

## 5. Diseño visual

La web sigue el sistema **«Comanda impresa»**: se parece a lo que se usa de verdad en un bar, la comanda y el ticket impresos. Tinta casi negra sobre papel, cifras en letra de máquina y un solo color de acento.

**Por qué:** las primeras maquetas tenían rasgos típicos de una web hecha con IA (portada centrada con un brillo, etiquetas en forma de pastilla, iconos en cuadraditos de color, tarjetas iguales en fila) y la jerarquía era plana: todo pesaba lo mismo.

**La referencia que manda es [`docs/design/DesignFrontend/DESIGN.md`](design/DesignFrontend/DESIGN.md)** (colores, tipografía, medidas y componentes). Las normas principales:

- Un solo botón naranja por pantalla.
- Un dato principal por pantalla, en grande.
- Listas en filas separadas por líneas, no en tarjetas apiladas.
- Los estados, con un punto y una palabra: el color nunca va solo.
- Cifras de ticket (precios, totales, mesas, horas) en `font-mono`.
- Los colores se definen solo en `tailwind.config.js`.
- Sin iconos decorativos, pastillas ni degradados.

### Historia del diseño

| Rama | PR | Qué cambió | Por qué se ve mejor |
|---|---|---|---|
| 2 · `feature/diseno-base` | [#7](https://github.com/K1rb1-30/ProyectoIA_APPWeb/pull/7) | Primer diseño, con las maquetas de Google Stitch: colores, fuente Inter, componentes Blade y layouts por rol | Todas las pantallas pasaron a compartir los mismos botones, campos y colores, en lugar del aspecto de serie de Breeze |
| 19 · `feature/rediseno-base` | [#31](https://github.com/K1rb1-30/ProyectoIA_APPWeb/pull/31) | Nace «Comanda impresa»: papel y tinta, naranja «pimentón», Schibsted Grotesk e IBM Plex Mono, radios pequeños y sombras casi invisibles | El naranja del botón pasa a leerse bien (contraste 5,2:1 con texto blanco; antes 2,8:1) y los títulos se distinguen del texto |
| 20 · `feature/rediseno-cocina-camarero` | [#33](https://github.com/K1rb1-30/ProyectoIA_APPWeb/pull/33) | Cocina con columnas y tickets, tiempo en rojo a partir de 10 minutos; camarero con listas en filas y «Falta por cobrar» como dato principal | Lo urgente se ve de un vistazo |
| 21 · `feature/rediseno-publico` | [#34](https://github.com/K1rb1-30/ProyectoIA_APPWeb/pull/34) | Portada alineada a la izquierda con una comanda de ejemplo, acceso y páginas legales sin degradados ni brillos | La portada enseña el producto en vez de adornos |
| 22 · `feature/rediseno-admin` | [#35](https://github.com/K1rb1-30/ProyectoIA_APPWeb/pull/35) | Menú lateral solo con texto, ventas del día en grande, tablas y filas en lugar de tarjetas, sin iconos | Hay jerarquía: la cifra que importa destaca sobre las demás |
| 23 · `feature/rediseno-cliente` | [#36](https://github.com/K1rb1-30/ProyectoIA_APPWeb/pull/36) | Carta como una carta impresa (línea de puntos hasta el precio), pedido y cuenta en filas, importes en letra de ticket | En el móvil se lee antes qué es cada cosa y cuánto cuesta |
| 30 · `feature/rediseno-v2` | [#64](https://github.com/K1rb1-30/ProyectoIA_APPWeb/pull/64) | Versión 2: escala de tamaños de Fibonacci, colores de éxito, aviso e información, sombra de «tecla» en el botón principal, avisos como franja con punto y navegación solo con texto | Nunca hay dos tamaños casi iguales, cada estado tiene siempre el mismo color y el botón principal se reconoce |

### Antes y después

La portada «antes» es la **maqueta de Stitch** (rama 2). La carta y la cocina «antes» son capturas de la **primera versión de «Comanda impresa»** (ramas 19 a 23, 01/12/2026). El «después» es la versión 2.

| Pantalla | Antes | Después |
|---|---|---|
| Portada | <img src="capturas/antes/inicio.png" width="360" alt="Maqueta de Stitch de la portada"> | <img src="capturas/inicio.png" width="360" alt="Portada actual"> |
| Carta del cliente | <img src="capturas/antes/cliente-carta.png" width="220" alt="Carta del cliente, primera versión de Comanda impresa"> | <img src="capturas/cliente-carta.png" width="220" alt="Carta del cliente actual"> |
| Cocina | <img src="capturas/antes/cocina-tablero.png" width="360" alt="Tablero de cocina, primera versión de Comanda impresa"> | <img src="capturas/cocina-tablero.png" width="360" alt="Tablero de cocina actual"> |

### Componentes (`resources/views/components/`)

| Componente | Para qué sirve |
|---|---|
| `x-layouts.base` | Esqueleto HTML común a todas las pantallas |
| `x-layouts.publico` · `.admin` · `.camarero` · `.cocina` · `.cliente` | Marco de cada rol: cabecera, menú y pie |
| `x-boton-primario` | La acción principal de la pantalla (naranja) |
| `x-boton-secundario` | Las demás acciones (borde de tinta) |
| `x-boton-peligro` | Borrar |
| `x-boton-acceso` | «Acceso del personal» o «Ir a mi pantalla» en las páginas públicas |
| `x-campo-texto` | Campo de formulario con etiqueta y errores |
| `x-errores-campo` | Errores de un `select` o `textarea` |
| `x-chip-estado` | Estado con punto y palabra |
| `x-aviso` | Franja de error, aviso o éxito |
| `x-mensajes-sesion` | Mensajes que deja el controlador tras una acción |
| `x-auth-session-status` | Mensaje de las pantallas de acceso |
| `x-badge-alergeno` | Etiqueta de un alérgeno |
| `x-precio` | Céntimos a `12,50 €` |
| `x-tarjeta` | Superficie blanca para agrupar |
| `x-logo` | Logotipo |
| `x-icono` | Icono de Material Symbols, solo dentro de controles |
| `x-qr-mesa` | El QR de una mesa en SVG |
| `x-pasos-alta` | Pasos del alta de un restaurante |
| `x-modal` | Ventana emergente (de Breeze) |
| `x-modal-primeros-pasos` | La guía de primeros pasos |
| `x-pagina-legal` | Marco de privacidad y cookies |
| `x-estadisticas-vacio` | Texto cuando un gráfico no tiene datos |
| `x-selector-restaurante` · `x-selector-vista` | Cambiar de restaurante y «Ver como» (desarrolladores) |
