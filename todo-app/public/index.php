<?php
/**
 * Fase 3 — Commit 10: SELECT — datos desde MySQL
 *
 * ¿Qué cambió?
 * El modelo Task ahora lee datos de MySQL en vez de un array hardcodeado.
 * El controlador y la vista NO cambiaron — esa es la ventaja de MVC.
 *
 * Estructura:
 *   todo-app/
 *   ├── app/
 *   │   ├── controllers/TaskController.php  ← Sin cambios
 *   │   ├── models/
 *   │   │   ├── Database.php                ← Conexión PDO (singleton)
 *   │   │   └── Task.php                    ← Ahora usa SELECT en vez de arrays
 *   │   └── views/tasks/index.php           ← Sin cambios
 *   ├── config/
 *   │   └── database.php                    ← Configuración de la BD
 *   ├── includes/
 *   │   └── config.php                      ← Configuración de la app
 *   └── public/
 *       └── index.php                       ← Front Controller (este archivo)
 */

// Ruta base del proyecto
$basePath = dirname(__DIR__);

// Cargar configuración de la app y de la base de datos
require $basePath . '/includes/config.php';

// Cargar modelos y controlador
require_once $basePath . '/app/models/Database.php';
require_once $basePath . '/app/models/Task.php';
require_once $basePath . '/app/controllers/TaskController.php';

// Ejecutar la acción del controlador
// Por ahora solo tenemos una acción: listar tareas.
// En fases posteriores, aquí decidiremos qué acción ejecutar según la URL.
taskIndex($basePath);
