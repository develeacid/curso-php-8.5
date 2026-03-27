/**
 * Vite — Configuracion del bundler
 * ==================================
 *
 * Commit 35 — ¿Que es Vite?
 *
 * Vite (pronunciado "vit", significa "rapido" en frances) es un bundler
 * moderno que reemplaza herramientas como Webpack, Parcel o Gulp.
 *
 * ¿Que es un bundler?
 * Un programa que toma MUCHOS archivos (JS, CSS, imagenes) y los
 * combina en POCOS archivos optimizados para produccion.
 *
 * ANTES de Vite (nuestro flujo hasta ahora):
 *   1. Tailwind CLI procesa src/css/app.css -> public/css/tailwind.css
 *   2. Alpine.js se carga como archivo estatico (alpine.min.js)
 *   3. app.js se carga como archivo estatico
 *   4. Cada cambio CSS requiere: guardar -> CLI regenera -> recargar pagina
 *
 * DESPUES de Vite (este commit):
 *   1. Vite procesa TODO: CSS (con Tailwind), JS (con Alpine), imagenes
 *   2. Un solo entry point (main.js) importa todo
 *   3. HMR: cambias CSS y se actualiza SIN recargar la pagina
 *   4. Build de produccion: minifica, hashea, tree-shakea
 *
 * Dos modos de Vite:
 *
 *   DESARROLLO (npm run dev):
 *     - Inicia un servidor en localhost:5173
 *     - Sirve archivos SIN procesar (ES modules nativos del navegador)
 *     - Hot Module Replacement: cambios se ven instantaneamente
 *     - PHP sigue en localhost:8000, Vite solo sirve assets
 *
 *   PRODUCCION (npm run build):
 *     - Genera archivos optimizados en public/build/
 *     - Minifica JS y CSS (reduce tamano)
 *     - Hashea nombres (app-3a5b2c.js) para cache-busting
 *     - Tree-shaking: elimina codigo no usado
 *     - Genera manifest.json para que PHP sepa que archivo cargar
 */
import { defineConfig } from 'vite';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    /* plugins: extensiones que modifican el comportamiento de Vite.
       @tailwindcss/vite reemplaza al @tailwindcss/cli.
       Hace exactamente lo mismo (escanear clases, generar CSS),
       pero integrado en el pipeline de Vite con HMR automatico. */
    plugins: [
        tailwindcss(),
    ],

    /* build: configuracion para el modo produccion (npm run build).

       outDir: donde se guardan los archivos generados.
         public/build/ porque PHP sirve desde public/.
         La URL final sera: http://localhost:8000/build/assets/main-abc123.js

       emptyOutDir: borrar la carpeta build/ antes de generar.
         Evita que queden archivos viejos de builds anteriores.

       manifest: generar un archivo JSON que mapea nombres de entrada
         a nombres de salida (con hash). PHP lee este archivo para saber
         que <script> y <link> incluir en el HTML.

         Ejemplo de manifest.json:
         {
           "src/js/main.js": {
             "file": "assets/main-3a5b2c.js",
             "css": ["assets/main-1d2e3f.css"]
           }
         }

       rollupOptions.input: el punto de entrada.
         Vite usa Rollup internamente para el build de produccion.
         Le decimos: "empieza por main.js y sigue todos los imports".
    */
    /* publicDir: carpeta de archivos estaticos que Vite copia al build.
       false porque PHP ya sirve public/ directamente.
       Sin esto, Vite advierte que public/ y public/build/ se solapan. */
    publicDir: false,

    build: {
        outDir: 'public/build',
        emptyOutDir: true,
        manifest: true,
        rollupOptions: {
            input: 'src/js/main.js',
        },
    },

    /* server: configuracion para el modo desarrollo (npm run dev).

       ¿Por que necesitamos configurar el servidor?
       Porque tenemos DOS servidores corriendo al mismo tiempo:
         1. PHP (localhost:8000) — sirve el HTML
         2. Vite (localhost:5173) — sirve JS/CSS con HMR

       El HTML viene de PHP, pero los <script> apuntan a Vite.
       El navegador carga la pagina de :8000 y los assets de :5173.

       cors: true — permite que el navegador en :8000 pida archivos a :5173.
         Sin CORS, el navegador bloquearia las peticiones cross-origin.

       origin: le dice a Vite que URL base usar para los assets.
         Asi los paths generados son absolutos y no relativos.
    */
    server: {
        cors: true,
        origin: 'http://localhost:5173',
    },
});
