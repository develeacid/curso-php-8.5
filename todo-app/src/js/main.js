/**
 * Vite Entry Point — main.js
 * ===========================
 *
 * Commit 35 — ¿Que es un entry point?
 *
 * Es el archivo "raiz" del grafo de dependencias.
 * Vite empieza aqui y SIGUE cada import para construir el bundle final.
 *
 * Grafo de dependencias de nuestra app:
 *
 *   main.js
 *     ├── ../css/app.css          (Tailwind + nuestros estilos)
 *     │     ├── tailwindcss        (framework CSS completo)
 *     │     └── plugins/todo-plugin.js (nuestro plugin custom)
 *     ├── alpinejs                (framework de interactividad)
 *     └── ./app.js               (nuestro JS vanilla)
 *
 * Vite procesa este arbol y genera:
 *   - Un archivo CSS optimizado (con hash): main-abc123.css
 *   - Un archivo JS optimizado (con hash): main-def456.js
 *
 * ¿Por que un solo entry point?
 * - Menos peticiones HTTP (1 JS + 1 CSS en vez de 3+3)
 * - Tree-shaking: Vite elimina codigo que no se usa
 * - Cache eficiente: el hash cambia SOLO si el contenido cambia
 * - HMR: Vite sabe que modulo actualizar sin recargar la pagina
 *
 * ¿Que es tree-shaking?
 * Si Alpine tiene 100 funciones pero solo usamos 30,
 * Vite elimina las 70 que no se usan. El bundle final es mas pequeno.
 * Esto solo funciona con ES modules (import/export), no con require().
 *
 * Orden de imports:
 *   1. CSS primero → los estilos estan listos antes de que JS se ejecute
 *   2. Alpine → el framework de interactividad
 *   3. App → nuestro codigo custom que asume Alpine ya esta disponible
 */

/* ============================================
   1. CSS — Tailwind + estilos custom
   ============================================
   Importar CSS desde JS parece raro, pero es la forma estandar con bundlers.
   Vite detecta que es CSS y lo extrae a un archivo .css separado en produccion.
   En desarrollo, lo inyecta con HMR (cambias el CSS y se actualiza en vivo).

   ANTES (sin Vite):
     <link rel="stylesheet" href="css/tailwind.css">
     → Tailwind CLI genera el archivo, PHP lo incluye manualmente

   DESPUES (con Vite):
     import '../css/app.css';
     → Vite procesa Tailwind, optimiza, y genera el <link> automaticamente
*/
import '../css/app.css';

/* ============================================
   2. Alpine.js — Framework de interactividad
   ============================================
   ANTES: <script defer src="js/alpine.min.js">
     → Archivo estatico descargado manualmente a public/js/
     → Si sale una nueva version, hay que descargar y reemplazar

   DESPUES: import Alpine from 'alpinejs';
     → npm gestiona la version (package.json)
     → npm update actualiza automaticamente
     → Vite hace tree-shaking (solo incluye lo que usamos)
     → HMR funciona con Alpine

   ¿Que es npm vs archivo estatico?
   npm (Node Package Manager) es un gestor de paquetes.
   En vez de descargar archivos .js manualmente, le dices a npm:
     "necesito alpinejs version 3.x"
   y npm lo descarga, lo versiona, y lo pone en node_modules/.
   Vite lo encuentra ahi y lo incluye en el bundle.
*/
import Alpine from 'alpinejs';

/* ============================================
   3. App — Nuestro JS vanilla
   ============================================
   Importamos las funciones de nuestra app.
   Este archivo contiene: contadores animados, stagger,
   swipe-to-delete, pull-to-refresh, ResizeObserver.

   ANTES: <script src="js/app.js">
     → Archivo global, todo en un DOMContentLoaded
     → Variables globales, sin modulos

   DESPUES: import { initApp } from './app.js';
     → ES module con export/import
     → Sin DOMContentLoaded (type="module" es defer por defecto)
     → Funciones encapsuladas, sin variables globales
*/
import { initApp } from './app.js';

/* ============================================
   4. Inicializar Alpine
   ============================================
   window.Alpine = Alpine hace que Alpine sea accesible desde
   las DevTools del navegador. No es necesario para funcionar,
   pero es util para debugging.

   Alpine.start() activa Alpine: busca todos los elementos con
   x-data, x-show, @click, etc. y los hace interactivos.

   ¿Por que no se auto-inicia como antes?
   Cuando Alpine era un <script> estatico, se auto-iniciaba.
   Cuando lo importamos como modulo, debemos llamar .start() manualmente.
   Esto nos da mas control sobre el orden de inicializacion.
*/
window.Alpine = Alpine;
Alpine.start();

/* ============================================
   5. Inicializar nuestra app
   ============================================
   Llamamos initApp() DESPUES de Alpine.start() para que
   las animaciones stagger apliquen sobre elementos ya renderizados.
*/
initApp();
