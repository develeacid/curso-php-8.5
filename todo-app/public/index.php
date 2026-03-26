<?php
/**
 * Commit 27 — Layout público y landing page
 *
 * ¿Por qué múltiples layouts?
 * Una app real tiene diferentes "marcos" para diferentes páginas:
 *   - Layout público: landing page → nav con logo + botones login/registro
 *   - Layout auth: login/registro → card centrada, sin nav completa
 *   - Layout app: dashboard → header con usuario, contenido protegido
 *
 * Un layout es un archivo PHP que define la estructura HTML común
 * (head, nav, footer) y dentro incluye la vista específica.
 *
 * Flujo:
 *   1. El router determina qué acción ejecutar
 *   2. El controlador prepara los datos y define $viewPath y $pageTitle
 *   3. El controlador hace require del LAYOUT (no de la vista)
 *   4. El layout renderiza el marco y hace require de $viewPath
 *
 * Así, la vista solo contiene el contenido específico de esa página,
 * sin repetir <!DOCTYPE>, <head>, <nav> y <footer> en cada archivo.
 */

session_start();

$basePath = dirname(__DIR__);

require $basePath . '/includes/config.php';

require_once $basePath . '/app/models/Database.php';
require_once $basePath . '/app/models/Task.php';
require_once $basePath . '/app/models/User.php';
require_once $basePath . '/app/controllers/TaskController.php';
require_once $basePath . '/app/controllers/AuthController.php';

$action = $_GET['action'] ?? 'home';

switch ($action) {
    // -- Ruta pública: landing page --
    // Si el usuario ya está logueado, lo mandamos al dashboard.
    // Si no, mostramos la landing page con el layout público.
    case 'home':
        if (isset($_SESSION['user_id'])) {
            header('Location: /?action=index');
            exit;
        }
        $pageTitle = $appName . ' — Organiza tus tareas';
        $viewPath = $basePath . '/app/views/home.php';
        require $basePath . '/app/views/layouts/public.php';
        break;

    // -- Rutas de autenticación (layout auth: card centrada) --
    case 'register':
        authRegister($basePath);
        break;

    case 'login':
        authLogin($basePath);
        break;

    case 'logout':
        authLogout();
        break;

    // -- Rutas de tareas (layout app: header + contenido) --
    case 'index':
        requireAuth();
        taskIndex($basePath);
        break;

    case 'create':
        requireAuth();
        taskCreate($basePath);
        break;

    case 'edit':
        requireAuth();
        taskEdit($basePath);
        break;

    case 'delete':
        requireAuth();
        taskDelete();
        break;

    case 'toggle':
        requireAuth();
        taskToggle();
        break;

    default:
        requireAuth();
        taskIndex($basePath);
        break;
}
