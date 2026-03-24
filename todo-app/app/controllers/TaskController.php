<?php
/**
 * Fase 2 — Commit 7: Controladores y Vistas
 *
 * ¿Qué es un Controlador?
 * Es el "cerebro" de la aplicación. Recibe la petición del usuario,
 * procesa los datos (usando funciones o modelos) y decide qué vista mostrar.
 *
 * El controlador NO contiene HTML. Solo prepara los datos y los pasa a la vista.
 *
 * Flujo MVC:
 *   1. El usuario hace una petición (ej. visita la página)
 *   2. El front controller (public/index.php) llama al controlador
 *   3. El controlador obtiene los datos y calcula lo necesario
 *   4. El controlador carga la vista, pasándole los datos preparados
 *   5. La vista genera el HTML que ve el usuario
 */

/**
 * Controlador de tareas.
 *
 * Por ahora es una función. En el próximo commit lo refactorizaremos
 * para usar una clase Modelo en vez de funciones sueltas.
 * Cada función del controlador se llama "acción" y corresponde a una página.
 */

/**
 * Acción: listar todas las tareas.
 *
 * Esta función:
 *   1. Carga los datos (require data.php)
 *   2. Calcula las estadísticas usando las funciones de functions.php
 *   3. Carga la vista tasks/index.php, que tiene acceso a las variables definidas aquí
 *
 * @param string $basePath — ruta raíz del proyecto (todo-app/)
 */
function taskIndex(string $basePath): void
{
    // Las variables definidas fuera de una función (en config.php) son "globales".
    // Dentro de una función, PHP NO las ve por defecto — hay que traerlas con "global".
    // Esto es por seguridad: cada función tiene su propio "scope" (ámbito de variables).
    global $appName, $appSubtitle, $currentYear;

    // 1. Obtener los datos
    require $basePath . '/includes/data.php';

    // 2. Preparar los datos para la vista
    // Estas variables estarán disponibles dentro de la vista gracias al scope de PHP:
    // cuando haces include/require dentro de una función, el archivo incluido
    // tiene acceso a las variables locales de esa función.
    $totalTasks = countTotalTasks($tasks);
    $completedTasks = countCompletedTasks($tasks);
    $pendingTasks = countPendingTasks($tasks);

    // 3. Cargar la vista (el HTML)
    // La vista tiene acceso a: $basePath, $appName, $appSubtitle, $currentYear,
    // $tasks, $totalTasks, $completedTasks, $pendingTasks
    require $basePath . '/app/views/tasks/index.php';
}
