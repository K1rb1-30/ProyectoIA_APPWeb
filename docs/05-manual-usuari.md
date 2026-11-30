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
4. Al volver, entras en tu **Panel** y se abre la guía de **primeros pasos**. Se puede volver a abrir desde «Primeros pasos» en el menú.

> Si la suscripción se queda sin pagar o se cancela, el restaurante deja de funcionar: la administración solo ve «Suscripción», y el personal y el QR ven «Restaurante no disponible».

---

## 2. Administración

Menú lateral: **Panel · Carta · Alérgenos · Mesas y QR · Personal · Dispositivos · Estadísticas · Integraciones · Suscripción**.

![Pantalla de acceso del personal](capturas/login.png)

### Panel
Lo que pasa hoy: ventas, pedidos y ticket medio, mesas libres y ocupadas, platos agotados (con su interruptor) y pedidos sin servir. Si todavía no has configurado Stripe, aquí sale un aviso.

### Carta y alérgenos
- En **Carta**, crea primero las **categorías** (con su orden) y después los **platos**: nombre, descripción, categoría, precio, foto y alérgenos.
- El interruptor **disponible / agotado** de cada plato lo quita al momento de la carta del cliente y de la comanda del camarero.
- **Alérgenos** muestra los 14 alérgenos legales que se pueden marcar en cada plato.
- Una categoría con platos no se puede borrar.

![Carta con precios, alérgenos y disponibilidad](capturas/admin-carta.png)

### Mesas y QR
- Crea las mesas con su número (no se repite). El número de una mesa ocupada no se puede cambiar.
- Cada mesa tiene su **QR fijo**, que lleva a `/r/<tu-restaurante>/mesa/<número>`. No cambia nunca: se imprime una vez.
- **«Imprimir o guardar como PDF»** abre una página con todos los QR. En el diálogo de imprimir, elige la impresora o «Guardar como PDF».

![Mesas con su código QR](capturas/admin-mesas-qr.png)

### Personal
- **Administración:** nombre, correo y contraseña. Entra por `/login`.
- **Camarero:** nombre y **PIN de 4 cifras**, sin correo. Entra en los móviles del bar.
- Al editar, si dejas la contraseña o el PIN vacíos, no cambian. Si los cambias, se cierran las sesiones abiertas de esa persona.
- No puedes borrarte a ti ni quitarte el rol, y el restaurante siempre tiene al menos una cuenta de administración.
- La cocina **no** necesita cuenta: se hace con una tablet en «Dispositivos».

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

La clave secreta se guarda cifrada y nunca se vuelve a enseñar: solo sus 4 últimas cifras. Nunca se aceptan claves `live`. Sin Stripe, el restaurante funciona igual, pero **solo se cobra en efectivo**.

### Suscripción
Estado de la suscripción a MesaYa (prueba, activa, impagada o cancelada), la próxima fecha de cobro y el importe.
- **«Gestionar en Stripe»** abre el portal de Stripe para cambiar la tarjeta, descargar facturas o cancelar.
- Si un cobro falla, **«Actualizar la tarjeta y pagar»** paga lo pendiente sin crear otra suscripción.
- Desde aquí también se puede contratar la **configuración asistida**: el equipo de MesaYa prepara la carta, las mesas, el equipo y los dispositivos por ti (pago único).

---

## 3. Camarero

### Entrar
1. Abre el móvil del bar (ya emparejado en «Dispositivos»). Sale la lista de camareros.
2. Toca tu nombre y escribe tu **PIN**. Si te equivocas 5 veces, hay que esperar un minuto.
3. Al acabar el turno, pulsa **«Cambiar»** para que entre otro compañero. El móvil sigue emparejado.

Abajo hay tres pestañas: **Mesas · Avisos · Cobros**.

### Mesas y comandas
- **Mesas** muestra el mapa de mesas: ocupadas y libres.
- Toca una mesa y pulsa **«Añadir platos»**. Elige los platos (solo salen los disponibles), las cantidades y una nota si hace falta («sin cebolla»).
- Pulsa **«Enviar a cocina»**. La mesa pasa a ocupada y el pedido sale al momento en la tablet de cocina.

<img src="capturas/camarero-mesas.png" width="270" alt="Mesas ocupadas y libres en el móvil"> <img src="capturas/camarero-comanda.png" width="270" alt="Nueva comanda con platos y notas">

### Avisos de plato listo
Cuando la cocina marca un pedido como listo, en **Avisos** sale con un contador y un pitido. Llévalo a la mesa y pulsa **«Marcar como servido»**.

### Cobrar y cerrar la mesa
En el detalle de la mesa:
1. Si el cliente no ha dividido la cuenta desde el QR, pulsa **«Dividir»** y elige entre cuántas personas.
2. En cada parte:
   - **«Cobrar efectivo»**: escribe lo que te dan y sale el cambio a devolver.
   - **«Cobrar con TPV»**: si paga con el datáfono del bar.

   Las partes que el cliente paga con Stripe salen pagadas solas.
3. Cuando no falte nada, pulsa **«Cerrar mesa y liberar»**. La mesa vuelve a estar libre. Mientras quede algo por cobrar, el botón está desactivado.

La pestaña **Cobros** enseña lo que espera cobro en efectivo y lo cobrado hoy (efectivo, Stripe y TPV), con qué camarero cobró cada cosa.

---

## 4. Cocina

La tablet emparejada entra directa al **tablero de pedidos**, sin escribir nada. Se actualiza sola cada pocos segundos.

![Tablero de cocina con pedidos pendientes, preparando y listos](capturas/cocina-tablero.png)

- Los pedidos van en tres columnas: **Pendiente → Preparando → Listo**.
- En un pedido nuevo, pulsa **«Empezar a preparar»**. Cuando esté hecho, **«Marcar como listo»**: al camarero le llega el aviso.
- No se puede pasar de pendiente a listo sin pasar por preparando.
- Las notas del pedido salen resaltadas. El tiempo se pone en rojo si un pedido lleva más de 10 minutos.

---

## 5. Cliente

El cliente no necesita cuenta ni instalar nada: escanea el QR de su mesa con la cámara del móvil.

Abajo hay tres pestañas: **Carta · Mi pedido · Cuenta**.

<img src="capturas/cliente-carta.png" width="250" alt="Carta del restaurante en el móvil del cliente"> <img src="capturas/cliente-pedido.png" width="250" alt="Pedido del cliente antes de pagar"> <img src="capturas/cliente-cuenta.png" width="250" alt="División de la cuenta entre tres personas">

### Pedir
1. En **Carta** salen los platos disponibles, con su precio y sus alérgenos («Contiene: …»). Añade lo que quieras.
2. En **Mi pedido**, revisa las cantidades y escribe notas si hace falta.
3. Pulsa **«Pagar y enviar a cocina»** y paga con tarjeta en Stripe. El pedido **solo llega a cocina cuando el pago se confirma**. Si cancelas en Stripe, no se envía nada.
4. Después, en **Tus pedidos**, ves el estado de cada pedido (pendiente, preparando, listo), que se actualiza solo.

Si el restaurante no tiene Stripe configurado, no se puede pagar al pedir: hay que llamar al camarero.

### Dividir y pagar la cuenta
Sirve sobre todo para lo que ha pedido el camarero en la mesa. Lo que ya se pagó al pedir sale como pagado y no se vuelve a cobrar.

1. En **Cuenta**, pulsa **«Pedir la cuenta»**.
2. Elige cómo dividirla:
   - **A partes iguales**, entre las personas que digas. Si sobra un céntimo, va a la primera persona.
   - **Por platos**: cada plato a una persona o a «Todos». Si una línea tiene varias unidades (2× Café), con «Separar» cada unidad la puede pagar una persona distinta.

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
