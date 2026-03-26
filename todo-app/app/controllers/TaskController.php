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

// =====================================================================
// Funciones CSRF
// =====================================================================

/**
 * Genera un token CSRF y lo guarda en la sesión.
 *
 * bin2hex(random_bytes(32)) genera un string aleatorio de 64 caracteres hexadecimales.
 * Es criptográficamente seguro — imposible de adivinar.
 *
 * $_SESSION: array que persiste entre peticiones del mismo usuario.
 * Lo que guardemos aquí estará disponible en la siguiente petición.
 *
 * @return string — el token generado
 */
function generateCsrfToken(): string
{
    // Solo generamos un token nuevo si no existe uno en la sesión.
    // Así, múltiples formularios en la misma página comparten el mismo token
    // y no se sobreescriben entre sí.
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verifica que el token enviado por el formulario coincida con el de la sesión.
 *
 * hash_equals() compara strings de forma segura contra timing attacks.
 * (Un atacante no puede deducir el token midiendo el tiempo de respuesta.)
 *
 * @param string $token — el token que vino del formulario ($_POST['csrf_token'])
 * @return bool — true si es válido, false si no
 */
function verifyCsrfToken(string $token): bool
{
    if (!isset($_SESSION['csrf_token'])) {
        return false;
    }
    $valid = hash_equals($_SESSION['csrf_token'], $token);

    // Después de verificar, eliminamos el token para que se genere uno nuevo.
    // Esto previene reúso del token (cada formulario enviado necesita uno fresco).
    unset($_SESSION['csrf_token']);

    return $valid;
}

/**
 * Genera el HTML del campo hidden con el token CSRF.
 *
 * Llamamos a esta función dentro de cada formulario:
 *   <?= csrfField() ?>
 * Genera: <input type="hidden" name="csrf_token" value="abc123...">
 */
function csrfField(): string
{
    $token = generateCsrfToken();
    return '<input type="hidden" name="csrf_token" value="' . $token . '">';
}

// =====================================================================
// Sanitización y validación
// =====================================================================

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

    $taskModel = new Task(currentUserId());

    $tasks = $taskModel->getAll();
    $totalTasks = $taskModel->countTotal();
    $completedTasks = $taskModel->countCompleted();
    $pendingTasks = $taskModel->countPending();

    $pageTitle = $appName . ' - Gestion de Tareas';
    $viewPath = $basePath . '/app/views/tasks/index.php';
    require $basePath . '/app/views/layouts/app.php';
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
        // 0. Verificar token CSRF antes de procesar cualquier dato
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $errors[] = 'Token de seguridad inválido. Intenta de nuevo.';
        } else {
            // 1. Sanitizar
            $title = sanitize($_POST['title'] ?? '');
            $description = sanitize($_POST['description'] ?? '');

            // 2. Validar
            $errors = validateTask($title);

            // 3. Solo guardar si no hay errores
            if (empty($errors)) {
                $taskModel = new Task(currentUserId());
                $taskModel->create($title, $description);

                $_SESSION['flash_message'] = 'Tarea creada correctamente.';
                $_SESSION['flash_type'] = 'success';
                header('Location: /?action=index');
                exit;
            }
        }
    }

    $pageTitle = $appName . ' - Nueva Tarea';
    $viewPath = $basePath . '/app/views/tasks/create.php';
    require $basePath . '/app/views/layouts/app.php';
}

/**
 * Acción: editar una tarea existente.
 */
function taskEdit(string $basePath): void
{
    global $appName, $appSubtitle, $currentYear;

    $id = (int) ($_GET['id'] ?? 0);
    $errors = [];

    $taskModel = new Task(currentUserId());

    $task = $taskModel->findById($id);
    if ($task === false) {
        header('Location: /?action=index');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $errors[] = 'Token de seguridad inválido. Intenta de nuevo.';
        } else {
            $title = sanitize($_POST['title'] ?? '');
            $description = sanitize($_POST['description'] ?? '');

            $errors = validateTask($title);

            if (empty($errors)) {
                $taskModel->update($id, $title, $description);

                $_SESSION['flash_message'] = 'Tarea actualizada correctamente.';
                $_SESSION['flash_type'] = 'success';
                header('Location: /?action=index');
                exit;
            }

            $task['title'] = $title;
            $task['description'] = $description;
        }
    }

    $pageTitle = $appName . ' - Editar Tarea';
    $viewPath = $basePath . '/app/views/tasks/edit.php';
    require $basePath . '/app/views/layouts/app.php';
}

/**
 * Acción: eliminar una tarea.
 */
function taskDelete(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $id = (int) ($_POST['id'] ?? 0);

        $taskModel = new Task(currentUserId());
        $taskModel->delete($id);

        $_SESSION['flash_message'] = 'Tarea eliminada.';
        $_SESSION['flash_type'] = 'info';
    }

    header('Location: /?action=index');
    exit;
}

/**
 * Acción: cambiar el estado completado/pendiente.
 */
function taskToggle(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $id = (int) ($_POST['id'] ?? 0);
        $completed = isset($_POST['completed']);

        $taskModel = new Task(currentUserId());
        $taskModel->toggleComplete($id, $completed);
    }

    header('Location: /?action=index');
    exit;
}
