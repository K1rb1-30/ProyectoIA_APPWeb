# Pruebas de MesaYa

Cómo se prueba la aplicación y dónde está cada uno de los 6 *golden tests* que pide `CLAUDE.md`.

**Estado a 05/12/2026:** 383 tests (1682 comprobaciones), todos en verde (ramas 1 a 30, hasta la PR #64). Están los seis golden tests.

---

## 1. Cómo ejecutarlos

Los tests usan una base de datos **MySQL aparte**, `proyectoIA_test` (configurada en `phpunit.xml`), así que nunca tocan tus datos de desarrollo. Tiene que existir antes (ver `04-installacio.md`).

```bash
# Todos
php artisan test

# Solo un archivo
php artisan test --filter=DividirCuentaTest

# Solo un test concreto
php artisan test --filter=test_no_se_puede_pasar_de_pendiente_a_listo
```

Cada test empieza con la base de datos vacía (`RefreshDatabase`) y crea sus propios datos con *factories*, así que no dependen unos de otros ni de los seeders.

---

## 2. Golden tests

| Nº | Qué comprueba | Archivo | Test(s) | Estado |
|---|---|---|---|---|
| 1 | Enviar una comanda crea el `pedido` con sus `lineas_pedido` y aparece en cocina | `tests/Feature/ComandasCamareroTest.php` | `test_enviar_una_comanda_crea_el_pedido_con_sus_lineas_en_pendiente` | ✅ |
| 1 (ampliado) | El pedido que hace el cliente desde el QR se crea sin usuario (`user_id` nulo) y con el precio del servidor | `tests/Feature/AutopedidoTest.php` | `test_el_cliente_paga_su_pedido_y_se_crea_con_sus_lineas` | ✅ |
| 2 | No se puede pasar de `pendiente` a `listo` sin pasar por `preparando` | `tests/Feature/PantallaCocinaTest.php` | `test_no_se_puede_pasar_de_pendiente_a_listo` | ✅ |
| 3 | Dividir la cuenta entre 3: la suma de las partes es exactamente el total (31,00 € → 10,34 + 10,33 + 10,33) | `tests/Unit/RepartoCuentaTest.php` y `tests/Feature/DividirCuentaTest.php` | `test_dividir_entre_3_la_suma_de_las_partes_es_exactamente_el_total` y `test_dividir_entre_3_crea_tres_partes_que_suman_el_total` | ✅ |
| 4 | Pagos mixtos: la mesa solo se cierra cuando todo está pagado (una parte con tarjeta y dos en efectivo) | `tests/Feature/EfectivoYCierreTest.php` | `test_pagos_mixtos_la_mesa_solo_se_cierra_cuando_todo_esta_pagado` | ✅ |
| 5 | Un plato no disponible no aparece en la carta del QR… | `tests/Feature/CartaPublicaTest.php` | `test_un_plato_no_disponible_no_aparece_en_la_carta_del_qr` | ✅ |
| 5 | …y no se puede pedir | `tests/Feature/AutopedidoTest.php` | `test_no_se_puede_pedir_un_plato_agotado` | ✅ |
| 6 | Aislamiento SaaS: el restaurante A no ve datos del B | `tests/Feature/AislamientoRestaurantesTest.php` | `test_el_restaurante_a_no_ve_datos_del_restaurante_b` y siguientes | ✅ |

El golden test nº 6 también se repite en cada funcionalidad, porque cada pantalla filtra a su manera:

| Dónde | Test |
|---|---|
| Carta del admin | `GestionCartaTest::test_el_admin_no_puede_editar_ni_borrar_platos_de_otro_restaurante` |
| Mesas | `MesasTest::test_el_admin_no_puede_editar_ni_borrar_una_mesa_de_otro_restaurante` |
| Comandas | `ComandasCamareroTest::test_no_se_puede_pedir_para_una_mesa_de_otro_restaurante` |
| Cocina | `PantallaCocinaTest::test_la_cocina_no_puede_cambiar_pedidos_de_otro_restaurante` |
| Avisos | `AvisosCamareroTest::test_no_se_puede_servir_un_pedido_de_otro_restaurante` |
| Carta pública | `CartaPublicaTest::test_un_admin_de_otro_restaurante_ve_la_carta_del_slug_y_no_la_suya` |
| Cuenta | `DividirCuentaTest::test_la_cuenta_solo_incluye_los_pedidos_de_su_mesa` |
| Dispositivos | `DispositivosTest` y `AccesoCamareroPinTest::test_un_camarero_de_otro_restaurante_no_entra_en_este_dispositivo` |
| Suscripción | `SuscripcionTest::test_un_restaurante_no_puede_activar_la_suscripcion_de_otro` |
| Stripe del restaurante | `IntegracionStripeTest::test_un_admin_no_puede_ver_ni_cambiar_la_integracion_de_otro_restaurante` |
| Configuración asistida | `ConfiguracionAsistidaTest::test_un_admin_no_ve_la_solicitud_de_otro_restaurante` |

---

## 3. Resto de tests por funcionalidad

| Archivo | Tests | Qué cubre |
|---|---|---|
| `Auth/*` | 18 | Login, contraseña, verificación de correo (Breeze) y que el `/register` de Breeze está desactivado (el alta de restaurantes es `/registro`, ver `SuscripcionTest`) |
| `ProfileTest` | 5 | Perfil del usuario en `/perfil` (`/profile` redirige); nadie puede borrar su propia cuenta |
| `RedireccionTrasLoginTest` | 3 | Cada rol va a su pantalla después del login |
| `ComprobarRolTest` | 8 | Middleware de roles; los desarrolladores entran en todo y el admin de un restaurante solo en lo suyo |
| `SelectorVistaTest` | 4 | Desplegable «Ver como»: solo lo ven los desarrolladores |
| `UsuariosAdminSeederTest` | 4 | Cuentas fijas del equipo |
| `AislamientoRestaurantesTest` | 4 | Trait `PerteneceARestaurante` (golden nº 6) |
| `ComponentesDisenoTest` · `LayoutsTest` | 9 | Componentes y layouts del diseño |
| `GestionCartaTest` | 18 | CRUD de platos y categorías, precio en céntimos (nunca 0 €), fotos, alérgenos |
| `MesasTest` | 14 | CRUD de mesas y QR; el número de una mesa ocupada no se puede cambiar |
| `ComandasCamareroTest` | 11 | Comandas (golden nº 1) |
| `PantallaCocinaTest` | 11 | Tablero de cocina y cambios de estado (golden nº 2) |
| `AvisosCamareroTest` | 7 | Avisos de plato listo |
| `CartaPublicaTest` | 12 | Carta por QR (golden nº 5) |
| `AutopedidoTest` | 13 | Carrito, pago y envío, estado y límite de intentos (golden nº 1 ampliado y nº 5) |
| `PlatosCompartidosTest` | 11 | Rama 14: platos para «Todos» en el reparto por platos, unidades de una misma línea para personas distintas, el céntimo que sobra va a la primera persona, no se puede asignar a una persona que no existe y lo nuevo compartido no toca las partes ya pagadas |
| `PagarAlPedirTest` | 14 | Rama 15: sin pago no hay pedido; pagado → cocina y parte pagada en la cuenta; no se cobra dos veces; sesiones de Stripe que no cuadran; lo pagado al pedir no cuenta como persona al dividir |
| `DividirCuentaTest` · `Unit/RepartoCuentaTest` | 15 | División de la cuenta (golden nº 3) |
| `PagoStripeTest` | 11 | Pago con tarjeta con Stripe **simulado** (`PasarelaStripe` con `$this->mock()`, sin llamar a Stripe): sesión pagada, no duplicar, sesión no pagada o de otra parte, otro restaurante, parte ya pagada, cancelar y clave que no es de test |
| `EfectivoYCierreTest` | 12 | Efectivo y cierre (golden nº 4): transiciones de la parte, no cobrar dos veces, aislamiento del camarero, el cliente no puede marcar «pagado», pedidos fuera de la cuenta y dividir lo nuevo |
| `InicioTest` | 7 | Página de inicio sin login (MesaYa y enlace al login), enlace a la pantalla de cada rol con sesión, nada de servidores externos, anclas del menú, sin textos inventados de la maqueta, botón de la carta de ejemplo y páginas de privacidad y cookies |
| `EstadisticasTest` | 11 | Ventas por día, platos más pedidos, métodos de pago y resumen con datos conocidos (fecha fijada con `Carbon::setTestNow`), aislamiento A/B, mensaje sin datos, permisos (camarero y cocina 403) y seeder de demo cuadrado y sin duplicar |
| `CobroCamareroTest` | 8 | El camarero divide la cuenta, cobra en efectivo (pasando por `pendiente_efectivo`) o con TPV (sin referencia de Stripe), métodos no válidos, aislamiento y pestaña «Cobros» solo con datos de su restaurante |
| `PanelAdminTest` | 8 | Rama 17: cifras de hoy del propio restaurante, aislamiento A/B, camarero y cocina 403, mensajes con un restaurante vacío, `/dashboard` redirige y el número de consultas no crece con los datos |
| `GestionPersonalTest` | 21 | Rama 18: crear, editar y borrar empleados solo del propio restaurante (admins con correo y contraseña, camareros con nombre y PIN), contraseña y PIN cifrados, cerrar sesiones al cambiarla, siempre queda un admin y las cuentas del equipo no salen ni se pueden tocar |
| `CambiarRestauranteTest` | 7 | Las cuentas marcadas (equipo y profesor) cambian de restaurante; un admin normal, un camarero o cocina no; la marca no se puede poner desde un formulario |
| `PedidosEnCursoSeederTest` | 8 | Datos de ejemplo: cuatro restaurantes con carta, mesas y servicio en curso, cuentas que cuadran, no duplica y no hace nada en producción |
| `DispositivosTest` | 15 | Emparejar con código (caduca, un solo uso, código nuevo), la tablet de cocina entra sin cuenta, aislamiento (también cambiando el id del pedido en la URL), dos tablets ven lo mismo, desvincular y límite de intentos |
| `AccesoCamareroPinTest` | 12 | Nombre + PIN solo en un dispositivo de camarero de su restaurante, 5 fallos y hay que esperar, «Cambiar de camarero», desvincular saca al camarero, sin perfil y el pago guarda quién cobró |
| `SuscripcionTest` | 17 | Rama 24 (y 24c): el alta en `/registro` crea restaurante y admin pendientes y va a Stripe, slug único, Stripe caído, solo se activa si Stripe confirma y es del mismo restaurante, bloqueo de admin, camarero, cocina y QR, impagada (al portal, sin segunda suscripción) y cancelada, desarrolladores y seeders |
| `StripeWebhookTest` | 10 | Rama 24b: avisos firmados con un secreto de prueba; firma mala, sin secreto o de modo real → 400; impago, cancelación, renovación, traducción de estados y suscripción desconocida |
| `InformarSuscripcionTest` | 7 | Rama 25: precio de `config` en la portada, un solo botón naranja, el login enlaza al registro, el registro explica pasos y condiciones y el aviso del admin según el estado |
| `IntegracionStripeTest` | 17 | Rama 26: claves de Stripe del restaurante cifradas, nunca `_live_`, la secreta no sale en la página, aislamiento, cada mesa cobra con las claves de su restaurante, sin Stripe solo efectivo y seeder de demo solo con clave de test |
| `PruebaGratuitaTest` | 14 | Rama 27: días de prueba desde `config`, se puede usar la app durante la prueba, aviso de los últimos días, paso a activa o a bloqueada al acabar, una sola prueba por restaurante y sin prueba con 0 días |
| `PrimerosPasosTest` | 8 | Rama 28: la guía se abre sola solo al admin nuevo y en el panel, marcarla como vista solo afecta al usuario logueado, no la ven camarero ni cocina y se vuelve a abrir desde el menú |
| `ConfiguracionAsistidaTest` | 7 | Rama 29: precio de `config`, la solicitud solo se crea con el pago confirmado, aislamiento y aviso al equipo |
| `ExampleTest` (Feature y Unit) | 2 | Los de ejemplo de Laravel |

---

## 4. Pruebas manuales en el navegador

Además de los tests, cada rama se prueba a mano antes de abrir la PR (se apunta en `registre-ia.md`). El recorrido de la demo, con los datos de `php artisan migrate:fresh --seed`:

0. **Preparar los dispositivos.** Como admin del restaurante → «Dispositivos», emparejar una **cocina** y un **camarero**: cada uno da un código de 6 caracteres (10 minutos, un solo uso) que se escribe en `/dispositivo` desde otro navegador o una ventana de incógnito. El camarero entra tocando su nombre y escribiendo su PIN.

1. **Cliente** (móvil, sin login): abrir `/r/la-tasca/mesa/2`, añadir platos, escribir una nota y pulsar «Pagar y enviar a cocina» (tarjeta `4242 4242 4242 4242`): el pedido solo llega a cocina cuando Stripe confirma el pago. La pantalla de estado se actualiza sola.
   - Para que en la cuenta quede algo por pagar, el **camarero** toma además una comanda para la misma mesa.
2. **Cocina** (tablet emparejada o «Ver como»): el pedido sale en «Pendiente». Pasarlo a «Preparando» y a «Listo».
3. **Camarero** (dispositivo emparejado o «Ver como»): llega el aviso de plato listo; marcarlo como servido.
4. **Cliente**: pestaña «Cuenta», dividir entre 3 y comprobar que las partes suman el total.
5. **Cliente**: en «Cuenta», pulsar «Tarjeta» en la persona 1 y pagar en Stripe con `4242 4242 4242 4242`, cualquier fecha futura y cualquier CVC. Vuelve a «¡Pago completado con éxito!» y la parte sale como pagada (los restaurantes de demo cobran con la clave de test del `.env`, que el seeder les copia: ver `04-installacio.md`).
6. **Cliente**: pulsar «Efectivo» en otra parte; sale «Avisa al camarero». **Camarero**: en «Mesas», «Cuenta y cobro» de esa mesa, «Cobrar … en efectivo» y, cuando no falte nada, «Cerrar mesa y liberar». La mesa vuelve a «Libre».
   - Con una comanda del camarero (sin QR): en el detalle, «Dividir» entre 2; a una persona «Cobrar con TPV» y a la otra «Cobrar efectivo» con 5 € entregados (debe salir «Cambio a devolver»). La pestaña «Cobros» lo muestra en «Cobrado hoy».
7. **Admin**: marcar un plato como agotado y comprobar que desaparece de la carta del QR.
8. **Admin**: «Estadísticas» en el menú lateral. Con el seeder de demo (`php artisan db:seed --class=VentasDemoSeeder`) se ven las barras de 30 días, el top de platos y el circular de tarjeta/efectivo, con los importes en euros.
9. **Alta de un restaurante** (sin sesión): «Da de alta tu restaurante» en la portada → `/registro` → Stripe con `4242 4242 4242 4242`. El restaurante empieza en prueba gratuita y el admin ve la guía de primeros pasos en su panel. Para que cobre con tarjeta a sus clientes, tiene que pegar sus claves de test en «Integraciones».

---

## 5. Revisión de seguridad (30/11/2026)

Repaso de todo el código antes de la entrega. Resultado: **un solo problema**, en las dependencias, ya corregido.

| Qué se ha revisado | Cómo | Resultado |
|---|---|---|
| Secretos en el repositorio | Búsqueda de claves de Stripe (`sk_`/`pk_`/`rk_`), secretos de webhook y claves privadas en el código **y en todo el historial de Git** | ✅ Ninguno. `.env` está en `.gitignore`; solo se sube `.env.example` |
| Rutas protegidas | `php artisan route:list` con sus middlewares | ✅ Admin: `auth` + `rol:admin` (+ `suscripcion`). Camarero y cocina: además `dispositivo`. «Config. asistidas» comprueba en el controlador que la cuenta sea del equipo |
| Aislamiento entre restaurantes | Modelos con `PerteneceARestaurante` y cada `withoutGlobalScope` | ✅ Cada salto del filtro usa el restaurante de la mesa de la URL o va detrás de un permiso. Las partes de la cuenta se buscan siempre con `ParteCuenta::deLaMesa()`. Los platos de un pedido se filtran por el restaurante de la mesa |
| Formularios | `Fillable` de los modelos y lo que guarda cada controlador | ✅ Nadie guarda `$request->all()`. `restaurante_id`, la suscripción, las claves de Stripe y `puede_cambiar_restaurante` nunca salen del formulario. La categoría de un plato tiene que ser del propio restaurante |
| XSS | `{!! !!}` en las vistas | ✅ Solo el SVG del QR, que genera la librería a partir de la URL de la mesa |
| SQL a mano | `selectRaw`, `whereRaw`… | ✅ Solo texto fijo, sin datos del usuario |
| Fotos | Reglas de `PlatoRequest` | ✅ Solo imágenes `jpg`, `png` y `webp` de hasta 5 MB |
| Contraseñas, PIN y códigos | Modelos `User` y `Dispositivo` | ✅ Solo hashes. La clave secreta de Stripe del restaurante, cifrada y oculta. Cookies `httpOnly` y cifradas |
| Abusos | `throttle` en las rutas públicas | ✅ Login, alta, pedido, cuenta, pagos, emparejar y PIN, con límite de intentos |
| Stripe | Tests de `PagoStripeTest`, `IntegracionStripeTest` y `StripeWebhookTest` | ✅ Se rechazan las claves `live`; el webhook comprueba la firma |
| Dependencias | `composer audit` y `npm audit --omit=dev` | ⚠️→✅ Había **5 avisos** en `symfony/http-kernel`, `symfony/mailer` y `symfony/routing` (los trae Laravel). Se actualizaron a las correcciones de la serie 8.1 (`composer.lock`, sin paquetes nuevos). npm, sin avisos |

### Nueva pasada el 05/12/2026: avisos nuevos, ya corregidos

Se han vuelto a ejecutar las dos auditorías. Desde el 30/11 se han publicado avisos nuevos:

| Comando | Resultado |
|---|---|
| `composer audit` | ⚠️ **14 avisos** en `laravel/framework` (instalada la 13.42.0): 1 de gravedad alta, 12 media y 1 baja. Las versiones corregidas son 13.43.0 o posteriores; la del aviso alto, 13.44.1 |
| `npm audit --omit=dev` | ⚠️ **1 aviso** de gravedad alta en `ws` |

**Corregido el mismo día** en `feature/actualizar-dependencias`: `laravel/framework` de la 13.42.0 a la 13.45.0 y `ws` de la 8.22.2 a la 8.23.1 (solo cambian `composer.lock` y `package-lock.json`, sin paquetes nuevos). Las dos auditorías salen sin avisos, los 383 tests están en verde y `npm run build` funciona.

**En producción** (si algún día se despliega): `APP_DEBUG=false` (en `config/app.php` ya es `false` si no se pone), `SESSION_SECURE_COOKIE=true` con HTTPS y volver a pasar `composer audit` antes de cada despliegue.
