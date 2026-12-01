# Arquitectura general

> [!NOTE]
> **En pocas palabras:** MesaYa es una sola aplicación web. Los navegadores le piden páginas y datos, ella decide qué se puede hacer, lo guarda en una base de datos MySQL y, para cobrar con tarjeta, habla con Stripe.

## Contexto: quién usa el sistema y con qué se conecta

```mermaid
flowchart LR
    ADM(["Administración"]) --> MY["MesaYa"]
    CAM(["Camarero"]) --> MY
    COC(["Cocina"]) --> MY
    CLI(["Cliente"]) --> MY
    DEV(["Equipo de desarrollo"]) --> MY

    MY <-->|"cobros y suscripciones"| STR["Stripe (modo test)"]
    MY -->|"aviso de configuración contratada"| MAIL["Correo"]
```

## Contenedores: las piezas que se ejecutan

Un «contenedor», en este contexto, es cada programa o almacén que funciona por separado (no tiene que ver con Docker).

```mermaid
flowchart TB
    subgraph NAV["Navegador (móvil, tablet u ordenador)"]
        HTML["Páginas HTML con Tailwind"]
        JS["JavaScript: Alpine, carrito y polling"]
    end

    subgraph SRV["Servidor"]
        APP["Aplicación Laravel"]
        FOTOS[/"Fotos de los platos (disco)"/]
    end

    BD[("MySQL")]
    API["Stripe: API"]
    PAGO["Stripe: página de pago"]

    HTML -->|"formularios y enlaces"| APP
    JS -->|"pide JSON cada 5 s"| APP
    APP --> BD
    APP --> FOTOS
    APP -->|"crea y consulta sesiones de pago"| API
    HTML -.->|"redirige para pagar"| PAGO
    API -.->|"webhook: avisos de la suscripción"| APP
```

Tres ideas que explican el diagrama:

- **Las páginas las genera el servidor.** No hay una aplicación JavaScript aparte: el navegador recibe HTML ya montado y solo usa JavaScript para lo que cambia sin recargar.
- **Los datos de la tarjeta no pasan por MesaYa.** El cliente los escribe en la página de Stripe.
- **No hay WebSockets.** Cuando una pantalla necesita estar al día, pregunta cada 5 segundos (*polling*).

## El viaje de una petición

Cada clic recorre las mismas capas, como una cadena de puestos en la que cada uno hace una sola cosa:

```mermaid
flowchart LR
    P["Petición del navegador"] --> R["Rutas"]
    R --> M["Middleware"]
    M --> V["Form Request<br>(validación)"]
    V --> C["Controlador"]
    C --> N["Acciones, servicios<br>y modelos"]
    N <--> BD[("MySQL")]
    C --> S["Vista Blade o JSON"]
    S --> NAV["Respuesta"]
```

| Capa | Su trabajo, en lenguaje llano | Dónde está |
|---|---|---|
| **Rutas** | El índice: a cada dirección le asigna quién la atiende | [`routes/web.php`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/routes/web.php) y [`routes/auth.php`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/routes/auth.php) |
| **Middleware** | El portero: comprueba quién eres antes de dejarte pasar | [`app/Http/Middleware/`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/tree/main/app/Http/Middleware) |
| **Form Request** | Revisa que los datos del formulario sean válidos | [`app/Http/Requests/`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/tree/main/app/Http/Requests) |
| **Controlador** | El coordinador: recibe la petición y decide qué responder | [`app/Http/Controllers/`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/tree/main/app/Http/Controllers) |
| **Acciones y servicios** | Las reglas delicadas, escritas una sola vez | [`app/Acciones/`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/tree/main/app/Acciones), [`app/Servicios/`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/tree/main/app/Servicios) |
| **Modelos** | Cada uno representa una tabla y las reglas de sus datos | [`app/Models/`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/tree/main/app/Models) |
| **Vistas Blade** | Plantillas que generan el HTML | [`resources/views/`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/tree/main/resources/views) |

No todas las peticiones pasan por todas las capas: una pantalla sencilla va del controlador a la vista, y no todos los formularios tienen su propio Form Request.

### Ejemplo: el camarero envía una comanda

**1. La ruta** dice qué comprobaciones hacen falta y quién la atiende ([`web.php`, líneas 261-264](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/routes/web.php#L261-L264)):

```php
Route::middleware(['dispositivo', 'auth', 'rol:camarero', 'suscripcion'])->prefix('camarero')->group(function () {
    Route::get('/mesas', [ComandaController::class, 'mesas'])->name('camarero.mesas');
    Route::get('/mesas/{mesa}/comanda', [ComandaController::class, 'create'])->name('camarero.comanda.crear');
    Route::post('/mesas/{mesa}/comanda', [ComandaController::class, 'store'])->name('camarero.comanda.guardar');
```

- La primera línea aplica cuatro porteros a todo el grupo y antepone `/camarero` a las direcciones.
- `get` sirve para **ver** una página y `post` para **enviar** datos.
- `{mesa}` es un hueco: Laravel busca la mesa con ese identificador y se la entrega al controlador.
- `name` pone un nombre a la ruta, para enlazarla sin escribir la dirección.

**2. Los middleware** se comprueban antes de llegar al controlador:

| Middleware | Pregunta que hace |
|---|---|
| `dispositivo` | Si es la tablet de cocina, la reconoce por su *cookie* y la deja pasar como «usuario» con el rol `cocina`. Si es un camarero, ¿sigue en el móvil emparejado con el que entró? |
| `auth` | ¿Ha iniciado sesión? |
| `rol:camarero` | ¿Su rol puede entrar aquí? |
| `suscripcion` | ¿El restaurante tiene la suscripción en prueba o activa? |

Además, Laravel comprueba en cada envío el **token CSRF**, que impide que otra web envíe formularios en tu nombre. La única excepción es el aviso (*webhook*) de Stripe, que no viene de un navegador ([`bootstrap/app.php`, línea 27](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/bootstrap/app.php#L27)).

**3. El Form Request** [`ComandaRequest`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Requests/Camarero/ComandaRequest.php#L23) exige al menos un plato y cantidades entre 1 y 99.

**4. El controlador** delega en la acción y responde ([`ComandaController.php`, líneas 60-69](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Controllers/Camarero/ComandaController.php#L60-L69)):

```php
public function store(ComandaRequest $request, Mesa $mesa, CrearPedido $crearPedido): RedirectResponse
{
    // array_values quita las claves (que son los ids de plato) y deja una
    // lista normal. Si algún plato no vale, CrearPedido lanza un error de
    // validación y Laravel vuelve al formulario con el mensaje.
    $crearPedido->ejecutar($mesa, array_values($request->validated('lineas')), $request->user());

    return redirect()->route('camarero.mesas')
        ->with('estado', 'Comanda de la mesa '.$mesa->numero.' enviada a cocina.');
}
```

- Laravel crea y entrega los tres parámetros del método; nadie tiene que construirlos a mano.
- `validated('lineas')` devuelve solo los datos que han superado la validación.
- `$request->user()` es el camarero, que queda apuntado en el pedido.
- `redirect()->route(...)->with(...)` vuelve a las mesas con un mensaje de confirmación.

**5. La acción** [`CrearPedido`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Acciones/CrearPedido.php#L33) guarda el pedido y sus líneas.

## Dónde vive la lógica delicada

| Clase | Responsabilidad |
|---|---|
| [`CrearPedido`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Acciones/CrearPedido.php) | El único sitio donde se crean pedidos |
| [`PagarPedido`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Acciones/PagarPedido.php) | El pedido que el cliente paga al hacerlo |
| [`DividirCuenta`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Acciones/DividirCuenta.php) | El reparto de la cuenta, igual para cliente y camarero |
| [`PasarelaStripe`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Servicios/PasarelaStripe.php) | El único sitio que habla con Stripe. En los tests se sustituye por una simulación |
| [`EstadisticasRestaurante`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Estadisticas/EstadisticasRestaurante.php) | Los cálculos de ventas |

## Estructura de carpetas

```text
app/
  Acciones/          crear pedidos, pagar al pedir y dividir cuentas
  Estadisticas/      cálculos de las estadísticas
  Http/Controllers/  Admin/, Camarero/, Cocina/, Cliente/ y los generales
  Http/Middleware/   rol, dispositivo y suscripción
  Http/Requests/     validación de formularios
  Mail/              correo de aviso al equipo
  Models/            modelos y, en Concerns/, el filtro por restaurante
  Providers/         arranque de la aplicación (el de Laravel, sin cambios)
  Servicios/         la comunicación con Stripe
  View/Components/   las plantillas base de las páginas (de Breeze)
bootstrap/app.php    registro de los middleware y excepciones
config/              configuración; las claves se leen del .env
database/            migraciones (tablas), factories y seeders (datos de ejemplo)
lang/es/             textos y mensajes en castellano
resources/           vistas Blade, estilos y JavaScript
routes/              direcciones de la aplicación
tests/               pruebas automáticas
docs/                documentación
```

## Qué pone Laravel y qué hemos escrito

| Viene con Laravel o Breeze | Es propio de MesaYa |
|---|---|
| Rutas, sesiones, protección CSRF, validación y acceso a la base de datos | Las reglas de pedidos, cuentas y cobros |
| Pantallas de acceso y recuperación de contraseña (Breeze), traducidas | El aislamiento entre restaurantes, los dispositivos y el PIN |
| La tabla `users` y el modelo `User` | Las tablas de negocio y sus modelos |

Las librerías externas añadidas en el servidor son dos: `stripe/stripe-php` (pagos) y `simplesoftwareio/simple-qrcode` (códigos QR).
