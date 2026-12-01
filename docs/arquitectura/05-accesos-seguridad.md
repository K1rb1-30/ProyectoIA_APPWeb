# Accesos y seguridad

> [!NOTE]
> **En pocas palabras:** el administrador entra con correo y contraseña. La cocina y los camareros solo pueden entrar desde aparatos del bar que el administrador ha emparejado: la tablet de cocina entra sola y el camarero, con su nombre y un PIN. El cliente no entra en ningún sitio. Las contraseñas, PIN y códigos se guardan cifrados de forma irreversible, y los cobros con tarjeta se confirman siempre preguntando a Stripe.

## Quién entra y cómo

| Quién | Cómo entra | Rutas que puede usar | Porteros (middleware) |
|---|---|---|---|
| **Administración** | Correo y contraseña en `/login` | `/panel`, `/admin/...` | `auth`, `rol:admin`, `suscripcion` |
| **Camarero** | Toca su nombre y escribe su PIN de 4 cifras, **en un móvil emparejado** | `/camarero/...` | `dispositivo`, `auth`, `rol:camarero`, `suscripcion` |
| **Cocina** | La tablet emparejada entra sola, sin cuenta | `/cocina/...` | `dispositivo`, `auth`, `rol:cocina`, `suscripcion` |
| **Cliente** | No entra: escanea el QR | `/r/{restaurante}/mesa/{numero}/...` | `suscripcion` |
| **Equipo y profesor** | Como administración, con la marca de desarrollador | Todas, con «Ver como» | Los mismos; `rol` y `suscripcion` les dejan pasar siempre |

Los middleware se registran con nombres cortos en [`bootstrap/app.php`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/bootstrap/app.php#L17-L22). Lo que hace cada uno:

| Middleware | Clase | Si no se cumple |
|---|---|---|
| `auth` | De Laravel | Lleva a la pantalla de acceso |
| `rol:...` | [`ComprobarRol`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Middleware/ComprobarRol.php#L23-L42) | 403, «No tienes permiso para entrar en esta página» |
| `dispositivo` | [`IdentificarDispositivo`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Middleware/IdentificarDispositivo.php#L37-L73) | Cierra la sesión del camarero y lo lleva a `/dispositivo` |
| `suscripcion` | [`ComprobarSuscripcion`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Middleware/ComprobarSuscripcion.php#L30-L61) | El admin va a «Tu suscripción»; el resto ve «Restaurante no disponible» |

No hay registro libre de personal: el `/register` de Breeze no existe. Los camareros los da de alta el administrador en «Personal», y `/registro` solo sirve para dar de alta un restaurante nuevo.

## Dispositivos: emparejar un aparato del bar

La cocina no tiene usuario, y el camarero no tiene correo. Lo que se identifica es el **aparato**. Para que un aparato cuente como «del bar», el administrador lo **empareja**:

```mermaid
sequenceDiagram
    actor Adm as Administración
    participant Ser as Servidor
    actor Tab as Tablet o móvil del bar

    Adm->>Ser: Crear dispositivo «Cocina 1»
    Ser->>Ser: Genera un código de 6 letras<br>y guarda solo su huella (hash)
    Ser-->>Adm: Muestra el código una vez (vale 10 minutos)
    Tab->>Ser: Abre /dispositivo y escribe el código
    Ser->>Ser: ¿Coincide la huella, no ha caducado<br>y no se ha usado ya?
    Ser->>Ser: Borra el código y crea un token largo<br>(guarda solo su huella)
    Ser-->>Tab: Cookie con el token (un año)
    loop En cada petición
        Tab->>Ser: Envía la cookie
        Ser->>Ser: Busca el dispositivo por la huella del token
    end
```

Todo esto está en el modelo [`Dispositivo`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/Dispositivo.php#L93-L143) y en [`DispositivoController::emparejar()`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Controllers/DispositivoController.php#L55-L80). Detalles que importan:

- **Huella (hash):** un resumen irreversible del dato (aquí, SHA-256). Con la huella se comprueba si un código es correcto, pero no se puede recuperar el código. Si alguien robara la base de datos, no tendría ni los códigos ni los tokens.
- **El código caduca a los 10 minutos** y solo sirve una vez.
- **La cookie la cifra Laravel** y es `httpOnly`: el JavaScript de la página no la puede leer.
- **Desvincular:** si el administrador desvincula el aparato, se borra el dispositivo con la huella de su token, y la cookie ya no sirve.
- El formulario del código admite **5 intentos por minuto** desde la misma IP, para que no se puedan probar códigos a lo loco.

### La tablet de cocina hace de «usuario»

`Dispositivo` extiende la misma clase que `User` (`Authenticatable`), así que Laravel puede tratarlo como alguien que ha iniciado sesión. Cuando llega la cookie de una tablet de cocina, [`IdentificarDispositivo`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Middleware/IdentificarDispositivo.php#L41-L47) la pone como usuario de esa petición. A partir de ahí:

- `auth` ve que hay alguien;
- `rol:cocina` ve que su rol es `cocina` (el rol de un dispositivo es su tipo);
- el filtro por restaurante usa el `restaurante_id` del dispositivo.

No guarda nada en la sesión: la cookie se comprueba en cada petición.

Un detalle técnico: este middleware tiene que ejecutarse **antes** de que Laravel busque los modelos de la dirección (por ejemplo, el `{pedido}` de `/cocina/pedidos/{pedido}`). Si no, el pedido se buscaría sin saber de qué restaurante es la tablet. Por eso se pone en la lista de prioridad ([`bootstrap/app.php`, líneas 34-37](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/bootstrap/app.php#L34-L37)).

## El camarero: nombre y PIN

En un móvil emparejado como «camarero», la pantalla `/dispositivo` muestra los nombres de los camareros **de ese restaurante**. Cada uno toca su nombre y escribe su PIN ([`DispositivoController::entrar()`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Controllers/DispositivoController.php#L87-L130)).

| Protección | Cómo |
|---|---|
| El PIN no se guarda tal cual | `'pin' => 'hashed'` en [`User`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/User.php#L38): se guarda su huella, como las contraseñas |
| No se pueden probar los 10.000 PIN | Tras 5 fallos seguidos, ese camarero en ese aparato tiene que esperar un minuto |
| Saber el PIN no basta | Solo funciona en un móvil emparejado **de su restaurante** |
| La sesión no se puede llevar a otro aparato | Al entrar se apunta el aparato en la sesión. En cada petición, `dispositivo` comprueba que sigue en él y que sigue emparejado; si no, cierra la sesión |
| Sesión nueva al entrar | `session()->regenerate()` cambia el identificador de sesión, para que no se pueda reutilizar uno anterior |

## Límites de peticiones

Un *throttle* limita cuántas veces se puede llamar a una dirección por minuto desde la misma IP. Si se pasa, Laravel responde «429, demasiadas peticiones».

| Dirección | Límite | Para qué |
|---|---|---|
| Inicio de sesión del admin | 5 fallos (de Breeze) | Probar contraseñas |
| Alta de restaurante | 5 por minuto | Altas en masa |
| Emparejar dispositivo | 5 por minuto | Probar códigos |
| Entrar con PIN | 30 por minuto por IP, más los 5 fallos por camarero | Probar PIN |
| Pagar al pedir y pagar una parte con tarjeta | 10 por minuto | Abrir sesiones de pago sin parar |
| Elegir efectivo | 10 por minuto | |
| Dividir la cuenta | 20 por minuto | |

Están en [`routes/web.php`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/routes/web.php#L45-L139).

## Pagos con tarjeta

| Riesgo | Qué se hace |
|---|---|
| Que MesaYa vea los datos de la tarjeta | El cliente los escribe en la página de Stripe, nunca en MesaYa |
| Que alguien escriba a mano la dirección de «pagado» | Al volver, el servidor **pregunta a Stripe** si la sesión está cobrada, por qué importe y para qué mesa (ver [Una mesa de principio a fin](01-recorrido.md#2a-pide-el-cliente-primero-paga)) |
| Que el navegador cambie los precios | El total se calcula con los precios de la base de datos |
| Cobrar dos veces el mismo pago | La referencia de Stripe es única en la tabla `pagos` |
| Usar dinero real | Solo se aceptan claves de prueba: el formulario rechaza las que llevan `_live_` ([`IntegracionStripeRequest`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Requests/Admin/IntegracionStripeRequest.php#L31-L39)) |

### La clave de Stripe de cada restaurante

Cada restaurante cobra a sus clientes con **su propia cuenta de Stripe**. El administrador pega su clave secreta en «Integraciones», y el servidor:

1. Comprueba con Stripe que la clave funciona antes de guardarla.
2. La guarda **cifrada** (`'encrypted'` en [`Restaurante`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/Restaurante.php#L43-L59)). En la base de datos solo hay texto ilegible; se descifra con la `APP_KEY` del servidor.
3. La oculta: no sale nunca al convertir el restaurante en JSON, y si el formulario tiene un error, no se devuelve a la página ([`bootstrap/app.php`, línea 43](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/bootstrap/app.php#L43)).
4. En la pantalla solo enseña las 4 últimas cifras.

Solo [`PasarelaStripe`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Servicios/PasarelaStripe.php) usa la clave.

Cifrar no es lo mismo que la huella de los PIN: la clave **hay que poder recuperarla** para hablar con Stripe, mientras que un PIN solo hay que poder **comprobarlo**.

### El webhook de Stripe

Stripe avisa a MesaYa de lo que pasa con la suscripción mensual del restaurante (impagos, cancelaciones, renovaciones) enviando un POST a `/stripe/webhook`. Ese aviso no viene de un navegador, así que no lleva token CSRF y está excluido de esa comprobación. En su lugar, [`StripeWebhookController`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Controllers/StripeWebhookController.php#L46-L57) comprueba la **firma** del aviso: con una firma falsa responde 400 y no toca nada.

## La suscripción del restaurante

Para usar MesaYa, el restaurante paga una suscripción mensual (o está en el periodo de prueba). [`ComprobarSuscripcion`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Http/Middleware/ComprobarSuscripcion.php#L30-L61) lo comprueba en las pantallas del personal y del QR:

- El restaurante se saca de quien está conectado o, en el QR, de la dirección.
- Si la suscripción no está activa ni en prueba, el administrador va a «Tu suscripción» y los demás ven «Restaurante no disponible».
- La vuelta de Stripe después de pagar **no** se bloquea: un pago que el cliente ya ha hecho se registra siempre, aunque la suscripción caduque mientras paga.

## Protecciones que pone Laravel

| Protección | Contra qué |
|---|---|
| **Token CSRF** en cada formulario | Que otra web envíe formularios en tu nombre |
| **Escapado en Blade** (`{{ }}`) | Que alguien meta código JavaScript en un nombre de plato o una nota (XSS). Solo hay un `{!! !!}` (sin escapar), para el dibujo SVG del QR que genera la librería |
| **Consultas preparadas** de Eloquent | Inyección SQL |
| **Validación** (`validate` y Form Requests) | Datos con formato incorrecto |
| **Contraseñas con hash** (`'password' => 'hashed'`) | Que se lean si se roba la base de datos |

## Secretos

- Las claves (base de datos, Stripe, correo, `APP_KEY`) van solo en el archivo `.env` de cada máquina, que **no está en el repositorio**.
- En el código se leen con `env()` dentro de `config/*.php`, y con `config()` en el resto.
- `.env.example` lista las variables necesarias con valores vacíos o de ejemplo.
