<?php
/**
 * Vite Asset Helper para PHP
 * ===========================
 *
 * Commit 35 — ¿Como sabe PHP que archivos cargar?
 *
 * El problema:
 *   En DESARROLLO, los assets vienen del servidor Vite (localhost:5173).
 *   En PRODUCCION, los assets estan en public/build/ con nombres hasheados.
 *   PHP necesita generar el HTML correcto (<script>, <link>) para cada caso.
 *
 * La solucion: esta funcion vite() que detecta el modo automaticamente.
 *
 * DESARROLLO (npm run dev activo):
 *   El manifest NO existe → cargamos del servidor Vite
 *
 *   Output:
 *     <script type="module" src="http://localhost:5173/@vite/client"></script>
 *     <script type="module" src="http://localhost:5173/src/js/main.js"></script>
 *
 *   @vite/client es un script especial de Vite que habilita HMR.
 *   Escucha cambios via WebSocket y actualiza CSS/JS sin recargar.
 *
 * PRODUCCION (despues de npm run build):
 *   El manifest EXISTE → leemos los nombres hasheados
 *
 *   Output:
 *     <link rel="stylesheet" href="/build/assets/main-1d2e3f.css">
 *     <script type="module" src="/build/assets/main-3a5b2c.js"></script>
 *
 *   ¿Por que nombres con hash?
 *   Cache-busting: cuando cambias el codigo, el hash cambia.
 *   El navegador descarga el archivo nuevo en vez de usar el cache viejo.
 *   Si el codigo NO cambio, el hash es el mismo y el cache funciona.
 *
 * ¿Que es el manifest.json?
 *   Un archivo que Vite genera en el build de produccion.
 *   Mapea nombres de ENTRADA a nombres de SALIDA:
 *
 *   {
 *     "src/js/main.js": {
 *       "file": "assets/main-3a5b2c.js",   ← nombre con hash
 *       "css": ["assets/main-1d2e3f.css"],  ← CSS extraido
 *       "isEntry": true
 *     }
 *   }
 *
 *   PHP lee este mapa para saber que archivo incluir en el HTML.
 *
 * Comparacion con frameworks:
 *   Laravel tiene @vite('resources/js/app.js') que hace exactamente esto.
 *   Symfony tiene {{ vite_entry_link_tags() }}.
 *   Nosotros lo construimos manualmente para entender COMO funciona.
 */

/**
 * Genera las etiquetas HTML para cargar assets via Vite.
 *
 * @param string $entry  Ruta del entry point relativa a la raiz del proyecto.
 *                        Ejemplo: 'src/js/main.js'
 * @return string         HTML con las etiquetas <script> y <link> necesarias.
 */
function vite(string $entry): string
{
    // La URL del servidor de desarrollo de Vite
    $devServerUrl = 'http://localhost:5173';

    // Ruta base de los assets en produccion (coincide con build.base en vite.config.js)
    $buildDir = '/build';

    // Donde Vite genera el manifest en produccion
    // .vite/ es el directorio interno que Vite usa para metadata
    $manifestPath = dirname(__DIR__) . '/public/build/.vite/manifest.json';

    /*
     * Deteccion de modo: ¿desarrollo o produccion?
     *
     * La logica es simple:
     *   - Si existe el manifest.json → hay un build de produccion → modo produccion
     *   - Si NO existe → no hay build (o estamos en desarrollo) → modo desarrollo
     *
     * Esta es la forma mas simple de detectar el modo.
     * Alternativas mas robustas:
     *   - Variable de entorno: APP_ENV=production
     *   - Archivo "hot" que Vite crea/borra al iniciar/parar
     *   - Intentar conectar al servidor Vite y ver si responde
     *
     * Para un tutorial, la deteccion por manifest es suficiente.
     */

    // ============================================
    // MODO PRODUCCION: leer el manifest
    // ============================================
    if (file_exists($manifestPath)) {
        $manifest = json_decode(file_get_contents($manifestPath), true);

        if (!isset($manifest[$entry])) {
            return '<!-- Vite: entry "' . htmlspecialchars($entry) . '" no encontrado en manifest.json -->';
        }

        $entryData = $manifest[$entry];
        $html = '';

        // CSS extraido por Vite (Tailwind + nuestros estilos)
        // Vite separa CSS del JS automaticamente en produccion
        // Esto es bueno: el CSS se carga en paralelo con el JS
        if (isset($entryData['css'])) {
            foreach ($entryData['css'] as $cssFile) {
                $html .= '<link rel="stylesheet" href="' . $buildDir . '/' . htmlspecialchars($cssFile) . '">' . "\n";
            }
        }

        // El JS entry point (con el hash en el nombre)
        // type="module": le dice al navegador que es un ES module
        // Los modulos se ejecutan en "strict mode" y son defer por defecto
        $html .= '<script type="module" src="' . $buildDir . '/' . htmlspecialchars($entryData['file']) . '"></script>';

        return $html;
    }

    // ============================================
    // MODO DESARROLLO: conectar al servidor Vite
    // ============================================

    /*
     * En desarrollo, necesitamos dos scripts:
     *
     * 1. @vite/client — El "cliente HMR" de Vite
     *    Este script se conecta al servidor Vite por WebSocket.
     *    Cuando guardas un archivo, Vite le avisa y el actualiza:
     *      - CSS: inyecta el nuevo CSS sin recargar (instantaneo)
     *      - JS: recarga el modulo que cambio (muy rapido)
     *
     * 2. El entry point (main.js) — Nuestro codigo
     *    El navegador lo carga directamente del servidor Vite.
     *    Vite lo transforma on-the-fly (sin build previo).
     *
     * ¿Por que el navegador puede cargar de dos servidores?
     * PHP sirve el HTML desde localhost:8000.
     * Los <script> apuntan a localhost:5173 (Vite).
     * El navegador hace las peticiones a ambos.
     * Vite tiene CORS habilitado para permitirlo.
     */
    return
        '<script type="module" src="' . $devServerUrl . '/@vite/client"></script>' . "\n" .
        '<script type="module" src="' . $devServerUrl . '/' . htmlspecialchars($entry) . '"></script>';
}
