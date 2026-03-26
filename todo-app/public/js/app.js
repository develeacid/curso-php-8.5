/**
 * Commit 28 — app.js: funcionalidades que complementan a Alpine.js
 *
 * ¿Qué se queda aquí y qué migró a Alpine?
 *
 * MIGRADO A ALPINE (ya no está aquí):
 *   - Filtros (todas/pendientes/completadas) → x-data + @click + x-show
 *   - Búsqueda en tiempo real → x-model + x-show
 *   - Dark mode toggle → x-data + @click en el layout
 *
 * SE QUEDA EN JS VANILLA (aún aquí):
 *   - Contador animado (requestAnimationFrame — Alpine no tiene equivalente)
 *   - Animaciones stagger de entrada (manipulación directa del DOM)
 *   - Ordenamiento de tareas (reordena nodos del DOM)
 *   - Animación de salida al eliminar (CSS animation + form.submit)
 *   - Smooth scroll al crear tarea
 *   - Swipe para eliminar en mobile (touch events)
 *   - Pull-to-refresh (touch events)
 *   - ResizeObserver (API del navegador, no tiene equivalente en Alpine)
 *
 * En el Commit 29 migraremos más cosas (sort, confirmación de eliminar).
 * Algunas cosas (touch events, ResizeObserver) se quedan en JS vanilla
 * porque Alpine no está diseñado para eso.
 */

document.addEventListener('DOMContentLoaded', function () {

    var taskList = document.getElementById('taskList');
    var statNumbers = document.querySelectorAll('.stats__number');

    // ================================================================
    // Contador animado
    // ================================================================

    function animateCounter(element, target, duration) {
        var startTime = null;

        function step(currentTime) {
            if (!startTime) startTime = currentTime;
            var progress = Math.min((currentTime - startTime) / duration, 1);
            element.textContent = Math.floor(progress * target);
            if (progress < 1) {
                requestAnimationFrame(step);
            }
        }

        requestAnimationFrame(step);
    }

    // ================================================================
    // Animaciones de entrada (stagger)
    // ================================================================

    function animateStagger(selector, animationClass, baseDelay) {
        var elements = document.querySelectorAll(selector);
        elements.forEach(function (el, index) {
            el.style.setProperty('--delay', (index * baseDelay) + 'ms');
            el.classList.add(animationClass);
        });
    }

    animateStagger('.task-item', 'animate-slide-in', 50);

    statNumbers.forEach(function (el) {
        var target = parseInt(el.textContent, 10);
        if (!isNaN(target) && target > 0) {
            el.textContent = '0';
            animateCounter(el, target, 600);
        }
    });

    // ================================================================
    // Ordenar tareas (se queda en JS vanilla)
    // ================================================================

    var sortState = { field: null, asc: true };

    document.querySelectorAll('[data-sort]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var field = this.dataset.sort;

            if (sortState.field === field) {
                sortState.asc = !sortState.asc;
            } else {
                sortState.field = field;
                sortState.asc = true;
            }

            sortTasks(field, sortState.asc);

            document.querySelectorAll('[data-sort]').forEach(function (b) {
                b.classList.remove('sort--active', 'sort--asc', 'sort--desc');
            });
            this.classList.add('sort--active', sortState.asc ? 'sort--asc' : 'sort--desc');
        });
    });

    function sortTasks(field, ascending) {
        if (!taskList) return;
        var tasks = Array.from(taskList.children);

        tasks.sort(function (a, b) {
            var valA = a.dataset[field] || '';
            var valB = b.dataset[field] || '';
            var result = valA.localeCompare(valB);
            return ascending ? result : -result;
        });

        tasks.forEach(function (task) {
            taskList.appendChild(task);
        });
    }

    // ================================================================
    // Animación de salida al eliminar
    // ================================================================

    if (taskList) {
        taskList.addEventListener('submit', function (event) {
            var form = event.target;
            if (form.action && form.action.includes('action=delete')) {
                event.preventDefault();
                var taskItem = form.closest('.task-item');
                if (taskItem) {
                    taskItem.classList.add('animate-slide-out');
                    taskItem.addEventListener('animationend', function () {
                        form.submit();
                    }, { once: true });
                } else {
                    form.submit();
                }
            }
        });
    }

    // ================================================================
    // Smooth scroll al crear tarea
    // ================================================================

    var params = new URLSearchParams(window.location.search);
    if (params.has('created') && taskList && taskList.firstElementChild) {
        taskList.firstElementChild.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
        var newTask = taskList.firstElementChild;
        newTask.style.setProperty('--delay', '0ms');
        newTask.classList.add('animate-scale-in');
    }

    // ================================================================
    // JS Responsive — matchMedia()
    // ================================================================

    var breakpoints = {
        sm: window.matchMedia('(min-width: 480px)'),
        md: window.matchMedia('(min-width: 768px)'),
        lg: window.matchMedia('(min-width: 1024px)')
    };

    function isMobile() {
        return !breakpoints.sm.matches;
    }

    function updateAnimationSpeed() {
        var duration = isMobile() ? '150ms' : '300ms';
        document.documentElement.style.setProperty('--transition-slow', duration);
    }

    updateAnimationSpeed();
    breakpoints.sm.addEventListener('change', updateAnimationSpeed);

    // ================================================================
    // Touch Events — Swipe para eliminar tareas
    // ================================================================

    var SWIPE_THRESHOLD = 80;

    if (taskList) {
        var touchStartX = 0;
        var touchStartY = 0;
        var swipingTask = null;

        taskList.addEventListener('touchstart', function (e) {
            if (e.touches.length !== 1) return;
            var taskItem = e.target.closest('.task-item');
            if (!taskItem) return;
            touchStartX = e.touches[0].clientX;
            touchStartY = e.touches[0].clientY;
            swipingTask = taskItem;
        }, { passive: true });

        taskList.addEventListener('touchmove', function (e) {
            if (!swipingTask || e.touches.length !== 1) return;
            var deltaX = e.touches[0].clientX - touchStartX;
            var deltaY = e.touches[0].clientY - touchStartY;

            if (Math.abs(deltaY) > Math.abs(deltaX)) {
                swipingTask.style.transform = '';
                swipingTask.style.opacity = '';
                return;
            }

            if (deltaX >= 0) {
                swipingTask.style.transform = '';
                swipingTask.style.opacity = '';
                return;
            }

            e.preventDefault();
            swipingTask.style.transform = 'translateX(' + deltaX + 'px)';
            swipingTask.style.opacity = Math.max(0.3, 1 - Math.abs(deltaX) / 300);
            swipingTask.style.transition = 'none';
        }, { passive: false });

        taskList.addEventListener('touchend', function (e) {
            if (!swipingTask) return;
            var deltaX = e.changedTouches[0].clientX - touchStartX;

            if (deltaX < -SWIPE_THRESHOLD) {
                swipingTask.style.transition = 'transform 250ms ease-out, opacity 250ms ease-out';
                swipingTask.style.transform = 'translateX(-100%)';
                swipingTask.style.opacity = '0';

                var deleteForm = swipingTask.querySelector('form[action*="delete"]');
                var taskRef = swipingTask;

                taskRef.addEventListener('transitionend', function () {
                    if (deleteForm) deleteForm.submit();
                }, { once: true });
            } else {
                swipingTask.style.transition = 'transform 200ms ease-out, opacity 200ms ease-out';
                swipingTask.style.transform = '';
                swipingTask.style.opacity = '';
            }

            swipingTask = null;
        }, { passive: true });
    }

    // ================================================================
    // Pull-to-Refresh visual
    // ================================================================

    var pullIndicator = document.createElement('div');
    pullIndicator.className = 'pull-indicator';
    pullIndicator.innerHTML = '<span class="pull-indicator__arrow">↓</span><span class="pull-indicator__text">Suelta para actualizar</span>';
    document.body.insertBefore(pullIndicator, document.body.firstChild);

    var pullStartY = 0;
    var isPulling = false;
    var PULL_THRESHOLD = 80;

    document.addEventListener('touchstart', function (e) {
        if (window.scrollY === 0 && e.touches.length === 1) {
            pullStartY = e.touches[0].clientY;
            isPulling = true;
        }
    }, { passive: true });

    document.addEventListener('touchmove', function (e) {
        if (!isPulling) return;
        var deltaY = e.touches[0].clientY - pullStartY;

        if (deltaY < 0) {
            isPulling = false;
            return;
        }

        var progress = Math.min(deltaY / PULL_THRESHOLD, 1);
        var indicatorHeight = Math.min(deltaY * 0.4, 60);

        pullIndicator.style.height = indicatorHeight + 'px';
        pullIndicator.style.opacity = progress;

        var arrow = pullIndicator.querySelector('.pull-indicator__arrow');
        if (arrow) arrow.style.transform = progress >= 1 ? 'rotate(180deg)' : '';

        var text = pullIndicator.querySelector('.pull-indicator__text');
        if (text) text.textContent = progress >= 1 ? 'Suelta para actualizar' : 'Arrastra para actualizar';
    }, { passive: true });

    document.addEventListener('touchend', function () {
        if (!isPulling) {
            pullIndicator.style.height = '0';
            pullIndicator.style.opacity = '0';
            return;
        }

        var indicatorHeight = parseInt(pullIndicator.style.height, 10) || 0;

        if (indicatorHeight >= 50) {
            pullIndicator.querySelector('.pull-indicator__text').textContent = 'Actualizando...';
            pullIndicator.querySelector('.pull-indicator__arrow').style.animation = 'spin 0.6s linear infinite';
            setTimeout(function () { location.reload(); }, 500);
        } else {
            pullIndicator.style.height = '0';
            pullIndicator.style.opacity = '0';
        }

        isPulling = false;
    }, { passive: true });

    // ================================================================
    // ResizeObserver
    // ================================================================

    if (taskList && typeof ResizeObserver !== 'undefined') {
        var taskListObserver = new ResizeObserver(function (entries) {
            entries.forEach(function (entry) {
                var width = entry.contentRect.width;
                if (width < 400) {
                    entry.target.classList.add('task-list--compact');
                } else {
                    entry.target.classList.remove('task-list--compact');
                }
            });
        });

        taskListObserver.observe(taskList);
    }

});
