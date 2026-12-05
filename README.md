<a id="inicio"></a>

<div align="center">

# MesaYa

### De la mesa a la cocina, y de la cocina a la cuenta

Comandas para bares y restaurantes: el cliente pide desde el QR de su mesa<br>y la cocina se entera al momento.

![Laravel 13](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP 8.3+](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL 8](https://img.shields.io/badge/MySQL-8-4479A1?style=for-the-badge&logo=mysql&logoColor=white)<br>
![Tailwind CSS 3](https://img.shields.io/badge/Tailwind_CSS-3-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Alpine.js 3](https://img.shields.io/badge/Alpine.js-3-8BC0D0?style=for-the-badge&logo=alpinedotjs&logoColor=black)
![Stripe en modo test](https://img.shields.io/badge/Stripe-modo_test-635BFF?style=for-the-badge&logo=stripe&logoColor=white)

[Qué es](#que-es) · [Capturas](#capturas) · [Funcionalidades](#funcionalidades) · [Decisiones](#decisiones) · [Instalación](#instalacion) · [Estado](#estado) · [Documentación](#documentacion)

<img src="docs/capturas/flujo-comanda.gif" width="850" alt="Animación en cinco pasos: el camarero envía una comanda, cocina la prepara y el camarero recibe el aviso de plato listo">

<sub>Una comanda de principio a fin: el móvil del camarero y la tablet de cocina, con datos inventados.</sub>

</div>

---

<a id="que-es"></a>

## 🍽️ Qué es MesaYa

Un SaaS que lleva el recorrido de una comanda a pantallas. El cliente no instala nada ni se registra, y **cada restaurante solo ve sus propios datos**.

| En muchos bares... | Con MesaYa |
|---|---|
| El camarero apunta en papel y camina hasta la cocina | La comanda llega a la pantalla de cocina |
| El cliente espera la carta y a que le tomen nota | Escanea el QR de su mesa y pide |
| Nadie ve de un vistazo qué está listo | Tablero por estados y aviso al camarero |
| Pagar por separado se calcula a mano | La cuenta se divide sola, al céntimo |
| Los alérgenos no siempre se ven | Cada plato muestra cuáles contiene |

<p align="right"><a href="#inicio">Volver arriba ↑</a></p>

<a id="capturas"></a>

## 📸 Capturas

### Portada

![Página de inicio de MesaYa con el título «La mesa pide. La cocina se entera. La cuenta cuadra.»](docs/capturas/inicio.png)

### Cliente, sin registro

| <img src="docs/capturas/cliente-carta.png" width="250" alt="Carta del restaurante en el móvil del cliente"> | <img src="docs/capturas/cliente-pedido.png" width="250" alt="Pedido del cliente antes de pagar"> | <img src="docs/capturas/cliente-cuenta.png" width="250" alt="División de la cuenta entre tres personas"> |
|:---:|:---:|:---:|
| Carta por QR | Mi pedido | Dividir la cuenta |

### Camarero, en el móvil

<div align="center">

| <img src="docs/capturas/camarero-mesas.png" width="250" alt="Mesas ocupadas y libres en el móvil"> | <img src="docs/capturas/camarero-comanda.png" width="250" alt="Nueva comanda con platos y notas"> | <img src="docs/capturas/camarero-detalle-mesa.png" width="250" alt="Cuenta de una mesa con lo que falta por cobrar"> |
|:---:|:---:|:---:|
| Mesas | Nueva comanda | Cuenta y cobro |

</div>

### Cocina, en una tablet

![Tablero de cocina con pedidos pendientes, preparando y listos](docs/capturas/cocina-tablero.png)

### Administración

| ![Panel con las ventas del día, la carta y las mesas](docs/capturas/admin-panel.png) | ![Carta con precios, alérgenos y disponibilidad](docs/capturas/admin-carta.png) |
|:---:|:---:|
| Panel | Carta |

<details>
<summary><b>Ver más: el resto de pantallas</b></summary>

<br>

| ![Ventas del día y gráfico de ventas por día](docs/capturas/admin-estadisticas.png) | ![Cuadrícula de mesas con su código QR](docs/capturas/admin-mesas-qr.png) |
|:---:|:---:|
| Estadísticas | Mesas y QR |
| ![Lista del personal del restaurante](docs/capturas/admin-personal.png) | ![Lista de dispositivos emparejados](docs/capturas/admin-dispositivos.png) |
| Personal | Dispositivos del bar |
| ![Alta de un restaurante en tres pasos](docs/capturas/registro.png) | ![Suscripción en periodo de prueba](docs/capturas/admin-suscripcion.png) |
| Alta de un restaurante | Suscripción |
| ![Integraciones, sin cuenta de Stripe conectada](docs/capturas/admin-integraciones.png) | ![Primera página de la guía de primeros pasos](docs/capturas/admin-primeros-pasos.png) |
| Integraciones | Primeros pasos |
| ![Servicio de configuración asistida](docs/capturas/admin-configuracion-asistida.png) | ![Pantalla de acceso con correo y contraseña](docs/capturas/login.png) |
| Configuración asistida | Acceso del personal |

</details>

Todas las pantallas, explicadas por rol, están en el [manual de usuario](docs/05-manual-usuari.md).

<p align="right"><a href="#inicio">Volver arriba ↑</a></p>

<a id="recorrido"></a>

## 🔁 El recorrido de una mesa

1. El cliente escanea el **QR de su mesa** y ve la carta con precios y alérgenos.
2. **Pide**: desde su móvil (pagando con tarjeta al momento) o al camarero.
3. La **cocina** recibe el pedido y lo pasa de *pendiente* a *preparando* y a *listo*.
4. El **camarero** recibe el aviso y sirve el plato.
5. Lo que quede por pagar se **divide**, a partes iguales o por platos.
6. Cada persona paga **con tarjeta o en efectivo**.
7. Cuando todo está pagado, se **cierra la mesa**.

```mermaid
flowchart TD
    QR["Cliente escanea el QR de la mesa"] --> CARTA["Ve la carta"]
    CARTA --> QUIEN{"¿Cómo pide?"}
    QUIEN -->|Desde el móvil| STRIPE["Paga con tarjeta en Stripe (modo test)"]
    QUIEN -->|Al camarero| COMANDA["El camarero envía la comanda"]
    STRIPE --> PEND["Cocina: pendiente"]
    COMANDA --> PEND
    PEND --> PREP["Preparando"]
    PREP --> LISTO["Listo: aviso al camarero"]
    LISTO --> SERV["Servido"]
    SERV --> RESTA{"¿Queda algo por pagar?"}
    RESTA -->|Sí| DIVIDIR["Dividir la cuenta"]
    DIVIDIR --> TARJETA["Tarjeta"]
    DIVIDIR --> EFECTIVO["Efectivo o TPV, lo cobra el camarero"]
    TARJETA --> CERRAR["Cerrar la mesa"]
    EFECTIVO --> CERRAR
    RESTA -->|No| CERRAR
```

> [!IMPORTANT]
> Un pedido hecho desde el QR **no llega a cocina hasta que Stripe confirma el pago**. El QR es una dirección fija y, sin esta regla, cualquiera con una foto podría llenar la cocina de pedidos falsos.

<p align="right"><a href="#inicio">Volver arriba ↑</a></p>

<a id="funcionalidades"></a>

## 👥 Funcionalidades por rol

| Rol | Cómo entra |
|---|---|
| **Admin** | Con correo y contraseña |
| **Camarero** | Con su nombre y un PIN de 4 cifras, en un dispositivo emparejado |
| **Cocina** | No tiene cuenta: una tablet emparejada en «Dispositivos» entra directa al tablero |
| **Cliente** | Sin registro, escaneando el QR de su mesa |

### Admin

- Panel con las ventas del día, las mesas y los pedidos en curso.
- Carta: categorías, platos con foto, precio y disponibilidad, y los **14 alérgenos** de declaración obligatoria.
- Mesas con su QR fijo y página para imprimirlos o guardarlos en PDF.
- Personal y dispositivos del bar (emparejar y desvincular).
- Integraciones (su cuenta de Stripe de prueba), suscripción y configuración asistida.
- Estadísticas: ventas por día, platos más pedidos y tarjeta frente a efectivo.

### Camarero

- Mesas libres y ocupadas, y comandas con notas para cocina.
- Aviso cuando un pedido está listo.
- Dividir la cuenta, cobrar en efectivo (con cálculo del cambio) o con el TPV del bar y cerrar la mesa.
- Resumen de cobros, con quién cobró cada pago.

### Cocina

- Tablero por columnas que se actualiza solo.
- Un paso cada vez: no se puede saltar de *pendiente* a *listo*.
- Tiempo de espera de cada pedido, destacado cuando se alarga.

### Cliente

- Carta con alérgenos; los platos agotados no aparecen.
- Pedido y pago desde el móvil, y seguimiento de su estado.
- Cuenta dividida a partes iguales o por platos, también compartidos.
- Pago de su parte con tarjeta o aviso para pagar en efectivo.

<details>
<summary><b>Además: lo que hace que sea un SaaS</b></summary>

<br>

| Función | En qué consiste |
|---|---|
| Alta de restaurantes | Un local nuevo se registra solo en `/registro` |
| Suscripción | Cuota mensual con Stripe (modo test) y 30 días de prueba por defecto; sin suscripción activa no se puede usar |
| Webhook de Stripe | Registra impagos, cancelaciones y renovaciones, comprobando la firma de cada aviso |
| Cobros de cada local | El restaurante conecta sus propias claves de prueba de Stripe, que se guardan cifradas |
| Primeros pasos | Guía que se abre la primera vez que el admin entra |
| Configuración asistida | Servicio de pago único para que el equipo de MesaYa prepare el restaurante |
| Equipo de desarrollo | Cuentas especiales que cambian de restaurante y usan «Ver como» para recorrer las pantallas |

</details>

<p align="right"><a href="#inicio">Volver arriba ↑</a></p>

<a id="decisiones"></a>

## 🧱 Stack y decisiones técnicas

| Parte | Tecnología |
|---|---|
| Backend | Laravel 13 (PHP 8.3+) y Laravel Breeze |
| Frontend | Blade, Tailwind CSS 3 y Alpine.js |
| Base de datos | MySQL, también en local |
| Pagos | Stripe Checkout en modo test |
| QR y gráficos | `simplesoftwareio/simple-qrcode` y Chart.js |

| Decisión | Por qué |
|---|---|
| **Dinero en céntimos** (enteros) | Sin errores de redondeo: las partes de una cuenta suman exactamente el total |
| **Multi-restaurante con *global scope*** | El filtro por restaurante se añade automáticamente a las consultas de los modelos; donde no llega, se filtra a mano |
| **Polling cada 5 s** en vez de WebSockets | Es suficiente para un bar, más fácil de explicar y no necesita otro servidor |
| **QR en una página imprimible** | El navegador ya guarda en PDF, así que no hace falta otra librería |
| **Fuentes en local** | La demo no depende del wifi para cargarlas y no se envían datos del cliente a terceros |
| **Diseño «Comanda impresa»** | Tinta sobre papel y un solo color de acento, para que cada pantalla tenga una jerarquía clara |

Más detalle en el [diseño técnico](docs/03-disseny.md). Cómo se ha diseñado la web, con el antes y el después, en [Diseño visual](docs/03-disseny.md#diseno-visual).

### Problemas que tuvimos que resolver

| Problema | Solución |
|---|---|
| El QR es una dirección fija: con una foto se podían hacer pedidos falsos | El pedido del QR se paga antes de llegar a cocina |
| 23,00 € entre 3 no da un número exacto | División entera y el céntimo que sobra a la primera parte |
| Reactivar una suscripción impagada creaba una segunda en Stripe | Se reactiva desde el portal de cliente de Stripe |
| Error 500 en local con PHP 8.5, GD y OPcache a la vez | OPcache desactivado en local |

<p align="right"><a href="#inicio">Volver arriba ↑</a></p>

<a id="datos"></a>

## 🗄️ Modelo de datos

Las tablas de negocio, sin las internas de Laravel.

<details>
<summary><b>Ver el diagrama entidad-relación</b></summary>

```mermaid
erDiagram
    restaurantes ||--o{ users : "tiene personal"
    restaurantes ||--o{ mesas : tiene
    restaurantes ||--o{ categorias : tiene
    restaurantes ||--o{ platos : tiene
    restaurantes ||--o{ pedidos : tiene
    restaurantes ||--o{ cuentas : tiene
    restaurantes ||--o{ dispositivos : empareja
    restaurantes ||--o| solicitudes_configuracion : "puede pedir"
    categorias ||--o{ platos : agrupa
    platos ||--o{ alergeno_plato : tiene
    alergenos ||--o{ alergeno_plato : "aparece en"
    mesas ||--o{ pedidos : recibe
    mesas ||--o{ cuentas : "se cobra en"
    users |o--o{ pedidos : toma
    pedidos ||--|{ lineas_pedido : contiene
    platos ||--o{ lineas_pedido : "se pide en"
    cuentas |o--o{ pedidos : incluye
    cuentas ||--o{ partes_cuenta : "se divide en"
    pedidos |o--o{ partes_cuenta : "pagado al pedir"
    partes_cuenta ||--o{ pagos : "se paga con"
    users |o--o{ pagos : cobra

    restaurantes {
        string nombre
        string slug
        string suscripcion_estado
    }
    users {
        string name
        string rol
        bigint restaurante_id
    }
    mesas {
        bigint restaurante_id
        int numero
        string estado
    }
    categorias {
        bigint restaurante_id
        string nombre
        int orden
    }
    platos {
        bigint restaurante_id
        bigint categoria_id
        string nombre
        int precio_centimos
        bool disponible
    }
    alergenos {
        string nombre
        string icono
    }
    alergeno_plato {
        bigint alergeno_id
        bigint plato_id
    }
    pedidos {
        bigint restaurante_id
        bigint mesa_id
        bigint user_id
        bigint cuenta_id
        string estado
    }
    lineas_pedido {
        bigint pedido_id
        bigint plato_id
        int cantidad
        int precio_centimos
        string notas
    }
    cuentas {
        bigint restaurante_id
        bigint mesa_id
        int total_centimos
        string estado
    }
    partes_cuenta {
        bigint cuenta_id
        bigint pedido_id
        int persona
        int importe_centimos
        string metodo
        string estado
    }
    pagos {
        bigint parte_cuenta_id
        bigint user_id
        int importe_centimos
        string metodo
        string referencia_stripe
    }
    dispositivos {
        bigint restaurante_id
        string tipo
        string nombre
        timestamp emparejado_en
    }
    solicitudes_configuracion {
        bigint restaurante_id
        string estado
        int importe_centimos
    }
```

</details>

**Estados:**

- Pedido: `pendiente` → `preparando` → `listo` → `servido`.
- Parte de la cuenta: `pendiente` → `pagado` (tarjeta), o `pendiente` → `pendiente_efectivo` → `pagado` (efectivo).
- Mesa: `libre` ↔ `ocupada`.

<p align="right"><a href="#inicio">Volver arriba ↑</a></p>

<a id="instalacion"></a>

## ⚙️ Instalación rápida en local

**Requisitos**

| Programa | Versión |
|---|---|
| PHP | 8.3 o superior |
| Composer | 2.x |
| Node.js y npm | 20 o superior |
| MySQL | 8.0 (no se usa SQLite) |

En el `php.ini` (para saber cuál es: `php --ini`):

- Activa `extension=gd` (la exigen los códigos QR), además de `intl`, `mbstring`, `openssl`, `pdo_mysql`, `fileinfo` y `zip`.
- Pon `opcache.enable=0`. Con PHP 8.5, GD y OPcache a la vez, el servidor local puede dar error 500.

**1. Descargar e instalar**

```bash
git clone https://github.com/K1rb1-30/ProyectoIA_APPWeb.git
cd ProyectoIA_APPWeb
composer install
npm install
```

**2. Crear las bases de datos en MySQL**

```sql
CREATE DATABASE proyectoIA CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE proyectoIA_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

**3. Configurar el entorno**

```bash
cp .env.example .env
php artisan key:generate
```

Rellena en tu `.env` las variables que indica [`.env.example`](.env.example). El `.env` no se sube nunca a Git, y las claves de Stripe son **siempre de modo test**.

**4. Crear las tablas y arrancar**

```bash
php artisan migrate --seed
php artisan storage:link
composer run dev
```

La aplicación queda en `http://localhost:8000`. Los datos de ejemplo son inventados y solo para local.

La guía completa, con Stripe, el webhook y los problemas frecuentes, está en [`docs/04-installacio.md`](docs/04-installacio.md).

<p align="right"><a href="#inicio">Volver arriba ↑</a></p>

<a id="tests"></a>

## ✅ Tests

```bash
php artisan test
```

Son **383 tests**. Se ejecutan contra la base de datos `proyectoIA_test`, así que no tocan tus datos, y no necesitan claves de Stripe.

**Los 6 *golden tests*:**

| Nº | Qué comprueba |
|:---:|---|
| 1 | Enviar una comanda crea el pedido con sus líneas y aparece en cocina |
| 2 | No se puede pasar de `pendiente` a `listo` sin pasar por `preparando` |
| 3 | Al dividir entre 3, las partes suman exactamente el total |
| 4 | Con pagos mixtos, la mesa solo se cierra cuando todo está pagado |
| 5 | Un plato no disponible no aparece en la carta del QR y no se puede pedir |
| 6 | El restaurante A no ve los datos del restaurante B |

En [`docs/06-proves.md`](docs/06-proves.md) está en qué archivo vive cada uno.

<p align="right"><a href="#inicio">Volver arriba ↑</a></p>

<a id="estado"></a>

## 🚦 Estado del proyecto

A 05/12/2026. Presentación con demo en vivo la semana del 7/12/2026.

| Versión | Qué incluye | Estado |
|---|---|---|
| **v0.1** (MVP) | Login y roles, multi-restaurante, carta y alérgenos, mesas y QR, comandas, cocina y avisos | ✅ Publicada (etiqueta `v0.1`) |
| **v1.0** | Carta por QR, autopedido, dividir la cuenta, tarjeta y efectivo, cierre de mesa, estadísticas y la parte SaaS | ✅ Publicada (etiqueta `v1.0`) |
| **v1.1** | Rediseño visual v2, documentación técnica y documentación al día ([CHANGELOG](CHANGELOG.md)) | 🟡 Sin etiqueta todavía |

**Pendiente**

- [x] Manual de usuario ([`docs/05-manual-usuari.md`](docs/05-manual-usuari.md))
- [x] Revisión de seguridad ([`docs/06-proves.md`](docs/06-proves.md), apartado 5)
- [x] Ensayo de la demo
- [x] Etiqueta `v1.0`

**Limitaciones conocidas**

- **No está desplegada:** la demo se hace en local. El despliegue queda aparcado ([qué haría falta](docs/04-installacio.md)).
- **Solo pagos de prueba:** Stripe funciona siempre en modo test.
- **Sin WebSockets:** las pantallas se actualizan cada 5 segundos.
- **Prueba gratuita:** es una por restaurante, pero no impide repetirla con otro correo y otro restaurante.

**Ideas para más adelante:** Stripe Connect para los cobros de cada local, reservas, reserva con plato, plano de mesas, ticket en PDF y modo oscuro de cocina.

<p align="right"><a href="#inicio">Volver arriba ↑</a></p>

<a id="documentacion"></a>

## 📁 Estructura y documentación

```text
app/
  Acciones/          crear pedidos y dividir cuentas
  Estadisticas/      cálculos de las estadísticas
  Http/Controllers/  Admin/, Camarero/, Cocina/, Cliente/
  Http/Middleware/   rol, dispositivo y suscripción
  Models/            modelos y el filtro por restaurante
  Servicios/         único punto que habla con Stripe
database/            migraciones, factories y seeders
lang/es/             textos y mensajes en castellano
resources/           vistas Blade, CSS y JavaScript
routes/              rutas de la aplicación
tests/               tests de funcionalidad y unitarios
docs/                documentación
```

| Documento | Contenido |
|---|---|
| [Propuesta](docs/01-proposta.md) | Idea, roles y planificación inicial |
| [Requisitos](docs/02-requisits.md) | Requisitos funcionales y no funcionales |
| [Diseño técnico](docs/03-disseny.md) | Arquitectura, base de datos y rutas |
| [Documentación técnica](https://k1rb1-30.github.io/ProyectoIA_APPWeb/) ([fuentes](docs/arquitectura/README.md)) | Cómo está hecha MesaYa y por qué, explicado sin necesidad de saber Laravel |
| [Instalación](docs/04-installacio.md) | Instalación en local y problemas frecuentes |
| [Manual de usuario](docs/05-manual-usuari.md) | Cómo se usa MesaYa, explicado para cada rol |
| [Pruebas](docs/06-proves.md) | Golden tests, pruebas manuales y revisión de seguridad |
| [Plan de trabajo](docs/plan-de-trabajo.md) | Ramas, reparto y decisiones |
| [Registro de IA](docs/registre-ia.md) | Cómo se ha usado la IA |
| [Diseño visual](docs/03-disseny.md#diseno-visual) | Por qué la web se ve así, su historia y sus componentes |
| [Sistema de diseño](docs/design/DesignFrontend/DESIGN.md) | Las normas que mandan: colores, tipografía y componentes |
| [CHANGELOG](CHANGELOG.md) | Cambios por versión |

<p align="right"><a href="#inicio">Volver arriba ↑</a></p>

<a id="equipo"></a>

## 🤝 Equipo

**Gabriel** e **Iván** · DAW M0617 – Vibe Coding I

El proyecto se ha desarrollado con ayuda de **Claude Code**. Cada uso queda apuntado en el [registro de IA](docs/registre-ia.md), y no entra en `main` ningún código que alguno de los dos no sepa explicar. Cada funcionalidad va en su rama y llega a `main` mediante una pull request.

<p align="right"><a href="#inicio">Volver arriba ↑</a></p>
