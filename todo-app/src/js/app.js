/**
 * app.js — Funcionalidades JS vanilla (version ES module)
 * ========================================================
 *
 * Commit 35 — Migrado de public/js/app.js a src/js/app.js.
 *
 * ¿Que cambio?
 *
 * ANTES (public/js/app.js — script clasico):
 *   document.addEventListener('DOMContentLoaded', function () {
 *       // todo el codigo aqui dentro
 *       var taskList = ...;
 *   });
 *   → Todo envuelto en DOMContentLoaded
 *   → Variables globales (var)
 *   → No se puede importar/exportar
 *
 * DESPUES (src/js/app.js — ES module):
 *   export function initApp() { ... }
 *   → Exporta una funcion que main.js importa y llama
 *   → Sin DOMContentLoaded (los modulos son defer por defecto)
 *   → Se puede importar funciones individuales si se necesitan
 *
 * ¿Por que los modulos no necesitan DOMContentLoaded?
 * <script type="module"> se ejecuta DESPUES de que el DOM esta listo.
 * Es como si tuvieran "defer" automatico. Asi que cuando initApp() corre,
 * todos los elementos del DOM ya existen.
 *
 * Funcionalidades que se mantienen:
 *   - Contador animado (requestAnimationFrame)
 *   - Animaciones stagger (CSS custom properties + classList)
 *   - Swipe para eliminar en mobile (touch events)
 *   - Pull-to-refresh (touch events)
 *   - ResizeObserver (API del navegador)
 *   - matchMedia para responsive JS
 */

// ================================================================
// Contador animado
// ================================================================

function animateCounter(element, target, duration) {
    let startTime = null;

    function step(currentTime) {
        if (!startTime) startTime = currentTime;
        const progress = Math.min((currentTime - startTime) / duration, 1);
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
    const elements = document.querySelectorAll(selector);
    elements.forEach(function (el, index) {
        el.style.setProperty('--delay', (index * baseDelay) + 'ms');
        el.classList.add(animationClass);
    });
}

// ================================================================
// JS Responsive — matchMedia()
// ================================================================

const breakpoints = {
    sm: window.matchMedia('(min-width: 480px)'),
    md: window.matchMedia('(min-width: 768px)'),
    lg: window.matchMedia('(min-width: 1024px)')
};

function isMobile() {
    return !breakpoints.sm.matches;
}

function updateAnimationSpeed() {
    const duration = isMobile() ? '150ms' : '300ms';
    document.documentElement.style.setProperty('--transition-slow', duration);
}

// ================================================================
// Touch Events — Swipe para eliminar tareas
// ================================================================

function initSwipeToDelete(taskList) {
    const SWIPE_THRESHOLD = 80;
    let touchStartX = 0;
    let touchStartY = 0;
    let swipingTask = null;

    taskList.addEventListener('touchstart', function (e) {
        if (e.touches.length !== 1) return;
        const taskItem = e.target.closest('.task-item');
        if (!taskItem) return;
        touchStartX = e.touches[0].clientX;
        touchStartY = e.touches[0].clientY;
        swipingTask = taskItem;
    }, { passive: true });

    taskList.addEventListener('touchmove', function (e) {
        if (!swipingTask || e.touches.length !== 1) return;
        const deltaX = e.touches[0].clientX - touchStartX;
        const deltaY = e.touches[0].clientY - touchStartY;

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
        const deltaX = e.changedTouches[0].clientX - touchStartX;

        if (deltaX < -SWIPE_THRESHOLD) {
            swipingTask.style.transition = 'transform 250ms ease-out, opacity 250ms ease-out';
            swipingTask.style.transform = 'translateX(-100%)';
            swipingTask.style.opacity = '0';

            const deleteForm = swipingTask.querySelector('form[action*="delete"]');
            const taskRef = swipingTask;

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

function initPullToRefresh() {
    const pullIndicator = document.createElement('div');
    pullIndicator.className = 'pull-indicator';
    pullIndicator.innerHTML = '<span class="pull-indicator__arrow">↓</span><span class="pull-indicator__text">Suelta para actualizar</span>';
    document.body.insertBefore(pullIndicator, document.body.firstChild);

    let pullStartY = 0;
    let isPulling = false;
    const PULL_THRESHOLD = 80;

    document.addEventListener('touchstart', function (e) {
        if (window.scrollY === 0 && e.touches.length === 1) {
            pullStartY = e.touches[0].clientY;
            isPulling = true;
        }
    }, { passive: true });

    document.addEventListener('touchmove', function (e) {
        if (!isPulling) return;
        const deltaY = e.touches[0].clientY - pullStartY;

        if (deltaY < 0) {
            isPulling = false;
            return;
        }

        const progress = Math.min(deltaY / PULL_THRESHOLD, 1);
        const indicatorHeight = Math.min(deltaY * 0.4, 60);

        pullIndicator.style.height = indicatorHeight + 'px';
        pullIndicator.style.opacity = progress;

        const arrow = pullIndicator.querySelector('.pull-indicator__arrow');
        if (arrow) arrow.style.transform = progress >= 1 ? 'rotate(180deg)' : '';

        const text = pullIndicator.querySelector('.pull-indicator__text');
        if (text) text.textContent = progress >= 1 ? 'Suelta para actualizar' : 'Arrastra para actualizar';
    }, { passive: true });

    document.addEventListener('touchend', function () {
        if (!isPulling) {
            pullIndicator.style.height = '0';
            pullIndicator.style.opacity = '0';
            return;
        }

        const indicatorHeight = parseInt(pullIndicator.style.height, 10) || 0;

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
}

// ================================================================
// ResizeObserver
// ================================================================

function initResizeObserver(taskList) {
    if (typeof ResizeObserver === 'undefined') return;

    const taskListObserver = new ResizeObserver(function (entries) {
        entries.forEach(function (entry) {
            const width = entry.contentRect.width;
            if (width < 400) {
                entry.target.classList.add('task-list--compact');
            } else {
                entry.target.classList.remove('task-list--compact');
            }
        });
    });

    taskListObserver.observe(taskList);
}

// ================================================================
// initApp() — Funcion principal exportada
// ================================================================

/**
 * Inicializa todas las funcionalidades JS vanilla.
 *
 * Esta funcion se llama desde main.js DESPUES de Alpine.start().
 * Asi, las animaciones stagger aplican sobre elementos ya renderizados.
 *
 * export: hace que la funcion sea importable desde otros modulos.
 * ANTES: todo era global, cualquier script podia ver cualquier variable.
 * DESPUES: solo lo que exportas es visible. Lo demas queda privado.
 */
export function initApp() {
    const taskList = document.getElementById('taskList');
    const statNumbers = document.querySelectorAll('.stats__number');

    // Stagger de tareas
    animateStagger('.task-item', 'animate-slide-in', 50);

    // Contadores animados
    statNumbers.forEach(function (el) {
        const target = parseInt(el.textContent, 10);
        if (!isNaN(target) && target > 0) {
            el.textContent = '0';
            animateCounter(el, target, 600);
        }
    });

    // Responsive
    updateAnimationSpeed();
    breakpoints.sm.addEventListener('change', updateAnimationSpeed);

    // Touch features
    if (taskList) {
        initSwipeToDelete(taskList);
        initResizeObserver(taskList);
    }

    initPullToRefresh();
}
