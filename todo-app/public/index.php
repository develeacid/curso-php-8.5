<?php
/**
 * Fase 4 — Commit 14: Tokens CSRF y sesiones
 *
 * ¿Qué es CSRF (Cross-Site Request Forgery)?
 * Un ataque donde un sitio malicioso hace que tu navegador envíe un formulario
 * a NUESTRA app sin que tú lo sepas. Ejemplo:
 *   1. Estás logueado en Todo App
 *   2. Visitas un sitio malicioso que tiene un formulario oculto
 *   3. Ese formulario hace POST a nuestro ?action=delete&id=1
 *   4. Tu navegador envía la petición con tu sesión activa → tarea eliminada
 *
 * ¿Cómo prevenirlo?
 * Con un token CSRF: un código secreto que solo nuestro formulario conoce.
 *   1. Al mostrar el formulario, generamos un token aleatorio y lo guardamos en la sesión
 *   2. El formulario incluye el token en un campo hidden
 *   3. Al recibir el POST, verificamos que el token coincida con el de la sesión
 *   4. Un sitio externo no puede conocer el token → su POST es rechazado
 *
 * ¿Qué es una sesión?
 * Es un mecanismo para guardar datos del usuario entre peticiones.
 * PHP guarda los datos en el servidor y le da al navegador una cookie (PHPSESSID)
 * para identificar al usuario. session_start() inicia o reanuda la sesión.
 */

// session_start() DEBE ir antes de cualquier salida HTML.
// Inicia la sesión o la reanuda si ya existe una cookie PHPSESSID.
session_start();

// Ruta base del proyecto
$basePath = dirname(__DIR__);

// Cargar configuración
require $basePath . '/includes/config.php';

// Cargar modelos y controladores
require_once $basePath . '/app/models/Database.php';
require_once $basePath . '/app/models/Task.php';
require_once $basePath . '/app/models/User.php';
require_once $basePath . '/app/controllers/TaskController.php';
require_once $basePath . '/app/controllers/AuthController.php';

// -- Enrutador simple --
// Leemos el parámetro "action" de la URL. Si no existe, usamos 'index' por defecto.
// El operador ?? se llama "null coalescing": devuelve el valor de la izquierda
// si existe y no es null, o el de la derecha si no.
$action = $_GET['action'] ?? 'index';

// Ejecutamos la acción correspondiente
switch ($action) {
    // -- Rutas de autenticación (públicas) --
    case 'register':
        authRegister($basePath);
        break;

    case 'login':
        authLogin($basePath);
        break;

    case 'logout':
        authLogout();
        break;

    // -- Rutas de tareas (protegidas: requieren login) --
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
