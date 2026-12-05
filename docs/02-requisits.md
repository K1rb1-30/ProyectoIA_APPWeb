# Requisitos de MesaYa

Requisitos funcionales (RF) y no funcionales (RNF) de la aplicación. Salen de la propuesta (`01-proposta.md`) y de las reglas de `CLAUDE.md`.

**Estado** (05/12/2026): ✅ hecho y en `main` · ⏳ pendiente (se indica la rama del plan que lo hará).

**Prioridad:** 🟢 MVP (v0.1) · 🔵 entrega final (v1.0) · 🟣 extra (solo si sobra tiempo).

---

## 1. Requisitos funcionales

### Acceso, roles y restaurantes

| ID | Requisito | Rol | Prioridad | Estado |
|---|---|---|---|---|
| RF1 | Los administradores entran con correo y contraseña; los camareros, con su nombre y su PIN en un dispositivo emparejado (RF36); la cocina, con su tablet emparejada. No hay registro público de personal: las cuentas las crea el admin del restaurante. Lo único público es el alta de un restaurante nuevo (RF38). | Todos | 🟢 | ✅ PR #4, #43, #44 |
| RF2 | Hay dos roles con cuenta: `admin` y `camarero` (la cocina entra como dispositivo). Cada uno solo entra en sus pantallas. Las cuentas de desarrollador (equipo y profesor, admins con la marca `puede_cambiar_restaurante`) pueden entrar en todas. | Todos | 🟢 | ✅ PR #8, #11 |
| RF3 | Después del login, cada rol va a su pantalla: admin → panel, camarero → mesas, cocina → pedidos. | Todos | 🟢 | ✅ PR #8 |
| RF4 | Multi-restaurante: cada usuario pertenece a un restaurante y **solo ve y modifica los datos de su restaurante**. | Todos | 🟢 | ✅ PR #8 |
| RF5 | Los desarrolladores pueden cambiar de restaurante y de vista («Ver como») a camarero, cocina o cliente sin cerrar sesión. El admin de un restaurante no. | Desarrollador | — | ✅ PR #11, #13, #39 |
| RF35 | *(Añadido en la rama 18, no estaba en la propuesta.)* El admin crea, edita y borra las cuentas de su personal en `/admin/personal`: administradores (nombre, correo y contraseña) y camareros (nombre y PIN, ver RF37). El correo es único en toda la aplicación; al editar, la contraseña o el PIN vacíos no cambian, y al cambiarlos se cierran las sesiones abiertas de esa persona. El admin no puede borrarse ni quitarse su rol, y el restaurante nunca se queda sin admin. Nadie puede borrar su propia cuenta desde `/perfil`. Las cuentas del equipo y del profesor (las que cambian de restaurante) no salen en Personal ni cuentan como admin del restaurante. Al borrar un empleado, sus pedidos se conservan sin quién los tomó. | Admin | 🔵 | ✅ PR #30 |
| RF36 | *(Añadido después de la v1.0.)* El admin empareja los **dispositivos** del bar en «Dispositivos»: elige cocina o camarero y le sale un código de 6 caracteres que caduca a los 10 minutos y sirve una vez. Se escribe en `/dispositivo` y el dispositivo queda vinculado con una cookie. Las **tablets de cocina** entran directas al tablero, sin cuenta (puede haber varias). En un **dispositivo de camarero**, cada camarero toca su nombre y escribe su **PIN de 4 cifras** (5 fallos y hay que esperar un minuto). Al desvincular un dispositivo deja de entrar. | Admin, Camarero, Cocina | 🔵 | ✅ PR #43, #44 |
| RF37 | *(Añadido después de la v1.0.)* Los camareros no tienen correo ni contraseña: el admin los crea en Personal con su nombre y su PIN. Todos ven todas las mesas; cada pedido guarda quién lo tomó y cada pago, **quién lo cobró** («cobró Ana» en Cobros y en el detalle de la mesa). | Admin, Camarero | 🔵 | ✅ PR #44, #45 |

### Carta y alérgenos (admin)

| ID | Requisito | Rol | Prioridad | Estado |
|---|---|---|---|---|
| RF6 | Crear, editar y borrar categorías de la carta, con un orden. No se puede borrar una categoría con platos. | Admin | 🟢 | ✅ PR #10 |
| RF7 | Crear, editar y borrar platos con nombre, descripción, categoría, precio y foto. | Admin | 🟢 | ✅ PR #10 |
| RF8 | Marcar un plato como disponible o agotado con un interruptor. | Admin | 🟢 | ✅ PR #10 |
| RF9 | Indicar en cada plato cuáles de los **14 alérgenos legales** (Reglamento UE 1169/2011) contiene, y consultar la lista. | Admin | 🟢 | ✅ PR #10 |

### Mesas y QR (admin)

| ID | Requisito | Rol | Prioridad | Estado |
|---|---|---|---|---|
| RF10 | Crear, editar y borrar mesas. El número no se repite dentro de un restaurante. | Admin | 🟢 | ✅ PR #12 |
| RF11 | Cada mesa tiene un QR fijo que apunta a `/r/{slug}/mesa/{numero}`. Se pueden imprimir o guardar en PDF desde una página imprimible. | Admin | 🟢 | ✅ PR #12 |

### Comandas, cocina y avisos (personal)

| ID | Requisito | Rol | Prioridad | Estado |
|---|---|---|---|---|
| RF12 | El camarero ve las mesas con su estado (libre / ocupada). | Camarero | 🟢 | ✅ PR #14 |
| RF13 | El camarero toma una comanda: elige mesa, platos disponibles, cantidades y notas. La mesa pasa a ocupada. | Camarero | 🟢 | ✅ PR #14 |
| RF14 | La cocina ve los pedidos en columnas por estado y se refrescan solos cada ~5 s. | Cocina | 🟢 | ✅ PR #15 |
| RF15 | La cocina cambia el estado del pedido: `pendiente` → `preparando` → `listo`. **No se puede saltar de `pendiente` a `listo`.** | Cocina | 🟢 | ✅ PR #15 |
| RF16 | El camarero recibe un aviso cuando un pedido está listo y lo marca como `servido`. | Camarero | 🟢 | ✅ PR #17 |

### Cliente por QR (sin login)

| ID | Requisito | Rol | Prioridad | Estado |
|---|---|---|---|---|
| RF17 | Al escanear el QR, el cliente ve la carta de ese restaurante con alérgenos y precios. **Los platos agotados no aparecen.** | Cliente | 🔵 | ✅ PR #13 |
| RF18 | El cliente añade platos a un carrito, escribe notas y envía el pedido a cocina. No se puede pedir un plato agotado. **Desde la rama 15, el pedido se paga con tarjeta al hacerlo** y no llega a cocina hasta que Stripe confirma el pago; lo pagado sale en la cuenta como ya pagado. Para pagar en efectivo, el cliente llama al camarero. | Cliente | 🔵 | ✅ PR #16, #28 |
| RF19 | El cliente sigue el estado de sus pedidos en directo (polling cada 5 s). Solo ve los pedidos que ha hecho desde su móvil. | Cliente | 🔵 | ✅ PR #16 |
| RF20 | El cliente pide la cuenta y la divide **a partes iguales** (el céntimo que sobra va a la primera parte) o **por platos**. Por platos, cada plato va a una persona o a **«Todos»** (se reparte a partes iguales), y una línea con varias unidades (2× Café) se puede separar para que cada unidad la pague una persona distinta. La suma de las partes es siempre exactamente el total. | Cliente | 🔵 | ✅ PR #19, #24, #42 |
| RF21 | Cada persona paga su parte con tarjeta (Stripe en **modo test**). | Cliente | 🔵 | ✅ PR #21 |
| RF22 | Cada persona puede elegir pagar en efectivo; la parte queda `pendiente_efectivo` hasta que el camarero confirma el cobro. | Cliente, camarero | 🔵 | ✅ PR #22 |
| RF23 | La mesa solo se cierra (vuelve a `libre`) cuando todas las partes de la cuenta están pagadas. | Camarero | 🔵 | ✅ PR #22 |
| RF30 | *(Añadido en la rama 12, no estaba en la propuesta.)* Si nadie pide la cuenta desde el QR, o hay pedidos hechos después de dividir, el camarero la divide a partes iguales desde el detalle de la mesa. | Camarero | 🔵 | ✅ PR #22 |
| RF31 | *(Añadido en la rama 12.)* El camarero cobra una parte en la mesa en efectivo (con el cálculo del cambio, que no se guarda) o con el TPV del bar (pago con tarjeta sin referencia de Stripe). | Camarero | 🔵 | ✅ PR #22 |
| RF32 | *(Añadido en la rama 12.)* Pestaña «Cobros» del camarero: partes que esperan cobro en efectivo y lo cobrado hoy (efectivo, Stripe y TPV). | Camarero | 🔵 | ✅ PR #22 |

### Estadísticas (admin)

| ID | Requisito | Rol | Prioridad | Estado |
|---|---|---|---|---|
| RF24 | El admin ve las ventas por día, los platos más pedidos y la proporción tarjeta / efectivo (Chart.js). | Admin | 🔵 | ✅ PR #25 |

### Panel del administrador

| ID | Requisito | Rol | Prioridad | Estado |
|---|---|---|---|---|
| RF34 | *(Añadido en la rama 17, no estaba en la propuesta.)* Panel principal del admin en `/panel` (antes `/dashboard`, que ahora redirige): nombre del restaurante; ventas, pedidos y ticket medio de hoy; mesas libres y ocupadas con su cuadrícula; número de platos y de agotados con unos pocos platos y su interruptor de disponible; pedidos sin servir por estado. Solo datos reales del propio restaurante y mensajes en lugar de huecos si todavía no hay datos. | Admin | 🔵 | ✅ PR #29 |

### Página pública

| ID | Requisito | Rol | Prioridad | Estado |
|---|---|---|---|---|
| RF33 | *(Añadido en la rama 16, no estaba en la propuesta.)* Página de inicio pública en `/` que explica qué hace MesaYa (solo funciones reales), con «Acceso del personal» al login o a la pantalla de cada rol si ya hay sesión, y páginas simples de privacidad y cookies. | Todos | 🔵 | ✅ PR #26 |

### Suscripción y alta de restaurantes (SaaS)

| ID | Requisito | Rol | Prioridad | Estado |
|---|---|---|---|---|
| RF38 | *(Añadido en la rama 24.)* Un restaurante nuevo se da de alta solo en `/registro` (nombre del restaurante y datos del admin) y paga una **suscripción mensual** con Stripe Checkout en modo test. El precio sale de `config`. Solo puede usar la aplicación con la suscripción en prueba o activa; si no, el admin va a «Suscripción» y el personal y el QR ven «Restaurante no disponible». Los desarrolladores no se bloquean nunca. | Admin | 🔵 | ✅ PR #46, #49 |
| RF39 | *(Añadido en la rama 24b.)* Los impagos, las cancelaciones y las renovaciones llegan por un **webhook firmado** (`/stripe/webhook`). Una suscripción impagada se reactiva desde el portal de cliente de Stripe, sin crear otra. | Admin | 🔵 | ✅ PR #47, #48 |
| RF40 | *(Añadido en la rama 26.)* Cada restaurante cobra a sus clientes con **su propia cuenta de Stripe**: el admin pega sus claves de test en «Integraciones» (la secreta se guarda cifrada y nunca se enseña). Sin Stripe configurado, solo se paga en efectivo. | Admin, Cliente | 🔵 | ✅ PR #50 |
| RF41 | *(Añadido en la rama 27.)* **Prueba gratuita** de unos días (de `config`) al darse de alta. Stripe cobra la primera cuota al acabar. Solo una prueba por restaurante. | Admin | 🔵 | ✅ PR #51 |
| RF42 | *(Añadido en la rama 28.)* **Guía de primeros pasos**: se abre sola la primera vez que el admin entra en su panel y se puede volver a abrir desde el menú. | Admin | 🔵 | ✅ PR #52 |
| RF43 | *(Añadido en la rama 29.)* **Configuración asistida**: servicio de pago único para que el equipo de MesaYa prepare el restaurante. El admin lo contrata desde el panel y los desarrolladores siguen las solicitudes en «Config. asistidas». | Admin, Desarrollador | 🔵 | ✅ PR #53 |

### Extras (🟣, solo si sobra tiempo)

| ID | Requisito | Estado |
|---|---|---|
| RF25 | Reserva de mesa (día, hora y número de personas). | No empezado |
| RF26 | Reserva con el plato ya elegido. | No empezado |
| RF27 | Plano visual de las mesas. | No empezado |
| RF28 | Ticket descargable en PDF. | No empezado |
| RF29 | Modo oscuro en la pantalla de cocina. | No empezado |

---

## 2. Requisitos no funcionales

| ID | Requisito | Cómo se cumple |
|---|---|---|
| RNF1 | **Aislamiento entre restaurantes:** el restaurante A nunca ve ni toca datos del B. | Trait `PerteneceARestaurante` (global scope) en los modelos de negocio; en las pantallas públicas se filtra a mano por el restaurante del slug. Golden test nº 6. |
| RNF2 | **Dinero en céntimos** (enteros), nunca en decimales. | Columnas `_centimos`; en la web se muestra como `12,50 €` con el componente `<x-precio>`. |
| RNF3 | **Precio congelado:** un cambio de carta no altera los pedidos ya hechos. | `lineas_pedido.precio_centimos` copia el precio en el momento del pedido. |
| RNF4 | **Seguridad de secretos:** ninguna clave ni contraseña en el código. | Todo en `.env` (no se sube a Git); `.env.example` solo con valores de ejemplo. Stripe siempre en modo test (se rechazan las claves `_live_`). Las claves de Stripe de cada restaurante se guardan cifradas; PIN, contraseñas y códigos de dispositivo, solo como hash. |
| RNF5 | **Pantallas públicas protegidas contra abusos.** | Límite de envíos por minuto (`throttle`) en el pedido y en la cuenta del cliente, en el alta de restaurantes, al emparejar un dispositivo y en el PIN del camarero (5 fallos → un minuto de espera). |
| RNF6 | **Todo en castellano:** textos de la web, base de datos, código, commits y documentación. | Traducciones en `lang/es/`; identificadores sin tildes ni ñ. |
| RNF7 | **Móvil primero** para cliente y camarero; tablet horizontal para cocina; escritorio para admin. Botones de al menos 48 px de alto. | Layouts y componentes según `docs/design/DesignFrontend/DESIGN.md`. |
| RNF8 | **Tiempo real sencillo:** sin WebSockets. | Polling con JavaScript cada ~5 s. |
| RNF9 | **La demo no depende de internet** para las fuentes e iconos. | Schibsted Grotesk, IBM Plex Mono y Material Symbols se sirven en local (paquetes npm). |
| RNF10 | **MySQL siempre**, en local y en producción, con cotejamiento `utf8mb4_unicode_ci`. | Ver `04-installacio.md`. |
| RNF11 | **Código explicable:** no entra en `main` nada que alguno de los dos no sepa explicar. | Pull requests revisadas por el compañero y comentarios en castellano. |
