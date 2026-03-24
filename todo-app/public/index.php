<?php
/**
 * Fase 2 — Commit 7: Controladores y Vistas
 *
 * Conceptos: MVC (Modelo-Vista-Controlador), separación de responsabilidades
 *
 * Antes: public/index.php hacía TODO (cargar datos, calcular, mostrar HTML).
 * Ahora: public/index.php solo inicializa y delega al controlador.
 *
 * Flujo de una petición:
 *   1. El navegador pide http://localhost:8000/
 *   2. public/index.php (este archivo) recibe la petición
 *   3. Carga la configuración y las funciones necesarias
 *   4. Llama al controlador: taskIndex()
 *   5. El controlador prepara los datos y carga la vista
 *   6. La vista genera el HTML completo que ve el usuario
 *
 * Estructura MVC:
 *   todo-app/
 *   ├── app/
 *   │   ├── controllers/
 *   │   │   └── TaskController.php  ← Lógica (prepara datos)
 *   │   └── views/
 *   │       └── tasks/index.php     ← Vista (genera el HTML)
 *   ├── includes/
 *   │   ├── config.php              ← Configuración
 *   │   ├── functions.php           ← Funciones reutilizables
 *   │   └── data.php                ← Datos (fuente estática)
 *   └── public/
 *       └── index.php               ← Front Controller (este archivo)
 */

// Ruta base del proyecto
$basePath = dirname(__DIR__);

// Cargar configuración y funciones
require $basePath . '/includes/config.php';
require_once $basePath . '/includes/functions.php';

// Cargar el controlador de tareas
require_once $basePath . '/app/controllers/TaskController.php';

// Ejecutar la acción del controlador
// Por ahora solo tenemos una acción: listar tareas.
// En fases posteriores, aquí decidiremos qué acción ejecutar según la URL.
taskIndex($basePath);
