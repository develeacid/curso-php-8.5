<?php
/**
 * Vista: listado de tareas.
 *
 * Variables disponibles (preparadas por el controlador):
 *   $tasks, $totalTasks, $completedTasks, $pendingTasks
 *   $appName, $appSubtitle, $currentYear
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
            <!--
                Menú hamburguesa — Checkbox Hack
                El <input checkbox> está FUERA de .header__top pero dentro del mismo padre.
                Esto es necesario para que el selector ~ (general sibling) funcione:
                  .nav-toggle:checked ~ .header__top .header__user

                El selector ~ solo funciona entre HERMANOS (mismo padre).
                Por eso el checkbox y .header__top deben ser hijos directos del mismo div.
            -->
            <input type="checkbox" id="menuToggle" class="nav-toggle">
            <div class="header__top">
                <h1 class="header__title"><?= $appName ?></h1>
                <!-- Label como botón hamburguesa: for="menuToggle" activa el checkbox oculto -->
                <label for="menuToggle" class="nav-toggle__btn" aria-label="Abrir menú">
                    <span class="nav-toggle__icon"></span>
                </label>
                <div class="header__user">
                    <button id="themeToggle" class="theme-toggle" aria-label="Cambiar tema">
                        <span class="theme-toggle__icon">☀️</span>
                    </button>
                    <span>Hola, <?= $_SESSION['user_name'] ?? 'Usuario' ?></span>
                    <a href="?action=logout" class="btn btn--small">Cerrar sesión</a>
                </div>
            </div>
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

        <!-- Toolbar: búsqueda, filtros y acciones -->
        <section class="toolbar">
            <div class="toolbar__search">
                <input
                    type="text"
                    id="searchInput"
                    class="task-form__input"
                    placeholder="Buscar tareas..."
                >
            </div>
            <div class="toolbar__actions">
                <!-- Filtros -->
                <div class="filters">
                    <button class="filters__btn filters__btn--active" data-filter="all">Todas</button>
                    <button class="filters__btn" data-filter="pending">Pendientes</button>
                    <button class="filters__btn" data-filter="completed">Completadas</button>
                </div>
                <a href="?action=create" class="btn btn--primary">Nueva tarea</a>
            </div>
        </section>

        <!-- Ordenamiento -->
        <div class="sort-bar">
            <span class="sort-bar__label">Ordenar:</span>
            <button class="sort-bar__btn" data-sort="title">Título</button>
            <button class="sort-bar__btn" data-sort="date">Fecha</button>
        </div>

        <!-- Lista de tareas -->
        <section class="task-list" id="taskList">
            <?php foreach ($tasks as $task): ?>
            <article
                class="task-item<?php if ($task['completed']): ?> task-item--completed<?php endif; ?>"
                data-title="<?= strtolower($task['title']) ?>"
                data-date="<?= $task['created_at'] ?>"
            >
                <div class="task-item__check">
                    <!--
                        Formulario para cambiar estado completado/pendiente.
                        Cada checkbox es un mini-formulario que hace POST a ?action=toggle.
                        El campo hidden "id" envía el id de la tarea.
                        El campo hidden "completed" se envía solo si el checkbox está marcado
                        (comportamiento estándar de HTML: checkboxes no marcados no envían nada).
                    -->
                    <form method="POST" action="?action=toggle">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= $task['id'] ?>">
                        <input
                            type="checkbox"
                            id="task<?= $task['id'] ?>"
                            class="task-item__checkbox"
                            name="completed"
                            <?= $task['completed'] ? 'checked' : '' ?>
                            onchange="this.form.submit()"
                        >
                        <label for="task<?= $task['id'] ?>" class="task-item__checkmark"></label>
                    </form>
                </div>
                <div class="task-item__content">
                    <h3 class="task-item__title"><?= $task['title'] ?></h3>
                    <p class="task-item__description"><?= $task['description'] ?></p>
                    <div class="task-item__meta">
                        <span class="task-item__date"><?= $task['created_at'] ?></span>
                        <!-- Badge con pseudo-elemento ::before (punto de color) -->
                        <?php if ($task['completed']): ?>
                        <span class="badge badge--completed">Completada</span>
                        <?php else: ?>
                        <span class="badge badge--pending">Pendiente</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="task-item__actions">
                    <!-- data-tooltip: el CSS usa attr() para leer este valor -->
                    <a href="?action=edit&id=<?= $task['id'] ?>" class="btn btn--small btn--edit" data-tooltip="Editar tarea">Editar</a>

                    <form method="POST" action="?action=delete" style="display:inline;">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= $task['id'] ?>">
                        <button type="submit" class="btn btn--small btn--danger" data-tooltip="Eliminar tarea"
                            onclick="return confirm('¿Eliminar esta tarea?')">
                            Eliminar
                        </button>
                    </form>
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
