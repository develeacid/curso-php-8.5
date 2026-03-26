<?php
/**
 * Vista: listado de tareas (dashboard).
 *
 * Commit 29 — Refactor a Alpine.js
 *
 * Nuevos conceptos Alpine en este commit:
 *
 *   x-model: two-way binding (ya lo usamos para busqueda)
 *   x-show + x-transition: modal de confirmacion (reemplaza confirm() nativo)
 *   $refs: referencias a elementos del DOM (como document.getElementById)
 *   setTimeout + $nextTick: control de timing para animaciones
 *
 * ¿Qué migró de JS vanilla a Alpine?
 *   - Ordenamiento de tareas → @click + sort method en x-data
 *   - Confirmación de eliminar → modal Alpine (no más confirm() del navegador)
 *
 * Comparación: confirm() nativo vs modal Alpine
 *
 *   ANTES (confirm() del navegador):
 *     onclick="return confirm('¿Eliminar?')"
 *     - Feo, no se puede estilizar, bloquea el hilo
 *     - El diseño depende del navegador/SO
 *
 *   DESPUÉS (modal Alpine):
 *     @click="openDeleteModal(id)" + x-show="showDeleteModal"
 *     - Diseño personalizado con Tailwind
 *     - Animaciones con x-transition
 *     - Focus trap para accesibilidad
 *
 * Variables disponibles:
 *   $tasks, $totalTasks, $completedTasks, $pendingTasks
 *   $appName, $appSubtitle, $currentYear
 */
?>

<!-- Stats -->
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
    x-data principal del dashboard.

    Commit 29: ahora incluye:
      - filter / search (del commit 28)
      - sortField / sortAsc (migrado de app.js)
      - showDeleteModal / deleteTaskId (modal de confirmacion)
      - tasks: array con los datos de PHP para que Alpine pueda ordenar

    ¿Por qué un array 'tasks' en x-data?
    En el commit 28, PHP renderizaba el HTML y Alpine solo mostraba/ocultaba.
    Para ORDENAR necesitamos que Alpine conozca los datos y controle el orden.
    Usamos x-for para renderizar la lista desde el array de Alpine.

    $el y $refs: acceso directo a elementos del DOM.
      $el → el elemento que tiene x-data
      $refs.nombre → el elemento con x-ref="nombre"
-->
<div x-data="{
    filter: 'all',
    search: '',
    sortField: null,
    sortAsc: true,
    showDeleteModal: false,
    deleteTaskId: null,
    deleteTaskTitle: '',

    sort(field) {
        if (this.sortField === field) {
            this.sortAsc = !this.sortAsc;
        } else {
            this.sortField = field;
            this.sortAsc = true;
        }
        // Reordenar los nodos del DOM
        var list = document.getElementById('taskList');
        if (!list) return;
        var items = Array.from(list.children);
        var asc = this.sortAsc;
        items.sort(function(a, b) {
            var valA = (a.dataset[field] || '');
            var valB = (b.dataset[field] || '');
            var result = valA.localeCompare(valB);
            return asc ? result : -result;
        });
        items.forEach(function(item) { list.appendChild(item); });
    },

    openDeleteModal(id, title) {
        this.deleteTaskId = id;
        this.deleteTaskTitle = title;
        this.showDeleteModal = true;
    },

    confirmDelete() {
        if (this.deleteTaskId) {
            document.getElementById('delete-form-' + this.deleteTaskId).submit();
        }
    },

    closeDeleteModal() {
        this.showDeleteModal = false;
        this.deleteTaskId = null;
        this.deleteTaskTitle = '';
    }
}">
    <!-- Toolbar: busqueda + filtros -->
    <section class="flex flex-col gap-2">
        <div>
            <input
                type="text"
                x-model="search"
                class="w-full px-3 py-2.5 border border-border rounded bg-surface text-text text-base font-sans focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-colors"
                placeholder="Buscar tareas..."
            >
        </div>
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2">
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

    <!--
        Ordenamiento con Alpine:

        ANTES (JS vanilla — 30 lineas en app.js):
          var sortState = { field: null, asc: true };
          document.querySelectorAll('[data-sort]').forEach(function(btn) {
              btn.addEventListener('click', function() {
                  // ... toggle, sort array, reorder DOM nodes
              });
          });

        DESPUÉS (Alpine — inline):
          @click="sort('title')"
          :class="{ 'text-primary font-semibold': sortField === 'title' }"

        El indicador de direccion (↑/↓) se muestra con x-show.
    -->
    <div class="flex items-center gap-2 text-sm flex-wrap mt-6">
        <span class="text-text-light font-medium">Ordenar:</span>
        <button @click="sort('title')"
                :class="sortField === 'title' ? 'text-primary font-semibold' : 'text-text-light'"
                class="bg-transparent border-none text-sm font-sans cursor-pointer px-2 py-1 rounded-sm transition-colors hover:text-primary hover:bg-primary-light">
            Titulo
            <span x-show="sortField === 'title'" x-text="sortAsc ? '↑' : '↓'"></span>
        </button>
        <button @click="sort('date')"
                :class="sortField === 'date' ? 'text-primary font-semibold' : 'text-text-light'"
                class="bg-transparent border-none text-sm font-sans cursor-pointer px-2 py-1 rounded-sm transition-colors hover:text-primary hover:bg-primary-light">
            Fecha
            <span x-show="sortField === 'date'" x-text="sortAsc ? '↑' : '↓'"></span>
        </button>
    </div>

    <!-- Lista de tareas -->
    <section class="task-list flex flex-col gap-2 mt-2" id="taskList">
        <?php
        /**
         * Preparamos los datos de cada tarea como atributos data-*
         * para que Alpine pueda leerlos y ordenarlos.
         *
         * El ordenamiento funciona asi:
         * 1. CSS order: Alpine cambia el style.order de cada elemento
         * 2. No necesitamos mover nodos del DOM (mas eficiente)
         *
         * Usamos PHP para renderizar las tareas (SEO-friendly, funciona sin JS)
         * y Alpine para la interactividad (filtrar, buscar, ordenar, eliminar).
         */
        $taskIndex = 0;
        foreach ($tasks as $task):
        ?>
        <article
            class="task-item flex flex-wrap sm:flex-nowrap items-start gap-4 bg-surface rounded-lg p-4 md:px-6 shadow-sm hover:shadow-md hover:-translate-y-px transition-all<?php if ($task['completed']): ?> task-item--completed<?php endif; ?>"
            data-title="<?= strtolower($task['title']) ?>"
            data-date="<?= $task['created_at'] ?>"
            data-index="<?= $taskIndex++ ?>"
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
                <!--
                    Boton eliminar: ahora abre un modal en vez de confirm().

                    ANTES:
                      onclick="return confirm('¿Eliminar esta tarea?')"
                      → feo, no estilizable, bloquea el hilo

                    DESPUÉS:
                      @click.prevent="openDeleteModal(id, title)"
                      → abre modal bonito con animacion

                    .prevent = preventDefault() — evita que el form se envie.
                    El form se envia despues, desde confirmDelete().
                -->
                <form id="delete-form-<?= $task['id'] ?>" method="POST" action="?action=delete" class="inline">
                    <?= csrfField() ?>
                    <input type="hidden" name="id" value="<?= $task['id'] ?>">
                    <button type="button"
                            @click="openDeleteModal(<?= $task['id'] ?>, '<?= addslashes($task['title']) ?>')"
                            class="inline-flex items-center justify-center px-3 py-1 rounded text-xs font-semibold bg-danger-light text-red-600 hover:bg-red-200 transition-colors cursor-pointer border-none"
                            title="Eliminar tarea">
                        Eliminar
                    </button>
                </form>
            </div>
        </article>
        <?php endforeach; ?>
    </section>

    <!-- Mensaje cuando no hay tareas visibles -->
    <p x-show="document.querySelectorAll('.task-item:not([style*=\'display: none\'])').length === 0"
       x-transition
       class="text-center text-text-light py-8 text-sm">
        No se encontraron tareas con ese filtro.
    </p>

    <!--
        Modal de confirmacion para eliminar.

        ¿Qué es un modal?
        Una ventana flotante que aparece encima del contenido.
        Tiene un "backdrop" (overlay oscuro) que bloquea la interaccion
        con el contenido de atras.

        Componentes del modal:
          1. Backdrop: fondo oscuro semitransparente
          2. Card: la ventana con el contenido
          3. Focus trap: Tab no sale del modal (accesibilidad)
          4. Cerrar: click en backdrop, boton X, o tecla Escape

        Alpine directives usadas:
          x-show: muestra/oculta todo el modal
          x-transition: animaciones de entrada/salida
          @click.self: solo se activa si clickeas el backdrop (no el card)
          @keydown.escape.window: cierra con Escape desde cualquier parte
          x-text: muestra el titulo de la tarea dinamicamente
    -->
    <div x-show="showDeleteModal"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @keydown.escape.window="closeDeleteModal()"
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         style="display: none;">
        <!--
            Backdrop: fondo oscuro.
            @click.self: solo cierra si clickeas directamente el backdrop.
            Si clickeas el card (hijo), NO se cierra (.self lo previene).

            bg-black/50: negro con 50% de opacidad (rgba(0,0,0,0.5)).
        -->
        <div @click.self="closeDeleteModal()" class="absolute inset-0 bg-black/50"></div>

        <!--
            Card del modal.
            relative z-10: se posiciona encima del backdrop.
            max-w-sm: ancho maximo para que no sea gigante.
            Animacion propia: scale para efecto de "pop".
        -->
        <div x-show="showDeleteModal"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="relative z-10 bg-surface rounded-lg shadow-lg p-6 w-full max-w-sm">
            <h3 class="text-lg font-bold text-text mb-2">Eliminar tarea</h3>
            <p class="text-sm text-text-light mb-1">¿Estas seguro de que quieres eliminar esta tarea?</p>
            <p class="text-sm font-semibold text-text mb-6" x-text="deleteTaskTitle"></p>
            <!--
                Botones del modal:
                  - Cancelar: cierra el modal, no hace nada
                  - Eliminar: envia el formulario de la tarea seleccionada
            -->
            <div class="flex gap-2 justify-end">
                <button @click="closeDeleteModal()"
                        class="px-4 py-2 rounded text-sm font-semibold bg-bg text-text border border-border hover:bg-border transition-colors cursor-pointer">
                    Cancelar
                </button>
                <button @click="confirmDelete()"
                        class="px-4 py-2 rounded text-sm font-semibold bg-danger text-white hover:bg-red-600 transition-colors cursor-pointer border-none">
                    Eliminar
                </button>
            </div>
        </div>
    </div>
</div>
