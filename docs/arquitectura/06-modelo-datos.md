# Modelo de datos

> [!NOTE]
> **En pocas palabras:** todo se guarda en MySQL, en tablas con nombres en castellano. Un restaurante tiene mesas, carta, personal y dispositivos. Una mesa recibe pedidos, que se juntan en una cuenta; la cuenta se divide en partes, y cada parte se cobra con un pago. El dinero se guarda siempre en céntimos.

## Cómo leer esta página

- Una **tabla** es como una hoja de cálculo: cada fila es un registro (un plato, un pedido...) y cada columna, un dato.
- Una **clave foránea** es una columna que apunta a una fila de otra tabla. Por ejemplo, `platos.categoria_id` dice a qué categoría pertenece cada plato.
- En Laravel, cada tabla tiene un **modelo**: una clase PHP con el mismo nombre en singular (`platos` → `Plato`) que sirve para leer y guardar filas sin escribir SQL.

## El diagrama

```mermaid
erDiagram
    restaurantes ||--o{ users : "personal"
    restaurantes ||--o{ dispositivos : "tablets y móviles"
    restaurantes ||--o{ mesas : ""
    restaurantes ||--o{ categorias : ""
    categorias ||--o{ platos : ""
    platos }o--o{ alergenos : "alergeno_plato"
    mesas ||--o{ pedidos : ""
    pedidos ||--|{ lineas_pedido : ""
    platos ||--o{ lineas_pedido : ""
    mesas ||--o{ cuentas : ""
    cuentas ||--o{ pedidos : "agrupa"
    cuentas ||--|{ partes_cuenta : ""
    partes_cuenta ||--o{ pagos : ""
    users ||--o{ pedidos : "camarero que toma nota"
    users ||--o{ pagos : "quién cobra"
    restaurantes ||--o| solicitudes_configuracion : ""

    restaurantes {
        string nombre
        string slug "único, va en la URL del QR"
        string suscripcion_estado
    }
    mesas {
        int numero "único en su restaurante"
        enum estado "libre u ocupada"
    }
    platos {
        string nombre
        int precio_centimos
        bool disponible
    }
    pedidos {
        enum estado "pendiente, preparando, listo, servido"
        int user_id "vacío si pide el cliente"
        int cuenta_id "vacío hasta que se divide"
    }
    lineas_pedido {
        int cantidad
        int precio_centimos "copiado al pedir"
        string notas
    }
    cuentas {
        int total_centimos
        enum estado "abierta o cerrada"
    }
    partes_cuenta {
        int persona "vacío si es un pedido pagado al hacerlo"
        int importe_centimos
        enum estado "pendiente, pendiente_efectivo, pagado"
    }
    pagos {
        int importe_centimos
        enum metodo "tarjeta o efectivo"
        string referencia_stripe "única"
    }
```

Para no llenar el diagrama, solo aparecen las columnas más importantes; las claves foráneas se ven en las líneas. La notación de las líneas: `||` es «uno», `o{` es «cero o muchos» y `|{` es «uno o muchos».

## Las tablas

| Tabla | Modelo | Qué guarda | Columnas clave |
|---|---|---|---|
| `restaurantes` | `Restaurante` | Cada bar que usa MesaYa, su suscripción y su clave de Stripe (cifrada) | `nombre`, `slug`, `suscripcion_estado`, `stripe_cobros_clave_secreta` |
| `users` *(de Laravel)* | `User` | El personal: administración y camareros | `rol`, `restaurante_id`, `pin`, `puede_cambiar_restaurante` |
| `dispositivos` | `Dispositivo` | Tablets de cocina y móviles de camarero emparejados | `tipo`, `codigo_hash`, `codigo_caduca_en`, `token_hash` |
| `mesas` | `Mesa` | Las mesas del local | `numero`, `estado` |
| `categorias` | `Categoria` | Secciones de la carta (Entrantes, Postres...) | `nombre`, `orden` |
| `platos` | `Plato` | Lo que se puede pedir | `precio_centimos`, `foto`, `disponible` |
| `alergenos` | `Alergeno` | Los 14 alérgenos legales, comunes a todos | `nombre`, `icono` |
| `alergeno_plato` | *(sin modelo)* | Qué alérgenos tiene cada plato | `alergeno_id`, `plato_id` |
| `pedidos` | `Pedido` | Cada comanda enviada a cocina | `mesa_id`, `user_id`, `cuenta_id`, `estado` |
| `lineas_pedido` | `LineaPedido` | Los platos de cada pedido | `plato_id`, `cantidad`, `precio_centimos`, `notas` |
| `cuentas` | `Cuenta` | Lo que debe una mesa | `total_centimos`, `estado` |
| `partes_cuenta` | `ParteCuenta` | Lo que paga cada persona | `persona`, `importe_centimos`, `metodo`, `estado`, `pedido_id` |
| `pagos` | `Pago` | Cada cobro realizado | `importe_centimos`, `metodo`, `referencia_stripe`, `user_id` |
| `solicitudes_configuracion` | `SolicitudConfiguracion` | La configuración asistida contratada por un restaurante | `estado`, `telefono`, `importe_centimos`, `referencia_stripe` |

Además están las tablas que Laravel trae de serie (`sessions`, `cache`, `jobs`, `migrations`, `password_reset_tokens`), que no se han tocado ni renombrado.

### Tablas intermedias y casos especiales

- **`alergeno_plato`** es una tabla *pivote*: un plato tiene varios alérgenos y un alérgeno está en varios platos (relación «muchos a muchos»). Solo guarda las parejas.
- **`users.rol`** admite `admin`, `camarero` y `cocina`. El valor `cocina` es de antes de que existieran los dispositivos: ya no se puede crear ninguna cuenta de cocina, pero se dejó para no tener que cambiar código ni tests ([migración de limpieza](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/database/migrations/2026_11_25_000004_limpiar_cuentas_de_cocina_y_camareros.php)).
- **`users.email` y `users.password`** pueden estar vacíos: los camareros no tienen correo ni contraseña, solo PIN.
- **`partes_cuenta.persona`** puede estar vacío: es la parte que crea un pedido pagado al hacerlo, que no corresponde a ninguna persona del reparto.

## Reglas que se guardan en la propia tabla

Algunas reglas no dependen del código: las impone MySQL, así que se cumplen aunque el código tuviera un fallo.

| Regla | Dónde |
|---|---|
| No puede haber dos mesas con el mismo número en un restaurante (sí en restaurantes distintos) | `unique(['restaurante_id', 'numero'])` en `mesas` |
| Ni dos categorías con el mismo nombre en un restaurante | `unique(['restaurante_id', 'nombre'])` en `categorias` |
| Ni dos partes con la misma persona en una cuenta | `unique(['cuenta_id', 'persona'])` en `partes_cuenta` |
| Un pago de Stripe solo se registra una vez | `referencia_stripe` única en `pagos` |
| El `slug` de cada restaurante es único | `unique()` en `restaurantes.slug` |
| Un estado solo puede tomar ciertos valores | Columnas `enum`, por ejemplo `pedidos.estado` |
| No se puede borrar un plato que está en algún pedido (el administrador puede marcarlo como no disponible) | `restrictOnDelete` en `lineas_pedido.plato_id` |
| Al borrar un restaurante, se borra todo lo suyo | `cascadeOnDelete` en los `restaurante_id` |

## El dinero, en céntimos

Todas las columnas de dinero acaban en `_centimos` y son números **enteros**: `precio_centimos = 1250` son 12,50 €. En la web se muestran con el componente `x-precio`.

¿Por qué no decimales? Los ordenadores guardan los números con decimales (`float`) de forma aproximada: en PHP, `0.1 + 0.2` no da exactamente `0.3`. Con céntimos enteros, las sumas son exactas, y eso es lo que permite asegurar que las partes de una cuenta suman **exactamente** el total (ver [Reglas de negocio](07-reglas-negocio.md)).

## El precio se copia al pedir

`lineas_pedido.precio_centimos` guarda el precio **en el momento del pedido**, copiado del plato por [`CrearPedido`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Acciones/CrearPedido.php#L77-L85). Si mañana el administrador sube el precio en la carta, los pedidos de hoy no cambian.

## Las migraciones

Las tablas no se crean a mano en MySQL, sino con **migraciones**: archivos PHP en [`database/migrations/`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/tree/main/database/migrations) que describen cada cambio. `php artisan migrate` los ejecuta en orden de fecha, así que cualquiera puede crear la misma base de datos desde cero.

Cada migración tiene un `up()` (aplicar el cambio) y un `down()` (deshacerlo). Su orden cuenta la historia del proyecto:

| Fecha | Qué se añadió |
|---|---|
| 16/11 | Restaurantes, rol y restaurante en `users`, mesas |
| 17/11 | Carta (categorías, alérgenos, platos) y pedidos con sus líneas |
| 23/11 | Cuentas, partes y pagos |
| 24/11 | La marca de desarrollador en `users` |
| 25/11 | Dispositivos, acceso con PIN, quién cobra cada pago, y la suscripción |
| 26/11 | Claves de Stripe de cada restaurante |
| 29/11 | Prueba gratuita, guía de primeros pasos y configuración asistida |

Por eso hay migraciones que solo **cambian** una tabla que ya existía, como la que añade `cuenta_id` a `pedidos` o la que deja el correo y la contraseña vacíos para los camareros.

## Datos de ejemplo

Los **seeders** de [`database/seeders/`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/tree/main/database/seeders) llenan la base de datos con datos inventados para probar y para la demo (`php artisan migrate --seed`). `AlergenosSeeder` crea los 14 alérgenos legales. Los datos son inventados (cuando hace falta, con Faker en castellano): no hay datos personales reales.
