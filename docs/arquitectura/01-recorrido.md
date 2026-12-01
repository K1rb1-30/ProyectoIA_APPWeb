# Una mesa de principio a fin

> [!NOTE]
> **En pocas palabras:** alguien pide (el cliente desde su móvil, pagando al momento, o el camarero en la mesa), la cocina lo prepara, el camarero lo sirve, se cobra lo que falte y la mesa queda libre.

## Quién interviene

| Participante | Qué es |
|---|---|
| **Cliente** | El móvil de quien se sienta en la mesa. No tiene cuenta |
| **Camarero** | Un móvil del bar emparejado, donde entra con su nombre y su PIN |
| **Cocina** | Una tablet emparejada, sin cuenta |
| **Servidor** | La aplicación Laravel con su base de datos MySQL |
| **Stripe** | La empresa que cobra con tarjeta, aquí siempre en modo de prueba |

Las pantallas nunca hablan entre sí: **todo pasa por el servidor**. La cocina no recibe nada «del camarero», sino que pregunta al servidor qué pedidos hay.

## El recorrido completo

Cada caja es un paso y dice quién lo hace. El número coincide con el apartado de [Paso a paso](#paso-a-paso).

```mermaid
flowchart TD
    A["1 · Cliente<br>Escanea el QR y ve la carta"] --> B{"¿Quién pide?"}
    B -->|"El cliente, desde el móvil"| C["2a · Cliente<br>Paga con tarjeta y el pedido va a cocina"]
    B -->|"El camarero, en la mesa"| D["2b · Camarero<br>Envía la comanda; se paga al final"]
    C --> E["3 · Cocina<br>pendiente → preparando → listo"]
    D --> E
    E --> F["4 · Camarero<br>Recibe el aviso y sirve el plato"]
    F --> G{"¿Queda algo por pagar?"}
    G -->|"Sí"| H["5 · Cliente o camarero<br>Divide la cuenta"]
    H --> I["6 · Cada persona<br>Paga su parte: tarjeta o efectivo"]
    I --> J["7 · Camarero<br>Cierra la mesa y queda libre"]
    G -->|"No"| J
```

Tres cosas que no se ven en el esquema:

- **La cocina y el camarero no reciben avisos al momento:** sus pantallas preguntan al servidor cada 5 segundos (ver [Tiempo real](08-tiempo-real.md)).
- **Cuando se paga con tarjeta, el servidor pregunta a Stripe** si el pago es de verdad antes de darlo por bueno (paso 2a).
- **El efectivo lo confirma siempre el camarero:** el cliente solo puede decir «pagaré en efectivo» (paso 6).

## Paso a paso

### 1. El cliente abre la carta

El QR de cada mesa contiene una dirección fija: `/r/{restaurante}/mesa/{numero}`. El servidor busca el restaurante y la mesa de esa dirección, y devuelve la carta **sin los platos agotados**. Si la mesa no existe, responde «404, no encontrado».

Código: [`Mesa::delQr()`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/Mesa.php#L39) y [`CartaController`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Controllers/Cliente/CartaController.php#L27).

### 2a. Pide el cliente: primero paga

El carrito vive en el navegador del cliente: la base de datos no se entera hasta que lo envía. Al pulsar «Pagar y enviar a cocina», **todavía no se crea ningún pedido**:

1. El servidor calcula el total **con sus propios precios**, no con los que diga el navegador.
2. Abre una sesión de pago en Stripe y guarda el carrito en la sesión del cliente (una memoria temporal del servidor para ese navegador).
3. Cuando Stripe devuelve al cliente, el servidor **vuelve a preguntar a Stripe** si está pagado. Llegar a la dirección de vuelta no demuestra nada, porque se puede escribir a mano.

[`AutopedidoController.php`, líneas 150-156](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Controllers/Cliente/AutopedidoController.php#L150-L156):

```php
$valida = $sesion
    && $sesion['pagada']
    && ($sesion['tipo'] ?? null) === 'pedido'
    && ($sesion['mesa_id'] ?? null) === $mesa->id
    && $porPagar['mesa_id'] === $mesa->id
    && $sesion['importe_centimos'] === $porPagar['total']
    && $sesion['moneda'] === 'eur';
```

Cada línea es una condición y **tienen que cumplirse todas** (`&&` significa «y»):

| Línea | Qué comprueba |
|---|---|
| `$sesion` y `$sesion['pagada']` | Stripe conoce la sesión y está cobrada |
| `tipo === 'pedido'` | No se está reutilizando el pago de otra cosa |
| Las dos de `mesa_id` | El pago y el carrito son de esta mesa |
| `importe_centimos` | Se ha cobrado exactamente el total que calculó el servidor |
| `moneda` | Se ha cobrado en euros |

Si el restaurante no tiene Stripe configurado, el cliente no puede pedir desde el móvil: tiene que llamar al camarero.

### 2b. Pide el camarero: no se paga todavía

El camarero elige mesa, platos, cantidades y notas. El pedido se crea al momento y se cobrará después, con la cuenta.

Los dos caminos acaban en la misma clase, [`CrearPedido`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Acciones/CrearPedido.php#L33). Así las reglas (plato disponible, del restaurante correcto, precio del momento) se escriben **una sola vez**. La mesa pasa a «ocupada».

### 3. La cocina prepara

La tablet pregunta cada 5 segundos por los pedidos sin servir y los muestra en tres columnas. Cada pulsación avanza **un solo paso**: `pendiente` → `preparando` → `listo`.

Código: [`Cocina\PedidoController`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Controllers/Cocina/PedidoController.php#L47) y [`Pedido::cambiarEstado()`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/Pedido.php#L55).

### 4. El camarero recibe el aviso y sirve

Su móvil también pregunta cada 5 segundos si hay pedidos en `listo`. Al llevar el plato pulsa «Marcar como servido». Mientras tanto, el cliente que pidió desde el móvil ve cómo cambia el estado de su pedido.

Código: [`AvisoController`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Controllers/Camarero/AvisoController.php).

### 5. Se divide la cuenta

El cliente (desde el móvil) o el camarero divide lo que quede por pagar. El cliente puede dividir **a partes iguales** o **por platos**; el camarero, a partes iguales. La suma de las partes es siempre exactamente el total.

Lo que el cliente pagó al pedir ya figura en la cuenta como pagado y no se cobra otra vez.

Código: [`DividirCuenta`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Acciones/DividirCuenta.php#L101).

### 6. Cada persona paga su parte

| Forma | Cómo se confirma |
|---|---|
| Tarjeta desde el móvil | El servidor pregunta a Stripe antes de marcarla como pagada ([`PagoTarjetaController`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Controllers/Cliente/PagoTarjetaController.php#L99)) |
| Efectivo elegido en el móvil | La parte queda «esperando efectivo» hasta que el camarero confirma el cobro |
| Efectivo o datáfono en la mesa | El camarero lo cobra directamente ([`DetalleMesaController`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Controllers/Camarero/DetalleMesaController.php#L81)) |

El cliente **nunca** puede marcar por sí mismo una parte en efectivo como pagada.

### 7. Se cierra la mesa

El camarero pulsa «Cerrar mesa y liberar». Solo funciona si todas las partes están pagadas y no hay pedidos fuera de la cuenta. La cuenta queda cerrada y la mesa vuelve a «libre».

Código: [`Cuenta::cerrar()`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/Cuenta.php#L107).

## Cuando algo sale mal

| Situación | Qué pasa |
|---|---|
| El cliente cancela en Stripe | No se crea ni se cobra nada; el carrito se conserva |
| Un plato se agota o cambia de precio mientras paga | No se crea el pedido y se le da la referencia del pago para que el camarero haga la devolución |
| Recarga la página de «pagado» | No se duplica: la referencia de Stripe solo se puede guardar una vez |
| Paga y cierra el navegador antes de volver a MesaYa | El pago queda en Stripe, pero **el pedido no se crea**. Es una limitación conocida |
