/**
 * Commit 29 — app.js: solo funcionalidades que NO migran a Alpine.
 *
 * MIGRADO A ALPINE (commits 28-29):
 *   - Filtros → x-data + @click + x-show
 *   - Busqueda → x-model + x-show
 *   - Dark mode → x-data + @click en layout
 *   - Ordenamiento → @click + sort() en x-data
 *   - Confirmacion eliminar → modal con x-show + x-transition
 *   - Notificaciones toast → flash messages + x-data + setTimeout
 *
 * SE QUEDA EN JS VANILLA (aqui):
 *   - Contador animado (requestAnimationFrame)
 *   - Animaciones stagger (CSS custom properties + classList)
 *   - Swipe para eliminar en mobile (touch events)
 *   - Pull-to-refresh (touch events)
 *   - ResizeObserver (API del navegador)
 *   - matchMedia para responsive JS
 *
 * ¿Por que estas cosas no migran a Alpine?
 * Alpine es excelente para interactividad declarativa (mostrar/ocultar,
 * toggle estados, formularios). Pero no esta disenado para:
 *   - Animaciones frame-by-frame (requestAnimationFrame)
 *   - Touch gestures complejos (swipe con umbral + feedback visual)
 *   - APIs del navegador (ResizeObserver, IntersectionObserver)
 * Para eso, JS vanilla es la herramienta correcta.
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
