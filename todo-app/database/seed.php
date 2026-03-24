<?php
/**
 * Seed: insertar datos de ejemplo en la base de datos.
 *
 * Este script es IDEMPOTENTE: puedes ejecutarlo las veces que quieras
 * y siempre deja la base de datos en el mismo estado.
 *
 * Cómo ejecutarlo:
 *   cd todo-app
 *   php database/seed.php
 *
 * Requisitos:
 *   1. MySQL debe estar corriendo
 *   2. La base de datos y tablas deben existir (ejecuta schema.sql primero)
 */

require dirname(__DIR__) . '/config/database.php';

try {
    $pdo = new PDO($dsn, $dbUser, $dbPassword, $dbOptions);
    echo "Conectado a la base de datos.\n";
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage() . "\n");
}

// -- Usuario de desarrollo --
$userEmail = 'ele.leader@gmail.com';
$userName = 'Ele Leader';
$userPassword = 'password';

// Verificar si el usuario ya existe (idempotente)
$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$stmt->execute([$userEmail]);
$existingUser = $stmt->fetch();

if ($existingUser) {
    $userId = (int) $existingUser['id'];
    echo "Usuario '$userEmail' ya existe (id: $userId). Reutilizando.\n";

    // Eliminar sus tareas anteriores para recrearlas
    $pdo->prepare('DELETE FROM tasks WHERE user_id = ?')->execute([$userId]);
    echo "Tareas anteriores del usuario eliminadas.\n";
} else {
    // Crear el usuario con password hasheado
    $hashedPassword = password_hash($userPassword, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
    $stmt->execute([$userName, $userEmail, $hashedPassword]);
    $userId = (int) $pdo->lastInsertId();
    echo "Usuario '$userEmail' creado (id: $userId, password: $userPassword).\n";
}

// -- Tareas de ejemplo --
$tasks = [
    [
        'title' => 'Aprender sintaxis basica de PHP',
        'description' => 'Variables, tipos de datos y operadores',
        'completed' => 1,
    ],
    [
        'title' => 'Estructuras de control',
        'description' => 'Condicionales, bucles y switch',
        'completed' => 1,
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
        'completed' => 1,
    ],
    [
        'title' => 'Implementar autenticación',
        'description' => 'Registro, login, logout y sesiones con PHP',
        'completed' => 0,
    ],
    [
        'title' => 'Diseñar la interfaz con CSS',
        'description' => 'Box model, flexbox, grid y componentes visuales',
        'completed' => 0,
    ],
    [
        'title' => 'Añadir interactividad con JavaScript',
        'description' => 'DOM, eventos, animaciones y filtros dinámicos',
        'completed' => 0,
    ],
];

$stmt = $pdo->prepare('INSERT INTO tasks (user_id, title, description, completed) VALUES (?, ?, ?, ?)');

foreach ($tasks as $task) {
    $stmt->execute([
        $userId,
        $task['title'],
        $task['description'],
        $task['completed'],
    ]);
}

echo "Se insertaron " . count($tasks) . " tareas para '$userEmail'.\n";
echo "\n¡Seed completado!\n";
echo "  Email:    $userEmail\n";
echo "  Password: $userPassword\n";
