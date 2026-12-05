import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/*
 * Sistema de diseño de MesaYa ("Comanda impresa" v2, diciembre de 2026).
 * Todos los valores salen de docs/design/DesignFrontend/DESIGN.md.
 * Se definen aquí una sola vez y las vistas usan las clases que generan
 * (por ejemplo bg-primary-container, text-headline-lg, shadow-nivel-1).
 *
 * IMPORTANTE: los NOMBRES de los colores son los de antes (vienen de las
 * maquetas de Stitch). Solo han cambiado sus VALORES. Así todas las vistas
 * cogen el aspecto nuevo sin tener que editarlas una a una.
 *   - "primary-container" es el naranja de los botones principales.
 *   - "secondary" es el gris de los textos secundarios.
 *   - "outline-variant" es el color de las líneas finas (filetes).
 */

/** @type {import('tailwindcss').Config} */
export default {
    // Archivos donde Tailwind busca las clases que se usan de verdad.
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                // Fondos y superficies: «papel» cálido y blanco.
                'surface': '#f6f5f1',
                'surface-dim': '#eceae4',
                'surface-bright': '#f6f5f1',
                'surface-container-lowest': '#ffffff',
                'surface-container-low': '#f1efea',
                'surface-container': '#eceae4',
                'surface-container-high': '#eceae4',
                'surface-container-highest': '#dad7cf',
                'surface-variant': '#eceae4',
                'surface-tint': '#c2410c',
                'background': '#f6f5f1',

                // Textos: tinta casi negra (tintada con el tono del pimentón) y su versión suave.
                'on-surface': '#1f1d1a',
                'on-surface-variant': '#33312d',
                'on-background': '#1f1d1a',

                // Superficie invertida (barras oscuras, pie de la portada).
                'inverse-surface': '#1f1d1a',
                'inverse-on-surface': '#f6f5f1',

                // Líneas: "outline" para bordes marcados, "outline-variant" para filetes.
                'outline': '#8c8a84',
                'outline-variant': '#dad7cf',

                // Acento «pimentón». Blanco sobre #c2410c: 5,2:1.
                'primary': '#9a3412',              // hover de los botones y enlaces
                'on-primary': '#ffffff',
                'primary-container': '#c2410c',    // fondo del botón principal
                'on-primary-container': '#431407',
                'inverse-primary': '#e2753f',      // el punto del logo sobre fondo oscuro
                'primary-fixed': '#fdece2',        // fondo naranja muy claro (notas de cocina)
                'primary-fixed-dim': '#fad3bd',
                'on-primary-fixed': '#5c210d',     // texto encima de primary-fixed
                'on-primary-fixed-variant': '#9a3412',

                // Neutros cálidos.
                'secondary': '#55534e',            // texto secundario: 7:1 sobre el papel
                'on-secondary': '#ffffff',
                'secondary-container': '#eceae4',
                'on-secondary-container': '#33312d',
                'secondary-fixed': '#eceae4',
                'secondary-fixed-dim': '#b9b5ac',  // borde de los campos de formulario
                'on-secondary-fixed': '#1f1d1a',
                'on-secondary-fixed-variant': '#33312d',

                // Verde: pagado, disponible, listo.
                'tertiary': '#15803d',
                'on-tertiary': '#ffffff',
                'tertiary-container': '#15803d',
                'on-tertiary-container': '#14532d',
                'tertiary-fixed': '#e3f3e8',
                'tertiary-fixed-dim': '#bbf7d0',
                'on-tertiary-fixed': '#052e16',
                'on-tertiary-fixed-variant': '#166534',

                // Rojo: errores y «agotado».
                'error': '#b42318',
                'on-error': '#ffffff',
                'error-container': '#fde7e4',
                'on-error-container': '#7a1a10',

                // Rediseño v2: escala completa del pimentón (base en 500)...
                'pimenton': {
                    100: '#fdece2', 200: '#fad3bd', 300: '#f4a97f', 400: '#e2753f', 500: '#c2410c',
                    600: '#9a3412', 700: '#7c2d12', 800: '#5c210d', 900: '#431407',
                },
                // ...y de los neutros, del papel (100) a la tinta (900).
                'neutro': {
                    100: '#f6f5f1', 200: '#eceae4', 300: '#dad7cf', 400: '#b9b5ac', 500: '#8c8a84',
                    600: '#6b6963', 700: '#55534e', 800: '#33312d', 900: '#1f1d1a',
                },

                // Colores semánticos: el color fuerte (texto y punto) y su fondo claro (avisos).
                'aviso': { DEFAULT: '#b45309', fondo: '#fef3e2' },
                'info': { DEFAULT: '#1d4ed8', fondo: '#e8eefc' },
                'exito': { DEFAULT: '#15803d', fondo: '#e3f3e8' },

                // Estados de los pedidos: los mismos que los semánticos.
                'estado': {
                    pendiente: '#b45309',
                    preparando: '#1d4ed8',
                    listo: '#15803d',
                    servido: '#6b6963',
                },
            },

            // Schibsted Grotesk para el texto e IBM Plex Mono para las cifras
            // (precios, números de mesa, horas), como en un ticket de cocina.
            fontFamily: {
                sans: ['"Schibsted Grotesk Variable"', 'Schibsted Grotesk', ...defaultTheme.fontFamily.sans],
                mono: ['"IBM Plex Mono"', ...defaultTheme.fontFamily.mono],
            },

            // Rediseño v2: escala de Fibonacci (13 · 21 · 34 · 55 · 89).
            // El tamaño sale de una variable CSS de resources/css/app.css que
            // en móvil baja un escalón (el cuerpo queda en 16 px). Así una
            // misma clase sirve para el móvil y para el escritorio.
            fontSize: {
                'display': ['var(--texto-display)', { lineHeight: '1', letterSpacing: '-0.04em', fontWeight: '800' }],
                'titulo': ['var(--texto-titulo)', { lineHeight: '1.08', letterSpacing: '-0.035em', fontWeight: '800' }],
                'subtitulo': ['var(--texto-subtitulo)', { lineHeight: '1.15', letterSpacing: '-0.025em', fontWeight: '800' }],
                'cuerpo': ['var(--texto-cuerpo)', { lineHeight: '1.55', fontWeight: '400' }],
                'leyenda': ['13px', { lineHeight: '1.4', fontWeight: '600' }],

                // Nombres antiguos: se mantienen para no tocar todas las vistas
                // de golpe, pero ahora apuntan a un escalón de la escala nueva.
                'display-hero': ['var(--texto-display)', { lineHeight: '1', letterSpacing: '-0.04em', fontWeight: '800' }],
                'display-hero-mobile': ['var(--texto-titulo)', { lineHeight: '1.05', letterSpacing: '-0.035em', fontWeight: '800' }],
                'headline-lg': ['var(--texto-titulo)', { lineHeight: '1.08', letterSpacing: '-0.035em', fontWeight: '800' }],
                'headline-md': ['var(--texto-subtitulo)', { lineHeight: '1.15', letterSpacing: '-0.025em', fontWeight: '800' }],
                'headline-sm': ['var(--texto-cuerpo)', { lineHeight: '1.3', letterSpacing: '-0.01em', fontWeight: '700' }],
                'body-lg': ['var(--texto-cuerpo)', { lineHeight: '1.55', fontWeight: '400' }],
                'body-md': ['var(--texto-cuerpo)', { lineHeight: '1.5', fontWeight: '400' }],
                'label-lg': ['var(--texto-cuerpo)', { lineHeight: '1.3', fontWeight: '600' }],
                'label-md': ['13px', { lineHeight: '1.4', fontWeight: '600' }],
                'label-sm': ['13px', { lineHeight: '1.4', fontWeight: '600' }],
                'price-display': ['var(--texto-cuerpo)', { lineHeight: '1.3', fontWeight: '600' }],
            },

            // Radios pequeños: esquinas sobrias en vez de "burbujas".
            borderRadius: {
                sm: '0.25rem',
                DEFAULT: '0.375rem',
                md: '0.375rem',
                lg: '0.5rem',
                xl: '0.75rem',
                full: '9999px',
            },

            // Espaciados con nombre: p-space-md, gap-gutter, px-margin...
            spacing: {
                'gutter': '1rem',
                'gutter-md': '1.5rem',
                'margin': '1.25rem',
                'margin-md': '1.5rem',
                'margin-lg': '3rem',
                'space-xs': '0.25rem',
                'space-sm': '0.5rem',
                'space-md': '1rem',
                'space-lg': '1.5rem',
                'space-xl': '2rem',
            },

            // Sombras casi invisibles: la separación la hacen las líneas, no las sombras.
            boxShadow: {
                // Nivel 1: tarjetas.
                'nivel-1': '0 1px 0 rgba(31, 29, 26, 0.04)',
                // Nivel 2: barras fijas inferiores, hojas y modales.
                'nivel-2': '0 12px 28px -14px rgba(31, 29, 26, 0.35)',
                // Papel de ticket de la portada (comanda de ejemplo).
                'ticket': '0 21px 55px -21px rgba(31, 29, 26, 0.45)',
                // Raya inferior más oscura del botón naranja (parece una tecla).
                'boton': 'inset 0 -3px 0 #9a3412',
                // Raya de tinta de la opción seleccionada: debajo, a la izquierda o encima.
                'seleccion': 'inset 0 -3px 0 #1f1d1a',
                'seleccion-izq': 'inset 3px 0 0 #1f1d1a',
                'seleccion-arriba': 'inset 0 3px 0 #1f1d1a',
            },
        },
    },

    plugins: [forms],
};
