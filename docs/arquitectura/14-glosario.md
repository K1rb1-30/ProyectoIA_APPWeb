# Glosario

> [!NOTE]
> **En pocas palabras:** los términos técnicos que salen en esta documentación, explicados en una o dos frases y con un enlace a la página donde se usan.

| Término | Qué significa | Dónde se explica |
|---|---|---|
| **Acción** | En este proyecto, una clase de `app/Acciones/` que hace una tarea delicada (crear un pedido, dividir una cuenta) y es el único sitio donde se hace | [Reglas de negocio](07-reglas-negocio.md) |
| **Alpine.js** | Librería de JavaScript pequeña que se escribe en atributos del HTML (`x-data`, `@click`) y repinta la página cuando cambian los datos | [Frontend y diseño](09-frontend-diseno.md) |
| **Blade** | El lenguaje de plantillas de Laravel: HTML con huecos para los datos | [Frontend y diseño](09-frontend-diseno.md) |
| **Breeze** | Paquete de Laravel que trae hechas las pantallas de acceso y recuperación de contraseña | [Arquitectura general](02-arquitectura.md) |
| **Céntimos** | La unidad en la que se guarda todo el dinero, como número entero: 1250 son 12,50 € | [Modelo de datos](06-modelo-datos.md) |
| **Clave foránea** | Columna que apunta a una fila de otra tabla, como `platos.categoria_id` | [Modelo de datos](06-modelo-datos.md) |
| **Componente** | Trozo de vista reutilizable que se usa como una etiqueta: `<x-precio>`, `<x-boton-primario>` | [Frontend y diseño](09-frontend-diseno.md) |
| **Controlador** | Clase que recibe una petición, coordina lo que hay que hacer y decide qué responder | [Arquitectura general](02-arquitectura.md) |
| ***Cookie*** | Dato pequeño que el servidor guarda en el navegador y que este devuelve en cada petición. Los dispositivos del bar se reconocen por la suya | [Accesos y seguridad](05-accesos-seguridad.md) |
| **CSRF** | Ataque en el que otra web envía un formulario en tu nombre. Laravel lo impide con un token secreto en cada formulario | [Accesos y seguridad](05-accesos-seguridad.md) |
| **Desarrollador** | En MesaYa, una cuenta `admin` del equipo o del profesor, con la marca `puede_cambiar_restaurante`: puede cambiar de restaurante y usar «Ver como» | [Multi-restaurante](04-multi-restaurante.md) |
| **Dispositivo** | Tablet o móvil del bar emparejado por el administrador. La cocina entra con uno; el camarero, con su PIN en uno | [Accesos y seguridad](05-accesos-seguridad.md) |
| **Eloquent** | La parte de Laravel que permite leer y guardar filas de la base de datos como objetos PHP, sin escribir SQL | [Modelo de datos](06-modelo-datos.md) |
| **Emparejar** | Vincular un aparato al restaurante escribiendo en él un código de 6 caracteres que caduca a los 10 minutos | [Accesos y seguridad](05-accesos-seguridad.md) |
| ***Factory*** | Clase que crea filas de ejemplo para los tests con una línea: `Restaurante::factory()->create()` | [Tests](10-tests.md) |
| ***Form Request*** | Clase que valida los datos de un formulario antes de que lleguen al controlador | [Arquitectura general](02-arquitectura.md) |
| ***Global scope*** | Filtro que Laravel añade automáticamente a todas las consultas de un modelo. Aquí, «solo los de mi restaurante» | [Multi-restaurante](04-multi-restaurante.md) |
| **Golden test** | Cada uno de los seis tests de las reglas que el proyecto se comprometió a no romper nunca | [Tests](10-tests.md) |
| ***Guard*** | En Laravel, la forma de saber quién ha iniciado sesión. MesaYa tiene uno para las personas y otro (`dispositivo`) para las tablets de cocina | [Accesos y seguridad](05-accesos-seguridad.md) |
| ***Hash*** (huella) | Resumen irreversible de un dato. Sirve para comprobar una contraseña o un PIN sin guardarlos tal cual | [Accesos y seguridad](05-accesos-seguridad.md) |
| **JSON** | Formato de texto para enviar datos entre el servidor y el JavaScript de la página | [Tiempo real](08-tiempo-real.md) |
| **Laravel** | El *framework* de PHP con el que está hecho MesaYa: trae rutas, sesiones, validación, acceso a la base de datos... | [Arquitectura general](02-arquitectura.md) |
| ***Layout*** | Plantilla con la parte que se repite en todas las pantallas de un rol (cabecera, menú, pestañas) | [Frontend y diseño](09-frontend-diseno.md) |
| ***Middleware*** | «Portero» que revisa cada petición antes de que llegue al controlador: si ha iniciado sesión, si su rol puede entrar... | [Accesos y seguridad](05-accesos-seguridad.md) |
| **Migración** | Archivo PHP que describe un cambio en las tablas. Ejecutadas en orden, crean la base de datos desde cero | [Modelo de datos](06-modelo-datos.md) |
| ***Mock*** / simulación | Objeto falso que sustituye a uno real en los tests. Aquí, una `PasarelaStripe` que no llama a Stripe | [Tests](10-tests.md) |
| **Modelo** | Clase PHP que representa una tabla y las reglas de sus datos (`Plato` para `platos`) | [Arquitectura general](02-arquitectura.md) |
| **Multi-restaurante** (*multi-tenant*) | Una sola aplicación y una sola base de datos para muchos restaurantes, cada uno viendo solo lo suyo | [Multi-restaurante](04-multi-restaurante.md) |
| **Parte de la cuenta** | Lo que paga una persona de la mesa, o lo que se pagó al hacer un pedido desde el móvil | [Reglas de negocio](07-reglas-negocio.md) |
| **PIN** | Número de 4 cifras con el que el camarero entra en un móvil emparejado | [Accesos y seguridad](05-accesos-seguridad.md) |
| ***Polling*** | Preguntar al servidor una y otra vez, cada pocos segundos, si hay algo nuevo | [Tiempo real](08-tiempo-real.md) |
| **Ruta** | Asociación entre una dirección (`/camarero/mesas`) y el código que la atiende | [Arquitectura general](02-arquitectura.md) |
| **SaaS** | *Software as a Service*: una aplicación que se usa por internet pagando una suscripción, sin instalar nada | [Portada](README.md) |
| ***Seeder*** | Clase que llena la base de datos con datos de ejemplo para probar y para la demo | [Modelo de datos](06-modelo-datos.md) |
| **Sesión** | Memoria temporal del servidor asociada a un navegador: quién ha iniciado sesión, el carrito que se está pagando... | [Una mesa de principio a fin](01-recorrido.md) |
| ***Slug*** | Versión del nombre apta para una dirección web: «Bar Pepe» → `bar-pepe`. Identifica al restaurante en el QR | [Multi-restaurante](04-multi-restaurante.md) |
| **Stripe Checkout** | La página de pago que pone Stripe. El cliente escribe ahí la tarjeta, no en MesaYa | [Una mesa de principio a fin](01-recorrido.md) |
| **Suscripción** | El pago mensual que hace cada restaurante para poder usar MesaYa | [Accesos y seguridad](05-accesos-seguridad.md) |
| **Tailwind CSS** | Forma de dar estilo escribiendo clases en el propio HTML (`text-headline-lg`, `bg-surface`) | [Frontend y diseño](09-frontend-diseno.md) |
| ***Throttle*** | Límite de peticiones por minuto. Si se supera, el servidor responde «demasiadas peticiones» | [Accesos y seguridad](05-accesos-seguridad.md) |
| **Token** | Código secreto y largo que identifica algo sin dar una contraseña: el de un dispositivo, el CSRF... | [Accesos y seguridad](05-accesos-seguridad.md) |
| ***Trait*** | Trozo de código PHP que varias clases comparten. `PerteneceARestaurante` es uno | [Multi-restaurante](04-multi-restaurante.md) |
| **Transacción** | Grupo de cambios en la base de datos que se guardan todos o ninguno | [Reglas de negocio](07-reglas-negocio.md) |
| **Vite** | Herramienta que junta y comprime el CSS y el JavaScript para el navegador | [Frontend y diseño](09-frontend-diseno.md) |
| ***Webhook*** | Aviso que un servicio externo (aquí, Stripe) envía por su cuenta al servidor cuando pasa algo | [Accesos y seguridad](05-accesos-seguridad.md) |
| **WebSockets** | Conexión que queda abierta entre el navegador y el servidor para que este envíe cambios al momento. MesaYa no los usa | [Tiempo real](08-tiempo-real.md) |
| **XSS** | Ataque que mete código JavaScript en la página a través de un dato (por ejemplo, el nombre de un plato). Blade lo evita escapando los datos | [Accesos y seguridad](05-accesos-seguridad.md) |
| **404 / 403 / 422** | Códigos de respuesta: «no encontrado», «prohibido» y «datos no válidos» | [Multi-restaurante](04-multi-restaurante.md) |
