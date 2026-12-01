# Limitaciones y mejoras

> [!NOTE]
> **En pocas palabras:** lo que MesaYa no hace, o hace de forma mejorable, y cómo se podría resolver. Algunas limitaciones son el precio de una decisión consciente (ver [Decisiones de arquitectura](11-decisiones.md)); otras son trabajo que no ha dado tiempo a hacer.

## Pagos

| Limitación | Por qué pasa | Posible mejora |
|---|---|---|
| **Si el cliente paga y cierra el navegador antes de volver a MesaYa, el pedido no se crea.** El dinero queda cobrado en Stripe | El pago se confirma al volver a la dirección de «pagado» (decisión 4). No hay webhook para los pagos de los clientes, solo para la suscripción | Escuchar también el aviso de Stripe de sesión de pago completada y crear el pedido desde ahí |
| Las **devoluciones** se hacen a mano | Si la carta cambia mientras el cliente paga, se le da la referencia del pago y el camarero lo devuelve desde el panel de Stripe | Un botón de devolución en MesaYa, usando la API de Stripe |
| El cliente **no puede pagar en efectivo al pedir desde el móvil** | Pedir desde el móvil exige pagar antes (decisión 5) | Ninguna prevista: es una medida contra los pedidos de broma. Para pagar en efectivo, se llama al camarero |
| Cada restaurante **pega sus claves de Stripe a mano** | Se eligió frente a Stripe Connect (decisión 6) | Stripe Connect, que el plan deja como mejora futura |
| Si cambia la `APP_KEY` del servidor, **las claves de Stripe guardadas ya no se pueden descifrar** | Se cifran con esa clave | Hay que volver a pegarlas o poner la clave antigua en `APP_PREVIOUS_KEYS`, como indica el plan |

## Tiempo real

| Limitación | Por qué pasa | Posible mejora |
|---|---|---|
| Un pedido tarda **hasta 5 segundos** en aparecer en cocina | Se usa *polling* (decisión 3) | WebSockets (por ejemplo, Laravel Reverb), a costa de otro servidor funcionando |
| Cada pantalla abierta hace **una petición cada 5 segundos** aunque no haya nada nuevo | Es como funciona el *polling* | Preguntar «¿ha cambiado algo desde la última vez?» y devolver una respuesta vacía si no |
| Si el móvil del camarero tiene la pantalla bloqueada, puede no pitar | Los navegadores no dejan sonar nada hasta que el usuario toca la página, y paran el JavaScript de las pestañas en segundo plano | Notificaciones del sistema (*push*), que necesitan más configuración |

## Datos y código

| Limitación | Detalle |
|---|---|
| `users.rol` todavía admite el valor `cocina` | Es de antes de los dispositivos. Ya no se puede crear ninguna cuenta de cocina, pero se dejó para no cambiar código ni tests ([Modelo de datos](06-modelo-datos.md#tablas-intermedias-y-casos-especiales)) |
| El QR **no se descarga como `.pdf` con un clic** | Se imprime desde una página y se elige «Guardar como PDF» en el navegador (decisión 10) |
| No se puede borrar un plato que ya está en algún pedido | MySQL lo impide para no romper los pedidos antiguos. Se puede marcar como no disponible |
| El JavaScript **no tiene tests automáticos** | El carrito, el *polling* y los botones de cocina se prueban a mano en el navegador ([Tests](10-tests.md#qué-no-cubren)) |
| Algunos comentarios del código se han quedado atrás | Por ejemplo, la cabecera de `AislamientoRestaurantesTest` aún dice que no hay tablas de negocio |

## Funcionalidades que no se han hecho

La [propuesta](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/docs/01-proposta.md) separaba unos **extras** «solo si sobra tiempo; si no, pasan a mejoras futuras». No se ha empezado ninguno:

- Reservas de mesa.
- Reserva con el plato ya elegido, para que esté listo al llegar.
- Plano de mesas.
- Ticket en PDF.
- Modo oscuro para la pantalla de cocina.

## Para ponerlo en producción

MesaYa es una práctica: los pagos son siempre de prueba. Si algún día se publicara de verdad, la revisión de seguridad ([`06-proves.md`, apartado 5](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/docs/06-proves.md)) apunta lo que habría que hacer:

- `APP_DEBUG=false`, para que los errores no enseñen detalles internos.
- `SESSION_SECURE_COOKIE=true`, con HTTPS.
- Volver a pasar `composer audit` antes de cada despliegue, para detectar librerías con fallos conocidos.

Además, habría que permitir claves de Stripe de modo real, que hoy se rechazan a propósito.

## La propia documentación

MkDocs Material deja de tener soporte el **5 de mayo de 2027**. Su sucesor, Zensical, lo hace el mismo equipo y dice poder leer el mismo `mkdocs.yml`, así que el cambio debería ser pequeño.
