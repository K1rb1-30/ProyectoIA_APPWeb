# Graph Report - ProyectoIA_APPWeb  (2026-11-29)

## Corpus Check
- 289 files · ~132,862 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 11 file(s) not represented in the graph (top: (none) 7, .example 1, .xml 1)

## Summary
- 1877 nodes · 4303 edges · 218 communities (70 shown, 148 thin omitted)
- Extraction: 89% EXTRACTED · 11% INFERRED · 0% AMBIGUOUS · INFERRED: 487 edges (avg confidence: 0.93)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `ac786471`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- app.js
- composer.json
- devDependencies
- Illuminate\Database\Schema\Blueprint
- CartaPublicaTest
- Propuesta inicial: MesaYa
- bootstrap/app.php
- IntegracionStripeTest
- DividirCuenta
- Prompts por pantalla
- Dispositivo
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
- App\Models\Pedido
- PagoStripeTest
- EstadisticasTest
- Restaurante
- web.php
- GestionCartaTest
- Mesa
- EfectivoYCierreTest
- Illuminate\Validation\ValidationException
- ConfiguracionAsistidaContratada
- PruebaGratuitaTest
- require-dev
- scripts
- App\Http\Controllers\Cocina\PedidoController
- Illuminate\Http\RedirectResponse
- DispositivosTest
- ParteCuenta
- config
- GestionPersonalTest
- 2. Qué incluye cada rama
- Controller
- ComprobarRol
- DividirCuentaTest
- psr-4
- require
- autoload-dev
- extra
- crear.blade.php
- editar.blade.php
- Cuenta
- Illuminate\Http\RedirectResponse
- Instalación de MesaYa en local
- Illuminate\View\View
- CategoriaRequest
- RegistroDesactivadoTest
- 2026_11_16_000002_add_rol_y_restaurante_id_to_users_table.php
- 2026_11_17_000001_create_categorias_table.php
- PruebaGratuitaTest.php
- 2026_11_23_000003_add_cuenta_id_to_pedidos_table.php
- Illuminate\Support\Facades\Schema
- AutopedidoTest
- Illuminate\Database\Migrations\Migration
- 2026_11_17_000003_create_platos_table.php
- Tests\TestCase
- Illuminate\Http\Request
- Registro de uso de IA
- 2026_11_23_000002_create_partes_cuenta_table.php
- 2026_11_23_000004_create_pagos_table.php
- StripeWebhookTest
- Restaurante.php
- camarero.partes.cobro-efectivo
- 1. Requisitos funcionales
- 3. Resto de tests por funcionalidad
- PagoStripeTest.php
- App\Models\ParteCuenta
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
- Plato
- CobroCamareroTest
- AvisosCamareroTest
- 0001_01_01_000002_create_jobs_table.php
- 2026_11_24_000001_add_puede_cambiar_restaurante_to_users_table.php
- PedidosEnCursoSeederTest
- 2026_11_25_000005_add_suscripcion_to_restaurantes_table.php
- PedidosEnCursoSeeder
- 2. Golden tests
- 2026_11_26_000001_add_stripe_cobros_to_restaurantes_table.php
- PlatoRequest
- 2026_11_17_000002_create_alergenos_table.php
- AislamientoRestaurantesTest
- package.json
- PasswordResetTest.php
- DetalleMesaController
- InformarSuscripcionTest
- estadisticas.js
- Entrada 20
- tailwindcss
- ComprobarSuscripcion
- RegistroRestauranteRequest
- [v0.1] – MVP – 22/11/2026
- laravel-vite-plugin
- 2026_11_17_000006_create_lineas_pedido_table.php
- 2026_11_29_000003_create_solicitudes_configuracion_table.php
- 4. Archivo `.env`
- scripts

## God Nodes (most connected - your core abstractions)
1. `Restaurante` - 132 edges
2. `User` - 93 edges
3. `TestCase` - 69 edges
4. `PasarelaStripe` - 56 edges
5. `Mesa` - 46 edges
6. `Controller` - 42 edges
7. `Pedido` - 41 edges
8. `Plato` - 39 edges
9. `CrearPedido` - 38 edges
10. `ParteCuenta` - 37 edges

## Surprising Connections (you probably didn't know these)
- `3. Decisiones pendientes` --references--> `PasarelaStripe`  [INFERRED]
  docs/plan-de-trabajo.md → app/Servicios/PasarelaStripe.php
- `3. `feature/gestion-carta`` --references--> `AlergenosSeeder`  [INFERRED]
  docs/plan-de-trabajo.md → database/seeders/AlergenosSeeder.php
- `6. `feature/pantalla-cocina`` --references--> `Pedido`  [INFERRED]
  docs/plan-de-trabajo.md → app/Models/Pedido.php
- `14. `feature/platos-compartidos` 🟠` --references--> `DividirCuenta`  [INFERRED]
  docs/plan-de-trabajo.md → app/Acciones/DividirCuenta.php
- `2. Requisitos no funcionales` --references--> `PerteneceARestaurante`  [INFERRED]
  docs/02-requisits.md → app/Models/Concerns/PerteneceARestaurante.php

## Import Cycles
- None detected.

## Communities (218 total, 148 thin omitted)

### Community 0 - "app.js"
Cohesion: 0.32
Nodes (5): Entrada 21, alpinejs@^3.4.2, alpinejs, avisosCamarero(), carrito()

### Community 1 - "composer.json"
Cohesion: 0.22
Nodes (8): description, keywords, license, minimum-stability, name, prefer-stable, $schema, type

### Community 2 - "devDependencies"
Cohesion: 0.15
Nodes (13): devDependencies, autoprefixer@^10.4.2, concurrently@^10.0.3, @fontsource/ibm-plex-mono@^5.3.0, @fontsource-variable/schibsted-grotesk@^5.3.0, @material-symbols/font-400@^0.49.0, postcss@^8.4.31, autoprefixer (+5 more)

### Community 3 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.14
Nodes (11): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+3 more)

### Community 5 - "Propuesta inicial: MesaYa"
Cohesion: 0.14
Nodes (14): 10. Riesgos y cómo los abordamos, 1. La idea en una frase, 2. Problema que resuelve, 3. Usuarios y roles, 4. Funcionalidades, 5. Flujo de la demo, 6. Tecnologías, 7. Reparto del trabajo (+6 more)

### Community 6 - "bootstrap/app.php"
Cohesion: 0.32
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 7 - "IntegracionStripeTest"
Cohesion: 0.06
Nodes (12): StripeNoConfigurado, RestauranteFactory, UserFactory, RestaurantesSeeder, 18. `feature/gestion-personal` 🟠, 26. `feature/integracion-stripe-restaurante` 🟠, Entrada 33, Entrada 43 (+4 more)

### Community 8 - "DividirCuenta"
Cohesion: 0.16
Nodes (5): {closure#3}(), DividirCuenta, Entrada 22, ExampleTest, RepartoCuentaTest

### Community 9 - "Prompts por pantalla"
Cohesion: 0.25
Nodes (7): Admin (escritorio), Camarero (móvil), Cliente (móvil), Cocina (Tablet horizontal), Prompt Maestro, PROMPTS para la IA de diseño Web STITCH, Prompts por pantalla

### Community 11 - "PasarelaStripe"
Cohesion: 0.12
Nodes (8): ConfiguracionAsistidaController, SuscripcionController, {closure#1}(), RegistroRestauranteController, PasarelaStripe, 24. `feature/suscripcion-restaurantes` 🟠, 27. `feature/prueba-gratuita` 🟠, Entrada 47

### Community 13 - "SuscripcionTest"
Cohesion: 0.13
Nodes (3): 24c. `feature/reactivar-suscripcion-impagada` 🟠, Entrada 50, SuscripcionTest

### Community 14 - "ComponentesDisenoTest"
Cohesion: 0.16
Nodes (3): Entrada 8, ComponentesDisenoTest, LayoutsTest

### Community 17 - "Laravel Application"
Cohesion: 0.50
Nodes (3): Agent Setup, Laravel Application, Prerequisites

### Community 19 - "Illuminate\Support\Facades\DB"
Cohesion: 0.18
Nodes (4): Pago, {closure#1}(), VentasDemoSeeder, 15. `feature/pagar-al-pedir` 🟠

### Community 21 - "Mockery\MockInterface"
Cohesion: 0.12
Nodes (22): {closure#1}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+14 more)

### Community 22 - "User"
Cohesion: 0.08
Nodes (7): User, AuthenticationTest, EmailVerificationTest, PasswordConfirmationTest, PasswordUpdateTest, ExampleTest, TestCase

### Community 58 - "PantallaCocinaTest"
Cohesion: 0.08
Nodes (17): Comandos útiles, Cómo tienes que trabajar con nosotros, Diseño visual (obligatorio para cualquier vista), Documentación del repo, Funcionalidades y prioridad, Git y GitHub, Grafo del proyecto (graphify), MesaYa — Instrucciones para Claude Code (+9 more)

### Community 59 - "App\Models\Pedido"
Cohesion: 0.07
Nodes (9): {closure#4}(), {closure#1}(), {closure#1}(), {closure#2}(), {closure#2}(), LineaPedido, {closure#1}(), TODO en castellano (obligatorio) (+1 more)

### Community 65 - "EstadisticasTest"
Cohesion: 0.08
Nodes (10): EstadisticasRestaurante, EstadisticaController, PanelController, DatabaseSeeder, 17. `feature/panel-admin` 🟠, Entrada 10, Entrada 11, Entrada 29 (+2 more)

### Community 66 - "Restaurante"
Cohesion: 0.09
Nodes (8): Alergeno, Restaurante, Base de datos, AlergenosSeeder, CartaSeeder, MesasSeeder, UsuariosAdminSeeder, Tablas

### Community 67 - "web.php"
Cohesion: 0.07
Nodes (7): CambiarRestauranteController, PrimerosPasosController, CobroController, {closure#2}(), {closure#2}(), {closure#3}(), CuentaController

### Community 69 - "Mesa"
Cohesion: 0.14
Nodes (8): CrearPedido, {closure#2}(), Categoria, PerteneceARestaurante, Mesa, Pedido, Decisiones importantes, RegistroDePrueba

### Community 72 - "ConfiguracionAsistidaContratada"
Cohesion: 0.17
Nodes (4): {closure#1}(), ConfiguracionAsistidaContratada, {closure#1}(), SolicitudConfiguracion

### Community 73 - "PruebaGratuitaTest"
Cohesion: 0.07
Nodes (8): RestaurantePruebaSeeder, 28. `feature/primeros-pasos` 🟠, Entrada 53, Entrada 54, Entrada 55, CambiarRestauranteTest, {closure#4}(), PruebaGratuitaTest

### Community 74 - "require-dev"
Cohesion: 0.22
Nodes (9): require-dev, fakerphp/faker, laravel/breeze, laravel/pail, laravel/pao, laravel/pint, mockery/mockery, nunomaduro/collision (+1 more)

### Community 75 - "scripts"
Cohesion: 0.22
Nodes (9): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+1 more)

### Community 76 - "App\Http\Controllers\Cocina\PedidoController"
Cohesion: 0.20
Nodes (4): AvisoController, {closure#1}(), {closure#2}(), PedidoController

### Community 77 - "Illuminate\Http\RedirectResponse"
Cohesion: 0.15
Nodes (3): AutopedidoController, CartaController, PagoTarjetaController

### Community 80 - "ParteCuenta"
Cohesion: 0.26
Nodes (5): {closure#1}(), ParteCuenta, Estados y reglas, Entrada 24, Entrada 26

### Community 81 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 83 - "2. Qué incluye cada rama"
Cohesion: 0.11
Nodes (18): 10. `feature/dividir-cuenta`, 11. `feature/pago-stripe`, 12. `feature/efectivo-y-cierre`, 13. `feature/estadisticas`, 14. `feature/platos-compartidos` 🟠, 19. `feature/rediseno-base` 🟠, 20. `feature/rediseno-cocina-camarero` 🟠, 22. `feature/rediseno-admin` 🟠 (+10 more)

### Community 84 - "Controller"
Cohesion: 0.07
Nodes (9): AuthenticatedSessionController, ConfirmablePasswordController, EmailVerificationNotificationController, EmailVerificationPromptController, {closure#1}(), PasswordController, PasswordResetLinkController, VerifyEmailController (+1 more)

### Community 85 - "ComprobarRol"
Cohesion: 0.24
Nodes (6): ComprobarRol, IdentificarDispositivo, Roles, 1. `feature/restaurantes-y-roles`, Entrada 13, Entrada 44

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
Cohesion: 0.22
Nodes (4): {closure#1}(), Cuenta, Entrada 25, Entrada 40

### Community 110 - "Illuminate\Http\RedirectResponse"
Cohesion: 0.16
Nodes (3): DispositivoController, PagoEfectivoController, DispositivoController

### Community 111 - "Instalación de MesaYa en local"
Cohesion: 0.17
Nodes (12): 1. Requisitos, 2. Descargar el proyecto, 3. Bases de datos, 5. Tablas, datos de prueba y fotos, 6. Arrancar, 7. Problemas frecuentes, 8. Despliegue, Cuentas de prueba (+4 more)

### Community 112 - "Illuminate\View\View"
Cohesion: 0.10
Nodes (5): AlergenoController, MesaController, ComandaController, AppLayout, GuestLayout

### Community 114 - "CategoriaRequest"
Cohesion: 0.15
Nodes (3): CategoriaController, ProfileController, CategoriaRequest

### Community 118 - "PruebaGratuitaTest.php"
Cohesion: 0.22
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), {closure#6}(), {closure#7}(), {closure#8}(), {closure#9}()

### Community 121 - "AutopedidoTest"
Cohesion: 0.11
Nodes (3): PasarelaStripeFalsa, AutopedidoTest, PagarAlPedirTest

### Community 125 - "Illuminate\Http\Request"
Cohesion: 0.14
Nodes (4): IntegracionController, PersonalController, SolicitudConfiguracionController, NewPasswordController

### Community 126 - "Registro de uso de IA"
Cohesion: 0.09
Nodes (19): {closure#1}(), Entrada 1, Entrada 16, Entrada 19, Entrada 2, Entrada 23, Entrada 27, Entrada 28 (+11 more)

### Community 129 - "StripeWebhookTest"
Cohesion: 0.21
Nodes (4): StripeWebhookController, 24b. `feature/webhook-suscripcion` 🟠, Entrada 48, StripeWebhookTest

### Community 138 - "1. Requisitos funcionales"
Cohesion: 0.20
Nodes (10): 1. Requisitos funcionales, Acceso, roles y restaurantes, Carta y alérgenos (admin), Cliente por QR (sin login), Comandas, cocina y avisos (personal), Estadísticas (admin), Extras (🟣, solo si sobra tiempo), Mesas y QR (admin) (+2 more)

### Community 141 - "PagoStripeTest.php"
Cohesion: 0.27
Nodes (7): {closure#1}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#8}()

### Community 142 - "App\Models\ParteCuenta"
Cohesion: 0.33
Nodes (4): {closure#3}(), {closure#4}(), {closure#6}(), {closure#2}()

### Community 149 - "ConfiguracionAsistidaTest.php"
Cohesion: 0.24
Nodes (3): {closure#1}(), {closure#2}(), ConfiguracionAsistidaTest

### Community 150 - "InicioTest"
Cohesion: 0.20
Nodes (3): 21. `feature/rediseno-publico` 🟠, Entrada 36, InicioTest

### Community 151 - "1. Seguimiento"
Cohesion: 0.18
Nodes (10): 1. Seguimiento, 3. Decisiones pendientes, 4. Cómo pedir cada rama a Claude Code, 🟢 MVP (v0.1) — objetivo: 23/11, Plan de trabajo de MesaYa, Reparto propuesto, Semana 4 — hasta el 07/12, 🟠 Siguientes: mejoras propias (Iván, mientras Gabriel hace la 13) (+2 more)

### Community 155 - "SelectorVistaTest"
Cohesion: 0.20
Nodes (6): 1. Cómo ejecutarlos, 3. Resto de tests por funcionalidad, 4. Pruebas manuales en el navegador, Pruebas de MesaYa, Entrada 14, SelectorVistaTest

### Community 160 - "PanelAdminTest"
Cohesion: 0.12
Nodes (5): InicioController, 16. `feature/pagina-inicio` 🟠, Entrada 30, Entrada 32, PanelAdminTest

### Community 168 - "MesaYa"
Cohesion: 0.22
Nodes (9): Cuentas de prueba, Cómo trabajamos, Documentación, Lo que la hace segura y fiable, MesaYa, Puesta en marcha rápida, Qué hace, Tecnologías (+1 more)

### Community 170 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.16
Nodes (3): IntegracionStripeRequest, ComandaRequest, ProfileUpdateRequest

### Community 171 - "3. Rutas"
Cohesion: 0.15
Nodes (12): 1. Arquitectura, 2. Base de datos, 3. Rutas, 4. Estructura de carpetas (lo nuestro), Admin (`auth` + `rol:admin`), Camarero (`dispositivo` + `auth` + `rol:camarero` + `suscripcion`), Cocina (`dispositivo` + `auth` + `rol:cocina` + `suscripcion`), Diagrama entidad-relación (+4 more)

### Community 174 - "Plato"
Cohesion: 0.25
Nodes (3): PlatoController, Plato, Entrada 12

### Community 178 - "0001_01_01_000002_create_jobs_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 182 - "PedidosEnCursoSeeder"
Cohesion: 0.20
Nodes (4): {closure#3}(), PagarPedido, PedidosEnCursoSeeder, Entrada 31

### Community 192 - "PlatoRequest"
Cohesion: 0.22
Nodes (3): {closure#1}(), PlatoRequest, Entrada 42

### Community 196 - "AislamientoRestaurantesTest"
Cohesion: 0.17
Nodes (4): MesaFactory, Entrada 15, Entrada 18, AislamientoRestaurantesTest

### Community 199 - "package.json"
Cohesion: 0.24
Nodes (9): dependencies, chart.js@^4.6.1, optionalDependencies, @laravel/multiplex@^0.4.1, private, $schema, type, chart.js (+1 more)

### Community 204 - "estadisticas.js"
Cohesion: 0.43
Nodes (6): diaCorto(), euros(), formatoEuros, graficoMetodosDePago(), graficos, graficoVentasPorDia()

### Community 206 - "tailwindcss"
Cohesion: 0.33
Nodes (4): tailwindcss@^3.1.0, @tailwindcss/forms@^0.5.2, tailwindcss, @tailwindcss/forms

### Community 209 - "[v0.1] – MVP – 22/11/2026"
Cohesion: 0.40
Nodes (4): Adelantado de la v1.0, Añadido, Changelog, [v0.1] – MVP – 22/11/2026

### Community 210 - "laravel-vite-plugin"
Cohesion: 0.40
Nodes (4): laravel-vite-plugin@^3.1, vite@^8.0.0, laravel-vite-plugin, vite

### Community 213 - "4. Archivo `.env`"
Cohesion: 0.50
Nodes (4): 4. Archivo `.env`, Claves de Stripe (modo test), Suscripción de los restaurantes (rama 24), Webhook de Stripe (rama 24b)

### Community 214 - "scripts"
Cohesion: 0.67
Nodes (3): scripts, build, dev

## Knowledge Gaps
- **7 isolated node(s):** `camarero.partes.cobro-efectivo`, `camarero.partes.cobro-efectivo`, `profile.partials.update-password-form`, `profile.partials.update-profile-information-form`, `layouts.navigation` (+2 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 650 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **148 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Restaurante` connect `Restaurante` to `StripeWebhookTest`, `CartaPublicaTest`, `Restaurante.php`, `IntegracionStripeTest`, `Dispositivo`, `PasarelaStripe`, `PagoStripeTest.php`, `App\Models\ParteCuenta`, `ComandasCamareroTest`, `Illuminate\Support\Facades\DB`, `ConfiguracionAsistidaTest.php`, `User`, `Mockery\MockInterface`, `PanelAdminTest`, `MesasTest`, `AvisosCamareroTest`, `PedidosEnCursoSeederTest`, `PedidosEnCursoSeeder`, `PantallaCocinaTest`, `App\Models\Pedido`, `EstadisticasTest`, `web.php`, `Mesa`, `ConfiguracionAsistidaContratada`, `PruebaGratuitaTest`, `Illuminate\Http\RedirectResponse`, `ComprobarSuscripcion`, `DispositivosTest`, `GestionPersonalTest`, `PruebaGratuitaTest.php`, `AutopedidoTest`, `Illuminate\Http\Request`?**
  _High betweenness centrality (0.144) - this node is a cross-community bridge._
- **Are the 7 inferred relationships involving `Restaurante` (e.g. with `Base de datos` and `Tablas`) actually correct?**
  _`Restaurante` has 7 INFERRED edges - model-reasoned connections that need verification._
- **What connects `camarero.partes.cobro-efectivo`, `camarero.partes.cobro-efectivo`, `profile.partials.update-password-form` to the rest of the system?**
  _7 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Illuminate\Database\Schema\Blueprint` be split into smaller, more focused modules?**
  _Cohesion score 0.14285714285714285 - nodes in this community are weakly interconnected._
- **Why does `User` connect `User` to `Restaurante.php`, `IntegracionStripeTest`, `Dispositivo`, `ComandasCamareroTest`, `Illuminate\Support\Facades\DB`, `PanelAdminTest`, `MesasTest`, `EmpleadoRequest`, `RedireccionTrasLoginTest`, `CobroCamareroTest`, `AvisosCamareroTest`, `PedidosEnCursoSeeder`, `PantallaCocinaTest`, `App\Models\Pedido`, `PlatoRequest`, `Restaurante`, `GestionCartaTest`, `Mesa`, `EfectivoYCierreTest`, `ConfiguracionAsistidaContratada`, `PruebaGratuitaTest`, `PasswordResetTest.php`, `DispositivosTest`, `ParteCuenta`, `GestionPersonalTest`, `Controller`, `CategoriaRequest`, `PruebaGratuitaTest.php`, `Tests\TestCase`, `Illuminate\Http\Request`?**
  _High betweenness centrality (0.119) - this node is a cross-community bridge._
- **Are the 7 inferred relationships involving `User` (e.g. with `Base de datos` and `TODO en castellano (obligatorio)`) actually correct?**
  _`User` has 7 INFERRED edges - model-reasoned connections that need verification._
- **Should `Propuesta inicial: MesaYa` be split into smaller, more focused modules?**
  _Cohesion score 0.14285714285714285 - nodes in this community are weakly interconnected._