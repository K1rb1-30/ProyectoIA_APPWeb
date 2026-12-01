# MesaYa: documentación técnica

> [!NOTE]
> **En pocas palabras:** MesaYa sirve para pedir y cobrar en un bar sin papel. Aquí se explica qué hace, cómo está construida y por qué se tomó cada decisión.

## Qué es MesaYa

MesaYa es una aplicación web de comandas para bares y restaurantes: el cliente escanea el QR de su mesa, ve la carta y pide, y la cocina recibe el pedido en su pantalla. Al final, la cuenta se divide por persona y se paga con tarjeta o en efectivo. Es un **SaaS**: varios restaurantes usan la misma aplicación y cada uno solo ve sus propios datos.

## Para quién es

| Quién usa la aplicación | Qué hace con ella |
|---|---|
| **Administración** del restaurante | Gestiona la carta, las mesas, el personal y los dispositivos, y consulta estadísticas |
| **Camarero** | Toma comandas, recibe el aviso de plato listo, cobra y cierra la mesa |
| **Cocina** | Ve los pedidos y cambia su estado |
| **Cliente** | Escanea el QR, consulta la carta, pide y paga, sin registrarse |

**Esta documentación** está escrita para quien quiera entender el proyecto por dentro, aunque no conozca Laravel (el *framework* de PHP con el que está hecho).

Es una práctica de clase (DAW, M0617 – Vibe Coding I). Los pagos funcionan **siempre en modo de prueba** de Stripe: no se mueve dinero real.

## Cómo está hecha, de un vistazo

```mermaid
flowchart LR
    NAV["Navegador<br>(móvil, tablet u ordenador)"] -->|peticiones web| APP["Aplicación Laravel"]
    APP -->|guarda y consulta| BD[("MySQL")]
    APP -->|cobros de prueba| STRIPE["Stripe (modo test)"]
```

| Parte | Tecnología |
|---|---|
| Servidor | Laravel 13 (PHP 8.3 o superior) y Laravel Breeze |
| Pantallas | Blade, Tailwind CSS 3 y Alpine.js |
| Base de datos | MySQL, también en local |
| Pagos | Stripe Checkout en modo test |
| Actualización en directo | *Polling*: la pantalla pregunta al servidor cada 5 segundos |

## Mapa de la documentación

Las páginas se están escribiendo por tandas. Las que aún no tienen enlace están **pendientes**.

| Nº | Página | Qué responde |
|:---:|---|---|
| 1 | Portada (esta página) | Qué es y para quién |
| 2 | [Una mesa de principio a fin](01-recorrido.md) | ¿Qué pasa desde que se escanea el QR hasta que se cierra la mesa? |
| 3 | [Arquitectura general](02-arquitectura.md) | ¿Qué piezas hay y cómo se hablan? |
| 4 | [Multi-restaurante](04-multi-restaurante.md) | ¿Cómo se evita que un restaurante vea a otro? |
| 5 | [Accesos y seguridad](05-accesos-seguridad.md) | ¿Quién puede entrar en cada sitio y qué se protege? |
| 6 | [Modelo de datos](06-modelo-datos.md) | ¿Qué se guarda y en qué tablas? |
| 7 | [Reglas de negocio](07-reglas-negocio.md) | ¿Cómo funcionan los pedidos, la cuenta y los pagos? |
| 8 | [Tiempo real](08-tiempo-real.md) | ¿Cómo se actualizan las pantallas solas? |
| 9 | [Frontend y diseño](09-frontend-diseno.md) | ¿Cómo están hechas las pantallas? |
| 10 | [Tests](10-tests.md) | ¿Qué se comprueba automáticamente? |
| 11 | Decisiones de arquitectura | ¿Por qué se hizo así y no de otra forma? |
| 12 | Preguntas de defensa | Respuestas cortas, con el archivo donde se ven |
| 13 | Limitaciones y mejoras | ¿Qué no hace o se podría mejorar? |
| 14 | Glosario | ¿Qué significa cada término técnico? |

**Por dónde empezar:** para entender qué hace, las páginas 2 y 3; para revisar el código, de la 4 a la 10; para preparar la defensa, de la 11 a la 13.

## Otros documentos del proyecto

Están en el repositorio y no forman parte de esta web:

- [Propuesta](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/docs/01-proposta.md) y [requisitos](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/docs/02-requisits.md)
- [Instalación en local](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/docs/04-installacio.md)
- [Manual de usuario](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/docs/05-manual-usuari.md)
- [Pruebas](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/docs/06-proves.md)

<!--
Para el equipo (no se ve en la web ni en GitHub):

Probar la web en local, desde la raíz del repositorio (PowerShell):
  python -m venv .venv-docs
  .venv-docs\Scripts\python -m pip install -r requirements-docs.txt
  .venv-docs\Scripts\python -m mkdocs serve

Reglas para escribir páginas:
  - Empezar con un recuadro "> [!NOTE]" que diga "**En pocas palabras:**".
  - Enlaces al código: direcciones completas de GitHub a main, con #L<línea>.
  - Sin correos, contraseñas, PIN, tokens ni URL de despliegue con acceso.
  - Añadir la página al "nav" de mkdocs.yml y enlazarla en el mapa.
-->
