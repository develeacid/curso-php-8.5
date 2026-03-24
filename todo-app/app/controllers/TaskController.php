<?php
/**
 * Fase 4 — Commit 13: Validación y sanitización
 *
 * ¿Por qué validar?
 * NUNCA confíes en los datos del usuario. Cualquier dato que venga de $_POST
 * o $_GET puede ser manipulado. Un usuario malintencionado podría:
 *   - Enviar campos vacíos (saltándose el "required" del HTML)
 *   - Enviar texto con etiquetas HTML/JavaScript (<script>alert('hack')</script>)
 *   - Enviar datos demasiado largos o con caracteres especiales
 *
 * La validación del HTML (required, maxlength) es solo UX — se puede saltar.
 * La validación en PHP es la que realmente protege tu aplicación.
 *
 * Conceptos nuevos:
 *   - trim(): elimina espacios al inicio y final de un string
 *   - htmlspecialchars(): convierte caracteres especiales a entidades HTML
 *     "<script>" se convierte en "&lt;script&gt;" — se MUESTRA pero no se EJECUTA
 *   - mb_strlen(): cuenta caracteres (multibyte-safe, funciona con acentos/emojis)
 *   - Errores de validación: se devuelven a la vista para mostrarlos al usuario
 */

/**
 * Sanitiza un string: elimina espacios y convierte caracteres HTML peligrosos.
 *
 * Esta función se aplica a TODOS los datos que vienen del usuario antes de:
 *   1. Validarlos (comprobar que cumplen las reglas)
 *   2. Guardarlos en la BD
 *   3. Mostrarlos en la página
 *
 * htmlspecialchars() previene XSS (Cross-Site Scripting):
 *   Si un usuario escribe <script>alert('hack')</script> como título,
 *   sin htmlspecialchars se ejecutaría el JavaScript en el navegador de otros usuarios.
 *   Con htmlspecialchars se muestra como texto plano: &lt;script&gt;...
 *
 * ENT_QUOTES: convierte también las comillas simples y dobles
 * 'UTF-8': la codificación de caracteres (soporta acentos, ñ, emojis)
 */
function sanitize(string $value): string
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

/**
 * Valida los datos de una tarea.
 *
 * Devuelve un array de errores. Si está vacío, los datos son válidos.
 * Reglas:
 *   - El título es obligatorio y no puede estar vacío
 *   - El título no puede superar 255 caracteres (límite del VARCHAR en la BD)
 *
 * @param string $title — título ya sanitizado
 * @return array — array de mensajes de error (vacío si todo es válido)
 */
function validateTask(string $title): array
{
    $errors = [];

    if ($title === '') {
        $errors[] = 'El título es obligatorio.';
    } elseif (mb_strlen($title) > 255) {
        $errors[] = 'El título no puede superar los 255 caracteres.';
    }

    return $errors;
}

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
 */
function taskCreate(string $basePath): void
{
    global $appName, $appSubtitle, $currentYear;

    // Variables para la vista (formulario vacío por defecto)
    $errors = [];
    $title = '';
    $description = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // 1. Sanitizar: limpiar los datos del usuario
        $title = sanitize($_POST['title'] ?? '');
        $description = sanitize($_POST['description'] ?? '');

        // 2. Validar: comprobar que los datos cumplen las reglas
        $errors = validateTask($title);

        // 3. Solo guardar si no hay errores
        if (empty($errors)) {
            $taskModel = new Task();
            $taskModel->create($title, $description);

            header('Location: /');
            exit;
        }

        // Si hay errores, NO redirigimos.
        // Cargamos la vista de nuevo con los errores y los datos que el usuario escribió,
        // para que no tenga que volver a escribir todo.
    }

    require $basePath . '/app/views/tasks/create.php';
}

/**
 * Acción: editar una tarea existente.
 */
function taskEdit(string $basePath): void
{
    global $appName, $appSubtitle, $currentYear;

    $id = (int) ($_GET['id'] ?? 0);
    $errors = [];

    $taskModel = new Task();

    $task = $taskModel->findById($id);
    if ($task === false) {
        header('Location: /');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = sanitize($_POST['title'] ?? '');
        $description = sanitize($_POST['description'] ?? '');

        $errors = validateTask($title);

        if (empty($errors)) {
            $taskModel->update($id, $title, $description);

            header('Location: /');
            exit;
        }

        // Si hay errores, mostramos el formulario con los datos enviados (no los de la BD)
        $task['title'] = $title;
        $task['description'] = $description;
    }

    require $basePath . '/app/views/tasks/edit.php';
}

/**
 * Acción: eliminar una tarea.
 */
function taskDelete(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = (int) ($_POST['id'] ?? 0);

        $taskModel = new Task();
        $taskModel->delete($id);
    }

    header('Location: /');
    exit;
}

/**
 * Acción: cambiar el estado completado/pendiente.
 */
function taskToggle(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = (int) ($_POST['id'] ?? 0);
        $completed = isset($_POST['completed']);

        $taskModel = new Task();
        $taskModel->toggleComplete($id, $completed);
    }

    header('Location: /');
    exit;
}
