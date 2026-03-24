<?php
/**
 * Fase 1 — Commit 2: Variables y tipos de datos
 *
 * Conceptos: variables, strings, integers, booleans, arrays asociativos
 *
 * En PHP las variables empiezan con $ y no necesitan declarar tipo.
 * Un array asociativo es como un diccionario: clave => valor.
 */

// -- Configuración de la página --
$appName = 'Todo App';
$appSubtitle = 'Gestiona tus tareas de forma sencilla';
$currentYear = 2026;

// -- Datos de las tareas (arrays asociativos) --
$task1 = [
    'id' => 1,
    'title' => 'Aprender sintaxis basica de PHP',
    'description' => 'Variables, tipos de datos y operadores',
    'date' => '2026-03-24',
    'completed' => false,
];

$task2 = [
    'id' => 2,
    'title' => 'Estructuras de control',
    'description' => 'Condicionales, bucles y switch',
    'date' => '2026-03-24',
    'completed' => false,
];

$task3 = [
    'id' => 3,
    'title' => 'Instalar PHP y configurar entorno',
    'description' => 'Descargar PHP 8.5 y configurar PATH',
    'date' => '2026-03-23',
    'completed' => true,
];

$task4 = [
    'id' => 4,
    'title' => 'Crear repositorio del proyecto',
    'description' => 'Inicializar Git y estructura de carpetas',
    'date' => '2026-03-22',
    'completed' => true,
];

$task5 = [
    'id' => 5,
    'title' => 'Conectar a base de datos MySQL',
    'description' => 'Configurar PDO y crear tablas',
    'date' => '2026-03-25',
    'completed' => false,
];

// -- Estadísticas (integers) --
$totalTasks = 5;
$completedTasks = 2;
$pendingTasks = 3;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $appName ?> - Gestión de Tareas</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <h1 class="header__title"><?= $appName ?></h1>
            <p class="header__subtitle"><?= $appSubtitle ?></p>
        </div>
    </header>

    <main class="container main">
        <!-- Estadísticas -->
        <section class="stats">
            <div class="stats__card">
                <span class="stats__number"><?= $totalTasks ?></span>
                <span class="stats__label">Total</span>
            </div>
            <div class="stats__card stats__card--success">
                <span class="stats__number"><?= $completedTasks ?></span>
                <span class="stats__label">Completadas</span>
            </div>
            <div class="stats__card stats__card--warning">
                <span class="stats__number"><?= $pendingTasks ?></span>
                <span class="stats__label">Pendientes</span>
            </div>
        </section>

        <!-- Formulario de nueva tarea -->
        <section class="task-form">
            <h2 class="task-form__title">Nueva tarea</h2>
            <form id="taskForm" class="task-form__form">
                <div class="task-form__group">
                    <label for="taskTitle" class="task-form__label">Titulo</label>
                    <input
                        type="text"
                        id="taskTitle"
                        class="task-form__input"
                        placeholder="Escribe una nueva tarea..."
                        required
                    >
                </div>
                <div class="task-form__group">
                    <label for="taskDescription" class="task-form__label">Descripcion</label>
                    <textarea
                        id="taskDescription"
                        class="task-form__textarea"
                        placeholder="Descripcion opcional..."
                        rows="3"
                    ></textarea>
                </div>
                <button type="submit" class="btn btn--primary">Agregar tarea</button>
            </form>
        </section>

        <!-- Filtros -->
        <section class="filters">
            <button class="filters__btn filters__btn--active" data-filter="all">Todas</button>
            <button class="filters__btn" data-filter="pending">Pendientes</button>
            <button class="filters__btn" data-filter="completed">Completadas</button>
        </section>

        <!-- Lista de tareas -->
        <section class="task-list" id="taskList">
            <article class="task-item">
                <div class="task-item__check">
                    <input type="checkbox" id="task<?= $task1['id'] ?>" class="task-item__checkbox">
                    <label for="task<?= $task1['id'] ?>" class="task-item__checkmark"></label>
                </div>
                <div class="task-item__content">
                    <h3 class="task-item__title"><?= $task1['title'] ?></h3>
                    <p class="task-item__description"><?= $task1['description'] ?></p>
                    <span class="task-item__date"><?= $task1['date'] ?></span>
                </div>
                <div class="task-item__actions">
                    <button class="btn btn--small btn--edit" title="Editar">Editar</button>
                    <button class="btn btn--small btn--danger" title="Eliminar">Eliminar</button>
                </div>
            </article>

            <article class="task-item">
                <div class="task-item__check">
                    <input type="checkbox" id="task<?= $task2['id'] ?>" class="task-item__checkbox">
                    <label for="task<?= $task2['id'] ?>" class="task-item__checkmark"></label>
                </div>
                <div class="task-item__content">
                    <h3 class="task-item__title"><?= $task2['title'] ?></h3>
                    <p class="task-item__description"><?= $task2['description'] ?></p>
                    <span class="task-item__date"><?= $task2['date'] ?></span>
                </div>
                <div class="task-item__actions">
                    <button class="btn btn--small btn--edit" title="Editar">Editar</button>
                    <button class="btn btn--small btn--danger" title="Eliminar">Eliminar</button>
                </div>
            </article>

            <article class="task-item task-item--completed">
                <div class="task-item__check">
                    <input type="checkbox" id="task<?= $task3['id'] ?>" class="task-item__checkbox" checked>
                    <label for="task<?= $task3['id'] ?>" class="task-item__checkmark"></label>
                </div>
                <div class="task-item__content">
                    <h3 class="task-item__title"><?= $task3['title'] ?></h3>
                    <p class="task-item__description"><?= $task3['description'] ?></p>
                    <span class="task-item__date"><?= $task3['date'] ?></span>
                </div>
                <div class="task-item__actions">
                    <button class="btn btn--small btn--edit" title="Editar">Editar</button>
                    <button class="btn btn--small btn--danger" title="Eliminar">Eliminar</button>
                </div>
            </article>

            <article class="task-item task-item--completed">
                <div class="task-item__check">
                    <input type="checkbox" id="task<?= $task4['id'] ?>" class="task-item__checkbox" checked>
                    <label for="task<?= $task4['id'] ?>" class="task-item__checkmark"></label>
                </div>
                <div class="task-item__content">
                    <h3 class="task-item__title"><?= $task4['title'] ?></h3>
                    <p class="task-item__description"><?= $task4['description'] ?></p>
                    <span class="task-item__date"><?= $task4['date'] ?></span>
                </div>
                <div class="task-item__actions">
                    <button class="btn btn--small btn--edit" title="Editar">Editar</button>
                    <button class="btn btn--small btn--danger" title="Eliminar">Eliminar</button>
                </div>
            </article>

            <article class="task-item">
                <div class="task-item__check">
                    <input type="checkbox" id="task<?= $task5['id'] ?>" class="task-item__checkbox">
                    <label for="task<?= $task5['id'] ?>" class="task-item__checkmark"></label>
                </div>
                <div class="task-item__content">
                    <h3 class="task-item__title"><?= $task5['title'] ?></h3>
                    <p class="task-item__description"><?= $task5['description'] ?></p>
                    <span class="task-item__date"><?= $task5['date'] ?></span>
                </div>
                <div class="task-item__actions">
                    <button class="btn btn--small btn--edit" title="Editar">Editar</button>
                    <button class="btn btn--small btn--danger" title="Eliminar">Eliminar</button>
                </div>
            </article>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; <?= $currentYear ?> Todo App — Curso PHP 8.5</p>
        </div>
    </footer>

    <script src="js/app.js"></script>
</body>
</html>
