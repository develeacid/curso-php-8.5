<?php
/**
 * Fase 4 — Commit 12: Formularios y rutas
 *
 * Conceptos: $_GET, $_POST, $_SERVER, rutas con query string, redirección
 *
 * ¿Cómo sabe PHP qué acción ejecutar?
 * Usamos el query string de la URL para definir "rutas":
 *   - http://localhost:8000/                    → listar tareas
 *   - http://localhost:8000/?action=create      → formulario de crear (GET)
 *   - http://localhost:8000/?action=create      → guardar tarea (POST)
 *   - http://localhost:8000/?action=edit&id=3   → formulario de editar (GET)
 *   - http://localhost:8000/?action=edit&id=3   → guardar cambios (POST)
 *   - http://localhost:8000/?action=delete&id=3 → eliminar tarea (POST)
 *   - http://localhost:8000/?action=toggle&id=3 → cambiar estado (POST)
 *
 * $_GET: array con los parámetros de la URL (después del ?)
 * $_POST: array con los datos enviados por un formulario con method="POST"
 * $_SERVER['REQUEST_METHOD']: indica si la petición es GET o POST
 */

// Ruta base del proyecto
$basePath = dirname(__DIR__);

// Cargar configuración
require $basePath . '/includes/config.php';

// Cargar modelos y controlador
require_once $basePath . '/app/models/Database.php';
require_once $basePath . '/app/models/Task.php';
require_once $basePath . '/app/controllers/TaskController.php';

// -- Enrutador simple --
// Leemos el parámetro "action" de la URL. Si no existe, usamos 'index' por defecto.
// El operador ?? se llama "null coalescing": devuelve el valor de la izquierda
// si existe y no es null, o el de la derecha si no.
$action = $_GET['action'] ?? 'index';

// Ejecutamos la acción correspondiente
switch ($action) {
    case 'create':
        taskCreate($basePath);
        break;

    case 'edit':
        taskEdit($basePath);
        break;

    case 'delete':
        taskDelete();
        break;

    case 'toggle':
        taskToggle();
        break;

    // 'index' o cualquier otra cosa → listar tareas
    default:
        taskIndex($basePath);
        break;
}
