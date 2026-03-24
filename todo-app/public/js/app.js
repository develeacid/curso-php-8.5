/**
 * Todo App — JavaScript
 *
 * Ahora que el CRUD se maneja desde PHP (formularios + $_POST),
 * el JS solo se encarga de funcionalidad del lado del cliente:
 *   - Filtrar tareas visibles (todas, pendientes, completadas)
 */

document.addEventListener('DOMContentLoaded', function () {

    // === Elementos del DOM ===
    var taskList = document.getElementById('taskList');
    var filterButtons = document.querySelectorAll('.filters__btn');

    // === Filtros ===
    filterButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            // Actualizar botón activo
            filterButtons.forEach(function (b) {
                b.classList.remove('filters__btn--active');
            });
            btn.classList.add('filters__btn--active');

            var filter = btn.getAttribute('data-filter');
            filterTasks(filter);
        });
    });

    /**
     * Filtra las tareas visibles según el filtro seleccionado.
     */
    function filterTasks(filter) {
        if (!taskList) return;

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

});
