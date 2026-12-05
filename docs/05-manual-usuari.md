# Manual de usuario de MesaYa

Cómo se usa MesaYa en un bar o restaurante, explicado para cada persona que lo usa. Para instalarlo en local, ver `04-installacio.md`.

| Quién | Dónde lo usa | Cómo entra |
|---|---|---|
| **Administración** del restaurante | Ordenador | `/login` con su correo y su contraseña |
| **Camarero** | Móvil del bar emparejado | Toca su nombre y escribe su PIN de 4 cifras |
| **Cocina** | Tablet emparejada | No tiene cuenta: la tablet entra sola |
| **Cliente** | Su propio móvil | Escanea el QR de la mesa, sin registrarse |

---

## 1. Dar de alta el restaurante

1. En la portada, pulsa **«Da de alta tu restaurante»** (o entra en `/registro`).
2. Escribe el nombre del restaurante y tus datos (nombre, correo y contraseña). Serás la cuenta de administración.
3. Pon la tarjeta en la página de Stripe. Al principio hay unos **días de prueba gratis**: no se cobra nada hasta que acaban, y la página del alta dice qué día será el primer cobro. En modo de prueba se usa la tarjeta `4242 4242 4242 4242`, con cualquier fecha futura y cualquier CVC.
4. Al volver, entras en tu **Panel** y se abre la guía de **primeros pasos**.

<img src="capturas/registro.png" width="600" alt="Alta de un restaurante en tres pasos">

### Primeros pasos
Una guía de 10 páginas que explica, por orden, qué hay que preparar: la suscripción, Stripe, la carta, las mesas y sus QR, el equipo, los dispositivos, cómo va un servicio y las estadísticas. Se pasa con **«Siguiente»** y **«Anterior»**, y cada página tiene un enlace a su pantalla. Solo se abre sola la primera vez; después se vuelve a abrir desde **«Primeros pasos»** en el menú.

<img src="capturas/admin-primeros-pasos.png" width="600" alt="Primera página de la guía de primeros pasos">

> Si la suscripción se queda sin pagar o se cancela, el restaurante deja de funcionar: la administración solo ve «Suscripción», y el personal y el QR ven «Restaurante no disponible».

---

## 2. Administración

Menú lateral: **Panel · Carta · Alérgenos · Mesas y QR · Personal · Dispositivos · Estadísticas · Integraciones · Suscripción**, y aparte **Primeros pasos**, **Perfil** y **Cerrar sesión**.

![Pantalla de acceso del personal](capturas/login.png)

Si olvidas la contraseña, pide el enlace para cambiarla desde la pantalla de acceso (o en `/forgot-password`). En local no sale ningún correo: se escribe en `storage/logs/laravel.log`. En **Perfil** cambias tu nombre, tu correo y tu contraseña.

### Panel
Lo que pasa hoy: ventas, pedidos y ticket medio, mesas libres y ocupadas, platos agotados (con su interruptor) y pedidos sin servir. Si todavía no has configurado Stripe, aquí sale un aviso.

![Panel del administrador](capturas/admin-panel.png)

### Carta y alérgenos
- En **Carta**, crea primero las **categorías** (con su orden) y después los **platos**: nombre, descripción, categoría, precio, foto y alérgenos.
- El interruptor **disponible / agotado** de cada plato lo quita al momento de la carta del cliente y de la comanda del camarero.
- **Alérgenos** muestra los 14 alérgenos legales que se pueden marcar en cada plato.
- Una categoría con platos no se puede borrar.

![Carta con precios, alérgenos y disponibilidad](capturas/admin-carta.png)

### Mesas y QR
- Crea las mesas con su número (no se repite). El número de una mesa ocupada no se puede cambiar.
- Cada mesa tiene su **QR fijo**, que lleva a `/r/<tu-restaurante>/mesa/<número>`. No cambia nunca: se imprime una vez.
- **«Descargar QR en PDF»** abre una página con todos los QR. Pulsa **«Imprimir o guardar como PDF»** y, en el diálogo, elige la impresora o «Guardar como PDF».

![Mesas con su código QR](capturas/admin-mesas-qr.png)

### Personal
- **Administración:** nombre, correo y contraseña. Entra por `/login`.
- **Camarero:** nombre y **PIN de 4 cifras**, sin correo. Entra en los móviles del bar.
- Al editar, si dejas la contraseña o el PIN vacíos, no cambian. Si los cambias, se cierran las sesiones abiertas de esa persona.
- No puedes borrarte a ti ni quitarte el rol, y el restaurante siempre tiene al menos una cuenta de administración.
- La cocina **no** necesita cuenta: se hace con una tablet en «Dispositivos».

![Lista del personal](capturas/admin-personal.png)

### Dispositivos
Aquí se vinculan las tablets de cocina y los móviles de los camareros:

1. Pulsa **«Emparejar dispositivo»** y elige **Cocina** o **Camarero**. Ponle un nombre (por ejemplo, «Tablet cocina» o «Móvil barra»).
2. Sale un **código de 6 caracteres**. Caduca a los **10 minutos** y solo sirve **una vez**. Si caduca, pulsa «Código nuevo».
3. En la tablet o el móvil, abre `/dispositivo` y escribe el código. Queda vinculado para siempre en ese navegador.
4. Para quitarlo (porque se ha perdido o se cambia), pulsa **«Desvincular»**: deja de entrar al momento.

Puede haber varias tablets de cocina y varios móviles de camarero.

![Lista de dispositivos emparejados](capturas/admin-dispositivos.png)

### Estadísticas
Ventas por día de los últimos 30 días, platos más pedidos y cuánto se paga con tarjeta y cuánto en efectivo.

![Ventas del día y gráfico de ventas por día](capturas/admin-estadisticas.png)

### Integraciones (cobrar con tarjeta)
Para que los clientes paguen con tarjeta, cada restaurante conecta **su propia cuenta de Stripe**:

1. En el panel de Stripe, en **modo de prueba**, copia la clave publicable (`pk_test_…`) y la clave secreta (`sk_test_…`). Se recomienda una clave restringida (`rk_test_…`) con permiso de escritura en «Checkout Sessions».
2. Pégalas en **Integraciones** y pulsa **«Guardar»**. MesaYa las comprueba con Stripe y, si valen, sale «Conectada».

La clave secreta se guarda cifrada y nunca se vuelve a enseñar: solo sus 4 últimos caracteres. Nunca se aceptan claves `live`. Sin Stripe, el restaurante funciona igual, pero **no se puede cobrar con la web**: se cobra en efectivo (o con el datáfono del bar).

![Integraciones, sin cuenta conectada](capturas/admin-integraciones.png)

### Suscripción
Estado de la suscripción a MesaYa (prueba, activa, impagada o cancelada), la próxima fecha de cobro y el importe.
- **«Gestionar en Stripe»** abre el portal de Stripe para cambiar la tarjeta, descargar facturas o cancelar.
- Si un cobro falla, **«Actualizar la tarjeta y pagar»** paga lo pendiente sin crear otra suscripción.
- Desde aquí también se llega a la **configuración asistida**.

![Suscripción en periodo de prueba](capturas/admin-suscripcion.png)

### Configuración asistida
El equipo de MesaYa prepara el restaurante por ti. Es un **pago único**, aparte de la suscripción mensual (el precio sale en la pantalla; con los valores de ejemplo, 50,00 €). Incluye:

- subir la carta completa con fotos, precios y alérgenos, a partir de la carta en papel o PDF;
- crear las mesas y dejar los QR listos para imprimir;
- dar de alta al equipo y emparejar la tablet de cocina y los móviles;
- ayudar a conectar la cuenta de Stripe;
- las reuniones que haga falta, de 1 hora, por Google Meet;
- respuesta en menos de 24 horas y entrega en 3 días.

Para contratarla, escribe un teléfono (con su país) y cuándo te va bien la primera reunión, y paga. La pantalla enseña después en qué estado está: **solicitada → en curso → entregada**.

![Pantalla de configuración asistida](capturas/admin-configuracion-asistida.png)

---

## 3. Camarero

### Entrar
1. Abre el móvil del bar (ya emparejado en «Dispositivos»). Sale la lista de camareros.
2. Toca tu nombre y escribe tu **PIN**. Si te equivocas 5 veces, hay que esperar un minuto.
3. Al acabar el turno, pulsa **«Cambiar»** para que entre otro compañero. El móvil sigue emparejado.

<img src="capturas/dispositivo-emparejar.png" width="250" alt="Pantalla para escribir el código de emparejar"> <img src="capturas/camarero-acceso.png" width="250" alt="Lista de camareros para entrar con PIN">

Abajo hay cuatro pestañas: **Mesas · Avisos · Cobros · Cambiar**.

### Mesas y comandas
- **Mesas** muestra las mesas ocupadas y libres.
- En una mesa libre, **«Abrir mesa»** lleva directo a la comanda. En una ocupada, **«Añadir pedido»** (o **«Añadir platos»** dentro de su detalle). Elige los platos (solo salen los disponibles), las cantidades y una nota si hace falta («sin cebolla»).
- Pulsa **«Enviar a cocina»**. La mesa pasa a ocupada y el pedido sale al momento en la tablet de cocina.

<img src="capturas/camarero-mesas.png" width="270" alt="Mesas ocupadas y libres en el móvil"> <img src="capturas/camarero-comanda.png" width="270" alt="Nueva comanda con platos y notas">

### Avisos de plato listo
Cuando la cocina marca un pedido como listo, sale una franja verde **«Listo para servir»**, un contador en **Avisos** y un pitido. Llévalo a la mesa y pulsa **«Marcar como servido»**.

<img src="capturas/camarero-avisos.png" width="270" alt="Avisos de plato listo">

### Cobrar y cerrar la mesa
En el detalle de la mesa (**«Cuenta y cobro»**), lo primero es **«Falta por cobrar»**:
1. Si el cliente no ha dividido la cuenta desde el QR, pulsa **«Dividir»** y elige entre cuántas personas.
2. En cada parte:
   - **«Cobrar efectivo»**: escribe lo que te dan y sale el cambio a devolver.
   - **«Cobrar con TPV»**: si paga con el datáfono del bar.

   Las partes que el cliente paga con Stripe salen pagadas solas.
3. Cuando no falte nada, pulsa **«Cerrar mesa y liberar»**. La mesa vuelve a estar libre. Mientras quede algo por cobrar, el botón está desactivado.

La pestaña **Cobros** enseña lo que espera cobro en efectivo y lo cobrado hoy (efectivo, Stripe y TPV), con qué camarero cobró cada cosa.

<img src="capturas/camarero-detalle-mesa.png" width="270" alt="Detalle de una mesa con lo que falta por cobrar"> <img src="capturas/camarero-cobros.png" width="270" alt="Cobros pendientes y cobrado hoy">

---

## 4. Cocina

La tablet emparejada entra directa al **tablero de pedidos**, sin escribir nada. Se actualiza sola cada pocos segundos.

![Tablero de cocina con pedidos pendientes, preparando y listos](capturas/cocina-tablero.png)

- Los pedidos van en tres columnas: **Pendientes → Preparando → Listos**.
- En un pedido nuevo, pulsa **«Empezar a preparar»**. Cuando esté hecho, **«Marcar como listo»**: al camarero le llega el aviso. En «Listos» está también el botón **«Servido»**.
- No se puede pasar de pendiente a listo sin pasar por preparando.
- Las notas del pedido salen resaltadas. El tiempo se pone en rojo cuando un pedido lleva 10 minutos o más.

---

## 5. Cliente

El cliente no necesita cuenta ni instalar nada: escanea el QR de su mesa con la cámara del móvil.

Abajo hay tres pestañas: **Carta · Mi pedido · Cuenta**.

<img src="capturas/cliente-carta.png" width="250" alt="Carta del restaurante en el móvil del cliente"> <img src="capturas/cliente-pedido.png" width="250" alt="Pedido del cliente antes de pagar"> <img src="capturas/cliente-cuenta.png" width="250" alt="División de la cuenta entre tres personas">

### Pedir
1. En **Carta** salen los platos disponibles, con su precio y sus alérgenos («Contiene: …»). Añade lo que quieras.
2. En **Mi pedido**, revisa las cantidades y escribe notas si hace falta.
3. Pulsa **«Pagar y enviar a cocina»** y paga con tarjeta en Stripe. El pedido **solo llega a cocina cuando el pago se confirma**. Si cancelas en Stripe, no se envía nada.
4. Después, en **Tus pedidos**, ves por dónde va cada pedido (Recibido en cocina → En los fogones → Listo para servir → En tu mesa), que se actualiza solo. Con **«Pedir algo más»** vuelves a la carta.

<img src="capturas/cliente-estado.png" width="250" alt="Estado de un pedido en el móvil del cliente">

Si el restaurante no tiene Stripe configurado, no se puede pagar al pedir: hay que llamar al camarero.

### Dividir y pagar la cuenta
Sirve sobre todo para lo que ha pedido el camarero en la mesa. Lo que ya se pagó al pedir sale como pagado y no se vuelve a cobrar.

1. Entra en **Cuenta**: sale el total de la mesa.
2. En **«¿Cómo pagáis?»**, elige cómo dividirla y pulsa **«Dividir la cuenta»**:
   - **A partes iguales**, entre las personas que digas. Si sobra un céntimo, va a la primera persona.
   - **Por platos**: cada plato a una persona o a «Todos». Si una línea tiene varias unidades (2× Café), con «Separar las 2 unidades» cada unidad la puede pagar una persona distinta.

   La suma de las partes es siempre exactamente el total.
3. Cada persona paga su parte:
   - **Tarjeta**: se paga en Stripe y la parte sale como pagada.
   - **Efectivo**: sale «el camarero vendrá a cobrar» y la parte queda esperando a que el camarero la cobre.

---

## 6. Desarrolladores

Las cuentas del equipo y del profesor son de administración con un permiso especial:
- En el menú lateral pueden **cambiar de restaurante**.
- Con **«Ver como»** entran en las pantallas de camarero, cocina y cliente sin cerrar sesión, para probarlas.
- En **«Config. asistidas»** ven las solicitudes de configuración asistida de todos los restaurantes y cambian su estado.

La administración de un restaurante normal no tiene nada de esto.
