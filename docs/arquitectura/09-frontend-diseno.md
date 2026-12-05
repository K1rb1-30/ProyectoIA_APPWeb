# Frontend y diseño

> [!NOTE]
> **En pocas palabras:** las pantallas las genera el servidor con plantillas Blade. Los estilos son clases de Tailwind CSS, con los colores y tamaños definidos una sola vez. Lo poco que cambia sin recargar (el carrito, los avisos, la cocina) lo hace Alpine.js. Todo sigue el sistema de diseño «Comanda impresa»: tinta sobre papel y un solo color de acento.

## Las piezas

| Pieza | Qué hace | Dónde está |
|---|---|---|
| **Blade** | El lenguaje de plantillas de Laravel: HTML con huecos para los datos (`{{ $plato->nombre }}`) | [`resources/views/`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/tree/main/resources/views) |
| **Tailwind CSS 3** | Estilos escritos como clases en el propio HTML (`text-titulo`, `bg-surface`) | [`tailwind.config.js`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/tailwind.config.js) y [`resources/css/app.css`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/resources/css/app.css) |
| **Alpine.js** | JavaScript pequeño que se escribe en atributos del HTML (`x-data`, `x-show`, `@click`) | [`resources/js/`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/tree/main/resources/js) |
| **Chart.js** | Los gráficos de la pantalla de estadísticas | [`resources/js/estadisticas.js`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/resources/js/estadisticas.js) |
| **Vite** | Junta y comprime el CSS y el JavaScript para el navegador | [`vite.config.js`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/vite.config.js) |

No hay una aplicación JavaScript separada (como React o Vue): cada página llega ya montada desde el servidor.

```mermaid
flowchart LR
    C["Controlador"] -->|"datos"| V["Vista Blade"]
    V -->|"usa"| L["Layout del rol"]
    V -->|"usa"| K["Componentes x-..."]
    L --> B["Layout base:<br>head, fuentes, CSS y JS"]
    B --> H["HTML final"]
    H --> N["Navegador:<br>Tailwind pinta, Alpine anima"]
```

## Cómo se monta una página

### 1. El layout: el marco común

Cada rol tiene su **layout**: la parte que se repite en todas sus pantallas (cabecera, menú, barra de pestañas). Todos envuelven a [`layouts/base`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/resources/views/components/layouts/base.blade.php), que tiene el `<head>`, las fuentes, el CSS, el JavaScript y el token CSRF, escritos una sola vez.

| Layout | Pantallas |
|---|---|
| `x-layouts.admin` | Administración, con menú lateral |
| `x-layouts.camarero` | Camarero, con pestañas abajo y los avisos de plato listo |
| `x-layouts.cocina` | El tablero de cocina |
| `x-layouts.cliente` | Carta, pedido, cuenta y pago del cliente |
| `x-layouts.publico` | Portada y páginas legales |

Las pantallas de acceso, de los dispositivos y del perfil siguen usando los dos layouts de Breeze (`layouts/guest` y `layouts/app`), que también envuelven al layout base.

### 2. La vista: el contenido

Una vista elige su layout y rellena el hueco del contenido:

```blade
<x-layouts.cocina titulo="Pedidos">
    {{-- aquí va el tablero --}}
</x-layouts.cocina>
```

### 3. Los componentes: piezas reutilizables

Lo que se repite en muchas pantallas es un **componente**, en [`resources/views/components/`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/tree/main/resources/views/components). Se usa como una etiqueta HTML que empieza por `x-`. Por ejemplo, [`x-precio`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/resources/views/components/precio.blade.php):

```blade
<x-precio :centimos="$plato->precio_centimos" />
```

Por dentro hace esto:

```blade
<span class="tabular-nums whitespace-nowrap">{{ number_format($centimos / 100, 2, ',', '.') }}&nbsp;€</span>
```

- Divide entre 100 **solo para mostrar**: en la base de datos y en los cálculos el dinero sigue en céntimos.
- `number_format(..., 2, ',', '.')` pone coma decimal y punto de miles: `1250` → `12,50`.
- `&nbsp;` es un espacio que no se parte, para que el `€` no salte solo a la línea siguiente.
- `tabular-nums` hace que todas las cifras ocupen lo mismo, para que los precios queden alineados en columna.

| Componente | Para qué |
|---|---|
| `x-boton-primario`, `x-boton-secundario`, `x-boton-peligro` | Los tres tipos de botón |
| `x-chip-estado` | El estado de un pedido o una mesa: punto de color y palabra |
| `x-precio` | Cualquier importe |
| `x-campo-texto`, `x-errores-campo` | Campos de formulario y sus errores |
| `x-badge-alergeno` | La etiqueta de un alérgeno |
| `x-qr-mesa` | El código QR de una mesa |
| `x-mensajes-sesion` | Los avisos de «guardado», «error»... |
| `x-aviso` | Una franja de error, aviso o éxito |
| `x-selector-vista`, `x-selector-restaurante` | «Ver como» y el cambio de restaurante del equipo |

## Tailwind: los colores, una sola vez

Tailwind trae clases para todo (`p-4` es «relleno de 16 px»). El proyecto añade las suyas en [`tailwind.config.js`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/tailwind.config.js#L27-L193): colores, tipografías, tamaños de letra, radios, espaciados y sombras.

Las vistas usan **nombres**, nunca colores sueltos: `bg-primary-container` y no `#C2410C`. Así, cambiar un color es cambiar una línea del archivo de configuración. Fue lo que permitió el rediseño de noviembre: los nombres de los colores se mantuvieron y solo cambiaron sus valores.

Al compilar, Tailwind busca en las vistas las clases que se usan y genera **solo esas**. Por eso, en componentes como `x-chip-estado`, las clases se escriben enteras en una lista y no se montan juntando trozos de texto: si no aparecen tal cual, Tailwind no las genera.

## Alpine.js: lo que cambia sin recargar

| Componente | Qué hace | Archivo |
|---|---|---|
| `carrito` | El carrito del cliente. Se guarda en el `localStorage` del móvil (una memoria del navegador), por restaurante y mesa: si cierra la página, no lo pierde | [`carrito.js`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/resources/js/carrito.js) |
| `avisosCamarero` | El *polling* de los avisos de plato listo y el pitido | [`avisos-camarero.js`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/resources/js/avisos-camarero.js) |
| `tableroCocina` | El *polling* y los botones de la cocina | En la propia vista de cocina |

Los dos primeros se registran en [`app.js`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/resources/js/app.js). El funcionamiento del *polling* está en [Tiempo real](08-tiempo-real.md).

El carrito vive en el navegador, pero **no se fía de él**: al pagar, el servidor vuelve a calcular el total con sus propios precios (ver [Una mesa de principio a fin](01-recorrido.md#2a-pide-el-cliente-primero-paga)).

## El sistema de diseño «Comanda impresa»

Las normas completas están en [`DESIGN.md`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/docs/design/DesignFrontend/DESIGN.md). Según ese documento:

- **La idea:** que la web se parezca a lo que se usa de verdad en un bar, la comanda y el ticket impresos. Tinta casi negra sobre papel, cifras en letra de máquina y un solo color de acento (naranja «pimentón»).
- **Por qué se cambió:** las maquetas iniciales (hechas con Google Stitch) tenían rasgos típicos de una web hecha con IA (brillos, pastillas sobre los títulos, iconos en cuadraditos de color, filas de tarjetas iguales) y una jerarquía plana, en la que todo pesaba lo mismo.

| Norma | Ejemplo |
|---|---|
| Un solo botón naranja por pantalla, para la acción principal | «Pagar y enviar a cocina» |
| Un dato principal en grande por pantalla | El total en la cuenta del cliente |
| Listas en filas separadas por líneas, no tarjetas apiladas | La carta |
| Estados con punto y palabra: el color nunca va solo | ● Listo |
| Cifras de ticket en letra de máquina (`font-mono`) | Precios destacados, totales, número de mesa, horas |
| Zonas táctiles de 48 px de alto como mínimo | Botones y campos |
| Sin degradados, brillos ni iconos decorativos | |

La **versión 2** (diciembre de 2026, [PR #64](https://github.com/K1rb1-30/ProyectoIA_APPWeb/pull/64)) añade una escala de tamaños de Fibonacci (13 · 21 · 34 · 55 · 89 px), colores de éxito, aviso e información, y los avisos como franja con punto. La historia completa, con el antes y el después, está en [Diseño visual](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/docs/03-disseny.md#diseno-visual).

### Las fuentes, en local

Las dos tipografías (Schibsted Grotesk e IBM Plex Mono) se instalan como paquetes de npm y Vite las copia a la web al compilar ([`app.css`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/resources/css/app.css#L1-L10)). Según el README: así la demo no depende del wifi para cargarlas y no se envían datos del cliente a terceros (Google Fonts).

## Todo en castellano

- Los textos de la web están escritos en castellano en las propias vistas, también las de Breeze, que se tradujeron.
- Los mensajes de validación de Laravel están traducidos en [`lang/es/`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/tree/main/lang/es), con `APP_LOCALE=es`.
- Los importes se muestran siempre como `12,50 €` (con `x-precio`).

## Compilar los estilos y el JavaScript

| Comando | Para qué |
|---|---|
| `npm run dev` (o `composer run dev`) | Mientras se programa: Vite recompila al guardar y la página se recarga sola |
| `npm run build` | Antes de publicar: genera los archivos finales y comprimidos en `public/build/` |

Vite tiene tres puntos de entrada ([`vite.config.js`](https://github.com/K1rb1-30/ProyectoIA_APPWeb/blob/main/vite.config.js#L9)): el CSS, el JavaScript general y, aparte, el de estadísticas. Chart.js solo se descarga en la página que lo usa.
