# Changelog

Cambios de MesaYa por versión.

## [v1.1] – Rediseño v2 y documentación – 05/12/2026 (sin etiqueta todavía)

### Cambiado
- **Rediseño «Comanda impresa» v2** en toda la web (PR #64): escala de tamaños de Fibonacci (13 · 21 · 34 · 55 · 89 px), colores de éxito, aviso e información, sombra en el botón principal, avisos como franja con punto (componente `x-aviso`), navegación solo con texto, franja «Listo para servir» en el camarero y acceso y alta a dos columnas. Sin cambios en la lógica.

### Documentación
- Capturas nuevas de todas las pantallas, GIF del recorrido de una comanda e imágenes de primeros pasos con el diseño v2.
- Sección «Diseño visual» en `docs/03-disseny.md`, con la historia del diseño, el antes y después y los componentes.
- README, propuesta, requisitos, instalación, manual, pruebas, plan de trabajo y documentación técnica puestos al día.

### Tests
- 383 tests en verde.

## [v1.0] – Entrega final – 30/11/2026

### Añadido
- **Cliente por QR:** carta pública sin agotados y con alérgenos, carrito con notas y estado del pedido en directo (polling cada 5 s).
- **Pagar al pedir:** el pedido del QR se paga con tarjeta al hacerlo y solo llega a cocina cuando Stripe lo confirma; en la cuenta sale como ya pagado.
- **Dividir la cuenta** a partes iguales o por platos, con platos para «Todos» y las unidades de una misma línea (2× Café) para personas distintas. La suma de las partes es siempre el total; el céntimo que sobra va a la primera.
- **Pagos:** cada parte con tarjeta (Stripe Checkout en modo test) o en efectivo; el camarero cobra en la mesa (efectivo con cálculo del cambio o TPV), ve la pestaña «Cobros» y cierra la mesa cuando todo está pagado. Cada pago guarda quién lo cobró.
- **Estadísticas** del admin con Chart.js: ventas por día, platos más pedidos y tarjeta / efectivo.
- **Panel del admin** en `/panel` con las cifras de hoy, las mesas, los agotados y los pedidos sin servir.
- **Personal:** el admin crea, edita y borra a su equipo. Los admins entran con correo y contraseña; los camareros, sin correo, con su nombre y un PIN de 4 cifras.
- **Dispositivos:** el admin empareja tablets de cocina y móviles de camarero con un código de 6 caracteres que caduca a los 10 minutos y sirve una vez. La cocina entra sin cuenta; el PIN del camarero solo sirve en un dispositivo emparejado de su restaurante.
- **Desarrolladores:** las cuentas del equipo y del profesor cambian de restaurante y entran en todas las pantallas con «Ver como». El admin de un restaurante no.
- **SaaS:** alta pública de restaurantes en `/registro` con suscripción mensual en Stripe, prueba gratuita, webhook firmado para impagos y cancelaciones, y portal de cliente para cambiar la tarjeta o cancelar.
- **Stripe de cada restaurante:** el admin pega sus claves de test en «Integraciones» (la secreta, cifrada) y cobra a sus clientes en su cuenta. Sin Stripe, solo efectivo.
- **Primeros pasos:** guía que se abre la primera vez que el admin entra en su panel.
- **Configuración asistida:** servicio de pago único para que el equipo prepare el restaurante.
- **Página de inicio** pública con la suscripción y la configuración asistida, y páginas de privacidad y cookies.
- **Datos de ejemplo:** cinco restaurantes con carta, mesas, ventas de 30 días y un servicio en marcha.

### Cambiado
- Rediseño visual completo con el sistema «Comanda impresa» (portada, login, admin, camarero, cocina y cliente).
- `/dashboard` pasa a `/panel` y `/profile` a `/perfil` (las rutas antiguas redirigen).
- Ya no hay cuentas de cocina, y los camareros no tienen correo ni contraseña.
- La configuración asistida de la portada va en dos franjas (oscura con el precio y la comparación; clara con los pasos) y su teléfono de contacto se pide con el país y su prefijo, solo con cifras.

### Corregido
- Al dividir, lo pagado al pedir ya no cuenta como una persona («Persona 2 y 3» en lugar de «1 y 2»).
- El precio de un plato no puede ser 0 € y el número de una mesa ocupada no se puede cambiar.
- Nadie puede borrar su propia cuenta desde el perfil, y las cuentas del equipo no salen en «Personal».
- Una suscripción impagada se reactiva desde el portal de Stripe, sin crear una segunda suscripción.

### Seguridad
- Revisión de seguridad antes de la entrega (`docs/06-proves.md`, apartado 5): componentes de Symfony actualizados a las correcciones de la serie 8.1 por 5 avisos de `composer audit`.

### Documentación
- Manual de usuario por roles con capturas (`docs/05-manual-usuari.md`), README con capturas, diagramas y GIF, y requisitos, diseño, instalación y pruebas al día.
- Documentación técnica en `docs/arquitectura/`, publicada en GitHub Pages con MkDocs Material.

### Tests
- 383 tests en verde, entre ellos los 6 golden tests (ver `docs/06-proves.md`).

## [v0.1] – MVP – 22/11/2026

### Añadido
- Login con Breeze en castellano y redirección de cada rol a su pantalla (admin, camarero, cocina).
- Multi-restaurante: cada usuario solo ve y toca los datos de su restaurante (global scope).
- Diseño base: colores y tipografía del diseño de Stitch y layouts para admin, camarero, cocina y cliente.
- Gestión de la carta: categorías, platos con foto, precio y disponibilidad, y los 14 alérgenos.
- Mesas con su QR y página imprimible para guardar los QR en PDF.
- Comandas del camarero: elegir mesa, platos, cantidades y notas.
- Pantalla de cocina por estados (pendiente → preparando → listo) con refresco cada 5 s.
- Avisos de plato listo para el camarero, con contador, pitido y botón «Marcar como servido».

### Adelantado de la v1.0
- Carta pública por QR y autopedido del cliente.
