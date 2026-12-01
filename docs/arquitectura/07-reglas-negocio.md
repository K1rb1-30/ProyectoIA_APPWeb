# Reglas de negocio

> [!NOTE]
> **En pocas palabras:** un pedido avanza paso a paso (pendiente → preparando → listo → servido) sin poder saltarse ninguno. La cuenta se divide de forma que las partes sumen exactamente el total. Cada parte se paga con tarjeta o en efectivo, y la mesa solo se cierra cuando todo está pagado. Estas reglas están escritas una sola vez, en los modelos y en las acciones.

## Dónde están las reglas

| Regla | Dónde |
|---|---|
| Crear un pedido | [`CrearPedido`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Acciones/CrearPedido.php#L33-L95) |
| Estados del pedido | [`Pedido::cambiarEstado()`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/Pedido.php#L55-L80) |
| Dividir la cuenta | [`DividirCuenta`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Acciones/DividirCuenta.php#L101-L185) |
| Estados de cada parte y cobros | [`ParteCuenta`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/ParteCuenta.php#L33-L36) |
| Pagar al pedir | [`PagarPedido`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Acciones/PagarPedido.php#L71-L127) |
| Cerrar la mesa | [`Cuenta::cerrar()`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/Cuenta.php#L107-L130) |

Los controladores no cambian estados a mano: llaman a estos métodos. Así, la pantalla del camarero y la del cliente siguen exactamente las mismas reglas.

## 1. Crear un pedido

[`CrearPedido`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Acciones/CrearPedido.php#L33-L95) es el único sitio donde se crean pedidos, tanto si pide el camarero como si pide el cliente:

1. **Comprueba los platos:** busca los platos **en el restaurante de la mesa** y solo entre los **disponibles**. Si falta alguno (no existe, es de otro restaurante o está agotado), no guarda nada y devuelve un error.
2. **Guarda el pedido y sus líneas** en una transacción, copiando el precio actual de cada plato.
3. **Marca la mesa como ocupada** si estaba libre.

Una **transacción** es un grupo de cambios en la base de datos que se guardan todos o ninguno. Si algo falla a mitad, MySQL deshace lo que ya había hecho, y no queda un pedido sin líneas.

## 2. Los estados del pedido

```mermaid
stateDiagram-v2
    direction LR
    [*] --> pendiente: se envía a cocina
    pendiente --> preparando: cocina
    preparando --> listo: cocina
    listo --> servido: camarero
    servido --> [*]
```

Desde cada estado **solo se puede ir al siguiente**. Está escrito como una tabla en [`Pedido`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/Pedido.php#L33-L37):

```php
public const SIGUIENTE_ESTADO = [
    'pendiente' => 'preparando',
    'preparando' => 'listo',
    'listo' => 'servido',
];
```

`cambiarEstado()` rechaza cualquier otro salto: de `pendiente` a `listo`, volver atrás o tocar un pedido ya servido. La cocina recibe entonces un mensaje de error y el pedido no cambia.

### Si dos personas pulsan a la vez

Imagina dos cocineros que pulsan «preparando» en el mismo pedido a la vez. El cambio se guarda con una condición ([`Pedido.php`, líneas 67-69](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/Pedido.php#L67-L69)):

```php
$filasCambiadas = static::whereKey($this->id)
    ->where('estado', $estadoActual)
    ->update(['estado' => $nuevoEstado]);
```

Es decir: «cambia este pedido **solo si sigue** en el estado que yo he visto». El primero lo cambia; el segundo ya no lo encuentra en `pendiente`, no cambia nada (0 filas) y recibe `false`. Ningún paso se salta ni se repite. Las partes de la cuenta usan el mismo truco.

## 3. Dividir la cuenta

[`DividirCuenta`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Acciones/DividirCuenta.php#L101-L185) junta los pedidos de la mesa en una cuenta y la reparte en partes, una por persona. Hay dos formas:

| Forma | Quién la usa | Cómo reparte |
|---|---|---|
| **A partes iguales** | Cliente y camarero | El total entre N personas |
| **Por platos** | Cliente | Cada plato lo paga una persona. Un plato con varias unidades se puede repartir por unidades, y un plato marcado como «Todos» se reparte entre todos |

### La regla del céntimo

Al dividir, **la suma de las partes tiene que ser exactamente el total**. Si no es divisible, el céntimo que sobra va a la primera parte ([`repartirAPartesIguales()`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Acciones/DividirCuenta.php#L39-L54)):

```php
$base = intdiv($totalCentimos, $personas);  // división entera, sin decimales
$sobra = $totalCentimos % $personas;        // lo que queda sin repartir

$partes = array_fill(0, $personas, $base);  // todas las partes con la base
$partes[0] += $sobra;                       // lo que sobra, a la primera
```

Ejemplo: una cuenta de **10,00 €** (1000 céntimos) entre 3 personas.

| Paso | Cálculo | Resultado |
|---|---|---|
| Base | 1000 ÷ 3, sin decimales | 333 |
| Sobra | 1000 − 3 × 333 | 1 |
| Partes | 333 + 1, 333, 333 | **3,34 €, 3,33 € y 3,33 €** |
| Comprobación | 334 + 333 + 333 | 1000 ✔ |

En el reparto por platos, los platos de «Todos» se **suman primero** y se reparten una sola vez. Si se repartiera cada uno por separado, la primera persona se llevaría un céntimo de más por cada plato compartido.

Por si acaso, el código lo comprueba **dos veces** antes de guardar: con los importes calculados y con lo que queda en la base de datos. Si no cuadra, se deshace toda la transacción.

### Pedidos que llegan después de dividir

Si la mesa pide algo más cuando ya se ha dividido:

- **Si nadie ha pagado todavía**, se rehace el reparto completo.
- **Si alguien ya ha pagado** (o va a pagar en efectivo), el reparto anterior no se toca, porque cambiaría lo que ya se ha cobrado. Solo se divide **lo nuevo**, en partes nuevas que se añaden detrás (si había 3 personas, empiezan en la 4).

## 4. Los estados de cada parte

```mermaid
stateDiagram-v2
    direction LR
    [*] --> pendiente
    pendiente --> pagado: tarjeta (Stripe o datáfono)
    pendiente --> pendiente_efectivo: el cliente elige efectivo
    pendiente_efectivo --> pagado: el camarero confirma el cobro
    pagado --> [*]
```

Los saltos permitidos están en [`ParteCuenta::TRANSICIONES`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/ParteCuenta.php#L33-L36). Cada forma de pagar tiene su método, y solo funciona desde su estado:

| Método | Quién | Salto |
|---|---|---|
| `pedirEfectivo()` | Cliente: «pagaré en efectivo» | `pendiente` → `pendiente_efectivo` |
| `confirmarEfectivo()` | Camarero: «ya lo he cobrado» | `pendiente_efectivo` → `pagado` |
| `cobrarEfectivoEnMesa()` | Camarero, si el cliente no eligió nada en el móvil | Los dos pasos anteriores seguidos |
| `pagarConTarjeta()` | Stripe ha confirmado el pago | `pendiente` → `pagado` |
| `pagarConTpv()` | Camarero, con el datáfono del bar | `pendiente` → `pagado` |

Consecuencias:

- **El cliente nunca puede marcar como pagada una parte en efectivo**: solo llega a `pendiente_efectivo`. El paso a `pagado` lo da el camarero.
- **Una parte pagada no se cobra dos veces**: desde `pagado` no sale ningún salto.
- Cada cobro crea una fila en `pagos` con el importe, el método y **quién cobró**. Si es con Stripe, también con la referencia de la sesión de pago.

## 5. Pagar al pedir

Cuando el cliente pide desde el móvil, paga **antes** de que el pedido vaya a cocina. Al volver de Stripe con el pago confirmado, [`PagarPedido::confirmar()`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Acciones/PagarPedido.php#L71-L127) hace en una transacción:

1. **Crea el pedido** con `CrearPedido`, sin camarero.
2. **Lo apunta en la cuenta abierta** de la mesa, o crea una.
3. **Añade a la cuenta una parte ya pagada** por el importe del pedido, sin número de persona.

Gracias a esa parte pagada, el resto de reglas no cambia: al dividir, solo se reparte lo que falta, y la mesa se cierra cuando todas las partes están pagadas.

Antes de crear nada, vuelve a calcular el total. Si la carta ha cambiado mientras el cliente pagaba (un plato agotado o con otro precio), no crea el pedido y le da la referencia del pago para que el camarero le devuelva el dinero.

## 6. Cerrar la mesa

[`Cuenta::cerrar()`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/Cuenta.php#L107-L130) solo cierra si [`faltaPorCobrar()`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/Cuenta.php#L85-L100) está vacío, es decir:

- todas las partes están en `pagado` (no basta con `pendiente_efectivo`), y
- no hay pedidos fuera de la cuenta (pedidos hechos después de dividir y sin repartir).

Si falta algo, el camarero ve la lista: «Persona 2: 3,33 € (efectivo sin confirmar)». Si todo está pagado, la cuenta pasa a `cerrada` y la mesa a `libre`.

El cierre se hace con `lockForUpdate`: bloquea la fila de la cuenta mientras se comprueba, para que nadie pague o pida justo en medio. `PagarPedido` hace lo mismo con la mesa, para que una doble confirmación del mismo pago (doble clic o recargar) no cree dos pedidos.

## Cómo se comprueba

Cuatro de los seis **golden tests** del proyecto comprueban estas reglas:

| Golden test | Test |
|---|---|
| Enviar una comanda crea el pedido con sus líneas y aparece en cocina | `ComandasCamareroTest` y `PantallaCocinaTest` |
| No se puede pasar de `pendiente` a `listo` | [`test_no_se_puede_pasar_de_pendiente_a_listo`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/tests/Feature/PantallaCocinaTest.php#L60) |
| Dividir entre 3 suma exactamente el total | [`test_dividir_entre_3_la_suma_de_las_partes_es_exactamente_el_total`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/tests/Unit/RepartoCuentaTest.php#L20) |
| Pagos mixtos: la mesa solo se cierra cuando todo está pagado | [`test_pagos_mixtos_la_mesa_solo_se_cierra_cuando_todo_esta_pagado`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/tests/Feature/EfectivoYCierreTest.php#L86) |
