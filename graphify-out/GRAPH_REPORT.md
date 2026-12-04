# Graph Report - ProyectoIA_APPWeb  (2026-12-04)

## Corpus Check
- 307 files · ~162,080 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 12 file(s) not represented in the graph (top: (none) 7, .css 2, .example 1)

## Summary
- 2146 nodes · 4832 edges · 233 communities (80 shown, 153 thin omitted)
- Extraction: 85% EXTRACTED · 15% INFERRED · 0% AMBIGUOUS · INFERRED: 711 edges (avg confidence: 0.93)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `6fd15b49`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- app.js
- composer.json
- package.json
- Illuminate\Database\Schema\Blueprint
- CartaPublicaTest
- Propuesta inicial: MesaYa
- publicar
- IntegracionStripeTest
- CrearPedido
- Prompts por pantalla
- AccesoCamareroPinTest
- PasarelaStripe
- AppServiceProvider
- SuscripcionTest
- ComponentesDisenoTest
- Laravel Application
- Illuminate\Support\Facades\DB
- Mockery\MockInterface
- User
- .claude/CLAUDE.md
- PlatosCompartidosTest
- edit.blade.php
- layouts.navigation
- PantallaCocinaTest
- Pedido
- Restaurante
- EstadisticasTest
- EstadisticasTest.php
- web.php
- GestionCartaTest
- ParteCuenta
- App\Http\Controllers\DispositivoController
- ConfiguracionAsistidaContratada
- PruebaGratuitaTest
- require-dev
- scripts
- AutopedidoTest
- .delQr
- DispositivosTest
- Dispositivo
- config
- GestionPersonalTest
- 2. Qué incluye cada rama
- Controller
- ComprobarRol
- DividirCuenta
- psr-4
- require
- autoload-dev
- extra
- crear.blade.php
- editar.blade.php
- Cuenta
- 26. `feature/integracion-stripe-restaurante` 🟠
- Instalación de MesaYa en local
- Illuminate\View\View
- CategoriaRequest
- RegistroDesactivadoTest
- 2026_11_16_000002_add_rol_y_restaurante_id_to_users_table.php
- 2026_11_17_000001_create_categorias_table.php
- CambiarRestauranteTest
- 2026_11_23_000003_add_cuenta_id_to_pedidos_table.php
- Illuminate\Support\Facades\Schema
- PagarAlPedirTest
- Illuminate\Database\Migrations\Migration
- 2026_11_17_000003_create_platos_table.php
- Tests\TestCase
- Illuminate\Http\Request
- Registro de uso de IA
- 2026_11_23_000002_create_partes_cuenta_table.php
- 2026_11_23_000004_create_pagos_table.php
- StripeWebhookTest
- UserFactory
- camarero.partes.cobro-efectivo
- 1. Requisitos funcionales
- Illuminate\Http\JsonResponse
- PasarelaStripe.php
- Decisiones de arquitectura
- ComandasCamareroTest
- ConfiguracionAsistidaTest.php
- InicioTest
- 1. Seguimiento
- cobro-efectivo.blade.php
- SelectorVistaTest
- 2026_11_29_000001_add_prueba_empezada_en_to_restaurantes_table.php
- 0001_01_01_000001_create_cache_table.php
- 2026_11_23_000005_add_pedido_id_to_partes_cuenta_table.php
- PanelAdminTest
- MesasTest
- ComprobarRolTest
- EmpleadoRequest
- DividirCuentaRequest
- 2026_11_29_000002_add_primeros_pasos_vistos_en_to_users_table.php
- README.md
- MesaYa
- RedireccionTrasLoginTest
- Illuminate\Foundation\Http\FormRequest
- 3. Rutas
- 2026_11_17_000004_create_alergeno_plato_table.php
- 2026_11_23_000001_create_cuentas_table.php
- Mesa
- CobroCamareroTest
- AvisosCamareroTest
- 0001_01_01_000002_create_jobs_table.php
- 2026_11_24_000001_add_puede_cambiar_restaurante_to_users_table.php
- PedidosEnCursoSeederTest
- 2026_11_25_000005_add_suscripcion_to_restaurantes_table.php
- PedidosEnCursoSeeder
- DividirCuentaTest
- 2026_11_26_000001_add_stripe_cobros_to_restaurantes_table.php
- PlatoRequest
- 2026_11_17_000002_create_alergenos_table.php
- Todos los tests, por tema
- UsuariosAdminSeederTest
- ComprobarRol
- InformarSuscripcionTest
- IntegracionStripeRequest
- Manual de usuario de MesaYa
- Frontend y diseño
- Accesos
- StripeWebhookController
- [v1.0] – Entrega final – 30/11/2026
- Paso a paso
- 2026_11_17_000006_create_lineas_pedido_table.php
- 2026_11_29_000003_create_solicitudes_configuracion_table.php
- 📸 Capturas
- .entrar
- 2. Administración
- Modelo de datos
- Limitaciones y mejoras
- Entrada 20
- App\Models\Concerns\PerteneceARestaurante
- Multi-restaurante
- Tiempo real
- Pagos
- MesaYa: documentación técnica
- Accesos y seguridad
- Herramientas que usan los tests
- Aislamiento entre restaurantes
- Tests y proceso
- Entrada 50

## God Nodes (most connected - your core abstractions)
1. `Restaurante` - 132 edges
2. `User` - 100 edges
3. `TestCase` - 67 edges
4. `PasarelaStripe` - 61 edges
5. `Mesa` - 48 edges
6. `CrearPedido` - 47 edges
7. `Pedido` - 44 edges
8. `Plato` - 43 edges
9. `Dispositivo` - 42 edges
10. `Controller` - 42 edges

## Surprising Connections (you probably didn't know these)
- `2. Requisitos no funcionales` --references--> `PerteneceARestaurante`  [INFERRED]
  docs/02-requisits.md → app/Models/Concerns/PerteneceARestaurante.php
- `2b. Pide el camarero: no se paga todavía` --references--> `CrearPedido`  [INFERRED]
  docs/arquitectura/01-recorrido.md → app/Acciones/CrearPedido.php
- `4. El camarero recibe el aviso y sirve` --references--> `AvisoController`  [INFERRED]
  docs/arquitectura/01-recorrido.md → app/Http/Controllers/Camarero/AvisoController.php
- `5. Se divide la cuenta` --references--> `DividirCuenta`  [INFERRED]
  docs/arquitectura/01-recorrido.md → app/Acciones/DividirCuenta.php
- `Qué pone Laravel y qué hemos escrito` --references--> `User`  [INFERRED]
  docs/arquitectura/02-arquitectura.md → app/Models/User.php

## Import Cycles
- None detected.

## Communities (233 total, 153 thin omitted)

### Community 0 - "app.js"
Cohesion: 0.43
Nodes (4): Alpine.js: lo que cambia sin recargar, Entrada 21, avisosCamarero(), carrito()

### Community 1 - "composer.json"
Cohesion: 0.22
Nodes (8): description, keywords, license, minimum-stability, name, prefer-stable, $schema, type

### Community 2 - "package.json"
Cohesion: 0.06
Nodes (41): dependencies, chart.js@^4.6.1, devDependencies, alpinejs@^3.4.2, autoprefixer@^10.4.2, concurrently@^10.0.3, @fontsource/ibm-plex-mono@^5.3.0, @fontsource-variable/schibsted-grotesk@^5.3.0 (+33 more)

### Community 3 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.14
Nodes (11): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+3 more)

### Community 5 - "Propuesta inicial: MesaYa"
Cohesion: 0.14
Nodes (14): 10. Riesgos y cómo los abordamos, 1. La idea en una frase, 2. Problema que resuelve, 3. Usuarios y roles, 4. Funcionalidades, 5. Flujo de la demo, 6. Tecnologías, 7. Reparto del trabajo (+6 more)

### Community 6 - "publicar"
Cohesion: 0.05
Nodes (37): cancel-in-progress, group, runs-on, steps, name, url, jobs, construir (+29 more)

### Community 8 - "CrearPedido"
Cohesion: 0.13
Nodes (18): CrearPedido, PagarPedido, 7. Se cierra la mesa, Arquitectura general, Contenedores: las piezas que se ejecutan, Contexto: quién usa el sistema y con qué se conecta, Dónde vive la lógica delicada, Ejemplo: el camarero envía una comanda (+10 more)

### Community 9 - "Prompts por pantalla"
Cohesion: 0.25
Nodes (7): Admin (escritorio), Camarero (móvil), Cliente (móvil), Cocina (Tablet horizontal), Prompt Maestro, PROMPTS para la IA de diseño Web STITCH, Prompts por pantalla

### Community 11 - "PasarelaStripe"
Cohesion: 0.22
Nodes (5): RegistroRestauranteController, 24. `feature/suscripcion-restaurantes` 🟠, 27. `feature/prueba-gratuita` 🟠, Entrada 47, Entrada 53

### Community 14 - "ComponentesDisenoTest"
Cohesion: 0.16
Nodes (3): Entrada 8, ComponentesDisenoTest, LayoutsTest

### Community 17 - "Laravel Application"
Cohesion: 0.50
Nodes (3): Agent Setup, Laravel Application, Prerequisites

### Community 19 - "Illuminate\Support\Facades\DB"
Cohesion: 0.21
Nodes (3): {closure#2}(), {closure#1}(), VentasDemoSeeder

### Community 21 - "Mockery\MockInterface"
Cohesion: 0.06
Nodes (37): {closure#1}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+29 more)

### Community 22 - "User"
Cohesion: 0.06
Nodes (8): User, AuthenticationTest, EmailVerificationTest, PasswordConfirmationTest, PasswordResetTest, PasswordUpdateTest, ExampleTest, TestCase

### Community 58 - "PantallaCocinaTest"
Cohesion: 0.07
Nodes (20): {closure#1}(), Comandos útiles, Cómo tienes que trabajar con nosotros, Diseño visual (obligatorio para cualquier vista), Documentación del repo, Funcionalidades y prioridad, Git y GitHub, Grafo del proyecto (graphify) (+12 more)

### Community 59 - "Pedido"
Cohesion: 0.10
Nodes (10): PerteneceARestaurante, LineaPedido, {closure#1}(), Pedido, TODO en castellano (obligatorio), Decisiones importantes, 1. Filtro automático por restaurante, Glosario (+2 more)

### Community 62 - "Restaurante"
Cohesion: 0.13
Nodes (6): {closure#1}(), Restaurante, RestaurantesSeeder, Entrada 54, Entrada 9, PasarelaStripeFalsa

### Community 65 - "EstadisticasTest"
Cohesion: 0.12
Nodes (5): EstadisticasRestaurante, PanelController, 17. `feature/panel-admin` 🟠, Entrada 29, EstadisticasTest

### Community 66 - "EstadisticasTest.php"
Cohesion: 0.14
Nodes (5): AlergenosSeeder, CartaSeeder, MesasSeeder, UsuariosAdminSeeder, Entrada 12

### Community 67 - "web.php"
Cohesion: 0.06
Nodes (11): CambiarRestauranteController, {closure#1}(), DispositivoController, PrimerosPasosController, CobroController, {closure#1}(), {closure#2}(), {closure#2}() (+3 more)

### Community 70 - "ParteCuenta"
Cohesion: 0.07
Nodes (18): DetalleMesaController, {closure#1}(), PagoTarjetaController, {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), ParteCuenta (+10 more)

### Community 71 - "App\Http\Controllers\DispositivoController"
Cohesion: 0.14
Nodes (3): AuthenticatedSessionController, ConfirmablePasswordController, LoginRequest

### Community 72 - "ConfiguracionAsistidaContratada"
Cohesion: 0.15
Nodes (7): ConfiguracionAsistidaContratada, SolicitudConfiguracion, 29. `feature/configuracion-asistida` 🟠, Entrada 56, {closure#1}(), {closure#2}(), {closure#4}()

### Community 74 - "require-dev"
Cohesion: 0.22
Nodes (9): require-dev, fakerphp/faker, laravel/breeze, laravel/pail, laravel/pao, laravel/pint, mockery/mockery, nunomaduro/collision (+1 more)

### Community 75 - "scripts"
Cohesion: 0.22
Nodes (9): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+1 more)

### Community 77 - ".delQr"
Cohesion: 0.21
Nodes (3): AutopedidoController, CartaController, 1. El cliente abre la carta

### Community 80 - "Dispositivo"
Cohesion: 0.14
Nodes (3): Dispositivo, Dispositivos: emparejar un aparato del bar, La tablet de cocina hace de «usuario»

### Community 81 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 83 - "2. Qué incluye cada rama"
Cohesion: 0.11
Nodes (19): 10. `feature/dividir-cuenta`, 11. `feature/pago-stripe`, 12. `feature/efectivo-y-cierre`, 13. `feature/estadisticas`, 14. `feature/platos-compartidos` 🟠, 15. `feature/pagar-al-pedir` 🟠, 19. `feature/rediseno-base` 🟠, 20. `feature/rediseno-cocina-camarero` 🟠 (+11 more)

### Community 84 - "Controller"
Cohesion: 0.10
Nodes (10): EstadisticaController, EmailVerificationNotificationController, EmailVerificationPromptController, {closure#1}(), NewPasswordController, PasswordController, PasswordResetLinkController, VerifyEmailController (+2 more)

### Community 87 - "DividirCuenta"
Cohesion: 0.12
Nodes (10): {closure#3}(), {closure#4}(), DividirCuenta, 3. Dividir la cuenta, La regla del céntimo, Pedidos que llegan después de dividir, Entrada 22, Entrada 28 (+2 more)

### Community 89 - "psr-4"
Cohesion: 0.40
Nodes (5): autoload, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

### Community 90 - "require"
Cohesion: 0.33
Nodes (6): require, laravel/framework, laravel/tinker, php, simplesoftwareio/simple-qrcode, stripe/stripe-php

### Community 91 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 92 - "extra"
Cohesion: 0.67
Nodes (3): extra, laravel, dont-discover

### Community 109 - "Cuenta"
Cohesion: 0.16
Nodes (3): {closure#3}(), {closure#1}(), Cuenta

### Community 110 - "26. `feature/integracion-stripe-restaurante` 🟠"
Cohesion: 0.25
Nodes (4): PasarelaStripe, RestauranteFactory, 26. `feature/integracion-stripe-restaurante` 🟠, Entrada 52

### Community 111 - "Instalación de MesaYa en local"
Cohesion: 0.12
Nodes (16): 1. Requisitos, 2. Descargar el proyecto, 3. Bases de datos, 4. Archivo `.env`, 5. Tablas, datos de prueba y fotos, 6. Arrancar, 7. Problemas frecuentes, 8. Despliegue (+8 more)

### Community 112 - "Illuminate\View\View"
Cohesion: 0.09
Nodes (8): AlergenoController, MesaController, ComandaController, InicioController, AppLayout, GuestLayout, Entrada 30, Entrada 42

### Community 124 - "Tests\TestCase"
Cohesion: 0.14
Nodes (4): RestaurantePruebaSeeder, 28. `feature/primeros-pasos` 🟠, Entrada 55, PrimerosPasosTest

### Community 125 - "Illuminate\Http\Request"
Cohesion: 0.13
Nodes (6): ConfiguracionAsistidaController, SolicitudConfiguracionController, SuscripcionController, {closure#1}(), {closure#2}(), {closure#3}()

### Community 126 - "Registro de uso de IA"
Cohesion: 0.07
Nodes (25): Entrada 1, Entrada 16, Entrada 2, Entrada 23, Entrada 27, Entrada 3, Entrada 34, Entrada 35 (+17 more)

### Community 129 - "StripeWebhookTest"
Cohesion: 0.06
Nodes (8): CategoriaFactory, MesaFactory, PlatoFactory, 5. Revisión de seguridad (30/11/2026), Entrada 15, Entrada 18, StripeWebhookTest, {closure#2}()

### Community 138 - "1. Requisitos funcionales"
Cohesion: 0.18
Nodes (11): 1. Requisitos funcionales, Acceso, roles y restaurantes, Carta y alérgenos (admin), Cliente por QR (sin login), Comandas, cocina y avisos (personal), Estadísticas (admin), Extras (🟣, solo si sobra tiempo), Mesas y QR (admin) (+3 more)

### Community 140 - "Illuminate\Http\JsonResponse"
Cohesion: 0.18
Nodes (6): AvisoController, {closure#1}(), {closure#2}(), PedidoController, 3. La cocina prepara, Las tres pantallas

### Community 142 - "Decisiones de arquitectura"
Cohesion: 0.13
Nodes (15): 10. QR en una página imprimible, 11. Chart.js por npm, solo en estadísticas, 12. Fuentes en local, 13. Rediseño «Comanda impresa», 14. Esta documentación con MkDocs Material, 2. Dinero en céntimos, 3. *Polling* cada 5 segundos, 4. Stripe Checkout, confirmando al volver (+7 more)

### Community 150 - "InicioTest"
Cohesion: 0.20
Nodes (3): 21. `feature/rediseno-publico` 🟠, Entrada 36, InicioTest

### Community 151 - "1. Seguimiento"
Cohesion: 0.17
Nodes (11): 1. Seguimiento, 3. Decisiones pendientes, 4. Cómo pedir cada rama a Claude Code, 🟢 MVP (v0.1) — objetivo: 23/11, Plan de trabajo de MesaYa, Reparto propuesto, 🟠 Revisión y acceso sin correo (Iván, 25/11), Semana 4 — hasta el 07/12 (+3 more)

### Community 155 - "SelectorVistaTest"
Cohesion: 0.12
Nodes (7): 1. Cómo ejecutarlos, 3. Resto de tests por funcionalidad, 4. Pruebas manuales en el navegador, Pruebas de MesaYa, Entrada 14, ProfileTest, SelectorVistaTest

### Community 160 - "PanelAdminTest"
Cohesion: 0.17
Nodes (3): 16. `feature/pagina-inicio` 🟠, Entrada 32, PanelAdminTest

### Community 164 - "EmpleadoRequest"
Cohesion: 0.14
Nodes (4): PersonalController, EmpleadoRequest, 18. `feature/gestion-personal` 🟠, Entrada 33

### Community 168 - "MesaYa"
Cohesion: 0.12
Nodes (17): Admin, Camarero, Cliente, Cocina, De la mesa a la cocina, y de la cocina a la cuenta, 🔁 El recorrido de una mesa, 🤝 Equipo, 🚦 Estado del proyecto (+9 more)

### Community 170 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.07
Nodes (7): {closure#2}(), ProfileController, {closure#1}(), {closure#1}(), ComandaRequest, ProfileUpdateRequest, RegistroRestauranteRequest

### Community 171 - "3. Rutas"
Cohesion: 0.18
Nodes (10): 1. Arquitectura, 3. Rutas, 4. Estructura de carpetas (lo nuestro), Admin (`auth` + `rol:admin`), Camarero (`dispositivo` + `auth` + `rol:camarero` + `suscripcion`), Cocina (`dispositivo` + `auth` + `rol:cocina` + `suscripcion`), Diseño técnico de MesaYa, Dispositivos (sin login) (+2 more)

### Community 174 - "Mesa"
Cohesion: 0.12
Nodes (10): Alergeno, Categoria, Mesa, Pago, Plato, Base de datos, Tablas, Qué modelos usan el filtro (+2 more)

### Community 178 - "0001_01_01_000002_create_jobs_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 182 - "PedidosEnCursoSeeder"
Cohesion: 0.32
Nodes (3): PedidosEnCursoSeeder, El carrito está en el navegador. ¿Y si el cliente cambia los precios?, Entrada 31

### Community 196 - "Todos los tests, por tema"
Cohesion: 0.17
Nodes (10): Cómo se comprueba, Cómo se ejecutan, Dos tipos de test, Los seis golden tests, Qué es un test, Qué no cubren, Tests, Todos los tests, por tema (+2 more)

### Community 199 - "UsuariosAdminSeederTest"
Cohesion: 0.22
Nodes (4): DatabaseSeeder, Entrada 10, Entrada 11, UsuariosAdminSeederTest

### Community 200 - "ComprobarRol"
Cohesion: 0.18
Nodes (9): ComprobarRol, IdentificarDispositivo, Roles, Las cuentas del equipo: cambiar de restaurante y «Ver como», Quién entra y cómo, 1. `feature/restaurantes-y-roles`, Entrada 13, Entrada 44 (+1 more)

### Community 204 - "IntegracionStripeRequest"
Cohesion: 0.21
Nodes (3): IntegracionController, IntegracionStripeRequest, ¿Se cobra dinero real en la demo?

### Community 205 - "Manual de usuario de MesaYa"
Cohesion: 0.15
Nodes (12): 1. Dar de alta el restaurante, 3. Camarero, 4. Cocina, 5. Cliente, 6. Desarrolladores, Avisos de plato listo, Cobrar y cerrar la mesa, Dividir y pagar la cuenta (+4 more)

### Community 206 - "Frontend y diseño"
Cohesion: 0.18
Nodes (11): 1. El layout: el marco común, 2. La vista: el contenido, 3. Los componentes: piezas reutilizables, Compilar los estilos y el JavaScript, Cómo se monta una página, El sistema de diseño «Comanda impresa», Frontend y diseño, Las fuentes, en local (+3 more)

### Community 207 - "Accesos"
Cohesion: 0.18
Nodes (11): Accesos, ¿Cómo entra la cocina si no tiene usuario?, ¿Cómo se actualiza la pantalla de cocina sin recargar?, Pedidos y cocina, ¿Por qué no se puede pasar de `pendiente` a `listo`?, Preguntas de defensa, ¿Qué es el token CSRF y por qué el webhook de Stripe no lo lleva?, ¿Qué pasa si roban la base de datos? (+3 more)

### Community 208 - "StripeWebhookController"
Cohesion: 0.29
Nodes (6): StripeWebhookController, El webhook de Stripe, La clave de Stripe de cada restaurante, Pagos con tarjeta, 24b. `feature/webhook-suscripcion` 🟠, Entrada 48

### Community 209 - "[v1.0] – Entrega final – 30/11/2026"
Cohesion: 0.17
Nodes (11): Adelantado de la v1.0, Añadido, Añadido, Cambiado, Changelog, Corregido, Documentación, Seguridad (+3 more)

### Community 210 - "Paso a paso"
Cohesion: 0.20
Nodes (10): 2a. Pide el cliente: primero paga, 2b. Pide el camarero: no se paga todavía, 4. El camarero recibe el aviso y sirve, 5. Se divide la cuenta, 6. Cada persona paga su parte, Cuando algo sale mal, El recorrido completo, Paso a paso (+2 more)

### Community 213 - "📸 Capturas"
Cohesion: 0.40
Nodes (5): Administración, Camarero, en el móvil, 📸 Capturas, Cliente, sin registro, Cocina, en una tablet

### Community 214 - ".entrar"
Cohesion: 0.31
Nodes (3): DispositivoController, El camarero: nombre y PIN, Un PIN de 4 cifras es poco. ¿No se puede adivinar?

### Community 218 - "2. Administración"
Cohesion: 0.22
Nodes (9): 2. Administración, Carta y alérgenos, Dispositivos, Estadísticas, Integraciones (cobrar con tarjeta), Mesas y QR, Panel, Personal (+1 more)

### Community 219 - "Modelo de datos"
Cohesion: 0.25
Nodes (8): Cómo leer esta página, Datos de ejemplo, El diagrama, El dinero, en céntimos, El precio se copia al pedir, Las migraciones, Modelo de datos, Reglas que se guardan en la propia tabla

### Community 220 - "Limitaciones y mejoras"
Cohesion: 0.29
Nodes (7): Datos y código, Funcionalidades que no se han hecho, La propia documentación, Limitaciones y mejoras, Pagos, Para ponerlo en producción, Tiempo real

### Community 223 - "Multi-restaurante"
Cohesion: 0.33
Nodes (6): El filtro automático, El problema, Las pantallas sin nadie conectado: el QR, Multi-restaurante, Por qué así, Quién es «el conectado» en cada pantalla

### Community 224 - "Tiempo real"
Cohesion: 0.33
Nodes (6): Cómo funciona, El código, paso a paso, Los botones también van por JSON, Por qué *polling* y no WebSockets, Seguridad del JSON, Tiempo real

### Community 225 - "Pagos"
Cohesion: 0.33
Nodes (6): ¿Cómo os aseguráis de que las partes suman el total?, ¿Cómo sabe el servidor que un pago con tarjeta es real?, Pagos, ¿Por qué el cliente paga al pedir y no al final?, ¿Puede el cliente decir que ha pagado en efectivo y marcharse?, ¿Y si recarga la página de «pagado»? ¿Se crea el pedido dos veces?

### Community 226 - "MesaYa: documentación técnica"
Cohesion: 0.33
Nodes (6): Cómo está hecha, de un vistazo, Mapa de la documentación, MesaYa: documentación técnica, Otros documentos del proyecto, Para quién es, Qué es MesaYa

### Community 227 - "Accesos y seguridad"
Cohesion: 0.40
Nodes (5): Accesos y seguridad, La suscripción del restaurante, Límites de peticiones, Protecciones que pone Laravel, Secretos

### Community 228 - "Herramientas que usan los tests"
Cohesion: 0.40
Nodes (5): Base de datos limpia en cada test: `RefreshDatabase`, Datos de prueba: las *factories*, Entrar como alguien: `actingAs`, Herramientas que usan los tests, Stripe de mentira

### Community 229 - "Aislamiento entre restaurantes"
Cohesion: 0.40
Nodes (5): Aislamiento entre restaurantes, ¿Cómo sabéis que un restaurante no ve los datos de otro?, El cliente no inicia sesión. ¿Cómo se filtra la carta del QR?, ¿Por qué `lineas_pedido` no tiene `restaurante_id`?, ¿Y si cambio a mano el id de la dirección, por ejemplo `/admin/carta/platos/57/editar` con un plato de otro bar?

### Community 230 - "Tests y proceso"
Cohesion: 0.50
Nodes (4): ¿Cómo probáis los pagos sin llamar a Stripe?, ¿Los tests usan la misma base de datos que la aplicación?, ¿Qué parte del código ha escrito la IA y cómo lo habéis controlado?, Tests y proceso

## Knowledge Gaps
- **7 isolated node(s):** `camarero.partes.cobro-efectivo`, `profile.partials.update-profile-information-form`, `profile.partials.update-password-form`, `camarero.partes.cobro-efectivo`, `layouts.navigation` (+2 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 789 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **153 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Restaurante` connect `Restaurante` to `StripeWebhookTest`, `CartaPublicaTest`, `IntegracionStripeTest`, `AccesoCamareroPinTest`, `PasarelaStripe`, `PasarelaStripe.php`, `ComandasCamareroTest`, `Illuminate\Support\Facades\DB`, `Mockery\MockInterface`, `User`, `PanelAdminTest`, `MesasTest`, `Illuminate\Foundation\Http\FormRequest`, `Mesa`, `AvisosCamareroTest`, `PedidosEnCursoSeederTest`, `PedidosEnCursoSeeder`, `PantallaCocinaTest`, `Pedido`, `EstadisticasTest`, `EstadisticasTest.php`, `web.php`, `Illuminate\Foundation\Testing\RefreshDatabase`, `ConfiguracionAsistidaContratada`, `PruebaGratuitaTest`, `InformarSuscripcionTest`, `IntegracionStripeRequest`, `.delQr`, `AutopedidoTest`, `Accesos`, `StripeWebhookController`, `DispositivosTest`, `GestionPersonalTest`, `ComprobarRol`, `App\Models\Concerns\PerteneceARestaurante`, `26. `feature/integracion-stripe-restaurante` 🟠`, `CambiarRestauranteTest`, `Illuminate\Http\Request`?**
  _High betweenness centrality (0.119) - this node is a cross-community bridge._
- **Are the 10 inferred relationships involving `Restaurante` (e.g. with `Base de datos` and `Tablas`) actually correct?**
  _`Restaurante` has 10 INFERRED edges - model-reasoned connections that need verification._
- **What connects `camarero.partes.cobro-efectivo`, `profile.partials.update-profile-information-form`, `profile.partials.update-password-form` to the rest of the system?**
  _7 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `package.json` be split into smaller, more focused modules?**
  _Cohesion score 0.06086956521739131 - nodes in this community are weakly interconnected._
- **Why does `User` connect `User` to `StripeWebhookTest`, `CrearPedido`, `AccesoCamareroPinTest`, `ComandasCamareroTest`, `Illuminate\Support\Facades\DB`, `Mockery\MockInterface`, `PanelAdminTest`, `MesasTest`, `EmpleadoRequest`, `RedireccionTrasLoginTest`, `Illuminate\Foundation\Http\FormRequest`, `Mesa`, `CobroCamareroTest`, `AvisosCamareroTest`, `PedidosEnCursoSeeder`, `PantallaCocinaTest`, `Pedido`, `Restaurante`, `EstadisticasTest.php`, `GestionCartaTest`, `Illuminate\Foundation\Testing\RefreshDatabase`, `ParteCuenta`, `App\Http\Controllers\DispositivoController`, `ConfiguracionAsistidaContratada`, `ComprobarRol`, `InformarSuscripcionTest`, `Accesos`, `Dispositivo`, `DispositivosTest`, `GestionPersonalTest`, `Controller`, `.entrar`, `App\Models\Concerns\PerteneceARestaurante`, `Illuminate\View\View`, `CambiarRestauranteTest`, `Tests\TestCase`?**
  _High betweenness centrality (0.101) - this node is a cross-community bridge._
- **Are the 16 inferred relationships involving `User` (e.g. with `Base de datos` and `Multi-restaurante (muy importante)`) actually correct?**
  _`User` has 16 INFERRED edges - model-reasoned connections that need verification._
- **Should `Illuminate\Database\Schema\Blueprint` be split into smaller, more focused modules?**
  _Cohesion score 0.14285714285714285 - nodes in this community are weakly interconnected._