# Decisiones de arquitectura

> [!NOTE]
> **En pocas palabras:** cada decisión importante del proyecto, con las alternativas que había, por qué se eligió una y qué inconveniente tiene. Los motivos salen de los documentos del propio proyecto (el plan de trabajo, el README, el sistema de diseño y el código), que se citan en cada ficha.

## Resumen

| Nº | Decisión | Alternativa descartada |
|:---:|---|---|
| 1 | [Filtro automático por restaurante](#1-filtro-automático-por-restaurante) | Un `where` en cada controlador |
| 2 | [Dinero en céntimos](#2-dinero-en-céntimos) | Números con decimales |
| 3 | [*Polling* cada 5 segundos](#3-polling-cada-5-segundos) | WebSockets |
| 4 | [Stripe Checkout, confirmando al volver](#4-stripe-checkout-confirmando-al-volver) | Formulario de tarjeta propio |
| 5 | [Pagar al pedir desde el QR](#5-pagar-al-pedir-desde-el-qr) | Pedir sin pagar |
| 6 | [Cada restaurante, con sus claves de Stripe](#6-cada-restaurante-con-sus-claves-de-stripe) | Stripe Connect |
| 7 | [Webhook solo para la suscripción](#7-webhook-solo-para-la-suscripción) | Sin webhook / webhook para todo |
| 8 | [Suscripción en columnas de `restaurantes`](#8-suscripción-en-columnas-de-restaurantes) | Una tabla nueva |
| 9 | [Las reglas delicadas, en «acciones»](#9-las-reglas-delicadas-en-acciones) | Repetirlas en cada controlador |
| 10 | [QR en una página imprimible](#10-qr-en-una-página-imprimible) | Una librería de PDF |
| 11 | [Chart.js por npm, solo en estadísticas](#11-chartjs-por-npm-solo-en-estadísticas) | Cargarlo desde un CDN en todas las páginas |
| 12 | [Fuentes en local](#12-fuentes-en-local) | Google Fonts |
| 13 | [Rediseño «Comanda impresa»](#13-rediseño-comanda-impresa) | Las maquetas iniciales |
| 14 | [Esta documentación con MkDocs Material](#14-esta-documentación-con-mkdocs-material) | — |

## 1. Filtro automático por restaurante

- **Decisión:** las tablas de negocio llevan `restaurante_id` y un *global scope* añade el filtro a todas las consultas de sus modelos.
- **Alternativa:** escribir `where('restaurante_id', ...)` a mano en cada consulta.
- **Por qué:** así un restaurante nunca ve los datos de otro aunque un controlador se olvide de filtrar. Donde el filtro no llega (pantallas sin sesión, como el QR), se filtra a mano (README y comentario de [`PerteneceARestaurante`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Models/Concerns/PerteneceARestaurante.php#L10-L23)).
- **Inconveniente:** hay que acordarse de que `User`, `Dispositivo` y las pantallas públicas no lo usan, y filtrar a mano ahí.
- **Más:** [Multi-restaurante](04-multi-restaurante.md).

## 2. Dinero en céntimos

- **Decisión:** todos los importes son enteros en céntimos (`precio_centimos = 1250` son 12,50 €).
- **Alternativa:** columnas con decimales.
- **Por qué:** sin errores de redondeo, las partes de una cuenta suman exactamente el total (README).
- **Inconveniente:** hay que convertir al mostrar; lo hace siempre el componente `x-precio`.
- **Más:** [Modelo de datos](06-modelo-datos.md#el-dinero-en-céntimos).

## 3. *Polling* cada 5 segundos

- **Decisión:** las pantallas preguntan al servidor cada 5 segundos.
- **Alternativa:** WebSockets, con los que el servidor avisa al momento.
- **Por qué:** es suficiente para un bar, más fácil de explicar y no necesita otro servidor (README). Además, es un requisito: «Tiempo real sencillo: sin WebSockets» (RNF8).
- **Inconveniente:** los cambios tardan hasta 5 segundos y se hacen peticiones aunque no haya nada nuevo.
- **Más:** [Tiempo real](08-tiempo-real.md).

## 4. Stripe Checkout, confirmando al volver

- **Decisión:** se usa la librería oficial `stripe/stripe-php` con **Stripe Checkout**: el cliente paga en una página de Stripe y, al volver, el servidor pregunta a Stripe si la sesión está pagada.
- **Alternativa:** un formulario de tarjeta propio, o escribir a mano las llamadas a la API de Stripe.
- **Por qué** (plan de trabajo, apartado 3): es la librería oficial, evita escribir a mano las llamadas HTTP y la página de la tarjeta la pone Stripe, así que los datos de la tarjeta no pasan por el servidor de MesaYa. Todo el uso está en [`PasarelaStripe`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Servicios/PasarelaStripe.php), que en los tests se sustituye por una simulación.
- **Inconveniente:** si el cliente paga y cierra el navegador antes de volver, MesaYa no se entera (ver [Limitaciones](13-limitaciones.md)).

## 5. Pagar al pedir desde el QR

- **Decisión:** el pedido que hace el cliente desde su móvil se paga con tarjeta **antes** de ir a cocina. No existe hasta que Stripe confirma el pago.
- **Alternativa:** que el cliente pida sin pagar y pague al final, como al principio del proyecto.
- **Por qué** (plan, rama 15): el QR es una dirección fija. Con una foto se podría pedir desde fuera del bar, o hacer pedidos de broma que la cocina prepararía para nadie.
- **Cómo encaja:** lo pagado al pedir entra en la cuenta como una parte ya pagada, así que no hubo que cambiar ni la división de la cuenta ni el cierre de la mesa.
- **Inconveniente:** el cliente que quiere pagar en efectivo tiene que llamar al camarero, que le toma nota con una comanda normal.
- **Más:** [Reglas de negocio](07-reglas-negocio.md#5-pagar-al-pedir).

## 6. Cada restaurante, con sus claves de Stripe

- **Decisión:** cada restaurante cobra a sus clientes en **su** cuenta de Stripe. El administrador pega sus claves, que se guardan cifradas.
- **Alternativa:** Stripe Connect, el sistema de Stripe para plataformas que cobran en nombre de otros.
- **Por qué** (plan, rama 26): encaja con Checkout y con la consulta al volver, que ya funcionaban, y no hay que activar nada en Stripe. Connect queda como mejora futura.
- **Inconveniente:** si cambia la `APP_KEY` del servidor, las claves guardadas ya no se pueden descifrar y hay que volver a pegarlas.
- **Más:** [Accesos y seguridad](05-accesos-seguridad.md#la-clave-de-stripe-de-cada-restaurante).

## 7. Webhook solo para la suscripción

- **Decisión:** los pagos de los clientes se confirman preguntando a Stripe al volver. El *webhook* (avisos que envía Stripe por su cuenta) solo se usa para la suscripción mensual del restaurante.
- **Por qué** (plan, apartado 3 y rama 24b): para cobrar a un cliente basta con consultar la sesión al volver. Pero lo que pasa con una suscripción **después** del alta (un impago, una cancelación desde el portal de Stripe, una renovación) ocurre sin que nadie vuelva a MesaYa, así que hace falta que Stripe avise.
- **Cómo se protege:** el aviso no lleva token CSRF, pero sí una **firma** que se comprueba con un secreto compartido. Con una firma falsa, se responde 400 y no se toca nada.

## 8. Suscripción en columnas de `restaurantes`

- **Decisión:** el estado de la suscripción y las claves de Stripe son columnas de la tabla `restaurantes`, sin tablas nuevas.
- **Por qué** (plan, ramas 24 y 26): un restaurante tiene una sola suscripción y una sola integración a la vez, y el middleware la comprueba sin tener que unir tablas.
- **Detalle:** las columnas de las claves llevan el prefijo `stripe_cobros_` para no confundirlas con las de la suscripción.

## 9. Las reglas delicadas, en «acciones»

- **Decisión:** crear pedidos, pagar al pedir y dividir la cuenta están en clases propias, en [`app/Acciones/`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/tree/main/app/Acciones). Los cambios de estado, en métodos de los modelos.
- **Por qué** (comentarios de [`CrearPedido`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Acciones/CrearPedido.php#L12-L23) y [`DividirCuenta`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/app/Acciones/DividirCuenta.php#L13-L26)): cada una es el **único** sitio donde se hace eso, para que el pedido del camarero y el del cliente, o la división del cliente y la del camarero, sigan exactamente las mismas reglas.
- **Más:** [Reglas de negocio](07-reglas-negocio.md).

## 10. QR en una página imprimible

- **Decisión:** los QR de las mesas se imprimen desde una página (`/admin/mesas/imprimir`), y el PDF se saca con «Guardar como PDF» del navegador.
- **Alternativa:** la librería `barryvdh/laravel-dompdf`.
- **Por qué** (plan, apartado 3): no añade ninguna librería, reutiliza Blade y Tailwind, y es más fácil de explicar.
- **Inconveniente:** no se descarga un `.pdf` con un clic; hay que elegir «Guardar como PDF» al imprimir.

## 11. Chart.js por npm, solo en estadísticas

- **Decisión:** `chart.js` instalado con npm y empaquetado por Vite, en una entrada aparte que solo carga la pantalla de estadísticas.
- **Por qué** (plan, apartado 3): ya estaba en el stack del proyecto; sin CDN, y las demás páginas no lo descargan. Solo se registran los tipos de gráfico que se usan (barras y circular).
- **Detalle:** la zona horaria de la aplicación es `Europe/Madrid`, para que «las ventas de hoy» cuenten los días como en el restaurante.

## 12. Fuentes en local

- **Decisión:** las tipografías se instalan como paquetes de npm y se sirven desde MesaYa.
- **Alternativa:** cargarlas desde Google Fonts.
- **Por qué** (plan, apartado 3, y README): la demo no depende del wifi para cargarlas, y la carta pública no envía la IP del cliente a Google.

## 13. Rediseño «Comanda impresa»

- **Decisión:** en noviembre se cambió el aspecto de toda la web por un sistema propio: tinta sobre papel, cifras de ticket y un solo color de acento.
- **Alternativa:** seguir con las maquetas iniciales, hechas con Google Stitch.
- **Por qué** ([`DESIGN.md`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/docs/design/DesignFrontend/DESIGN.md)): las maquetas tenían rasgos típicos de una web hecha con IA (brillos, pastillas sobre los títulos, iconos en cuadraditos de color, filas de tarjetas iguales) y una jerarquía plana. La idea nueva es que la web se parezca a lo que se usa en un bar de verdad: la comanda y el ticket.
- **Cómo se hizo sin romper nada:** los nombres de los colores en `tailwind.config.js` se mantuvieron y solo cambiaron sus valores.
- **Versión 2 (diciembre):** escala de tamaños de Fibonacci y colores con significado fijo. Los nombres de tamaño antiguos también se mantienen y apuntan a la escala nueva.
- **Más:** [Frontend y diseño](09-frontend-diseno.md).

## 14. Esta documentación con MkDocs Material

- **Decisión:** páginas en Markdown en `docs/arquitectura/`, publicadas en GitHub Pages con MkDocs Material.
- **Por qué** (plan, apartado 3): las páginas se leen también directamente en GitHub, y se publican solas con GitHub Actions al fusionar en `main`. Las versiones están fijadas en `requirements-docs.txt` y no forman parte de la aplicación.
- **Inconveniente:** Material deja de tener soporte el 5/05/2027 (su sucesor es Zensical).

<!--
Para el equipo (no se ve en la web ni en GitHub):
Faltan los motivos de estas decisiones, que no están escritos en el plan,
el registro, el README ni el diseño. Cuando los tengamos, añadir una ficha:
  - Dispositivos emparejados y PIN para cocina y camareros (ramas R4 y R5).
  - Una sola base de datos con restaurante_id, y no una por restaurante.
  - MySQL también en local, y no SQLite.
  - Blade y Alpine, y no una aplicación JavaScript aparte (React o Vue).
-->
