# Graph Report - ProyectoIA_APPWeb  (2026-12-05)

## Corpus Check
- 306 files · ~165,086 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 12 file(s) not represented in the graph (top: (none) 7, .css 2, .example 1)

## Summary
- 2160 nodes · 4856 edges · 228 communities (81 shown, 147 thin omitted)
- Extraction: 85% EXTRACTED · 15% INFERRED · 0% AMBIGUOUS · INFERRED: 719 edges (avg confidence: 0.93)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `4545de24`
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
- Cuenta
- Prompts por pantalla
- AccesoCamareroPinTest
- PasarelaStripe
- AppServiceProvider
- SuscripcionTest
- ComponentesDisenoTest
- ParteCuenta
- App\Models\ParteCuenta
- Mockery\MockInterface
- User
- .claude/CLAUDE.md
- PlatosCompartidosTest
- edit.blade.php
- layouts.navigation
- ComandasCamareroTest
- Illuminate\Database\Eloquent\Relations\BelongsTo
- Restaurante
- EstadisticasTest
- Illuminate\Database\Seeder
- web.php
- GestionCartaTest
- Illuminate\Foundation\Testing\RefreshDatabase
- EfectivoYCierreTest
- LoginRequest
- App\Models\User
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
- App\Models\Restaurante
- Illuminate\Database\Eloquent\Model
- psr-4
- require
- autoload-dev
- extra
- crear.blade.php
- editar.blade.php
- App\Models\Mesa
- RestaurantesSeeder
- PedidosEnCursoSeeder
- Illuminate\View\View
- optionalDependencies
- PanelAdminTest
- 2026_11_16_000002_add_rol_y_restaurante_id_to_users_table.php
- 2026_11_17_000001_create_categorias_table.php
- CambiarRestauranteTest
- 2026_11_23_000003_add_cuenta_id_to_pedidos_table.php
- Illuminate\Support\Facades\Schema
- PagarAlPedirTest
- Illuminate\Database\Migrations\Migration
- 2026_11_17_000003_create_platos_table.php
- Todos los tests, por tema
- Illuminate\Http\Request
- Registro de uso de IA
- 2026_11_23_000002_create_partes_cuenta_table.php
- 2026_11_23_000004_create_pagos_table.php
- ConfiguracionAsistidaTest
- UserFactory
- camarero.partes.cobro-efectivo
- 1. Requisitos funcionales
- Illuminate\Http\JsonResponse
- PasarelaStripe.php
- Decisiones de arquitectura
- PruebaGratuitaTest.php
- PlatoRequest
- Tests\TestCase
- 1. Seguimiento
- cobro-efectivo.blade.php
- 2. Administración
- 0001_01_01_000001_create_cache_table.php
- 2026_11_23_000005_add_pedido_id_to_partes_cuenta_table.php
- PagoStripeTest.php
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
- App\Http\Controllers\InicioController
- 2026_11_23_000001_create_cuentas_table.php
- CrearPedido
- CobroCamareroTest
- AvisosCamareroTest
- 0001_01_01_000002_create_jobs_table.php
- 2026_11_24_000001_add_puede_cambiar_restaurante_to_users_table.php
- PedidosEnCursoSeederTest
- 2026_11_25_000005_add_suscripcion_to_restaurantes_table.php
- Accesos y seguridad
- DividirCuentaTest
- 2026_11_26_000001_add_stripe_cobros_to_restaurantes_table.php
- PlatoRequest
- Illuminate\Http\RedirectResponse
- 2026_11_29_000001_add_prueba_empezada_en_to_restaurantes_table.php
- UsuariosAdminSeederTest
- ComprobarRol
- bootstrap/app.php
- PrimerosPasosTest
- IntegracionStripeRequest
- Manual de usuario de MesaYa
- Frontend y diseño
- RegistroDesactivadoTest
- StripeWebhookController
- [v1.0] – Entrega final – 30/11/2026
- laravel-vite-plugin
- App\Http\Controllers\ProfileController
- 2026_11_29_000003_create_solicitudes_configuracion_table.php
- 📸 Capturas
- 2026_11_17_000002_create_alergenos_table.php
- estadisticas.js
- 2026_11_17_000004_create_alergeno_plato_table.php
- App\Http\Controllers\RegistroRestauranteController
- 2026_11_17_000006_create_lineas_pedido_table.php
- tailwindcss
- RegistroRestauranteRequest
- scripts
- Herramientas que usan los tests
- Pagos

## God Nodes (most connected - your core abstractions)
1. `Restaurante` - 131 edges
2. `User` - 100 edges
3. `TestCase` - 65 edges
4. `PasarelaStripe` - 61 edges
5. `CrearPedido` - 48 edges
6. `Mesa` - 47 edges
7. `Pedido` - 44 edges
8. `Plato` - 43 edges
9. `Controller` - 42 edges
10. `Dispositivo` - 42 edges

## Surprising Connections (you probably didn't know these)
- `Quién es «el conectado» en cada pantalla` --references--> `Dispositivo`  [INFERRED]
  docs/arquitectura/04-multi-restaurante.md → app/Models/Dispositivo.php
- `4. Stripe Checkout, confirmando al volver` --references--> `PasarelaStripe`  [INFERRED]
  docs/arquitectura/11-decisiones.md → app/Servicios/PasarelaStripe.php
- `3. Decisiones pendientes` --references--> `PasarelaStripe`  [INFERRED]
  docs/plan-de-trabajo.md → app/Servicios/PasarelaStripe.php
- `La suscripción del restaurante` --references--> `ComprobarSuscripcion`  [INFERRED]
  docs/arquitectura/05-accesos-seguridad.md → app/Http/Middleware/ComprobarSuscripcion.php
- `Acceso y perfil` --references--> `User`  [INFERRED]
  docs/03-disseny.md → app/Models/User.php

## Import Cycles
- None detected.

## Communities (228 total, 147 thin omitted)

### Community 0 - "app.js"
Cohesion: 0.19
Nodes (6): PedidoClienteRequest, Alpine.js: lo que cambia sin recargar, Entrada 20, Entrada 21, avisosCamarero(), carrito()

### Community 1 - "composer.json"
Cohesion: 0.22
Nodes (8): description, keywords, license, minimum-stability, name, prefer-stable, $schema, type

### Community 2 - "package.json"
Cohesion: 0.13
Nodes (21): dependencies, chart.js@^4.6.1, devDependencies, alpinejs@^3.4.2, autoprefixer@^10.4.2, concurrently@^10.0.3, @fontsource/ibm-plex-mono@^5.3.0, @fontsource-variable/schibsted-grotesk@^5.3.0 (+13 more)

### Community 3 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.14
Nodes (11): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+3 more)

### Community 4 - "CartaPublicaTest"
Cohesion: 0.06
Nodes (15): CategoriaFactory, MesaFactory, PlatoFactory, Cómo se comprueba, El filtro automático, El problema, Las pantallas sin nadie conectado: el QR, Multi-restaurante (+7 more)

### Community 5 - "Propuesta inicial: MesaYa"
Cohesion: 0.13
Nodes (15): 10. Riesgos y cómo los abordamos, 12. Estado a 05/12/2026, 1. La idea en una frase, 2. Problema que resuelve, 3. Usuarios y roles, 4. Funcionalidades, 5. Flujo de la demo, 6. Tecnologías (+7 more)

### Community 6 - "publicar"
Cohesion: 0.05
Nodes (37): cancel-in-progress, group, runs-on, steps, name, url, jobs, construir (+29 more)

### Community 7 - "IntegracionStripeTest"
Cohesion: 0.11
Nodes (4): 5. Revisión de seguridad (30/11/2026), Nueva pasada el 05/12/2026: hay avisos sin corregir, IntegracionStripeTest, StripeWebhookTest

### Community 8 - "Cuenta"
Cohesion: 0.15
Nodes (10): {closure#1}(), Cuenta, 1. Crear un pedido, 2. Los estados del pedido, 5. Pagar al pedir, 6. Cerrar la mesa, Dónde están las reglas, Reglas de negocio (+2 more)

### Community 9 - "Prompts por pantalla"
Cohesion: 0.25
Nodes (7): Admin (escritorio), Camarero (móvil), Cliente (móvil), Cocina (Tablet horizontal), Prompt Maestro, PROMPTS para la IA de diseño Web STITCH, Prompts por pantalla

### Community 11 - "PasarelaStripe"
Cohesion: 0.20
Nodes (7): RegistroRestauranteController, PasarelaStripe, 24. `feature/suscripcion-restaurantes` 🟠, 26. `feature/integracion-stripe-restaurante` 🟠, 27. `feature/prueba-gratuita` 🟠, Entrada 47, Entrada 56

### Community 14 - "ComponentesDisenoTest"
Cohesion: 0.15
Nodes (4): 30. `feature/rediseno-v2` 🟠, Entrada 8, ComponentesDisenoTest, LayoutsTest

### Community 17 - "ParteCuenta"
Cohesion: 0.11
Nodes (15): {closure#1}(), Pago, ParteCuenta, Base de datos, 2. Base de datos, Diagrama entidad-relación, Estados y reglas, Tablas (+7 more)

### Community 19 - "App\Models\ParteCuenta"
Cohesion: 0.17
Nodes (5): {closure#3}(), {closure#4}(), {closure#6}(), {closure#2}(), PagoStripeTest

### Community 21 - "Mockery\MockInterface"
Cohesion: 0.13
Nodes (21): {closure#1}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+13 more)

### Community 22 - "User"
Cohesion: 0.07
Nodes (8): User, AuthenticationTest, EmailVerificationTest, PasswordConfirmationTest, PasswordResetTest, PasswordUpdateTest, ExampleTest, TestCase

### Community 58 - "ComandasCamareroTest"
Cohesion: 0.05
Nodes (25): Comandos útiles, Cómo tienes que trabajar con nosotros, Diseño visual (obligatorio para cualquier vista), Documentación del repo, Funcionalidades y prioridad, Git y GitHub, Grafo del proyecto (graphify), MesaYa — Instrucciones para Claude Code (+17 more)

### Community 59 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.11
Nodes (5): LineaPedido, {closure#1}(), TODO en castellano (obligatorio), {closure#1}(), VentasDemoSeeder

### Community 62 - "Restaurante"
Cohesion: 0.12
Nodes (5): {closure#1}(), Restaurante, Entrada 53, Entrada 54, PasarelaStripeFalsa

### Community 65 - "EstadisticasTest"
Cohesion: 0.08
Nodes (14): EstadisticasRestaurante, EstadisticaController, PanelController, Arquitectura general, Contenedores: las piezas que se ejecutan, Contexto: quién usa el sistema y con qué se conecta, Dónde vive la lógica delicada, Ejemplo: el camarero envía una comanda (+6 more)

### Community 66 - "Illuminate\Database\Seeder"
Cohesion: 0.17
Nodes (3): AlergenosSeeder, CartaSeeder, MesasSeeder

### Community 67 - "web.php"
Cohesion: 0.09
Nodes (3): CambiarRestauranteController, PrimerosPasosController, CobroController

### Community 69 - "Illuminate\Foundation\Testing\RefreshDatabase"
Cohesion: 0.13
Nodes (7): {closure#4}(), {closure#1}(), {closure#2}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 72 - "App\Models\User"
Cohesion: 0.15
Nodes (5): {closure#1}(), ConfiguracionAsistidaContratada, {closure#1}(), {closure#2}(), {closure#4}()

### Community 74 - "require-dev"
Cohesion: 0.22
Nodes (9): require-dev, fakerphp/faker, laravel/breeze, laravel/pail, laravel/pao, laravel/pint, mockery/mockery, nunomaduro/collision (+1 more)

### Community 75 - "scripts"
Cohesion: 0.22
Nodes (9): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+1 more)

### Community 77 - ".delQr"
Cohesion: 0.10
Nodes (5): AutopedidoController, CartaController, {closure#2}(), PagoTarjetaController, 1. El cliente abre la carta

### Community 80 - "Dispositivo"
Cohesion: 0.14
Nodes (3): Dispositivo, Dispositivos: emparejar un aparato del bar, La tablet de cocina hace de «usuario»

### Community 81 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 83 - "2. Qué incluye cada rama"
Cohesion: 0.11
Nodes (19): 10. `feature/dividir-cuenta`, 11. `feature/pago-stripe`, 12. `feature/efectivo-y-cierre`, 13. `feature/estadisticas`, 14. `feature/platos-compartidos` 🟠, 19. `feature/rediseno-base` 🟠, 20. `feature/rediseno-cocina-camarero` 🟠, 22. `feature/rediseno-admin` 🟠 (+11 more)

### Community 84 - "Controller"
Cohesion: 0.07
Nodes (10): AlergenoController, AuthenticatedSessionController, EmailVerificationNotificationController, EmailVerificationPromptController, {closure#1}(), NewPasswordController, PasswordController, PasswordResetLinkController (+2 more)

### Community 85 - "App\Models\Restaurante"
Cohesion: 0.19
Nodes (3): ComprobarSuscripcion, 25. `feature/informar-suscripcion` 🟠, {closure#2}()

### Community 87 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.17
Nodes (7): {closure#1}(), PerteneceARestaurante, SolicitudConfiguracion, 1. Filtro automático por restaurante, Glosario, 29. `feature/configuracion-asistida` 🟠, RegistroDePrueba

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

### Community 109 - "App\Models\Mesa"
Cohesion: 0.30
Nodes (3): DividirCuenta, DetalleMesaController, CuentaController

### Community 111 - "PedidosEnCursoSeeder"
Cohesion: 0.10
Nodes (20): {closure#3}(), PagarPedido, PedidosEnCursoSeeder, 1. Requisitos, 2. Descargar el proyecto, 3. Bases de datos, 4. Archivo `.env`, 5. Tablas, datos de prueba y fotos (+12 more)

### Community 112 - "Illuminate\View\View"
Cohesion: 0.09
Nodes (5): MesaController, ComandaController, {closure#2}(), AppLayout, GuestLayout

### Community 114 - "optionalDependencies"
Cohesion: 0.67
Nodes (3): optionalDependencies, @laravel/multiplex@^0.4.1, @laravel/multiplex

### Community 124 - "Todos los tests, por tema"
Cohesion: 0.15
Nodes (4): Todos los tests, por tema, Entrada 14, ProfileTest, SelectorVistaTest

### Community 125 - "Illuminate\Http\Request"
Cohesion: 0.15
Nodes (4): ConfiguracionAsistidaController, SolicitudConfiguracionController, SuscripcionController, DispositivoController

### Community 126 - "Registro de uso de IA"
Cohesion: 0.07
Nodes (27): Entrada 1, Entrada 16, Entrada 2, Entrada 23, Entrada 27, Entrada 3, Entrada 34, Entrada 35 (+19 more)

### Community 134 - "UserFactory"
Cohesion: 0.14
Nodes (7): RestauranteFactory, UserFactory, RestaurantePruebaSeeder, 28. `feature/primeros-pasos` 🟠, Entrada 43, Entrada 55, Entrada 9

### Community 138 - "1. Requisitos funcionales"
Cohesion: 0.18
Nodes (11): 1. Requisitos funcionales, Acceso, roles y restaurantes, Carta y alérgenos (admin), Cliente por QR (sin login), Comandas, cocina y avisos (personal), Estadísticas (admin), Extras (🟣, solo si sobra tiempo), Mesas y QR (admin) (+3 more)

### Community 140 - "Illuminate\Http\JsonResponse"
Cohesion: 0.07
Nodes (25): AvisoController, {closure#1}(), {closure#2}(), {closure#1}(), PedidoController, 2a. Pide el cliente: primero paga, 2b. Pide el camarero: no se paga todavía, 3. La cocina prepara (+17 more)

### Community 142 - "Decisiones de arquitectura"
Cohesion: 0.07
Nodes (36): Cómo leer esta página, Datos de ejemplo, El diagrama, El dinero, en céntimos, El precio se copia al pedir, Las migraciones, Modelo de datos, Reglas que se guardan en la propia tabla (+28 more)

### Community 143 - "PruebaGratuitaTest.php"
Cohesion: 0.18
Nodes (8): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#6}(), {closure#7}(), {closure#8}(), {closure#9}()

### Community 149 - "PlatoRequest"
Cohesion: 0.19
Nodes (4): {closure#1}(), {closure#1}(), PlatoRequest, Entrada 42

### Community 150 - "Tests\TestCase"
Cohesion: 0.10
Nodes (5): 21. `feature/rediseno-publico` 🟠, Entrada 36, Entrada 51, InformarSuscripcionTest, InicioTest

### Community 151 - "1. Seguimiento"
Cohesion: 0.17
Nodes (11): 1. Seguimiento, 3. Decisiones pendientes, 4. Cómo pedir cada rama a Claude Code, 🟢 MVP (v0.1) — objetivo: 23/11, Plan de trabajo de MesaYa, Reparto propuesto, 🟠 Revisión y acceso sin correo (Iván, 25/11), Semana 4 — hasta el 07/12 (+3 more)

### Community 156 - "2. Administración"
Cohesion: 0.20
Nodes (10): 2. Administración, Carta y alérgenos, Configuración asistida, Dispositivos, Estadísticas, Integraciones (cobrar con tarjeta), Mesas y QR, Panel (+2 more)

### Community 160 - "PagoStripeTest.php"
Cohesion: 0.27
Nodes (7): {closure#1}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#8}()

### Community 164 - "EmpleadoRequest"
Cohesion: 0.16
Nodes (4): PersonalController, EmpleadoRequest, 18. `feature/gestion-personal` 🟠, Entrada 33

### Community 168 - "MesaYa"
Cohesion: 0.12
Nodes (17): Admin, Camarero, Cliente, Cocina, De la mesa a la cocina, y de la cocina a la cuenta, 🔁 El recorrido de una mesa, 🤝 Equipo, 🚦 Estado del proyecto (+9 more)

### Community 170 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.18
Nodes (3): CategoriaRequest, ComandaRequest, ProfileUpdateRequest

### Community 171 - "3. Rutas"
Cohesion: 0.14
Nodes (13): 3. Rutas, 4. Estructura de carpetas (lo nuestro), 5. Diseño visual, Acceso y perfil, Admin (`auth` + `rol:admin`), Antes y después, Camarero (`dispositivo` + `auth` + `rol:camarero` + `suscripcion`), Cocina (`dispositivo` + `auth` + `rol:cocina` + `suscripcion`) (+5 more)

### Community 172 - "App\Http\Controllers\InicioController"
Cohesion: 0.22
Nodes (4): InicioController, 16. `feature/pagina-inicio` 🟠, Entrada 30, Entrada 32

### Community 174 - "CrearPedido"
Cohesion: 0.18
Nodes (8): CrearPedido, Categoria, Mesa, Pedido, 1. Arquitectura, Decisiones importantes, Qué modelos usan el filtro, Entrada 17

### Community 176 - "AvisosCamareroTest"
Cohesion: 0.13
Nodes (6): 1. Cómo ejecutarlos, 2. Golden tests, 3. Resto de tests por funcionalidad, 4. Pruebas manuales en el navegador, Pruebas de MesaYa, AvisosCamareroTest

### Community 178 - "0001_01_01_000002_create_jobs_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 182 - "Accesos y seguridad"
Cohesion: 0.33
Nodes (6): Accesos y seguridad, El camarero: nombre y PIN, La suscripción del restaurante, Límites de peticiones, Protecciones que pone Laravel, Secretos

### Community 190 - "DividirCuentaTest"
Cohesion: 0.09
Nodes (9): {closure#3}(), 3. Dividir la cuenta, La regla del céntimo, Pedidos que llegan después de dividir, Entrada 22, Entrada 28, DividirCuentaTest, ExampleTest (+1 more)

### Community 192 - "PlatoRequest"
Cohesion: 0.18
Nodes (4): PlatoController, Alergeno, Plato, Entrada 12

### Community 193 - "Illuminate\Http\RedirectResponse"
Cohesion: 0.14
Nodes (5): CategoriaController, DispositivoController, PagoEfectivoController, Multi-restaurante (muy importante), Entrada 60

### Community 199 - "UsuariosAdminSeederTest"
Cohesion: 0.18
Nodes (6): DatabaseSeeder, UsuariosAdminSeeder, Entrada 10, Entrada 11, Entrada 67, UsuariosAdminSeederTest

### Community 200 - "ComprobarRol"
Cohesion: 0.18
Nodes (9): ComprobarRol, IdentificarDispositivo, Roles, Las cuentas del equipo: cambiar de restaurante y «Ver como», Quién entra y cómo, 1. `feature/restaurantes-y-roles`, Entrada 13, Entrada 44 (+1 more)

### Community 201 - "bootstrap/app.php"
Cohesion: 0.32
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 204 - "IntegracionStripeRequest"
Cohesion: 0.21
Nodes (3): IntegracionController, IntegracionStripeRequest, ¿Se cobra dinero real en la demo?

### Community 205 - "Manual de usuario de MesaYa"
Cohesion: 0.14
Nodes (13): 1. Dar de alta el restaurante, 3. Camarero, 4. Cocina, 5. Cliente, 6. Desarrolladores, Avisos de plato listo, Cobrar y cerrar la mesa, Dividir y pagar la cuenta (+5 more)

### Community 206 - "Frontend y diseño"
Cohesion: 0.18
Nodes (11): 1. El layout: el marco común, 2. La vista: el contenido, 3. Los componentes: piezas reutilizables, Compilar los estilos y el JavaScript, Cómo se monta una página, El sistema de diseño «Comanda impresa», Frontend y diseño, Las fuentes, en local (+3 more)

### Community 208 - "StripeWebhookController"
Cohesion: 0.29
Nodes (6): StripeWebhookController, El webhook de Stripe, La clave de Stripe de cada restaurante, Pagos con tarjeta, 24b. `feature/webhook-suscripcion` 🟠, Entrada 48

### Community 209 - "[v1.0] – Entrega final – 30/11/2026"
Cohesion: 0.12
Nodes (15): Adelantado de la v1.0, Añadido, Añadido, Cambiado, Cambiado, Changelog, Corregido, Documentación (+7 more)

### Community 210 - "laravel-vite-plugin"
Cohesion: 0.40
Nodes (4): laravel-vite-plugin@^3.1, vite@^8.0.0, laravel-vite-plugin, vite

### Community 213 - "📸 Capturas"
Cohesion: 0.33
Nodes (6): Administración, Camarero, en el móvil, 📸 Capturas, Cliente, sin registro, Cocina, en una tablet, Portada

### Community 218 - "estadisticas.js"
Cohesion: 0.43
Nodes (6): diaCorto(), euros(), formatoEuros, graficoMetodosDePago(), graficos, graficoVentasPorDia()

### Community 222 - "tailwindcss"
Cohesion: 0.33
Nodes (4): tailwindcss@^3.1.0, @tailwindcss/forms@^0.5.2, tailwindcss, @tailwindcss/forms

### Community 224 - "scripts"
Cohesion: 0.67
Nodes (3): scripts, build, dev

### Community 228 - "Herramientas que usan los tests"
Cohesion: 0.40
Nodes (5): Base de datos limpia en cada test: `RefreshDatabase`, Datos de prueba: las *factories*, Entrar como alguien: `actingAs`, Herramientas que usan los tests, Stripe de mentira

### Community 229 - "Pagos"
Cohesion: 0.07
Nodes (28): Accesos, Aislamiento entre restaurantes, ¿Cómo entra la cocina si no tiene usuario?, ¿Cómo os aseguráis de que las partes suman el total?, ¿Cómo probáis los pagos sin llamar a Stripe?, ¿Cómo sabe el servidor que un pago con tarjeta es real?, ¿Cómo sabéis que un restaurante no ve los datos de otro?, ¿Cómo se actualiza la pantalla de cocina sin recargar? (+20 more)

## Knowledge Gaps
- **7 isolated node(s):** `camarero.partes.cobro-efectivo`, `camarero.partes.cobro-efectivo`, `profile.partials.update-password-form`, `profile.partials.update-profile-information-form`, `layouts.navigation` (+2 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 799 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **147 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Restaurante` connect `Restaurante` to `CartaPublicaTest`, `UserFactory`, `IntegracionStripeTest`, `AccesoCamareroPinTest`, `PasarelaStripe`, `PasarelaStripe.php`, `PruebaGratuitaTest.php`, `ParteCuenta`, `App\Models\ParteCuenta`, `Mockery\MockInterface`, `User`, `Tests\TestCase`, `PagoStripeTest.php`, `MesasTest`, `CrearPedido`, `AvisosCamareroTest`, `PedidosEnCursoSeederTest`, `ComandasCamareroTest`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `EstadisticasTest`, `Illuminate\Database\Seeder`, `web.php`, `Illuminate\Foundation\Testing\RefreshDatabase`, `App\Models\User`, `PruebaGratuitaTest`, `IntegracionStripeRequest`, `.delQr`, `AutopedidoTest`, `DispositivosTest`, `StripeWebhookController`, `GestionPersonalTest`, `App\Models\Restaurante`, `Illuminate\Database\Eloquent\Model`, `App\Http\Controllers\RegistroRestauranteController`, `Pagos`, `RestaurantesSeeder`, `PedidosEnCursoSeeder`, `PanelAdminTest`, `CambiarRestauranteTest`, `Illuminate\Http\Request`?**
  _High betweenness centrality (0.112) - this node is a cross-community bridge._
- **Are the 10 inferred relationships involving `Restaurante` (e.g. with `Base de datos` and `Tablas`) actually correct?**
  _`Restaurante` has 10 INFERRED edges - model-reasoned connections that need verification._
- **What connects `camarero.partes.cobro-efectivo`, `camarero.partes.cobro-efectivo`, `profile.partials.update-password-form` to the rest of the system?**
  _7 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `package.json` be split into smaller, more focused modules?**
  _Cohesion score 0.12554112554112554 - nodes in this community are weakly interconnected._
- **Why does `User` connect `User` to `UserFactory`, `IntegracionStripeTest`, `Cuenta`, `AccesoCamareroPinTest`, `PruebaGratuitaTest.php`, `ParteCuenta`, `PlatoRequest`, `Tests\TestCase`, `MesasTest`, `EmpleadoRequest`, `RedireccionTrasLoginTest`, `3. Rutas`, `App\Http\Controllers\InicioController`, `CrearPedido`, `CobroCamareroTest`, `AvisosCamareroTest`, `Accesos y seguridad`, `ComandasCamareroTest`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Illuminate\Http\RedirectResponse`, `Illuminate\Database\Seeder`, `web.php`, `EstadisticasTest`, `Illuminate\Foundation\Testing\RefreshDatabase`, `EfectivoYCierreTest`, `GestionCartaTest`, `App\Models\User`, `ComprobarRol`, `DispositivosTest`, `Dispositivo`, `GestionPersonalTest`, `App\Http\Controllers\ProfileController`, `Controller`, `Illuminate\Database\Eloquent\Model`, `App\Http\Controllers\RegistroRestauranteController`, `Pagos`, `PedidosEnCursoSeeder`, `PanelAdminTest`, `CambiarRestauranteTest`?**
  _High betweenness centrality (0.067) - this node is a cross-community bridge._
- **Are the 17 inferred relationships involving `User` (e.g. with `Base de datos` and `Multi-restaurante (muy importante)`) actually correct?**
  _`User` has 17 INFERRED edges - model-reasoned connections that need verification._
- **Should `Illuminate\Database\Schema\Blueprint` be split into smaller, more focused modules?**
  _Cohesion score 0.14285714285714285 - nodes in this community are weakly interconnected._