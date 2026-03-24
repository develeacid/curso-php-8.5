<?php
/**
 * Fase 2 — Commit 8: Modelos
 *
 * ¿Qué cambió respecto al commit anterior?
 *
 * Antes:
 *   - Usábamos funciones sueltas (countTotalTasks, filterTasks...)
 *   - Los datos venían de un archivo separado (data.php)
 *   - Necesitábamos "global" para acceder a variables de configuración
 *
 * Ahora:
 *   - Usamos la clase Task (el Modelo) que agrupa datos + lógica
 *   - Creamos un objeto con: $taskModel = new Task()
 *   - Llamamos métodos del objeto: $taskModel->getAll(), $taskModel->countTotal()
 *   - Ya no necesitamos data.php ni functions.php para las tareas
 */

/**
 * Acción: listar todas las tareas.
 *
 * @param string $basePath — ruta raíz del proyecto
 */
function taskIndex(string $basePath): void
{
    // Traemos las variables de configuración al scope de esta función
    global $appName, $appSubtitle, $currentYear;

    // Creamos una instancia del modelo Task.
    // "new Task()" ejecuta el constructor, que carga los datos internamente.
    // Ya no necesitamos require de data.php — el modelo gestiona sus propios datos.
    $taskModel = new Task();

    // Obtenemos los datos llamando a los métodos del modelo.
    // Nota la sintaxis: $objeto->método()
    // El operador -> accede a propiedades y métodos de un objeto.
    $tasks = $taskModel->getAll();
    $totalTasks = $taskModel->countTotal();
    $completedTasks = $taskModel->countCompleted();
    $pendingTasks = $taskModel->countPending();

    // Cargamos la vista — las variables definidas aquí estarán disponibles en ella
    require $basePath . '/app/views/tasks/index.php';
}
