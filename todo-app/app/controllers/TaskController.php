<?php
/**
 * Fase 4 — Commit 12: Formularios y $_POST
 *
 * Conceptos nuevos:
 *   - $_POST: array con datos enviados por formularios con method="POST"
 *   - $_GET: array con parámetros de la URL (?action=edit&id=3)
 *   - $_SERVER['REQUEST_METHOD']: indica si es GET o POST
 *   - header('Location: ...'): redirige al navegador a otra URL
 *   - exit: detiene la ejecución de PHP (obligatorio después de un redirect)
 *
 * ¿Por qué GET y POST?
 *   - GET: para OBTENER/MOSTRAR datos (listar, ver formulario)
 *   - POST: para ENVIAR/MODIFICAR datos (crear, editar, eliminar)
 *   Regla: nunca modifiques datos con GET. Un enlace podría ejecutar la acción
 *   sin que el usuario lo sepa (ej. un bot siguiendo enlaces).
 *
 * Patrón POST-Redirect-GET:
 *   1. El usuario envía un formulario (POST)
 *   2. El servidor procesa los datos y redirige (header Location)
 *   3. El navegador hace un GET a la nueva URL
 *   Esto evita que al refrescar la página se reenvíe el formulario.
 */

/**
 * Acción: listar todas las tareas.
 */
function taskIndex(string $basePath): void
{
    global $appName, $appSubtitle, $currentYear;

    $taskModel = new Task();

    $tasks = $taskModel->getAll();
    $totalTasks = $taskModel->countTotal();
    $completedTasks = $taskModel->countCompleted();
    $pendingTasks = $taskModel->countPending();

    require $basePath . '/app/views/tasks/index.php';
}

/**
 * Acción: crear una nueva tarea.
 *
 * Si la petición es GET: muestra el formulario vacío.
 * Si la petición es POST: procesa los datos y crea la tarea.
 */
function taskCreate(string $basePath): void
{
    global $appName, $appSubtitle, $currentYear;

    // $_SERVER['REQUEST_METHOD'] nos dice si el navegador hizo GET o POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // El usuario envió el formulario.
        // $_POST contiene los datos: $_POST['title'], $_POST['description']
        // Los nombres coinciden con el atributo "name" de los inputs del formulario.
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';

        // Crear la tarea en la base de datos
        $taskModel = new Task();
        $taskModel->create($title, $description);

        // Redirigir al listado (patrón POST-Redirect-GET)
        // header() envía una cabecera HTTP al navegador.
        // "Location:" le dice al navegador que vaya a esa URL.
        header('Location: /');
        exit; // SIEMPRE poner exit después de un redirect
    }

    // Si llegamos aquí, es un GET → mostrar el formulario
    require $basePath . '/app/views/tasks/create.php';
}

/**
 * Acción: editar una tarea existente.
 *
 * GET: muestra el formulario con los datos actuales de la tarea.
 * POST: guarda los cambios.
 */
function taskEdit(string $basePath): void
{
    global $appName, $appSubtitle, $currentYear;

    // Obtenemos el id de la URL: ?action=edit&id=3
    // (int) convierte a entero para asegurar que es un número válido
    $id = (int) ($_GET['id'] ?? 0);

    $taskModel = new Task();

    // Buscamos la tarea. Si no existe, redirigimos al listado.
    $task = $taskModel->findById($id);
    if ($task === false) {
        header('Location: /');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';

        $taskModel->update($id, $title, $description);

        header('Location: /');
        exit;
    }

    // GET → mostrar formulario con datos actuales
    require $basePath . '/app/views/tasks/edit.php';
}

/**
 * Acción: eliminar una tarea.
 *
 * Solo acepta POST — nunca eliminamos datos con GET.
 */
function taskDelete(): void
{
    // Solo procesamos si es POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = (int) ($_POST['id'] ?? 0);

        $taskModel = new Task();
        $taskModel->delete($id);
    }

    header('Location: /');
    exit;
}

/**
 * Acción: cambiar el estado completado/pendiente de una tarea.
 *
 * Solo acepta POST.
 */
function taskToggle(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = (int) ($_POST['id'] ?? 0);
        // isset() verifica si la clave existe en el array.
        // Si el checkbox está marcado, envía su valor. Si no, no envía nada.
        $completed = isset($_POST['completed']);

        $taskModel = new Task();
        $taskModel->toggleComplete($id, $completed);
    }

    header('Location: /');
    exit;
}
