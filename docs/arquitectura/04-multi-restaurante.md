# Multi-restaurante

> [!NOTE]
> **En pocas palabras:** todos los restaurantes comparten la misma aplicación y la misma base de datos. Cada fila de negocio lleva apuntado su restaurante, y un filtro automático añade «solo los de mi restaurante» a cada consulta. Donde no hay nadie conectado (el QR del cliente), el filtro se hace a mano.

## El problema

MesaYa es un **SaaS**: un solo programa y una sola base de datos para muchos restaurantes. Los platos del bar A y los del bar B están en la misma tabla `platos`. La regla más importante del proyecto es que **el restaurante A nunca puede ver ni tocar datos del restaurante B**.

La solución tiene dos partes:

1. Cada tabla de negocio tiene una columna `restaurante_id` que dice de quién es cada fila.
2. Cada consulta tiene que llevar `where restaurante_id = <el mío>`. Para no depender de que nadie se olvide, lo añade un filtro automático.

## El filtro automático

```mermaid
flowchart LR
    C["El controlador pide<br>Plato::all()"] --> F{"¿Hay alguien<br>conectado?"}
    F -->|"Sí"| W["Se añade<br>where restaurante_id = 3"]
    F -->|"No (cliente del QR)"| N["No se añade nada:<br>el código filtra a mano"]
    W --> BD[("MySQL")]
    N --> BD
```

Se llama **global scope** (filtro global): Laravel lo aplica a **todas** las consultas de un modelo sin que el controlador lo pida. Está en el *trait* [`PerteneceARestaurante`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/Concerns/PerteneceARestaurante.php#L30-L48). Un *trait* es un trozo de código que varios modelos comparten escribiendo `use PerteneceARestaurante;`.

```php
// 1. Filtro global para todas las consultas del modelo.
static::addGlobalScope('restaurante', function (Builder $consulta) {
    if (Auth::check()) {
        $tabla = $consulta->getModel()->getTable();
        $consulta->where($tabla.'.restaurante_id', Auth::user()->restaurante_id);
    }
});

// 2. Antes de guardar un registro nuevo, le ponemos el restaurante.
static::creating(function ($modelo) {
    if (Auth::check() && empty($modelo->restaurante_id)) {
        $modelo->restaurante_id = Auth::user()->restaurante_id;
    }
});
```

| Parte | Qué hace |
|---|---|
| `addGlobalScope` | Añade el `where` a cada consulta: listar, buscar por id, contar... |
| `Auth::check()` | Solo filtra si hay alguien conectado; si no, no sabría por qué restaurante filtrar |
| `$tabla.'.restaurante_id'` | Pone el nombre de la tabla delante para que no se confunda si la consulta une dos tablas |
| `creating` | Al crear una fila nueva, le pone el restaurante de quien la crea |

**Consecuencia práctica:** si un administrador escribe a mano en la barra de direcciones el id de un plato de otro restaurante, Laravel lo busca con el filtro puesto, no lo encuentra y responde **404**.

### Quién es «el conectado» en cada pantalla

| Pantalla | Quién está conectado | Su `restaurante_id` sale de |
|---|---|---|
| Administración | El admin | Su fila en `users` |
| Camarero | El camarero (entró con su PIN) | Su fila en `users` |
| Cocina | **La tablet**, que hace de «usuario» | Su fila en `dispositivos` |
| Cliente del QR | Nadie | No hay: se filtra a mano por el restaurante de la dirección |

La tablet de cocina puede hacer de «usuario» porque el modelo `Dispositivo` también tiene `restaurante_id` y rol. Se explica en [Accesos y seguridad](05-accesos-seguridad.md).

## Qué modelos usan el filtro

| Modelo | ¿Usa el filtro? | Por qué |
|---|---|---|
| `Mesa`, `Categoria`, `Plato`, `Pedido`, `Cuenta`, `SolicitudConfiguracion` | **Sí** | Son tablas de negocio con `restaurante_id` |
| `LineaPedido`, `ParteCuenta`, `Pago` | No | No tienen `restaurante_id`. Se llega a ellas **a través de** su pedido o su cuenta, que sí están filtrados |
| `Alergeno` | No | Los 14 alérgenos legales son los mismos para todos |
| `User` y `Dispositivo` | No | Laravel los consulta para saber **quién** está conectado. Si el filtro preguntara a su vez quién está conectado, se llamaría a sí mismo sin fin |

Para `User` y `Dispositivo` se filtra a mano en las rutas del administrador ([`web.php`, líneas 120-124 y 144-148](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/routes/web.php#L120-L148)):

```php
Route::bind('empleado', function (string $id) {
    return User::delPersonal()->where('restaurante_id', Auth::user()?->restaurante_id)
        ->whereKey($id)
        ->firstOrFail();
});
```

`Route::bind` le dice a Laravel cómo buscar el `{empleado}` de una dirección. Si el id es de otro restaurante, `firstOrFail` responde 404 antes de llegar al controlador.

## Las pantallas sin nadie conectado: el QR

El cliente no inicia sesión, así que el filtro automático no hace nada. Las pantallas del QR filtran **a mano** por el restaurante que aparece en la dirección (`/r/{slug}/mesa/{numero}`), en [`Mesa::delQr()`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/Mesa.php#L39-L50):

```php
$restaurante = Restaurante::where('slug', $slug)->firstOrFail();

$mesa = static::withoutGlobalScope('restaurante')
    ->where('restaurante_id', $restaurante->id)
    ->where('numero', $numero)
    ->firstOrFail();
```

`withoutGlobalScope` quita el filtro automático a propósito. Si un admin con la sesión abierta escanea el QR de **otro** bar, debe ver la carta de ese bar, no la suya.

Lo mismo pasa al crear pedidos: [`CrearPedido`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Acciones/CrearPedido.php#L48-L53) busca los platos **del restaurante de la mesa**, aunque el navegador envíe el id de un plato de otro restaurante.

## Las cuentas del equipo: cambiar de restaurante y «Ver como»

Las cuentas del equipo y del profesor son `admin` con la marca `puede_cambiar_restaurante`. En el código se llaman **desarrolladores** ([`User::esDesarrollador()`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/User.php#L69-L72)).

| Pueden | Cómo funciona | Qué **no** cambia |
|---|---|---|
| **Cambiar de restaurante** desde el panel | [`CambiarRestauranteController`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Controllers/Admin/CambiarRestauranteController.php#L21-L39) cambia el `restaurante_id` **de su propio usuario** | El filtro sigue igual: a partir de ahí ven solo el restaurante nuevo |
| **«Ver como»** camarero o cocina | Un desplegable que lleva a esas pantallas. [`ComprobarRol`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Middleware/ComprobarRol.php#L32-L34) deja pasar siempre a los desarrolladores | No cambia el rol de nadie en la base de datos |

El admin normal de un restaurante no puede hacer ninguna de las dos cosas: si envía el formulario de cambio a mano, recibe un 403 («prohibido»).

## Cómo se comprueba

Hay un **golden test** dedicado, [`AislamientoRestaurantesTest`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/tests/Feature/AislamientoRestaurantesTest.php#L43), y otros tests repartidos por cada pantalla. Algunos:

| Test | Qué demuestra |
|---|---|
| `test_el_restaurante_a_no_ve_datos_del_restaurante_b` | El filtro esconde las filas del otro restaurante |
| `test_el_restaurante_a_no_puede_buscar_un_dato_del_b_por_su_id` | Ni siquiera sabiendo el id |
| `test_al_crear_un_registro_se_asigna_el_restaurante_del_usuario` | Lo nuevo se apunta al restaurante correcto |
| `test_la_cocina_no_puede_cambiar_pedidos_de_otro_restaurante` | También funciona con la tablet de cocina |
| `test_no_se_puede_pedir_un_plato_de_otro_restaurante` | El filtro a mano del QR funciona |
| `test_el_camarero_de_a_no_puede_cobrar_ni_cerrar_mesas_de_b` | Los cobros también están aislados |

## Por qué así

- **Filtro automático**, y no un `where` en cada controlador: así un restaurante no ve los datos de otro aunque el controlador se olvide de filtrar (lo explica el comentario del propio *trait*).
- **Filtro a mano donde no hay sesión**: es el único caso en el que el filtro automático no sabe qué restaurante usar, y el código lo dice explícitamente con `withoutGlobalScope`.
