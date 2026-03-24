<?php
/**
 * Fase 1 — Commit 5: Includes (require / include)
 *
 * Conceptos: require, require_once, include, organización en archivos
 *
 * Antes todo el código estaba en un solo archivo (index.php).
 * Ahora separamos en archivos con responsabilidades claras:
 *
 *   includes/config.php    → Configuración (variables globales)
 *   includes/functions.php → Funciones reutilizables
 *   includes/data.php      → Datos de las tareas
 *   includes/header.php    → HTML del <head> y <header>
 *   includes/footer.php    → HTML del <footer> y cierre de </body>
 *
 * index.php ahora es el "orquestador": carga lo que necesita y
 * solo contiene el HTML del contenido principal.
 */

// require: carga un archivo. Si no existe, lanza error FATAL y se detiene.
// Usamos require para archivos sin los cuales la app no puede funcionar.
require 'includes/config.php';

// require_once: igual que require, pero si ya fue cargado, no lo carga de nuevo.
// Ideal para archivos con funciones o clases (evita "Cannot redeclare function").
require_once 'includes/functions.php';

// Cargamos los datos de las tareas
require 'includes/data.php';

// -- Estadísticas --
$totalTasks = countTotalTasks($tasks);
$completedTasks = countCompletedTasks($tasks);
$pendingTasks = countPendingTasks($tasks);

// include: carga un archivo. Si no existe, lanza WARNING pero sigue ejecutando.
// Usamos include para partes de la vista: si el header falla, al menos
// el resto de la página intenta renderizarse.
include 'includes/header.php';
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

<?php include 'includes/footer.php'; ?>
