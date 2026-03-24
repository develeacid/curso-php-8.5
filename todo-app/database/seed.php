<?php
/**
 * Fase 3 — Seed: insertar datos de ejemplo en la base de datos.
 *
 * ¿Qué es un seed?
 * Es un script que llena la base de datos con datos iniciales para desarrollo.
 * Así no tienes que insertar tareas manualmente cada vez que recreas la BD.
 *
 * Cómo ejecutarlo:
 *   cd todo-app
 *   php database/seed.php
 *
 * Requisitos:
 *   1. MySQL debe estar corriendo
 *   2. La base de datos y tabla deben existir (ejecuta schema.sql primero)
 */

// Cargamos la configuración de la base de datos
require dirname(__DIR__) . '/config/database.php';

// Conectamos a la base de datos
try {
    $pdo = new PDO($dsn, $dbUser, $dbPassword, $dbOptions);
    echo "Conectado a la base de datos.\n";
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage() . "\n");
}

// Vaciar la tabla antes de insertar (para poder ejecutar el seed varias veces)
$pdo->exec('TRUNCATE TABLE tasks');
echo "Tabla tasks vaciada.\n";

// Datos de ejemplo
$tasks = [
    [
        'title' => 'Aprender sintaxis basica de PHP',
        'description' => 'Variables, tipos de datos y operadores',
        'completed' => 0,
    ],
    [
        'title' => 'Estructuras de control',
        'description' => 'Condicionales, bucles y switch',
        'completed' => 0,
    ],
    [
        'title' => 'Instalar PHP y configurar entorno',
        'description' => 'Descargar PHP 8.5 y configurar PATH',
        'completed' => 1,
    ],
    [
        'title' => 'Crear repositorio del proyecto',
        'description' => 'Inicializar Git y estructura de carpetas',
        'completed' => 1,
    ],
    [
        'title' => 'Conectar a base de datos MySQL',
        'description' => 'Configurar PDO y crear tablas',
        'completed' => 0,
    ],
];

// Prepared statement: la query se prepara UNA vez y se ejecuta N veces.
// Los ? son placeholders: PDO los reemplaza de forma segura (previene SQL injection).
$stmt = $pdo->prepare('INSERT INTO tasks (title, description, completed) VALUES (?, ?, ?)');

foreach ($tasks as $task) {
    // execute() reemplaza los ? por los valores del array, en orden.
    $stmt->execute([
        $task['title'],
        $task['description'],
        $task['completed'],
    ]);
}

echo "Se insertaron " . count($tasks) . " tareas de ejemplo.\n";
echo "¡Seed completado!\n";
