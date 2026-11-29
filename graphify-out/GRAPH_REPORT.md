# Graph Report - ProyectoIA_APPWeb  (2026-11-29)

## Corpus Check
- 280 files · ~128,638 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 11 file(s) not represented in the graph (top: (none) 7, .example 1, .xml 1)

## Summary
- 1825 nodes · 4157 edges · 203 communities (57 shown, 146 thin omitted)
- Extraction: 89% EXTRACTED · 11% INFERRED · 0% AMBIGUOUS · INFERRED: 473 edges (avg confidence: 0.93)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `cabdc559`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- AutopedidoTest
- composer.json
- package.json
- Illuminate\Database\Schema\Blueprint
- CartaPublicaTest
- Propuesta inicial: MesaYa
- bootstrap/app.php
- IntegracionStripeTest
- App\Http\Controllers\RegistroRestauranteController
- Prompts por pantalla
- Dispositivo
- 27. `feature/prueba-gratuita` 🟠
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
- Mesa
- PagoStripeTest
- EstadisticasTest
- Illuminate\Database\Seeder
- web.php
- GestionCartaTest
- Mesa
- EfectivoYCierreTest
- Illuminate\Validation\ValidationException
- PruebaGratuitaTest
- require-dev
- scripts
- App\Http\Controllers\Controller
- Illuminate\Http\RedirectResponse
- DispositivosTest
- RestaurantesSeeder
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
- Illuminate\Http\Request
- Instalación de MesaYa en local
- Illuminate\View\View
- CategoriaRequest
- RegistroDesactivadoTest
- 2026_11_16_000002_add_rol_y_restaurante_id_to_users_table.php
- 2026_11_17_000001_create_categorias_table.php
- PruebaGratuitaTest.php
- 2026_11_23_000003_add_cuenta_id_to_pedidos_table.php
- Illuminate\Support\Facades\Schema
- PagarAlPedirTest
- Illuminate\Database\Migrations\Migration
- 2026_11_17_000003_create_platos_table.php
- Tests\TestCase
- EmpleadoRequest
- Registro de uso de IA
- 2026_11_23_000002_create_partes_cuenta_table.php
- 2026_11_23_000004_create_pagos_table.php
- StripeWebhookTest
- MesasTest
- camarero.partes.cobro-efectivo
- 1. Requisitos funcionales
- 3. Resto de tests por funcionalidad
- PagoStripeTest.php
- App\Models\ParteCuenta
- ComandasCamareroTest
- CambiarRestauranteTest
- InicioTest
- 1. Seguimiento
- cobro-efectivo.blade.php
- SelectorVistaTest
- 2026_11_29_000001_add_prueba_empezada_en_to_restaurantes_table.php
- 0001_01_01_000001_create_cache_table.php
- 2026_11_23_000005_add_pedido_id_to_partes_cuenta_table.php
- PanelAdminTest
- ComprobarRolTest
- StripeWebhookController
- DividirCuentaRequest
- 2026_11_29_000002_add_primeros_pasos_vistos_en_to_users_table.php
- README.md
- MesaYa
- RedireccionTrasLoginTest
- Illuminate\Foundation\Http\FormRequest
- 3. Rutas
- 2026_11_17_000004_create_alergeno_plato_table.php
- 2026_11_23_000001_create_cuentas_table.php
- PlatoRequest
- 2026_11_25_000002_create_dispositivos_table.php
- AvisosCamareroTest
- 0001_01_01_000002_create_jobs_table.php
- 2026_11_24_000001_add_puede_cambiar_restaurante_to_users_table.php
- 2026_11_25_000001_persona_opcional_en_partes_cuenta.php
- 2026_11_25_000005_add_suscripcion_to_restaurantes_table.php
- PedidosEnCursoSeeder
- 2. Golden tests
- 2026_11_26_000001_add_stripe_cobros_to_restaurantes_table.php
- Restaurante
- 2026_11_17_000002_create_alergenos_table.php
- Entrada 18
- App\Models\Pedido
- PasswordResetTest.php
- Entrada 9

## God Nodes (most connected - your core abstractions)
1. `Restaurante` - 126 edges
2. `User` - 95 edges
3. `TestCase` - 69 edges
4. `PasarelaStripe` - 50 edges
5. `Mesa` - 46 edges
6. `Controller` - 42 edges
7. `Pedido` - 41 edges
8. `Plato` - 39 edges
9. `CrearPedido` - 38 edges
10. `ParteCuenta` - 37 edges

## Surprising Connections (you probably didn't know these)
- `6. `feature/pantalla-cocina`` --references--> `Pedido`  [INFERRED]
  docs/plan-de-trabajo.md → app/Models/Pedido.php
- `14. `feature/platos-compartidos` 🟠` --references--> `DividirCuenta`  [INFERRED]
  docs/plan-de-trabajo.md → app/Acciones/DividirCuenta.php
- `3. Decisiones pendientes` --references--> `PasarelaStripe`  [INFERRED]
  docs/plan-de-trabajo.md → app/Servicios/PasarelaStripe.php
- `2. Requisitos no funcionales` --references--> `PerteneceARestaurante`  [INFERRED]
  docs/02-requisits.md → app/Models/Concerns/PerteneceARestaurante.php
- `Base de datos` --references--> `Restaurante`  [INFERRED]
  CLAUDE.md → app/Models/Restaurante.php

## Import Cycles
- None detected.

## Communities (203 total, 146 thin omitted)

### Community 0 - "AutopedidoTest"
Cohesion: 0.13
Nodes (6): PedidoClienteRequest, Entrada 20, Entrada 21, avisosCamarero(), carrito(), AutopedidoTest

### Community 1 - "composer.json"
Cohesion: 0.22
Nodes (8): description, keywords, license, minimum-stability, name, prefer-stable, $schema, type

### Community 2 - "package.json"
Cohesion: 0.06
Nodes (41): dependencies, chart.js@^4.6.1, devDependencies, alpinejs@^3.4.2, autoprefixer@^10.4.2, concurrently@^10.0.3, @fontsource/ibm-plex-mono@^5.3.0, @fontsource-variable/schibsted-grotesk@^5.3.0 (+33 more)

### Community 3 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.19
Nodes (9): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}() (+1 more)

### Community 5 - "Propuesta inicial: MesaYa"
Cohesion: 0.14
Nodes (14): 10. Riesgos y cómo los abordamos, 1. La idea en una frase, 2. Problema que resuelve, 3. Usuarios y roles, 4. Funcionalidades, 5. Flujo de la demo, 6. Tecnologías, 7. Reparto del trabajo (+6 more)

### Community 6 - "bootstrap/app.php"
Cohesion: 0.32
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 9 - "Prompts por pantalla"
Cohesion: 0.25
Nodes (7): Admin (escritorio), Camarero (móvil), Cliente (móvil), Cocina (Tablet horizontal), Prompt Maestro, PROMPTS para la IA de diseño Web STITCH, Prompts por pantalla

### Community 10 - "Dispositivo"
Cohesion: 0.10
Nodes (3): DispositivoController, Dispositivo, AccesoCamareroPinTest

### Community 11 - "27. `feature/prueba-gratuita` 🟠"
Cohesion: 0.21
Nodes (5): RegistroRestauranteController, ComprobarSuscripcion, 24. `feature/suscripcion-restaurantes` 🟠, 27. `feature/prueba-gratuita` 🟠, Entrada 47

### Community 14 - "ComponentesDisenoTest"
Cohesion: 0.16
Nodes (3): Entrada 8, ComponentesDisenoTest, LayoutsTest

### Community 17 - "Laravel Application"
Cohesion: 0.50
Nodes (3): Agent Setup, Laravel Application, Prerequisites

### Community 21 - "Mockery\MockInterface"
Cohesion: 0.13
Nodes (21): {closure#1}(), {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+13 more)

### Community 22 - "User"
Cohesion: 0.07
Nodes (9): User, Entrada 33, RegistroDePrueba, AuthenticationTest, EmailVerificationTest, PasswordConfirmationTest, PasswordUpdateTest, ExampleTest (+1 more)

### Community 58 - "PantallaCocinaTest"
Cohesion: 0.06
Nodes (21): AvisoController, {closure#1}(), PedidoController, Comandos útiles, Cómo tienes que trabajar con nosotros, Diseño visual (obligatorio para cualquier vista), Documentación del repo, Funcionalidades y prioridad (+13 more)

### Community 59 - "Mesa"
Cohesion: 0.11
Nodes (8): {closure#1}(), {closure#2}(), PerteneceARestaurante, LineaPedido, {closure#1}(), Pedido, Decisiones importantes, Entrada 17

### Community 65 - "EstadisticasTest"
Cohesion: 0.11
Nodes (5): EstadisticasRestaurante, PanelController, 17. `feature/panel-admin` 🟠, Entrada 29, EstadisticasTest

### Community 66 - "Illuminate\Database\Seeder"
Cohesion: 0.13
Nodes (7): CartaSeeder, DatabaseSeeder, MesasSeeder, UsuariosAdminSeeder, Entrada 10, Entrada 11, UsuariosAdminSeederTest

### Community 69 - "Mesa"
Cohesion: 0.13
Nodes (9): CrearPedido, Categoria, Mesa, Pago, Base de datos, AlergenosSeeder, Tablas, 15. `feature/pagar-al-pedir` 🟠 (+1 more)

### Community 70 - "EfectivoYCierreTest"
Cohesion: 0.08
Nodes (11): DividirCuenta, CobroController, DetalleMesaController, {closure#1}(), {closure#5}(), ParteCuenta, Estados y reglas, Entrada 25 (+3 more)

### Community 74 - "require-dev"
Cohesion: 0.22
Nodes (9): require-dev, fakerphp/faker, laravel/breeze, laravel/pail, laravel/pao, laravel/pint, mockery/mockery, nunomaduro/collision (+1 more)

### Community 75 - "scripts"
Cohesion: 0.22
Nodes (9): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+1 more)

### Community 76 - "App\Http\Controllers\Controller"
Cohesion: 0.20
Nodes (3): CambiarRestauranteController, IntegracionController, PrimerosPasosController

### Community 77 - "Illuminate\Http\RedirectResponse"
Cohesion: 0.16
Nodes (3): AutopedidoController, PagoEfectivoController, PagoTarjetaController

### Community 80 - "RestaurantesSeeder"
Cohesion: 0.24
Nodes (6): PasarelaStripe, StripeNoConfigurado, RestauranteFactory, 26. `feature/integracion-stripe-restaurante` 🟠, Entrada 24, Entrada 52

### Community 81 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 83 - "2. Qué incluye cada rama"
Cohesion: 0.11
Nodes (18): 10. `feature/dividir-cuenta`, 11. `feature/pago-stripe`, 12. `feature/efectivo-y-cierre`, 13. `feature/estadisticas`, 14. `feature/platos-compartidos` 🟠, 19. `feature/rediseno-base` 🟠, 20. `feature/rediseno-cocina-camarero` 🟠, 22. `feature/rediseno-admin` 🟠 (+10 more)

### Community 84 - "Controller"
Cohesion: 0.08
Nodes (10): EstadisticaController, EmailVerificationNotificationController, EmailVerificationPromptController, {closure#1}(), NewPasswordController, PasswordResetLinkController, VerifyEmailController, CartaController (+2 more)

### Community 85 - "ComprobarRol"
Cohesion: 0.18
Nodes (7): ComprobarRol, IdentificarDispositivo, Roles, 1. `feature/restaurantes-y-roles`, Entrada 13, Entrada 44, Entrada 45

### Community 87 - "DividirCuentaTest"
Cohesion: 0.12
Nodes (6): {closure#3}(), Entrada 22, Entrada 28, DividirCuentaTest, ExampleTest, RepartoCuentaTest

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
Cohesion: 0.13
Nodes (3): {closure#1}(), {closure#1}(), Cuenta

### Community 111 - "Instalación de MesaYa en local"
Cohesion: 0.12
Nodes (16): 1. Requisitos, 2. Descargar el proyecto, 3. Bases de datos, 4. Archivo `.env`, 5. Tablas, datos de prueba y fotos, 6. Arrancar, 7. Problemas frecuentes, 8. Despliegue (+8 more)

### Community 112 - "Illuminate\View\View"
Cohesion: 0.11
Nodes (6): AlergenoController, MesaController, ComandaController, ProfileController, AppLayout, GuestLayout

### Community 118 - "PruebaGratuitaTest.php"
Cohesion: 0.18
Nodes (8): {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#6}(), {closure#7}(), {closure#8}(), {closure#9}()

### Community 125 - "EmpleadoRequest"
Cohesion: 0.16
Nodes (3): PersonalController, EmpleadoRequest, 18. `feature/gestion-personal` 🟠

### Community 126 - "Registro de uso de IA"
Cohesion: 0.10
Nodes (18): Entrada 1, Entrada 16, Entrada 2, Entrada 23, Entrada 27, Entrada 3, Entrada 34, Entrada 35 (+10 more)

### Community 134 - "MesasTest"
Cohesion: 0.05
Nodes (6): CategoriaFactory, MesaFactory, PlatoFactory, Entrada 15, AislamientoRestaurantesTest, MesasTest

### Community 138 - "1. Requisitos funcionales"
Cohesion: 0.20
Nodes (10): 1. Requisitos funcionales, Acceso, roles y restaurantes, Carta y alérgenos (admin), Cliente por QR (sin login), Comandas, cocina y avisos (personal), Estadísticas (admin), Extras (🟣, solo si sobra tiempo), Mesas y QR (admin) (+2 more)

### Community 140 - "3. Resto de tests por funcionalidad"
Cohesion: 0.20
Nodes (5): 1. Cómo ejecutarlos, 3. Resto de tests por funcionalidad, 4. Pruebas manuales en el navegador, Pruebas de MesaYa, ProfileTest

### Community 141 - "PagoStripeTest.php"
Cohesion: 0.27
Nodes (7): {closure#1}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#8}()

### Community 142 - "App\Models\ParteCuenta"
Cohesion: 0.33
Nodes (4): {closure#3}(), {closure#4}(), {closure#6}(), {closure#2}()

### Community 150 - "InicioTest"
Cohesion: 0.09
Nodes (8): InicioController, 21. `feature/rediseno-publico` 🟠, 25. `feature/informar-suscripcion` 🟠, Entrada 30, Entrada 36, Entrada 51, InformarSuscripcionTest, InicioTest

### Community 151 - "1. Seguimiento"
Cohesion: 0.18
Nodes (10): 1. Seguimiento, 3. Decisiones pendientes, 4. Cómo pedir cada rama a Claude Code, 🟢 MVP (v0.1) — objetivo: 23/11, Plan de trabajo de MesaYa, Reparto propuesto, Semana 4 — hasta el 07/12, 🟠 Siguientes: mejoras propias (Iván, mientras Gabriel hace la 13) (+2 more)

### Community 164 - "StripeWebhookController"
Cohesion: 0.48
Nodes (3): StripeWebhookController, 24b. `feature/webhook-suscripcion` 🟠, Entrada 48

### Community 167 - "README.md"
Cohesion: 0.18
Nodes (6): Adelantado de la v1.0, Añadido, Changelog, [v0.1] – MVP – 22/11/2026, 2. Requisitos no funcionales, Requisitos de MesaYa

### Community 168 - "MesaYa"
Cohesion: 0.22
Nodes (9): Cuentas de prueba, Cómo trabajamos, Documentación, Lo que la hace segura y fiable, MesaYa, Puesta en marcha rápida, Qué hace, Tecnologías (+1 more)

### Community 170 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.07
Nodes (7): PasswordController, {closure#1}(), IntegracionStripeRequest, {closure#1}(), ComandaRequest, ProfileUpdateRequest, RegistroRestauranteRequest

### Community 171 - "3. Rutas"
Cohesion: 0.15
Nodes (12): 1. Arquitectura, 2. Base de datos, 3. Rutas, 4. Estructura de carpetas (lo nuestro), Admin (`auth` + `rol:admin`), Camarero (`dispositivo` + `auth` + `rol:camarero` + `suscripcion`), Cocina (`dispositivo` + `auth` + `rol:cocina` + `suscripcion`), Diagrama entidad-relación (+4 more)

### Community 174 - "PlatoRequest"
Cohesion: 0.09
Nodes (7): PlatoController, PlatoRequest, Alergeno, Plato, Entrada 12, Entrada 42, PedidosEnCursoSeederTest

### Community 178 - "0001_01_01_000002_create_jobs_table.php"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 182 - "PedidosEnCursoSeeder"
Cohesion: 0.26
Nodes (4): PagarPedido, TODO en castellano (obligatorio), PedidosEnCursoSeeder, Entrada 31

### Community 192 - "Restaurante"
Cohesion: 0.09
Nodes (8): Restaurante, RestaurantePruebaSeeder, RestaurantesSeeder, Entrada 46, Entrada 53, Entrada 54, PasarelaStripeFalsa, {closure#2}()

### Community 199 - "App\Models\Pedido"
Cohesion: 0.23
Nodes (7): {closure#4}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 201 - "Entrada 9"
Cohesion: 0.24
Nodes (5): UserFactory, 16. `feature/pagina-inicio` 🟠, Entrada 32, Entrada 43, Entrada 9

## Knowledge Gaps
- **7 isolated node(s):** `camarero.partes.cobro-efectivo`, `camarero.partes.cobro-efectivo`, `profile.partials.update-password-form`, `profile.partials.update-profile-information-form`, `layouts.navigation` (+2 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 641 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **146 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `User` connect `User` to `MesasTest`, `App\Http\Controllers\RegistroRestauranteController`, `Dispositivo`, `ComandasCamareroTest`, `Illuminate\Support\Facades\DB`, `CambiarRestauranteTest`, `PanelAdminTest`, `App\Models\Mesa`, `RedireccionTrasLoginTest`, `Illuminate\Foundation\Http\FormRequest`, `PlatoRequest`, `AvisosCamareroTest`, `PedidosEnCursoSeeder`, `PantallaCocinaTest`, `Mesa`, `Restaurante`, `Illuminate\Database\Seeder`, `web.php`, `GestionCartaTest`, `Mesa`, `EfectivoYCierreTest`, `PasswordResetTest.php`, `Entrada 9`, `DispositivosTest`, `GestionPersonalTest`, `Controller`, `Cuenta`, `PruebaGratuitaTest.php`, `Tests\TestCase`, `EmpleadoRequest`?**
  _High betweenness centrality (0.119) - this node is a cross-community bridge._
- **Are the 7 inferred relationships involving `Restaurante` (e.g. with `Base de datos` and `Tablas`) actually correct?**
  _`Restaurante` has 7 INFERRED edges - model-reasoned connections that need verification._
- **What connects `camarero.partes.cobro-efectivo`, `camarero.partes.cobro-efectivo`, `profile.partials.update-password-form` to the rest of the system?**
  _7 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `AutopedidoTest` be split into smaller, more focused modules?**
  _Cohesion score 0.12807881773399016 - nodes in this community are weakly interconnected._
- **Why does `Restaurante` connect `Restaurante` to `AutopedidoTest`, `CartaPublicaTest`, `MesasTest`, `IntegracionStripeTest`, `App\Http\Controllers\RegistroRestauranteController`, `Dispositivo`, `27. `feature/prueba-gratuita` 🟠`, `PagoStripeTest.php`, `App\Models\ParteCuenta`, `ComandasCamareroTest`, `Illuminate\Support\Facades\DB`, `CambiarRestauranteTest`, `User`, `Mockery\MockInterface`, `PanelAdminTest`, `App\Models\Mesa`, `StripeWebhookController`, `PlatoRequest`, `AvisosCamareroTest`, `PedidosEnCursoSeeder`, `PantallaCocinaTest`, `EstadisticasTest`, `Illuminate\Database\Seeder`, `web.php`, `Mesa`, `App\Servicios\PasarelaStripe`, `Entrada 9`, `PruebaGratuitaTest`, `App\Http\Controllers\Controller`, `DispositivosTest`, `RestaurantesSeeder`, `GestionPersonalTest`, `Controller`, `Cuenta`, `Illuminate\Http\Request`, `PruebaGratuitaTest.php`?**
  _High betweenness centrality (0.112) - this node is a cross-community bridge._
- **Are the 7 inferred relationships involving `User` (e.g. with `Base de datos` and `TODO en castellano (obligatorio)`) actually correct?**
  _`User` has 7 INFERRED edges - model-reasoned connections that need verification._
- **Should `package.json` be split into smaller, more focused modules?**
  _Cohesion score 0.06086956521739131 - nodes in this community are weakly interconnected._