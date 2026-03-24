/**
 * Todo App — JavaScript básico
 * Funcionalidad del lado del cliente para la aplicación de tareas.
 */

document.addEventListener('DOMContentLoaded', function () {

    // === Elementos del DOM ===
    const taskForm = document.getElementById('taskForm');
    const taskList = document.getElementById('taskList');
    const filterButtons = document.querySelectorAll('.filters__btn');

    // === Formulario: agregar tarea ===
    taskForm.addEventListener('submit', function (event) {
        event.preventDefault();

        const titleInput = document.getElementById('taskTitle');
        const descriptionInput = document.getElementById('taskDescription');

        const title = titleInput.value.trim();
        const description = descriptionInput.value.trim();

        if (title === '') {
            return;
        }

        const taskItem = createTaskElement(title, description);
        taskList.prepend(taskItem);

        // Limpiar formulario
        taskForm.reset();
        titleInput.focus();

        updateStats();
    });

    // === Delegación de eventos en la lista de tareas ===
    taskList.addEventListener('click', function (event) {
        const target = event.target;

        // Eliminar tarea
        if (target.classList.contains('btn--danger')) {
            const taskItem = target.closest('.task-item');
            if (confirm('¿Estás seguro de que deseas eliminar esta tarea?')) {
                taskItem.remove();
                updateStats();
            }
        }
    });

    // === Checkboxes: marcar como completada ===
    taskList.addEventListener('change', function (event) {
        if (event.target.classList.contains('task-item__checkbox')) {
            const taskItem = event.target.closest('.task-item');
            taskItem.classList.toggle('task-item--completed', event.target.checked);
            updateStats();
        }
    });

    // === Filtros ===
    filterButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            // Actualizar botón activo
            filterButtons.forEach(function (b) {
                b.classList.remove('filters__btn--active');
            });
            btn.classList.add('filters__btn--active');

            const filter = btn.getAttribute('data-filter');
            filterTasks(filter);
        });
    });

    /**
     * Crea el HTML de una nueva tarea.
     */
    function createTaskElement(title, description) {
        const article = document.createElement('article');
        article.className = 'task-item';

        const id = 'task-' + Date.now();
        const today = new Date().toISOString().slice(0, 10);

        article.innerHTML =
            '<div class="task-item__check">' +
                '<input type="checkbox" id="' + id + '" class="task-item__checkbox">' +
                '<label for="' + id + '" class="task-item__checkmark"></label>' +
            '</div>' +
            '<div class="task-item__content">' +
                '<h3 class="task-item__title">' + escapeHtml(title) + '</h3>' +
                '<p class="task-item__description">' + escapeHtml(description) + '</p>' +
                '<span class="task-item__date">' + today + '</span>' +
            '</div>' +
            '<div class="task-item__actions">' +
                '<button class="btn btn--small btn--edit" title="Editar">Editar</button>' +
                '<button class="btn btn--small btn--danger" title="Eliminar">Eliminar</button>' +
            '</div>';

        return article;
    }

    /**
     * Filtra las tareas visibles según el filtro seleccionado.
     */
    function filterTasks(filter) {
        var tasks = taskList.querySelectorAll('.task-item');

        tasks.forEach(function (task) {
            var isCompleted = task.classList.contains('task-item--completed');

            if (filter === 'all') {
                task.style.display = '';
            } else if (filter === 'completed') {
                task.style.display = isCompleted ? '' : 'none';
            } else if (filter === 'pending') {
                task.style.display = isCompleted ? 'none' : '';
            }
        });
    }

    /**
     * Actualiza las estadísticas del dashboard.
     */
    function updateStats() {
        var tasks = taskList.querySelectorAll('.task-item');
        var completed = taskList.querySelectorAll('.task-item--completed');
        var total = tasks.length;
        var completedCount = completed.length;
        var pendingCount = total - completedCount;

        var statNumbers = document.querySelectorAll('.stats__number');
        if (statNumbers.length >= 3) {
            statNumbers[0].textContent = total;
            statNumbers[1].textContent = completedCount;
            statNumbers[2].textContent = pendingCount;
        }
    }

    /**
     * Escapa caracteres HTML para prevenir XSS.
     */
    function escapeHtml(text) {
        var div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

});
