<?php
/**
 * Vista: listado de tareas.
 *
 * ¿Qué es una Vista?
 * Es el archivo que genera el HTML que ve el usuario.
 * La vista NO toma decisiones ni procesa datos — eso lo hace el controlador.
 * La vista solo MUESTRA los datos que el controlador le preparó.
 *
 * Variables disponibles (las preparó el controlador):
 *   $tasks          — array con todas las tareas
 *   $totalTasks     — número total de tareas
 *   $completedTasks — número de tareas completadas
 *   $pendingTasks   — número de tareas pendientes
 *   $appName        — nombre de la aplicación
 *   $appSubtitle    — subtítulo
 *   $currentYear    — año actual
 *
 * Antes: el HTML y la lógica estaban mezclados en un solo archivo.
 * Ahora: el controlador prepara los datos, la vista solo los presenta.
 */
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
                    <span class="task-item__date"><?= $task['created_at'] ?></span>
                </div>
                <div class="task-item__actions">
                    <button class="btn btn--small btn--edit" title="Editar">Editar</button>
                    <button class="btn btn--small btn--danger" title="Eliminar">Eliminar</button>
                </div>
            </article>
            <?php endforeach; ?>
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
