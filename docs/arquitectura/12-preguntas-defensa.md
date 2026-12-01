# Preguntas de defensa

> [!NOTE]
> **En pocas palabras:** preguntas que se pueden hacer sobre MesaYa, con una respuesta corta y el sitio del código donde se ve. Cada respuesta enlaza a la página que lo explica con detalle.

## Aislamiento entre restaurantes

### ¿Cómo sabéis que un restaurante no ve los datos de otro?

Cada fila de negocio lleva `restaurante_id`, y el *trait* `PerteneceARestaurante` añade `where restaurante_id = <el del usuario>` a todas las consultas de esos modelos. Lo comprueba el golden test nº 6 y otra veintena de tests repartidos por pantalla.

**Dónde:** [`PerteneceARestaurante.php`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/Concerns/PerteneceARestaurante.php#L30-L48) · [Multi-restaurante](04-multi-restaurante.md)

### ¿Y si cambio a mano el id de la dirección, por ejemplo `/admin/carta/platos/57/editar` con un plato de otro bar?

Laravel busca el plato con el filtro puesto, no lo encuentra y responde **404**. Con los empleados y los dispositivos, que no usan el filtro, pasa lo mismo porque se buscan a mano con `Route::bind`.

**Dónde:** [`routes/web.php`, líneas 120-148](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/routes/web.php#L120-L148) · test `test_el_admin_no_puede_editar_ni_borrar_platos_de_otro_restaurante`

### El cliente no inicia sesión. ¿Cómo se filtra la carta del QR?

A mano, por el restaurante que aparece en la dirección (`/r/{slug}/mesa/{numero}`). El código quita el filtro automático a propósito (`withoutGlobalScope`) y pone el suyo.

**Dónde:** [`Mesa::delQr()`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/Mesa.php#L39-L50)

### ¿Por qué `lineas_pedido` no tiene `restaurante_id`?

Porque nunca se consulta sola: se llega a las líneas a través de su pedido, que sí está filtrado. Lo mismo pasa con las partes de la cuenta y los pagos.

**Dónde:** comentario de [`LineaPedido`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/LineaPedido.php#L11-L14)

## Accesos

### ¿Cómo entra la cocina si no tiene usuario?

La tablet se empareja una vez con un código de 6 caracteres que da el administrador. Desde entonces lleva una *cookie* con un token, y el middleware `IdentificarDispositivo` la trata como «usuario» con el rol `cocina` en cada petición.

**Dónde:** [`IdentificarDispositivo.php`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Middleware/IdentificarDispositivo.php#L41-L47) · [Accesos y seguridad](05-accesos-seguridad.md)

### Un PIN de 4 cifras es poco. ¿No se puede adivinar?

Hay 10.000 combinaciones, pero tras 5 fallos seguidos ese camarero tiene que esperar un minuto en ese aparato. Además, solo funciona en un móvil emparejado de su restaurante: desde casa no sirve de nada saberlo. Y se guarda como *hash*, no tal cual.

**Dónde:** [`DispositivoController::entrar()`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Controllers/DispositivoController.php#L105-L118)

### ¿Qué pasa si roban la base de datos?

Contraseñas, PIN, códigos de emparejar y tokens de los dispositivos están guardados como *hash*: no se pueden recuperar. La clave de Stripe de cada restaurante está cifrada con la `APP_KEY`, que no está en la base de datos.

**Dónde:** [`User`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/User.php#L35-L38), [`Dispositivo`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/Dispositivo.php#L113-L118), [`Restaurante`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/Restaurante.php#L52-L56)

### ¿Qué es el token CSRF y por qué el webhook de Stripe no lo lleva?

Es un código secreto que va en cada formulario e impide que otra web envíe formularios en tu nombre. El webhook no viene de un formulario sino de Stripe, así que no puede llevarlo. En su lugar se comprueba la **firma** del aviso.

**Dónde:** [`bootstrap/app.php`, línea 27](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/bootstrap/app.php#L27) y [`StripeWebhookController`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Controllers/StripeWebhookController.php#L46-L57)

### ¿Qué pasa si un restaurante deja de pagar la suscripción?

Stripe avisa por el webhook y el restaurante pasa a `impagada`. Desde ese momento, el middleware `suscripcion` lleva a su administrador a «Tu suscripción», y el camarero, la cocina y los clientes ven «Restaurante no disponible».

**Dónde:** [`ComprobarSuscripcion.php`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Middleware/ComprobarSuscripcion.php#L30-L61)

## Pedidos y cocina

### ¿Por qué no se puede pasar de `pendiente` a `listo`?

Porque [`Pedido::SIGUIENTE_ESTADO`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/Pedido.php#L33-L37) dice el único siguiente estado de cada uno, y `cambiarEstado()` rechaza cualquier otro salto. La cocina recibe un 422 y el pedido no cambia. Es el golden test nº 2.

**Dónde:** [Reglas de negocio](07-reglas-negocio.md#2-los-estados-del-pedido)

### ¿Y si dos cocineros pulsan el mismo botón a la vez?

El cambio se guarda con la condición «solo si sigue en el estado que he visto». El primero lo cambia; el segundo ya no lo encuentra, no cambia nada y recibe un error. Las partes de la cuenta usan el mismo truco, así que tampoco se cobra dos veces.

**Dónde:** [`Pedido.php`, líneas 67-69](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/Pedido.php#L67-L69)

### ¿Si mañana cambia el precio de un plato, cambian los pedidos de hoy?

No. Al crear el pedido se copia el precio del plato en `lineas_pedido.precio_centimos`.

**Dónde:** [`CrearPedido.php`, líneas 77-85](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Acciones/CrearPedido.php#L77-L85)

### ¿Cómo se actualiza la pantalla de cocina sin recargar?

Con *polling*: cada 5 segundos pide al servidor un JSON con los pedidos y Alpine.js repinta el tablero. No hay WebSockets: es un requisito del proyecto y no hace falta otro servidor.

**Dónde:** [Tiempo real](08-tiempo-real.md)

## Pagos

### El carrito está en el navegador. ¿Y si el cliente cambia los precios?

No sirve de nada: el navegador solo envía qué platos y cuántos. El servidor busca los precios en la base de datos y calcula el total él mismo. Además, al volver de Stripe comprueba que se cobró **exactamente** ese total.

**Dónde:** [`PagarPedido::calcularTotal()`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Acciones/PagarPedido.php#L38-L60) · test `test_el_precio_es_el_del_servidor_aunque_el_cliente_mande_otro`

### ¿Cómo sabe el servidor que un pago con tarjeta es real?

No se fía de que el cliente llegue a la dirección de «pagado», porque se puede escribir a mano. Pregunta a Stripe por esa sesión y comprueba que está cobrada, que es de un pedido, de esta mesa, por el total calculado y en euros.

**Dónde:** [`AutopedidoController.php`, líneas 150-156](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Controllers/Cliente/AutopedidoController.php#L150-L156) · [Una mesa de principio a fin](01-recorrido.md#2a-pide-el-cliente-primero-paga)

### ¿Y si recarga la página de «pagado»? ¿Se crea el pedido dos veces?

No. La referencia de la sesión de Stripe es única en la tabla `pagos`. Si ya existe, se devuelve el pedido que ya estaba.

**Dónde:** [`PagarPedido.php`, líneas 76-81](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Acciones/PagarPedido.php#L76-L81)

### ¿Puede el cliente decir que ha pagado en efectivo y marcharse?

No. El cliente solo puede pasar su parte a `pendiente_efectivo`. El paso a `pagado` lo da el camarero al recibir el dinero, y la mesa no se cierra hasta entonces.

**Dónde:** [`ParteCuenta::TRANSICIONES`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/ParteCuenta.php#L33-L36) · [Reglas de negocio](07-reglas-negocio.md#4-los-estados-de-cada-parte)

### ¿Cómo os aseguráis de que las partes suman el total?

Todo va en céntimos enteros. Se divide con división entera y el céntimo que sobra va a la primera parte: 10,00 € entre 3 son 3,34 + 3,33 + 3,33. Antes de guardar, el código comprueba dos veces que la suma cuadra y, si no, deshace todo. Es el golden test nº 3.

**Dónde:** [`DividirCuenta::repartirAPartesIguales()`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Acciones/DividirCuenta.php#L39-L54)

### ¿Se cobra dinero real en la demo?

No. MesaYa solo acepta claves de Stripe de modo test: el formulario rechaza las que llevan `_live_`, y `PasarelaStripe` se niega a usarlas. Se paga con la tarjeta de prueba de Stripe.

**Dónde:** [`IntegracionStripeRequest`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Requests/Admin/IntegracionStripeRequest.php#L31-L39)

### ¿Por qué el cliente paga al pedir y no al final?

Porque el QR es una dirección fija: con una foto se podría pedir desde fuera del bar o hacer pedidos de broma. Si se paga antes, el pedido solo existe cuando hay dinero detrás.

**Dónde:** [Decisiones de arquitectura](11-decisiones.md#5-pagar-al-pedir-desde-el-qr)

## Tests y proceso

### ¿Cómo probáis los pagos sin llamar a Stripe?

Todo lo de Stripe pasa por una sola clase, `PasarelaStripe`. En los tests se cambia por una falsa que responde lo que se le diga: «pagado», «no pagado», «otro importe» u «otra mesa».

**Dónde:** [`PasarelaStripeFalsa`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/tests/Fakes/PasarelaStripeFalsa.php#L21-L63) · [Tests](10-tests.md#stripe-de-mentira)

### ¿Los tests usan la misma base de datos que la aplicación?

El mismo motor, MySQL, pero otra base de datos (`proyectoIA_test`), que se vacía en cada test. Así no se borran los datos de desarrollo.

**Dónde:** [`phpunit.xml`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/phpunit.xml#L26-L27)

### ¿Qué parte del código ha escrito la IA y cómo lo habéis controlado?

El código se ha generado con Claude Code, rama a rama, a partir de un plan que el equipo escribió antes ([`plan-de-trabajo.md`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/docs/plan-de-trabajo.md)). Cada petición está apuntada en el [registro de IA](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/docs/registre-ia.md) con su resultado, y cada rama entra en `main` por una *pull request* que revisa el compañero. La norma del proyecto es que no entra código que alguno de los dos no sepa explicar.
