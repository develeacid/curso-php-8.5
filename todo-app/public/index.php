<?php
/**
 * Fase 2 — Commit 6: Front Controller
 *
 * Conceptos: punto de entrada único, rutas, separación public vs privado
 *
 * ¿Qué es un Front Controller?
 * Es un único archivo PHP que recibe TODAS las peticiones del navegador.
 * En vez de que el usuario acceda directamente a cada archivo PHP,
 * todo pasa por public/index.php, que decide qué hacer.
 *
 * ¿Por qué?
 * 1. Seguridad: solo la carpeta public/ es accesible desde el navegador.
 *    Los archivos en includes/ (config, funciones, datos) quedan protegidos.
 * 2. Control: podemos decidir qué mostrar según la URL (rutas).
 * 3. Organización: un solo lugar donde se inicializa la aplicación.
 *
 * Estructura actual:
 *   todo-app/
 *   ├── public/          ← Solo esta carpeta es accesible desde el navegador
 *   │   ├── index.php    ← Front Controller (este archivo)
 *   │   ├── css/
 *   │   ├── js/
 *   │   └── images/
 *   └── includes/        ← NO accesible desde el navegador (protegido)
 *       ├── config.php
 *       ├── functions.php
 *       └── data.php
 *
 * Antes: php -S localhost:8000 (servía todo el proyecto)
 * Ahora: php -S localhost:8000 -t public/ (solo sirve la carpeta public/)
 */

// __DIR__ es una constante mágica que contiene la ruta del archivo actual.
// Con dirname(__DIR__) subimos un nivel: de public/ a todo-app/
// Así podemos acceder a includes/ desde public/index.php de forma segura.
$basePath = dirname(__DIR__);

// Cargamos los archivos necesarios usando la ruta base
require $basePath . '/includes/config.php';
require_once $basePath . '/includes/functions.php';
require $basePath . '/includes/data.php';

// -- Estadísticas --
$totalTasks = countTotalTasks($tasks);
$completedTasks = countCompletedTasks($tasks);
$pendingTasks = countPendingTasks($tasks);

// Cargamos la vista (header + contenido + footer)
include $basePath . '/includes/header.php';
?>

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
            <?php foreach ($tasks as $task): ?>
            <article class="task-item<?php if ($task['completed']): ?> task-item--completed<?php endif; ?>">
                <div class="task-item__check">
                    <input
                        type="checkbox"
                        id="task<?= $task['id'] ?>"
                        class="task-item__checkbox"
                        <?= $task['completed'] ? 'checked' : '' ?>
                    >
                    <label for="task<?= $task['id'] ?>" class="task-item__checkmark"></label>
                </div>
                <div class="task-item__content">
                    <h3 class="task-item__title"><?= $task['title'] ?></h3>
                    <p class="task-item__description"><?= $task['description'] ?></p>
                    <span class="task-item__date"><?= $task['date'] ?></span>
                </div>
                <div class="task-item__actions">
                    <button class="btn btn--small btn--edit" title="Editar">Editar</button>
                    <button class="btn btn--small btn--danger" title="Eliminar">Eliminar</button>
                </div>
            </article>
            <?php endforeach; ?>
        </section>
    </main>

<?php include $basePath . '/includes/footer.php'; ?>
