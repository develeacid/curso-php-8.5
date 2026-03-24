<?php
/**
 * Fase 2 — Commit 8: Modelos (MVC completo)
 *
 * Conceptos: clases, objetos, new, $this, public/private, constructor
 *
 * Ahora tenemos el patrón MVC completo:
 *   - Modelo (app/models/Task.php): clase que gestiona los datos y la lógica
 *   - Vista (app/views/tasks/index.php): genera el HTML
 *   - Controlador (app/controllers/TaskController.php): orquesta modelo y vista
 *
 * ¿Qué cambió?
 *   - Ya no necesitamos includes/functions.php (la lógica está en el modelo)
 *   - Ya no necesitamos includes/data.php (los datos están en el modelo)
 *   - El modelo agrupa datos + funciones en una sola clase
 *
 * Estructura MVC:
 *   todo-app/
 *   ├── app/
 *   │   ├── controllers/
 *   │   │   └── TaskController.php  ← Controlador (orquesta)
 *   │   ├── models/
 *   │   │   └── Task.php            ← Modelo (datos + lógica)
 *   │   └── views/
 *   │       └── tasks/index.php     ← Vista (HTML)
 *   ├── includes/
 *   │   └── config.php              ← Configuración
 *   └── public/
 *       └── index.php               ← Front Controller (este archivo)
 */

// Ruta base del proyecto
$basePath = dirname(__DIR__);

// Cargar configuración
require $basePath . '/includes/config.php';

// Cargar el modelo y el controlador
require_once $basePath . '/app/models/Task.php';
require_once $basePath . '/app/controllers/TaskController.php';

// Ejecutar la acción del controlador
// Por ahora solo tenemos una acción: listar tareas.
// En fases posteriores, aquí decidiremos qué acción ejecutar según la URL.
taskIndex($basePath);
