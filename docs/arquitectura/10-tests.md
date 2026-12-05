# Tests

> [!NOTE]
> **En pocas palabras:** hay 383 tests automáticos que se ejecutan con `php artisan test` contra una base de datos MySQL aparte (`proyectoIA_test`). Cada test prepara unos datos, hace algo (por ejemplo, enviar una comanda) y comprueba el resultado. Seis de ellos son los **golden tests**, las reglas que no se pueden romper nunca.

## Qué es un test

Un test es un trozo de código que usa la aplicación como lo haría una persona y comprueba que el resultado es el esperado. Si alguien cambia algo y rompe una regla, el test falla y avisa antes de que el cambio llegue a `main`.

Ejemplo real, el golden test nº 3 ([`RepartoCuentaTest.php`, líneas 20-26](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/tests/Unit/RepartoCuentaTest.php#L20-L26)):

```php
public function test_dividir_entre_3_la_suma_de_las_partes_es_exactamente_el_total(): void
{
    $partes = DividirCuenta::repartirAPartesIguales(3100, 3);

    $this->assertSame([1034, 1033, 1033], $partes);
    $this->assertSame(3100, array_sum($partes));
}
```

- El nombre dice en castellano qué se comprueba, empezando por `test_`.
- **Hace algo:** divide 31,00 € (3100 céntimos) entre 3.
- **Comprueba:** `assertSame` falla si los dos valores no son idénticos. Aquí, que las partes sean 10,34 + 10,33 + 10,33 y que sumen exactamente 3100.

## Dos tipos de test

| Tipo | Carpeta | Qué prueba | Cuántos |
|---|---|---|---|
| **Unitario** | [`tests/Unit/`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/tree/main/tests/Unit) | Una función suelta, sin base de datos ni peticiones | 4 |
| **De funcionalidad** (*feature*) | [`tests/Feature/`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/tree/main/tests/Feature) | Una petición completa: rutas, middleware, controlador, base de datos y respuesta | 379 |

Un test de funcionalidad hace peticiones como un navegador, pero sin navegador. Por ejemplo, el golden test nº 2 ([`PantallaCocinaTest.php`, líneas 60-72](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/tests/Feature/PantallaCocinaTest.php#L60-L72)) prueba la regla en el modelo y también desde la pantalla de cocina:

```php
// En el modelo: devuelve false y no cambia nada.
$this->assertFalse($this->pedidoA->cambiarEstado('listo'));
$this->assertSame('pendiente', $this->pedidoA->fresh()->estado);

// Desde la pantalla de cocina: error 422 y sigue pendiente.
$this->cambiarEstado($this->cocineroA, $this->pedidoA, 'listo')
    ->assertStatus(422)
    ->assertJsonPath('mensaje', "El pedido #{$this->pedidoA->id} no puede pasar de pendiente a listo.");
```

`fresh()` vuelve a leer el pedido de la base de datos, para comprobar lo que se ha guardado de verdad y no solo lo que hay en memoria.

## Los seis golden tests

Son las reglas que el proyecto se comprometió a comprobar siempre (están en el `CLAUDE.md` del repositorio). Cada uno está marcado con un comentario «Golden test nº N» en el código.

| Nº | Regla | Test principal |
|:---:|---|---|
| 1 | Enviar una comanda crea el pedido con sus líneas y aparece en cocina | [`ComandasCamareroTest`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/tests/Feature/ComandasCamareroTest.php#L58) y, para el cliente, [`AutopedidoTest`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/tests/Feature/AutopedidoTest.php#L74) |
| 2 | No se puede pasar de `pendiente` a `listo` sin pasar por `preparando` | [`PantallaCocinaTest`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/tests/Feature/PantallaCocinaTest.php#L60) |
| 3 | Dividir entre 3: la suma de las partes es exactamente el total | [`RepartoCuentaTest`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/tests/Unit/RepartoCuentaTest.php#L20) y, de punta a punta, [`DividirCuentaTest`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/tests/Feature/DividirCuentaTest.php#L71) |
| 4 | Pagos mixtos: la mesa solo se cierra cuando todo está pagado | [`EfectivoYCierreTest`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/tests/Feature/EfectivoYCierreTest.php#L86) |
| 5 | Un plato no disponible no aparece en la carta del QR y no se puede pedir | [`CartaPublicaTest`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/tests/Feature/CartaPublicaTest.php#L60) y [`AutopedidoTest`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/tests/Feature/AutopedidoTest.php#L110) |
| 6 | Aislamiento: el restaurante A no ve datos del B | [`AislamientoRestaurantesTest`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/tests/Feature/AislamientoRestaurantesTest.php#L40), y muchos más repartidos (ver [Multi-restaurante](04-multi-restaurante.md#cómo-se-comprueba)) |

## Todos los tests, por tema

| Tema | Archivos (número de tests) |
|---|---|
| **Accesos y roles** | `ComprobarRolTest` (8), `AccesoCamareroPinTest` (12), `DispositivosTest` (15), `RedireccionTrasLoginTest` (3), `SelectorVistaTest` (4), `CambiarRestauranteTest` (7), `Auth/*` de Breeze (18) |
| **Aislamiento** | `AislamientoRestaurantesTest` (4) |
| **Carta, mesas y personal** | `GestionCartaTest` (18), `MesasTest` (14), `GestionPersonalTest` (21), `PanelAdminTest` (8) |
| **Pedidos y cocina** | `ComandasCamareroTest` (11), `PantallaCocinaTest` (11), `AvisosCamareroTest` (7) |
| **Cliente** | `CartaPublicaTest` (12), `AutopedidoTest` (13), `PagarAlPedirTest` (14) |
| **Cuenta y cobros** | `DividirCuentaTest` (12), `PlatosCompartidosTest` (11), `PagoStripeTest` (11), `EfectivoYCierreTest` (12), `CobroCamareroTest` (8), `RepartoCuentaTest` (3, unitario) |
| **Suscripción y Stripe del restaurante** | `SuscripcionTest` (17), `StripeWebhookTest` (10), `InformarSuscripcionTest` (7), `PruebaGratuitaTest` (14), `IntegracionStripeTest` (17), `ConfiguracionAsistidaTest` (7) |
| **Pantallas y diseño** | `ComponentesDisenoTest` (5), `LayoutsTest` (4), `InicioTest` (7), `PrimerosPasosTest` (8), `ProfileTest` (5), `EstadisticasTest` (11) |
| **Datos de ejemplo** | `PedidosEnCursoSeederTest` (8), `UsuariosAdminSeederTest` (4) |

Además quedan los dos `ExampleTest` que trae Laravel. En total, 383. Los resultados de la última revisión completa están en [`docs/06-proves.md`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/docs/06-proves.md).

## Cómo se ejecutan

```bash
php artisan test
```

La configuración está en [`phpunit.xml`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/phpunit.xml#L21-L34):

| Ajuste | Por qué |
|---|---|
| `DB_CONNECTION=mysql` y `DB_DATABASE=proyectoIA_test` | Los tests usan **MySQL**, igual que la aplicación, pero en una base de datos aparte. Así no borran los datos de desarrollo |
| `MAIL_MAILER=array` | Los correos no se envían: se guardan en memoria para comprobarlos |
| `SESSION_DRIVER=array`, `CACHE_STORE=array` | Sesión y caché en memoria, que se vacían en cada test |
| `BCRYPT_ROUNDS=4` | Cifrar contraseñas más rápido, solo en los tests |

## Herramientas que usan los tests

### Base de datos limpia en cada test: `RefreshDatabase`

Casi todos los tests de funcionalidad llevan `use RefreshDatabase;`. Cada test se ejecuta dentro de una transacción que se deshace al acabar, así que empieza siempre con la base de datos vacía y un test no afecta a otro.

### Datos de prueba: las *factories*

Una *factory* crea filas de ejemplo con una línea de código: `Restaurante::factory()->create()`. Están en [`database/factories/`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/tree/main/database/factories) (restaurantes, usuarios, mesas, categorías y platos). Los tests suelen crear dos restaurantes, A y B, para comprobar a la vez que todo funciona en A y que B no se ve.

### Entrar como alguien: `actingAs`

`$this->actingAs($usuario)` hace la petición como si ese usuario hubiera iniciado sesión. El proyecto lo amplía en [`tests/TestCase.php`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/tests/TestCase.php#L32): si el usuario es un camarero, crea también un dispositivo emparejado y envía su *cookie*, porque en la aplicación real un camarero solo puede estar dentro desde un móvil emparejado.

### Stripe de mentira

Los tests **nunca llaman a Stripe**: no hace falta internet ni claves. Como todo lo de Stripe pasa por una sola clase, [`PasarelaStripe`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Servicios/PasarelaStripe.php), se puede cambiar por una falsa de dos formas:

| Forma | Ejemplo | Cuándo |
|---|---|---|
| Una clase falsa escrita a mano | [`PasarelaStripeFalsa`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/tests/Fakes/PasarelaStripeFalsa.php#L21-L63) | El pago al pedir. Recuerda las sesiones que se crean y se le puede decir «di que no está pagada» o «di que se cobró otro importe» |
| Un *mock* de Laravel | `$this->mock(PasarelaStripe::class, ...)` | Cuando solo hace falta que un método devuelva algo concreto, o comprobar que **no** se llama |

En los dos casos se le dice a Laravel: «cuando alguien pida una `PasarelaStripe`, dale esta». Los controladores reciben la pasarela como parámetro, así que no notan la diferencia.

Con la falsa se prueban los casos difíciles de provocar a mano: una sesión no pagada, un importe distinto del calculado, una sesión de otra mesa o recargar la página de «pagado».

## Qué no cubren

- **El JavaScript** (el carrito, el *polling*, los botones de cocina) no tiene tests automáticos. Se prueba a mano en el navegador; las pruebas están apuntadas en el registro de IA y en [`docs/06-proves.md`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/docs/06-proves.md).
- **Stripe de verdad**: solo se prueba a mano, en modo test, con la tarjeta de prueba de Stripe.
