# Tiempo real

> [!NOTE]
> **En pocas palabras:** las pantallas que tienen que estar al día (la cocina, los avisos del camarero y el estado del pedido del cliente) preguntan al servidor cada 5 segundos «¿qué hay nuevo?» y se repintan solas. Es lo que se llama *polling*. No hay WebSockets ni ningún servidor aparte.

## Cómo funciona

En una web normal, el servidor solo responde cuando el navegador le pide algo: no puede «avisar» por su cuenta. Para que la cocina vea un pedido nuevo sin recargar, su pantalla pregunta una y otra vez:

```mermaid
sequenceDiagram
    participant Pan as Pantalla (JavaScript)
    participant Ser as Servidor
    participant BD as MySQL

    Pan->>Ser: Carga la página completa (HTML)
    loop Cada 5 segundos
        Pan->>Ser: GET .../datos (pide JSON)
        Ser->>BD: Consulta con el filtro del restaurante
        BD-->>Ser: Filas
        Ser-->>Pan: JSON con los datos
        Pan->>Pan: Alpine repinta solo lo que ha cambiado
    end
```

- **JSON** es un formato de texto para enviar datos, no una página. Por ejemplo: `{"pedidos": [{"id": 12, "estado": "listo", "mesa": 4}]}`.
- **`fetch`** es la función del navegador que hace la petición sin recargar la página.
- **Alpine.js** guarda los datos en una variable y, cuando cambia, actualiza el HTML que depende de ella.

## Las tres pantallas

| Pantalla | Pregunta | Dirección JSON | Servidor | Navegador |
|---|---|---|---|---|
| **Cocina** | Pedidos sin servir | `/cocina/pedidos/datos` | [`Cocina\PedidoController`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Controllers/Cocina/PedidoController.php#L75-L97) | [`cocina/pedidos.blade.php`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/resources/views/cocina/pedidos.blade.php#L54-L105) |
| **Camarero** | Pedidos en `listo` | `/camarero/avisos/datos` | [`AvisoController`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Controllers/Camarero/AvisoController.php#L33-L38) | [`avisos-camarero.js`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/resources/js/avisos-camarero.js#L24-L66) |
| **Cliente** | Estado de **sus** pedidos | `/r/{restaurante}/mesa/{numero}/estado/datos` | [`AutopedidoController`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Controllers/Cliente/AutopedidoController.php#L227-L237) | [`cliente/estado-pedido.blade.php`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/resources/views/cliente/estado-pedido.blade.php#L50-L62) |

Detalles de cada una:

- **Cocina:** la primera carga ya trae los pedidos desde PHP, y el JSON tiene exactamente la misma forma, porque los dos salen del mismo método (`pedidosActivos()`). Los pedidos salen del más antiguo al más nuevo.
- **Camarero:** el componente va en el *layout* del camarero, así que funciona en **todas** sus pantallas: actualiza el contador de la pestaña «Avisos» y, si está en esa pantalla, la lista. Cuando llega un aviso nuevo, pita (con el sonido del propio navegador, sin archivos).
- **Cliente:** solo ve los pedidos que ha hecho **desde ese navegador**. Sus ids se guardan en la sesión al pedir, así que otro móvil de la misma mesa no los ve.

## El código, paso a paso

El de la cocina ([`cocina/pedidos.blade.php`, líneas 63-105](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/resources/views/cocina/pedidos.blade.php#L63-L105)), resumido:

```js
init() {
    setInterval(() => this.cargar(), 5000);   // cada 5000 ms
},

async cargar() {
    if (this.cargando) return;                 // la anterior aún no ha vuelto
    this.cargando = true;
    try {
        const respuesta = await fetch(urlDatos, { headers: { 'Accept': 'application/json' } });
        if (respuesta.status === 401 || respuesta.status === 403 || respuesta.status === 419) {
            window.location.reload();          // sesión caducada o restaurante bloqueado
            return;
        }
        const datos = await respuesta.json();
        this.pedidos = datos.pedidos;          // Alpine repinta el tablero
        this.sinConexion = false;
    } catch (e) {
        this.sinConexion = true;               // sin red: se queda lo último y se avisa
    } finally {
        this.cargando = false;
    }
},
```

| Parte | Por qué está |
|---|---|
| `setInterval(..., 5000)` | Repite la pregunta cada 5 segundos |
| `if (this.cargando) return` | Con la red lenta, no se acumulan peticiones: si la anterior no ha vuelto, se salta esta |
| `'Accept': 'application/json'` | Le dice a Laravel que quiere datos, no una página. Así, los errores también llegan en JSON |
| `401`, `419` → recargar | La sesión ha caducado. Al recargar, Laravel lleva a la pantalla de acceso |
| `403` → recargar | El restaurante ha perdido la suscripción. Al recargar sale «Restaurante no disponible» |
| `catch` → `sinConexion` | Si se cae el wifi, la pantalla no se queda en blanco: muestra los últimos datos y un aviso. En 5 s lo vuelve a intentar |

## Los botones también van por JSON

En cocina («Preparando», «Listo») y en los avisos («Marcar como servido»), los botones no recargan la página: envían un `PATCH` con `fetch` y, al volver, piden los datos otra vez sin esperar a los 5 segundos. Si el cambio no está permitido (por ejemplo, otro cocinero ya lo había cambiado), el servidor responde **422** con un mensaje y la pantalla lo muestra.

Como son peticiones que cambian datos, llevan el **token CSRF** en la cabecera `X-CSRF-TOKEN`, que se lee de una etiqueta `<meta>` de la página ([`avisos-camarero.js`, línea 79](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/resources/js/avisos-camarero.js#L79)).

## Seguridad del JSON

Las direcciones `.../datos` pasan por los **mismos middleware** que la pantalla (ver [Accesos y seguridad](05-accesos-seguridad.md)), y sus consultas por el mismo filtro de restaurante (ver [Multi-restaurante](04-multi-restaurante.md)). Una tablet de cocina solo recibe los pedidos de su restaurante.

## Por qué *polling* y no WebSockets

Con **WebSockets**, el navegador y el servidor mantienen una conexión abierta y el servidor puede enviar los cambios al momento. El proyecto lo descartó desde el principio: «Tiempo real sencillo: sin WebSockets» es un requisito no funcional (RNF8 en los [requisitos](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/docs/02-requisits.md)). El [README](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/README.md), en «Stack y decisiones técnicas», da tres motivos:

| Motivo | Qué significa |
|---|---|
| Es suficiente para un bar | Que un plato tarde hasta 5 segundos en aparecer en cocina no cambia nada en un servicio |
| Es más fácil de explicar | Son unas pocas líneas de JavaScript y una ruta normal de Laravel |
| No necesita otro servidor | Los WebSockets necesitan un programa más funcionando todo el tiempo (por ejemplo, Laravel Reverb) |

El precio que se paga: cada pantalla abierta hace una petición cada 5 segundos aunque no haya nada nuevo, y los cambios llegan con hasta 5 segundos de retraso.