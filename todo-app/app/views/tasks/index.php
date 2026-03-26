<?php
/**
 * Vista: listado de tareas (dashboard).
 *
 * Commit 27 — Ahora se renderiza dentro del layout app (layouts/app.php).
 * Solo contiene el contenido del dashboard: stats, filtros y lista de tareas.
 * El header, footer y scripts los proporciona el layout.
 *
 * Variables disponibles:
 *   $tasks, $totalTasks, $completedTasks, $pendingTasks
 *   $appName, $appSubtitle, $currentYear
 */
?>

<!-- Stats — Grid responsive -->
<section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="bg-surface rounded-lg shadow p-6 text-center border-l-4 border-primary">
        <span class="stats__number block text-3xl font-bold leading-tight"><?= $totalTasks ?></span>
        <span class="text-xs text-text-light uppercase tracking-wider mt-1 block">Total</span>
    </div>
    <div class="bg-surface rounded-lg shadow p-6 text-center border-l-4 border-success">
        <span class="stats__number block text-3xl font-bold leading-tight"><?= $completedTasks ?></span>
        <span class="text-xs text-text-light uppercase tracking-wider mt-1 block">Completadas</span>
    </div>
    <div class="bg-surface rounded-lg shadow p-6 text-center border-l-4 border-warning">
        <span class="stats__number block text-3xl font-bold leading-tight"><?= $pendingTasks ?></span>
        <span class="text-xs text-text-light uppercase tracking-wider mt-1 block">Pendientes</span>
    </div>
</section>

<!-- Toolbar: busqueda + filtros -->
<section class="flex flex-col gap-2">
    <div>
        <input
            type="text"
            id="searchInput"
            class="w-full px-3 py-2.5 border border-border rounded bg-surface text-text text-base font-sans focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-colors"
            placeholder="Buscar tareas..."
        >
    </div>
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2">
        <div class="filters flex flex-wrap gap-2">
            <button class="filters__btn filters__btn--active px-4 py-2 border border-border rounded bg-surface text-text-light text-sm font-medium cursor-pointer transition-all hover:border-primary hover:text-primary" data-filter="all">Todas</button>
            <button class="filters__btn px-4 py-2 border border-border rounded bg-surface text-text-light text-sm font-medium cursor-pointer transition-all hover:border-primary hover:text-primary" data-filter="pending">Pendientes</button>
            <button class="filters__btn px-4 py-2 border border-border rounded bg-surface text-text-light text-sm font-medium cursor-pointer transition-all hover:border-primary hover:text-primary" data-filter="completed">Completadas</button>
        </div>
        <a href="?action=create" class="tw-btn-primary w-full sm:w-auto text-center no-underline">Nueva tarea</a>
    </div>
</section>

<!-- Ordenamiento -->
<div class="flex items-center gap-2 text-sm flex-wrap">
    <span class="text-text-light font-medium">Ordenar:</span>
    <button class="sort-bar__btn bg-transparent border-none text-text-light text-sm font-sans cursor-pointer px-2 py-1 rounded-sm transition-colors hover:text-primary hover:bg-primary-light" data-sort="title">Titulo</button>
    <button class="sort-bar__btn bg-transparent border-none text-text-light text-sm font-sans cursor-pointer px-2 py-1 rounded-sm transition-colors hover:text-primary hover:bg-primary-light" data-sort="date">Fecha</button>
</div>

<!-- Lista de tareas -->
<section class="task-list flex flex-col gap-2" id="taskList">
    <?php foreach ($tasks as $task): ?>
    <article
        class="task-item flex flex-wrap sm:flex-nowrap items-start gap-4 bg-surface rounded-lg p-4 md:px-6 shadow-sm hover:shadow-md hover:-translate-y-px transition-all<?php if ($task['completed']): ?> task-item--completed<?php endif; ?>"
        data-title="<?= strtolower($task['title']) ?>"
        data-date="<?= $task['created_at'] ?>"
    >
        <div class="shrink-0 pt-0.5">
            <form method="POST" action="?action=toggle">
                <?= csrfField() ?>
                <input type="hidden" name="id" value="<?= $task['id'] ?>">
                <input
                    type="checkbox"
                    id="task<?= $task['id'] ?>"
                    class="task-item__checkbox hidden"
                    name="completed"
                    <?= $task['completed'] ? 'checked' : '' ?>
                    onchange="this.form.submit()"
                >
                <label for="task<?= $task['id'] ?>" class="task-item__checkmark block w-5.5 h-5.5 border-2 border-border rounded-full cursor-pointer transition-all hover:border-primary"></label>
            </form>
        </div>
        <div class="flex-1 min-w-0">
            <h3 class="task-item__title text-base font-semibold mb-0.5<?php if ($task['completed']): ?> line-through text-text-light<?php endif; ?>"><?= $task['title'] ?></h3>
            <p class="task-item__description text-sm text-text-light mb-1<?php if ($task['completed']): ?> line-through opacity-60<?php endif; ?>"><?= $task['description'] ?></p>
            <div class="flex items-center gap-2 flex-wrap">
                <span class="text-xs text-text-light opacity-70"><?= $task['created_at'] ?></span>
                <?php if ($task['completed']): ?>
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-success-light text-green-800">
                    <span class="w-1.5 h-1.5 rounded-full bg-success"></span>
                    Completada
                </span>
                <?php else: ?>
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-warning-light text-amber-800">
                    <span class="w-1.5 h-1.5 rounded-full bg-warning"></span>
                    Pendiente
                </span>
                <?php endif; ?>
            </div>
        </div>
        <div class="task-item__actions flex gap-1.5 shrink-0 w-full sm:w-auto justify-end sm:mt-0 mt-2 pt-2 sm:pt-0 border-t sm:border-t-0 border-border">
            <a href="?action=edit&id=<?= $task['id'] ?>" class="inline-flex items-center justify-center px-3 py-1 rounded text-xs font-semibold bg-warning-light text-amber-700 hover:bg-amber-200 transition-colors no-underline" title="Editar tarea">Editar</a>
            <form method="POST" action="?action=delete" class="inline">
                <?= csrfField() ?>
                <input type="hidden" name="id" value="<?= $task['id'] ?>">
                <button type="submit" class="inline-flex items-center justify-center px-3 py-1 rounded text-xs font-semibold bg-danger-light text-red-600 hover:bg-red-200 transition-colors cursor-pointer border-none"
                    onclick="return confirm('¿Eliminar esta tarea?')" title="Eliminar tarea">
                    Eliminar
                </button>
            </form>
        </div>
    </article>
    <?php endforeach; ?>
</section>
