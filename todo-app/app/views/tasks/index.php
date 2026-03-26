<?php
/**
 * Vista: listado de tareas (dashboard).
 *
 * Commit 28 — Setup Alpine.js
 *
 * Esta vista ahora usa Alpine.js para filtros, busqueda y dark mode.
 * Comparamos el "antes" (JS vanilla) con el "despues" (Alpine).
 *
 * ¿Qué cambia con Alpine?
 *
 * ANTES (JS vanilla en app.js — ~80 lineas):
 *   var filterButtons = document.querySelectorAll('.filters__btn');
 *   var searchInput = document.getElementById('searchInput');
 *   filterButtons.forEach(function(btn) {
 *       btn.addEventListener('click', function() {
 *           filterButtons.forEach(b => b.classList.remove('active'));
 *           this.classList.add('active');
 *           var filter = this.dataset.filter;
 *           // ... filtrar tareas manualmente con style.display
 *       });
 *   });
 *   searchInput.addEventListener('input', function() { ... });
 *
 * DESPUÉS (Alpine — directamente en el HTML):
 *   <div x-data="{ filter: 'all', search: '' }">
 *     <input x-model="search">
 *     <button @click="filter = 'all'">Todas</button>
 *     <article x-show="matchesFilter(task) && matchesSearch(task)">
 *
 * La magia: cuando cambias filter o search, Alpine actualiza el DOM
 * automaticamente. No necesitas addEventListener ni style.display.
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

<!--
    x-data: el corazon de Alpine.
    Define un objeto reactivo con el estado del componente.
    Cualquier cambio a estas variables actualiza automaticamente el DOM.

    Estado:
      - filter: 'all' | 'pending' | 'completed'
      - search: string de busqueda (ligado al input con x-model)

    IMPORTANTE: x-data envuelve todo el bloque que necesita reactividad.
    Los elementos FUERA de este div no pueden acceder a filter ni search.
-->
<div x-data="{
    filter: 'all',
    search: ''
}">
    <!-- Toolbar: busqueda + filtros -->
    <section class="flex flex-col gap-2">
        <!--
            x-model: two-way binding (enlace bidireccional).
            Conecta el valor del input con la variable 'search'.

            ANTES (JS vanilla):
              searchInput.addEventListener('input', function() {
                  var query = this.value.toLowerCase().trim();
                  tasks.forEach(function(task) {
                      task.style.display = matches ? '' : 'none';
                  });
              });

            DESPUÉS (Alpine):
              <input x-model="search">
              <article x-show="titulo.includes(search.toLowerCase())">

            Cuando el usuario escribe, 'search' se actualiza automaticamente,
            y todos los x-show que dependen de 'search' se re-evaluan.
        -->
        <div>
            <input
                type="text"
                x-model="search"
                class="w-full px-3 py-2.5 border border-border rounded bg-surface text-text text-base font-sans focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-colors"
                placeholder="Buscar tareas..."
            >
        </div>
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2">
            <!--
                Filtros con Alpine:

                @click="filter = 'all'": al hacer click, cambia la variable filter.

                :class="{ 'bg-primary text-white border-primary': filter === 'all' }":
                  Clases condicionales. Si filter === 'all', aplica esas clases.
                  Es el equivalente de classList.add/remove pero DECLARATIVO.

                ANTES (JS vanilla):
                  filterButtons.forEach(b => b.classList.remove('filters__btn--active'));
                  this.classList.add('filters__btn--active');

                DESPUÉS (Alpine):
                  :class="{ 'bg-primary text-white border-primary': filter === 'all' }"

                No necesitas mantener estado manualmente — Alpine lo hace por ti.
            -->
            <div class="flex flex-wrap gap-2">
                <button @click="filter = 'all'"
                        :class="filter === 'all' ? 'bg-primary text-white border-primary' : 'bg-surface text-text-light border-border hover:border-primary hover:text-primary'"
                        class="px-4 py-2 border rounded text-sm font-medium cursor-pointer transition-all">
                    Todas
                </button>
                <button @click="filter = 'pending'"
                        :class="filter === 'pending' ? 'bg-primary text-white border-primary' : 'bg-surface text-text-light border-border hover:border-primary hover:text-primary'"
                        class="px-4 py-2 border rounded text-sm font-medium cursor-pointer transition-all">
                    Pendientes
                </button>
                <button @click="filter = 'completed'"
                        :class="filter === 'completed' ? 'bg-primary text-white border-primary' : 'bg-surface text-text-light border-border hover:border-primary hover:text-primary'"
                        class="px-4 py-2 border rounded text-sm font-medium cursor-pointer transition-all">
                    Completadas
                </button>
            </div>
            <a href="?action=create" class="tw-btn-primary w-full sm:w-auto text-center no-underline">Nueva tarea</a>
        </div>
    </section>

    <!-- Ordenamiento (se mantiene con JS vanilla en app.js por ahora) -->
    <div class="flex items-center gap-2 text-sm flex-wrap mt-6">
        <span class="text-text-light font-medium">Ordenar:</span>
        <button class="sort-bar__btn bg-transparent border-none text-text-light text-sm font-sans cursor-pointer px-2 py-1 rounded-sm transition-colors hover:text-primary hover:bg-primary-light" data-sort="title">Titulo</button>
        <button class="sort-bar__btn bg-transparent border-none text-text-light text-sm font-sans cursor-pointer px-2 py-1 rounded-sm transition-colors hover:text-primary hover:bg-primary-light" data-sort="date">Fecha</button>
    </div>

    <!--
        Lista de tareas con x-show:

        x-show: muestra u oculta un elemento segun una condicion.
          x-show="true"  → display: [original]
          x-show="false" → display: none

        Es como style.display pero REACTIVO: cuando la condicion cambia,
        el elemento se muestra/oculta automaticamente.

        Combinamos dos condiciones:
          1. Filtro: ¿la tarea coincide con el filtro seleccionado?
          2. Busqueda: ¿el titulo contiene el texto buscado?

        x-transition: anade animacion al mostrar/ocultar.
          Equivale a las transiciones CSS que antes haciamos manualmente.
    -->
    <section class="task-list flex flex-col gap-2 mt-2" id="taskList">
        <?php foreach ($tasks as $task): ?>
        <article
            class="task-item flex flex-wrap sm:flex-nowrap items-start gap-4 bg-surface rounded-lg p-4 md:px-6 shadow-sm hover:shadow-md hover:-translate-y-px transition-all<?php if ($task['completed']): ?> task-item--completed<?php endif; ?>"
            data-title="<?= strtolower($task['title']) ?>"
            data-date="<?= $task['created_at'] ?>"
            x-show="
                (filter === 'all' || (filter === 'completed' && <?= $task['completed'] ? 'true' : 'false' ?>) || (filter === 'pending' && <?= $task['completed'] ? 'false' : 'true' ?>))
                && (search === '' || '<?= strtolower(addslashes($task['title'])) ?>'.includes(search.toLowerCase()))
            "
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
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

    <!--
        Mensaje cuando no hay tareas visibles.
        x-show con un selector: contamos cuántas tareas son visibles.
        Si ninguna coincide con el filtro+busqueda, mostramos este mensaje.
    -->
    <p x-show="document.querySelectorAll('.task-item:not([style*=\'display: none\'])').length === 0"
       x-transition
       class="text-center text-text-light py-8 text-sm">
        No se encontraron tareas con ese filtro.
    </p>
</div>
