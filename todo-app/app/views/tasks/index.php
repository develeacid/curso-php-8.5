<?php
/**
 * Vista: listado de tareas (dashboard).
 *
 * Commit 34 — Tailwind theme avanzado
 *
 * Nuevos conceptos en este commit:
 *
 *   @plugin: plugin custom que anade componentes y variantes
 *   badge / badge-success: componentes del plugin para etiquetas
 *   form-input / form-label: componentes del plugin para formularios
 *   tw-btn-secondary / tw-btn-danger: botones centralizados con @apply
 *   scrollbar-thin: utilidad del plugin para scrollbars estilizadas
 *
 * ¿Que cambio respecto a commits anteriores?
 *   - Badges: de 90+ caracteres inline a "badge badge-success" (plugin)
 *   - Inputs: de 10+ utilidades a "form-input" (plugin)
 *   - Labels: de 3 utilidades a "form-label" (plugin)
 *   - Botones: tw-btn-secondary y tw-btn-danger centralizados
 *
 * El principio: DRY (Don't Repeat Yourself)
 *   Si un patron se repite 3+ veces, extraelo a un componente.
 *   Mejor en un plugin que en @apply si tiene variaciones.
 *
 * Variables disponibles:
 *   $tasks, $totalTasks, $completedTasks, $pendingTasks
 *   $appName, $appSubtitle, $currentYear
 */
?>

<!-- Stats -->
<!--
    Stats con animacion hover (stats__card-animated).
    Commit 33: al pasar el mouse, la card se eleva ligeramente.
    Combinado con el contador animado del app.js.
-->
<section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="stats__card-animated bg-surface rounded-lg shadow p-6 text-center border-l-4 border-primary cursor-default">
        <span class="stats__number block text-3xl font-bold leading-tight"><?= $totalTasks ?></span>
        <span class="text-xs text-text-light uppercase tracking-wider mt-1 block">Total</span>
    </div>
    <div class="stats__card-animated bg-surface rounded-lg shadow p-6 text-center border-l-4 border-success cursor-default">
        <span class="stats__number block text-3xl font-bold leading-tight"><?= $completedTasks ?></span>
        <span class="text-xs text-text-light uppercase tracking-wider mt-1 block">Completadas</span>
    </div>
    <div class="stats__card-animated bg-surface rounded-lg shadow p-6 text-center border-l-4 border-warning cursor-default">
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
    },

    // -- Modal de creacion rapida (Commit 31) --
    showQuickCreate: false,
    quickTitle: '',
    quickDescription: '',

    // -- Menu contextual (Commit 31) --
    contextMenu: { show: false, x: 0, y: 0, taskId: null, taskTitle: '' },

    openContextMenu(event, id, title) {
        event.preventDefault();
        this.contextMenu = {
            show: true,
            x: event.clientX,
            y: event.clientY,
            taskId: id,
            taskTitle: title
        };
    },

    closeContextMenu() {
        this.contextMenu.show = false;
    }
}">
    <!-- Toolbar: busqueda + filtros -->
    <section class="flex flex-col gap-2">
        <div>
            <!--
                Input de busqueda con form-input del plugin (Commit 34).

                ANTES (10 utilidades inline):
                  class="w-full px-3 py-2.5 border border-border rounded
                         bg-surface text-text text-base font-sans
                         focus:outline-none focus:border-primary
                         focus:ring-2 focus:ring-primary/15 transition-colors"

                DESPUES (1 componente del plugin):
                  class="form-input"

                form-input centraliza: padding, borde, fondo, color, tipografia,
                focus ring, placeholder y transiciones.
                Si quieres cambiar el estilo de TODOS los inputs,
                editas el plugin una sola vez.
            -->
            <input
                type="text"
                x-model="search"
                class="form-input"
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
            <!--
                Boton de creacion rapida: abre un modal sin navegar.

                ANTES: <a href="?action=create"> → navega a otra pagina
                DESPUÉS: @click="showQuickCreate = true" → modal inline

                Mantenemos el enlace a la pagina completa como alternativa
                (por si el usuario quiere mas espacio para escribir).
            -->
            <button @click="showQuickCreate = true"
                    class="tw-btn-primary w-full sm:w-auto text-center">
                Nueva tarea
            </button>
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

    <!--
        Skeleton loading: placeholder visible mientras Alpine se inicializa.

        ¿Como funciona?
        - Sin Alpine (primer instante): el skeleton es visible, las tareas NO
        - Con Alpine (despues de cargar): el skeleton desaparece, las tareas SI

        Usamos x-show="false" que Alpine evalua al inicializarse.
        ANTES de Alpine: x-show no existe → el div es visible (skeleton se ve).
        DESPUÉS de Alpine: x-show="false" → el div se oculta.

        Es una tecnica sutil: el skeleton se ve solo durante la carga
        del JS (~100-300ms). En conexiones rapidas casi no se nota,
        pero en conexiones lentas da feedback visual de que algo viene.
    -->
    <div x-data x-show="false" class="flex flex-col gap-2 mt-2">
        <div class="skeleton h-20 rounded-lg"></div>
        <div class="skeleton h-20 rounded-lg"></div>
        <div class="skeleton h-20 rounded-lg"></div>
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
            @contextmenu="openContextMenu($event, <?= $task['id'] ?>, '<?= addslashes($task['title']) ?>')"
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
                    <!--
                        Badges del plugin custom (Commit 34).

                        ANTES (inline — 90+ caracteres por badge):
                          <span class="inline-flex items-center gap-1 px-2.5 py-0.5
                                       rounded-full text-xs font-semibold
                                       bg-success-light text-green-800">

                        DESPUES (plugin — semantico y reutilizable):
                          <span class="badge badge-success">

                        El plugin define la familia completa:
                          badge       → estructura base (inline-flex, rounded, font)
                          badge-success → colores de exito (fondo verde claro, texto verde)
                          badge-warning → colores de aviso (fondo amarillo, texto ambar)
                          badge-dot   → el puntito de color dentro del badge

                        ¿Ventajas?
                        1. Menos codigo en el HTML (legibilidad)
                        2. Un solo lugar para cambiar el estilo (mantenibilidad)
                        3. Dark mode automatico (el plugin usa tokens del @theme)
                    -->
                    <?php if ($task['completed']): ?>
                    <span class="badge badge-success">
                        <span class="badge-dot bg-success"></span>
                        Completada
                    </span>
                    <?php else: ?>
                    <span class="badge badge-warning">
                        <span class="badge-dot bg-warning"></span>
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
            <!--
                Botones con componentes @apply (Commit 34).
                tw-btn-secondary y tw-btn-danger centralizan los estilos.
            -->
            <div class="flex gap-2 justify-end">
                <button @click="closeDeleteModal()"
                        class="tw-btn-secondary">
                    Cancelar
                </button>
                <button @click="confirmDelete()"
                        class="tw-btn-danger">
                    Eliminar
                </button>
            </div>
        </div>
    </div>

    <!--
        Menu contextual (click derecho).

        Commit 31 — ¿Qué es un menu contextual?
        El menu que aparece al hacer click derecho sobre un elemento.
        En apps web, podemos reemplazar el menu nativo del navegador
        con nuestro propio menu personalizado.

        ¿Como funciona?
        1. @contextmenu en cada tarea captura el click derecho
        2. event.preventDefault() evita que aparezca el menu del navegador
        3. Guardamos las coordenadas del mouse (event.clientX/Y)
        4. Mostramos nuestro menu en esas coordenadas con position: fixed

        position: fixed + top/left con coordenadas del mouse:
        El menu aparece EXACTAMENTE donde el usuario hizo click derecho.

        @click.outside: cierra el menu al hacer click en cualquier otro lugar.
        @contextmenu.outside: cierra si haces click derecho en otro lugar.
    -->
    <div x-show="contextMenu.show"
         @click.outside="closeContextMenu()"
         @contextmenu.outside="closeContextMenu()"
         @keydown.escape.window="closeContextMenu()"
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed z-50 bg-surface border border-border rounded-lg shadow-lg py-1 w-44"
         :style="'top: ' + contextMenu.y + 'px; left: ' + contextMenu.x + 'px'"
         style="display: none;">
        <a :href="'?action=edit&id=' + contextMenu.taskId"
           class="flex items-center gap-2 px-3 py-2 text-sm text-text-light hover:bg-bg hover:text-text transition-colors no-underline">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/>
            </svg>
            Editar
        </a>
        <button @click="openDeleteModal(contextMenu.taskId, contextMenu.taskTitle); closeContextMenu()"
                class="flex items-center gap-2 px-3 py-2 text-sm text-danger hover:bg-danger-light transition-colors w-full bg-transparent border-none cursor-pointer text-left">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
            </svg>
            Eliminar
        </button>
    </div>

    <!--
        Modal de creacion rapida.

        ¿Por que un modal en vez de navegar a otra pagina?
        - Mas rapido: no hay carga de pagina
        - El usuario no pierde el contexto (sigue viendo sus tareas)
        - Ideal para crear tareas simples (solo titulo)
        - Para tareas con mas detalle, el enlace al formulario completo sigue disponible

        Este modal envia un formulario POST normal (no AJAX).
        Funciona exactamente igual que el formulario de crear — solo que
        esta "flotando" encima del dashboard en vez de en otra pagina.
    -->
    <div x-show="showQuickCreate"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @keydown.escape.window="showQuickCreate = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         style="display: none;">
        <div @click.self="showQuickCreate = false" class="absolute inset-0 bg-black/50"></div>
        <div x-show="showQuickCreate"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="relative z-10 bg-surface rounded-lg shadow-lg p-6 w-full max-w-md">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-text">Creacion rapida</h3>
                <button @click="showQuickCreate = false"
                        class="text-text-light hover:text-text transition-colors bg-transparent border-none cursor-pointer p-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form method="POST" action="?action=create" class="flex flex-col gap-4">
                <?= csrfField() ?>
                <!--
                    Formulario con form-input y form-label del plugin.

                    ANTES: cada input tenia 10+ utilidades repetidas.
                    DESPUES: form-input centraliza el estilo,
                    form-textarea agrega resize y min-height.
                -->
                <div class="flex flex-col gap-1">
                    <label for="quick-title" class="form-label">Titulo</label>
                    <input
                        type="text"
                        id="quick-title"
                        name="title"
                        x-model="quickTitle"
                        class="form-input"
                        placeholder="¿Que necesitas hacer?"
                        required
                    >
                </div>
                <div class="flex flex-col gap-1">
                    <label for="quick-desc" class="form-label">Descripcion <span class="font-normal text-text-light">(opcional)</span></label>
                    <textarea
                        id="quick-desc"
                        name="description"
                        x-model="quickDescription"
                        class="form-input form-textarea"
                        placeholder="Detalles adicionales..."
                        rows="2"
                    ></textarea>
                </div>
                <div class="flex items-center justify-between pt-1">
                    <a href="?action=create" class="text-xs text-text-light hover:text-primary transition-colors no-underline">Formulario completo →</a>
                    <div class="flex gap-2">
                        <button type="button" @click="showQuickCreate = false"
                                class="tw-btn-secondary">
                            Cancelar
                        </button>
                        <button type="submit"
                                class="tw-btn-primary">
                            Crear
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
