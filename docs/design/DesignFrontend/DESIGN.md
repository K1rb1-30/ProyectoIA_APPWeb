# Sistema de diseño de MesaYa: «Comanda impresa»

Rediseño de noviembre de 2026 (rama 19, `feature/rediseno-base`). Sustituye al sistema «Warm Iberian Modernism» de las maquetas de Google Stitch.

**Versión 2 (diciembre de 2026, rama `feature/rediseno-v2`):** escala tipográfica de Fibonacci, colores semánticos con fondo claro, sombras de botón y de selección, avisos como franja con punto y sin iconos decorativos. Sigue el lienzo «MesaYa · Rediseño según la teoría de diseño UI».

**Por qué se cambió:** las maquetas de Stitch tenían rasgos típicos de una web hecha con IA: portada centrada con un brillo de fondo, etiquetas en forma de pastilla encima de cada título, iconos dentro de cuadraditos de color, bloques de tres o cuatro tarjetas iguales y barras de color a la izquierda de las tarjetas. Además, la jerarquía era plana: todo pesaba lo mismo.

**La idea:** que la web se parezca a lo que se usa de verdad en un bar: la comanda y el ticket impresos. Tinta casi negra sobre papel, cifras en letra de máquina y un solo color de acento.

Los valores están definidos una sola vez en `tailwind.config.js`. **Los nombres de los colores son los de Stitch** (`primary-container`, `secondary`, `outline-variant`...) para no tener que cambiar todas las vistas; solo han cambiado sus valores.

> Las capturas `screen.png` y los `code.html` de cada carpeta son del diseño **anterior**. Sirven para ver qué contenido lleva cada pantalla, no su aspecto. El aspecto nuevo de las pantallas principales está en el lienzo del rediseño (pedid el enlace a Gabriel).

## Color

| Uso | Clase de Tailwind | Valor |
|---|---|---|
| Fondo de la página («papel») | `bg-background` / `bg-surface` | `#F6F5F1` |
| Superficies (tarjetas, tablas, campos) | `bg-surface-container-lowest` | `#FFFFFF` |
| Texto principal («tinta») y fondo oscuro (pie, cabecera del camarero) | `text-on-surface` / `bg-inverse-surface` | `#1F1D1A` |
| Texto secundario | `text-secondary` | `#55534E` (7:1 sobre el papel) |
| Líneas finas (filetes) | `border-outline-variant` | `#DAD7CF` |
| Bordes de campos | `border-secondary-fixed-dim` | `#B9B5AC` |
| Acento «pimentón»: botón principal | `bg-primary-container` | `#C2410C` |
| Hover del botón, enlaces de acento y sombra inferior del botón | `bg-primary` / `text-primary` | `#9A3412` |
| Fondo naranja muy claro (notas de cocina) y su texto | `bg-primary-fixed` / `text-on-primary-fixed` | `#FDECE2` / `#5C210D` |
| Error, agotado | `text-error` / `bg-error-container` | `#B42318` / `#FDE7E4` |

**Colores semánticos (v2):** cada uno tiene el color fuerte, para el texto y el punto, y un fondo claro para las franjas de aviso.

| Significado | Fuerte | Fondo claro |
|---|---|---|
| Éxito: pagado, disponible, listo (`exito`) | `#15803D` | `#E3F3E8` |
| Aviso: pendiente, prueba, falta algo (`aviso`) | `#B45309` | `#FEF3E2` |
| Información: preparando (`info`) | `#1D4ED8` | `#E8EEFC` |

Estados de los pedidos (`bg-estado-*` / `text-estado-*`): pendiente `#B45309`, preparando `#1D4ED8`, listo `#15803D`, servido `#6B6963`. Son los mismos que los semánticos.

**Normas:**
- **Un solo botón naranja por pantalla**, para la acción principal. Las demás acciones van en negro, con borde o como enlace.
- El color **nunca va solo**: un estado siempre lleva su palabra («Pendiente», «Listo»).
- Nada de degradados ni de colores sueltos de Tailwind (`amber-*`, `red-*`...): siempre los del tema.

## Tipografía

- **Schibsted Grotesk** para todo el texto (`font-sans`, la de por defecto).
- **IBM Plex Mono** para las cifras que se leen como en un ticket: precios destacados, totales, números de mesa, horas y números de pedido (`font-mono`). El componente `x-precio` ya lleva `tabular-nums`, que alinea las cifras en columna.
- Las dos se sirven en local con los paquetes de `@fontsource` (sin llamadas a Google).

**Escala de Fibonacci (v2):** 13 · 21 · 34 · 55 · 89 px. Cada tamaño es la suma de los dos anteriores, así nunca hay dos tamaños casi iguales. Los tamaños están en variables CSS (`resources/css/app.css`): en el móvil se baja un escalón y a partir de 768 px se usa la escala completa. Así una misma clase sirve para las dos pantallas.

| Clase | Móvil → escritorio | Grosor | Para |
|---|---|---|---|
| `text-display` | 55 → 89 px | 800 | El dato principal enorme: título de la portada, ventas del día, precio de la suscripción |
| `text-titulo` | 34 → 55 px | 800 | Título de la pantalla (h1) |
| `text-subtitulo` | 21 → 34 px | 700 | Título de sección (h2) |
| `text-cuerpo` | 16 → 21 px | 400 | Texto normal, botones y campos |
| `text-leyenda` | 13 px | 600 | Etiquetas, cabeceras de tabla, datos pequeños |

Los nombres antiguos siguen funcionando y apuntan a la escala nueva, para no romper vistas: `headline-lg` → título, `headline-md` → subtítulo, `headline-sm`, `body-*`, `label-lg` y `price-display` → cuerpo, `label-md` y `label-sm` → leyenda, `display-hero` → display. **En código nuevo usad los nombres nuevos.** Las cifras de ticket que no son texto (número de mesa, total de la cuenta) van con un tamaño de la escala escrito a mano: `text-[34px]` o `text-[55px]`.

Los títulos llevan el espaciado entre letras negativo (más apretados). Así se distinguen mejor del texto normal.

## Jerarquía

1. **Un dato principal por pantalla**, en grande. Ejemplos: «Ventas cobradas» en el panel, «Falta por cobrar» en el detalle de mesa, el total en la cuenta del cliente. Los datos secundarios van al lado, más pequeños.
2. **Títulos alineados a la izquierda**, con una línea de tinta de 2 px debajo del título de la pantalla (la ponen los layouts) y de cada sección.
3. **Listas en filas separadas por líneas finas**, no en tarjetas apiladas. Las tablas van en una hoja blanca con borde fino y una línea de 2 px bajo la cabecera.
4. **Tarjetas solo para agrupar de verdad** (un formulario, un resumen). Borde fino, sin sombra.
5. **Sin iconos.** Volver, eliminar o avisar se escriben con palabras. Solo se quedan los que forman parte de un control (la flecha de un desplegable, el icono dentro de un campo).
6. **Avisos como franja:** fondo claro de su color, un punto y el texto (`x-aviso`, `x-mensajes-sesion`).

## Forma y espacio

- Radios pequeños: `rounded-sm` 4 px, `rounded`/`rounded-md` 6 px, `rounded-lg` 8 px. `rounded-full` solo para puntos de estado e interruptores.
- Sombras (v2):
  - `shadow-boton`: línea oscura de 3 px dentro del borde inferior del botón naranja, como una tecla.
  - `shadow-seleccion`: raya de tinta bajo la pestaña elegida; `shadow-seleccion-izq` en el menú del admin y `shadow-seleccion-arriba` en la barra de abajo del móvil.
  - `shadow-ticket`: sombra larga del ticket de la portada.
  - `shadow-nivel-1` y `shadow-nivel-2`, casi invisibles, para las barras fijas y los modales.
- Espaciados con nombre: `space-xs` 4 px · `space-sm` 8 px · `space-md` 16 px · `space-lg` 24 px · `space-xl` 32 px. Márgenes laterales: `margin` 20 px y `margin-lg` 48 px.
- Zonas táctiles de **48 px de alto como mínimo** (44 px en enlaces y botones pequeños).

## Layouts (v2)

| Layout | Cómo es |
|---|---|
| `layouts/publico` | Cabecera de 89 px con el logo y pie oscuro. |
| `guest` (acceso y alta) | Cabecera fina con un enlace a la derecha (`enlaceCabecera`), pasos opcionales (`pasos`) y dos columnas: título a la izquierda (`cabecera`) y formulario en una hoja blanca. |
| `layouts/admin` | Menú lateral de 264 px (la opción elegida en blanco con raya a la izquierda). Encima del título, una línea opcional (`antetitulo`). |
| `layouts/camarero` | Barra de tinta arriba, franja verde «Listo para servir» cuando hay platos listos, barra de abajo solo con texto y contadores. |
| `layouts/cliente` | Nombre del restaurante y la caja «MESA 03» arriba; barra de abajo solo con texto. |
| `layouts/cocina` | Cabecera oscura con el nombre de la tablet; columnas con una raya gruesa del color de su estado. |

## Componentes (`resources/views/components/`)

| Componente | Aspecto |
|---|---|
| `x-boton-primario` | Fondo pimentón, texto blanco en negrita y `shadow-boton`. Al pulsar baja 1 px (`pulsable`). |
| `x-boton-secundario` | Sin relleno, borde de tinta de 1,5 px. |
| `x-boton-peligro` | Fondo rojo, para borrar. |
| `x-chip-estado` | Punto de color + palabra, sin cápsula. Servido y libre llevan el punto hueco. |
| `x-aviso` | Franja de aviso: `tipo` = `error`, `aviso` o `exito`. Fondo claro, punto y texto. |
| `x-mensajes-sesion` | Lo mismo para los mensajes `estado` (verde) y `aviso` (ámbar) que deja el controlador. |
| `x-badge-alergeno` | Etiqueta con borde fino y esquinas casi rectas. `critico` la pinta en rojo. |
| `x-tarjeta` | Superficie blanca, borde fino, esquinas de 6 px, sin sombra. |
| `x-campo-texto` | 48 px de alto, borde de 1,5 px; al enfocar, borde y anillo naranjas. |
| `x-pasos-alta` | Pasos del alta. En versión `compacto`, una fila de pasos con una raya encima; el actual, en tinta. |
| `x-logo` | Cuadrado de tinta con «M» y un punto naranja. |
| `x-precio` | `12,50 €` con cifras tabulares. |

## Formato de los precios

Coma decimal, espacio que no se parte y símbolo del euro: `12,50 €`. Lo hace siempre `x-precio` a partir de los céntimos.
