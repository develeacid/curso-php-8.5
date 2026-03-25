/**
 * Commit 4 — JS Básico: DOM, eventos y manipulación
 *
 * ¿Qué es el DOM?
 * El DOM (Document Object Model) es la representación en memoria de la página HTML.
 * Cada etiqueta HTML se convierte en un "nodo" que JavaScript puede leer y modificar.
 *
 *   HTML:  <h1 class="title">Hola</h1>
 *   DOM:   Element { tagName: 'H1', className: 'title', textContent: 'Hola' }
 *
 * JavaScript NO modifica el archivo HTML — modifica el DOM en memoria.
 * El navegador renderiza lo que dice el DOM, no el HTML original.
 *
 * Conceptos de este archivo:
 *   - querySelector / querySelectorAll: buscar elementos en el DOM
 *   - classList: añadir/quitar/toggle clases CSS
 *   - addEventListener: escuchar eventos (click, input, etc.)
 *   - Event delegation: un solo listener para muchos elementos
 *   - textContent: cambiar texto de un elemento
 *   - dataset: acceder a atributos data-* desde JS
 */

document.addEventListener('DOMContentLoaded', function () {
    /**
     * DOMContentLoaded se dispara cuando el HTML se ha parseado completamente.
     * Envolvemos todo el código en este evento para asegurarnos de que
     * los elementos del DOM existen antes de intentar accederlos.
     *
     * Si ponemos el <script> al final del <body> (como hacemos),
     * técnicamente no es necesario, pero es una buena práctica.
     */

    // ================================================================
    // Selección de elementos del DOM
    // ================================================================

    /**
     * document.getElementById('id') → busca UN elemento por su id.
     *   Retorna: el elemento o null si no existe.
     *   Es el más rápido pero requiere un id único.
     *
     * document.querySelector('.clase') → busca el PRIMER elemento que coincida.
     *   Acepta cualquier selector CSS: '.clase', '#id', 'tag', '.padre .hijo'
     *   Retorna: el elemento o null.
     *
     * document.querySelectorAll('.clase') → busca TODOS los elementos.
     *   Retorna: un NodeList (similar a un array, se puede recorrer con forEach).
     */
    var taskList = document.getElementById('taskList');
    var filterButtons = document.querySelectorAll('.filters__btn');
    var searchInput = document.getElementById('searchInput');
    var statNumbers = document.querySelectorAll('.stats__number');

    // ================================================================
    // Contador animado
    // ================================================================

    /**
     * Anima los números de las estadísticas contando de 0 al valor real.
     *
     * requestAnimationFrame: le pide al navegador que ejecute la función
     * en el próximo frame de renderizado (~60 veces por segundo).
     * Es más eficiente que setInterval porque se sincroniza con el refresh
     * del monitor y se pausa automáticamente si la pestaña no está visible.
     */
    function animateCounter(element, target, duration) {
        var startTime = null;

        function step(currentTime) {
            // En la primera llamada, guardamos el tiempo de inicio
            if (!startTime) startTime = currentTime;

            // Calculamos cuánto ha pasado (0 a 1)
            var progress = Math.min((currentTime - startTime) / duration, 1);

            // Actualizamos el número mostrado
            // Math.floor redondea hacia abajo para no mostrar decimales
            element.textContent = Math.floor(progress * target);

            // Si no hemos llegado al final, pedimos otro frame
            if (progress < 1) {
                requestAnimationFrame(step);
            }
        }

        requestAnimationFrame(step);
    }

    // ================================================================
    // Animaciones de entrada (stagger)
    // ================================================================

    /**
     * Stagger: cada elemento aparece con un pequeño delay respecto al anterior.
     * Esto crea un efecto de "cascada" que se siente fluido y natural.
     *
     * CSS custom properties (variables) se pueden definir desde JS
     * usando element.style.setProperty('--nombre', valor).
     * Aquí definimos --delay para que cada tarea tenga un delay diferente.
     */
    function animateStagger(selector, animationClass, baseDelay) {
        var elements = document.querySelectorAll(selector);
        elements.forEach(function (el, index) {
            // Cada elemento recibe un delay incremental: 0ms, 50ms, 100ms, 150ms...
            el.style.setProperty('--delay', (index * baseDelay) + 'ms');
            el.classList.add(animationClass);
        });
    }

    // Animar stats cards con scale-in
    animateStagger('.stats__card', 'animate-scale-in', 100);

    // Animar tareas con slide-in escalonado
    animateStagger('.task-item', 'animate-slide-in', 50);

    // Animar cada contador de las estadísticas
    statNumbers.forEach(function (el) {
        /**
         * parseInt() convierte un string a número entero.
         * textContent contiene el texto visible del elemento (sin HTML).
         * El 10 es la base numérica (decimal).
         */
        var target = parseInt(el.textContent, 10);
        if (!isNaN(target) && target > 0) {
            el.textContent = '0';  // Empezar desde 0
            animateCounter(el, target, 600);  // 600ms de animación
        }
    });

    // ================================================================
    // Búsqueda en tiempo real
    // ================================================================

    if (searchInput && taskList) {
        /**
         * addEventListener(evento, función):
         * Registra una función que se ejecuta cada vez que ocurre el evento.
         *
         * Evento 'input': se dispara cada vez que el usuario escribe o borra
         * un carácter en el input. Es mejor que 'keyup' porque también
         * detecta pegar texto, autocompletar, etc.
         */
        searchInput.addEventListener('input', function () {
            /**
             * 'this' dentro de un addEventListener se refiere al elemento
             * que disparó el evento (en este caso, el input de búsqueda).
             *
             * .toLowerCase() convierte a minúsculas para buscar sin importar
             * mayúsculas/minúsculas: "PHP" coincide con "php".
             *
             * .trim() elimina espacios al inicio y final.
             */
            var query = this.value.toLowerCase().trim();

            /**
             * querySelectorAll dentro de un elemento (no document)
             * busca SOLO dentro de ese elemento y sus hijos.
             */
            var tasks = taskList.querySelectorAll('.task-item');

            tasks.forEach(function (task) {
                /**
                 * dataset: accede a los atributos data-* del HTML.
                 *   HTML:  <article data-title="aprender php" data-date="2026-03-24">
                 *   JS:    task.dataset.title → "aprender php"
                 *          task.dataset.date  → "2026-03-24"
                 *
                 * El nombre se convierte de kebab-case a camelCase:
                 *   data-my-value → dataset.myValue
                 */
                var title = task.dataset.title || '';
                var description = task.querySelector('.task-item__description');
                var descText = description ? description.textContent.toLowerCase() : '';

                /**
                 * includes(): verifica si un string contiene otro string.
                 *   'aprender php'.includes('php') → true
                 *   'aprender php'.includes('java') → false
                 */
                var matches = title.includes(query) || descText.includes(query);

                /**
                 * style.display: controla la visibilidad del elemento.
                 *   '' (vacío) → usa el display por defecto (lo muestra)
                 *   'none' → lo oculta completamente
                 */
                task.style.display = matches ? '' : 'none';
            });
        });
    }

    // ================================================================
    // Filtros con Event Delegation
    // ================================================================

    /**
     * Event Delegation: en vez de poner un listener en CADA botón,
     * ponemos UNO SOLO en el contenedor padre.
     *
     * ¿Por qué?
     * 1. Rendimiento: 1 listener vs N listeners
     * 2. Elementos dinámicos: funciona con elementos añadidos después
     * 3. Menos código: un switch en vez de múltiples addEventListener
     *
     * ¿Cómo funciona?
     * Los eventos en el DOM "burbujean" (bubble): cuando haces click en un botón,
     * el evento sube por el DOM: botón → div → section → body → document.
     * El listener en el padre captura el evento y usa event.target para saber
     * en qué elemento específico se hizo click.
     *
     * Sin delegation:
     *   boton1.addEventListener('click', handler);
     *   boton2.addEventListener('click', handler);
     *   boton3.addEventListener('click', handler);
     *
     * Con delegation:
     *   contenedor.addEventListener('click', function(e) {
     *       if (e.target.matches('.boton')) { handler(); }
     *   });
     */
    filterButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            // classList.remove(): quita una clase CSS del elemento
            filterButtons.forEach(function (b) {
                b.classList.remove('filters__btn--active');
            });

            // classList.add(): añade una clase CSS al elemento
            this.classList.add('filters__btn--active');

            /**
             * getAttribute(): lee cualquier atributo HTML del elemento.
             *   <button data-filter="completed"> → getAttribute('data-filter') → 'completed'
             *
             * También se puede acceder con dataset:
             *   this.dataset.filter → 'completed'
             */
            var filter = this.getAttribute('data-filter');
            filterTasks(filter);
        });
    });

    /**
     * Filtra las tareas visibles según el estado.
     *
     * classList.contains(): verifica si un elemento tiene una clase.
     *   element.classList.contains('task-item--completed') → true/false
     */
    function filterTasks(filter) {
        if (!taskList) return;

        var tasks = taskList.querySelectorAll('.task-item');

        tasks.forEach(function (task) {
            var isCompleted = task.classList.contains('task-item--completed');

            switch (filter) {
                case 'completed':
                    task.style.display = isCompleted ? '' : 'none';
                    break;
                case 'pending':
                    task.style.display = isCompleted ? 'none' : '';
                    break;
                default:
                    task.style.display = '';
            }
        });

        // Limpiar búsqueda al cambiar filtro
        if (searchInput) {
            searchInput.value = '';
        }
    }

    // ================================================================
    // Ordenar tareas
    // ================================================================

    /**
     * Ordenar tareas por título o fecha al hacer click en los labels.
     *
     * Usa Array.from() para convertir NodeList a Array (necesario para .sort()).
     *
     * .sort() ordena un array in-place usando una función de comparación:
     *   - Retorna negativo: a va antes que b
     *   - Retorna positivo: b va antes que a
     *   - Retorna 0: no cambia el orden
     *
     * localeCompare(): compara strings respetando el idioma local
     * (maneja acentos, ñ, etc. correctamente).
     */
    var sortState = { field: null, asc: true };

    // Añadir funcionalidad de ordenamiento si existen los botones
    document.querySelectorAll('[data-sort]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var field = this.dataset.sort;

            // Toggle dirección si se hace click en el mismo campo
            if (sortState.field === field) {
                sortState.asc = !sortState.asc;
            } else {
                sortState.field = field;
                sortState.asc = true;
            }

            sortTasks(field, sortState.asc);

            // Actualizar indicador visual
            document.querySelectorAll('[data-sort]').forEach(function (b) {
                b.classList.remove('sort--active', 'sort--asc', 'sort--desc');
            });
            this.classList.add('sort--active', sortState.asc ? 'sort--asc' : 'sort--desc');
        });
    });

    function sortTasks(field, ascending) {
        if (!taskList) return;

        /**
         * Array.from(): convierte un NodeList (no es un array real) a un Array.
         * Necesario porque NodeList no tiene .sort().
         *
         * children: los hijos directos de un elemento (solo elementos, no texto).
         */
        var tasks = Array.from(taskList.children);

        tasks.sort(function (a, b) {
            var valA = a.dataset[field] || '';
            var valB = b.dataset[field] || '';

            /**
             * localeCompare(): compara strings en el idioma del usuario.
             * 'á'.localeCompare('b') → negativo (á va antes de b en español)
             * Es mejor que usar < o > directamente con strings.
             */
            var result = valA.localeCompare(valB);
            return ascending ? result : -result;
        });

        /**
         * appendChild(): mueve un elemento existente al final del padre.
         * Como los nodos ya existen en el DOM, no se duplican — se MUEVEN.
         * Esto reordena visualmente las tareas sin recargar la página.
         */
        tasks.forEach(function (task) {
            taskList.appendChild(task);
        });
    }

    // ================================================================
    // Animación de salida al eliminar
    // ================================================================

    /**
     * Interceptamos el submit de los formularios de eliminación.
     * En vez de enviar el form inmediatamente, primero:
     *   1. Añadimos la clase de animación de salida (slide-out)
     *   2. Esperamos a que la animación termine (evento 'animationend')
     *   3. Enviamos el formulario
     *
     * 'animationend': evento del navegador que se dispara cuando una
     * animación CSS termina. Nos permite sincronizar JS con CSS.
     *
     * { once: true }: opción de addEventListener que auto-elimina el listener
     * después de ejecutarse una vez. Evita que se ejecute múltiples veces.
     *
     * event.preventDefault(): cancela el comportamiento por defecto del evento.
     * Para un submit, el default es enviar el formulario. Lo cancelamos para
     * poder animar primero y enviar después.
     */
    if (taskList) {
        taskList.addEventListener('submit', function (event) {
            var form = event.target;

            // Solo interceptamos formularios de eliminación
            if (form.action && form.action.includes('action=delete')) {
                event.preventDefault();

                // closest() busca el ancestro más cercano que coincida con el selector.
                // Desde el form, subimos hasta encontrar el .task-item que lo contiene.
                var taskItem = form.closest('.task-item');

                if (taskItem) {
                    // Añadimos la animación de salida
                    taskItem.classList.add('animate-slide-out');

                    // Cuando la animación termina, enviamos el formulario
                    taskItem.addEventListener('animationend', function () {
                        form.submit();
                    }, { once: true });  // Se ejecuta solo una vez
                } else {
                    form.submit();
                }
            }
        });
    }

    // ================================================================
    // Smooth scroll al crear tarea
    // ================================================================

    /**
     * URLSearchParams: API para leer los parámetros de la URL.
     *   URL: http://localhost:8000/?created=1
     *   new URLSearchParams(window.location.search).has('created') → true
     *
     * scrollIntoView(): desplaza la página para que un elemento sea visible.
     *   { behavior: 'smooth' } → desplazamiento suave (animado)
     *   { block: 'center' } → centra el elemento verticalmente en la ventana
     */
    var params = new URLSearchParams(window.location.search);
    if (params.has('created') && taskList && taskList.firstElementChild) {
        // Scroll suave hasta la primera tarea (la más reciente)
        taskList.firstElementChild.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });

        // Resaltar brevemente la tarea recién creada
        var newTask = taskList.firstElementChild;
        newTask.style.setProperty('--delay', '0ms');
        newTask.classList.add('animate-scale-in');
    }

    // ================================================================
    // Dark Mode
    // ================================================================

    /**
     * Flujo del dark mode:
     *   1. Al cargar la página, detectamos la preferencia (localStorage > sistema)
     *   2. Aplicamos el tema añadiendo data-theme="dark" al <html>
     *   3. El usuario puede cambiar con el botón toggle
     *   4. Guardamos su elección en localStorage para futuras visitas
     *
     * localStorage: almacenamiento persistente en el navegador (clave-valor).
     *   - localStorage.setItem('clave', 'valor') → guardar
     *   - localStorage.getItem('clave') → leer (devuelve null si no existe)
     *   - Persiste incluso al cerrar el navegador
     *   - Solo almacena strings (no objetos ni números directamente)
     *   - Máximo ~5MB por dominio
     *
     * window.matchMedia(): ejecuta una media query desde JavaScript.
     *   window.matchMedia('(prefers-color-scheme: dark)').matches → true/false
     *   Es como hacer @media (prefers-color-scheme: dark) pero desde JS.
     */

    var themeToggle = document.getElementById('themeToggle');
    var themeIcon = themeToggle ? themeToggle.querySelector('.theme-toggle__icon') : null;

    /**
     * Detectar la preferencia inicial:
     *   1. Si hay valor en localStorage, usarlo (el usuario eligió manualmente)
     *   2. Si no, usar la preferencia del sistema operativo
     */
    function getPreferredTheme() {
        var stored = localStorage.getItem('theme');
        if (stored) return stored;

        // prefers-color-scheme detecta si el SO está en modo oscuro
        var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        return prefersDark ? 'dark' : 'light';
    }

    /**
     * Aplicar el tema al documento.
     *
     * document.documentElement es el elemento <html>.
     * setAttribute() añade o modifica un atributo:
     *   <html data-theme="dark">  ← esto activa las variables CSS oscuras
     */
    function applyTheme(theme) {
        if (theme === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
        } else {
            document.documentElement.removeAttribute('data-theme');
        }

        // Actualizar el ícono del toggle
        if (themeIcon) {
            themeIcon.textContent = theme === 'dark' ? '🌙' : '☀️';
        }
    }

    // Aplicar tema al cargar
    var currentTheme = getPreferredTheme();
    applyTheme(currentTheme);

    // Toggle al hacer click
    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            currentTheme = currentTheme === 'dark' ? 'light' : 'dark';
            applyTheme(currentTheme);
            localStorage.setItem('theme', currentTheme);
        });
    }

    /**
     * Escuchar cambios en la preferencia del sistema.
     *
     * Si el usuario cambia el tema del SO mientras tiene la app abierta,
     * y NO ha elegido manualmente un tema, actualizamos automáticamente.
     */
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function (e) {
        if (!localStorage.getItem('theme')) {
            currentTheme = e.matches ? 'dark' : 'light';
            applyTheme(currentTheme);
        }
    });

    // ================================================================
    // JS Responsive — matchMedia()
    // ================================================================

    /**
     * window.matchMedia(): ejecuta media queries desde JavaScript.
     *
     * ¿Por qué no usar solo CSS media queries?
     * A veces necesitas CAMBIAR COMPORTAMIENTO, no solo estilos:
     *   - Desactivar animaciones en móvil (rendimiento)
     *   - Cambiar la cantidad de elementos visibles
     *   - Activar/desactivar funcionalidades según el dispositivo
     *
     * matchMedia() retorna un MediaQueryList con:
     *   .matches   → boolean: ¿la query coincide ahora mismo?
     *   .addEventListener('change', fn) → se ejecuta cuando cambia
     *
     * Esto es como @media en CSS, pero desde JS:
     *   CSS:  @media (min-width: 768px) { .stats { grid-cols: 3 } }
     *   JS:   matchMedia('(min-width: 768px)').matches → true/false
     *
     * Importante: matchMedia escucha CAMBIOS en tiempo real.
     * Si el usuario redimensiona el navegador o rota el móvil,
     * el callback se ejecuta automáticamente.
     */

    // Definimos los mismos breakpoints que en CSS
    var breakpoints = {
        sm: window.matchMedia('(min-width: 480px)'),
        md: window.matchMedia('(min-width: 768px)'),
        lg: window.matchMedia('(min-width: 1024px)')
    };

    /**
     * isMobile(): función helper que retorna true si estamos en móvil.
     * Usamos esto para activar/desactivar funcionalidades según el viewport.
     */
    function isMobile() {
        return !breakpoints.sm.matches;
    }

    /**
     * Ejemplo práctico: ajustar la duración de las animaciones según el dispositivo.
     * En móvil, las animaciones más cortas dan mejor sensación de rendimiento.
     */
    function updateAnimationSpeed() {
        var duration = isMobile() ? '150ms' : '300ms';
        document.documentElement.style.setProperty('--transition-slow', duration);
    }

    // Ejecutar al cargar
    updateAnimationSpeed();

    // Re-ejecutar cuando cambia el breakpoint
    breakpoints.sm.addEventListener('change', updateAnimationSpeed);

    /**
     * Log visual para desarrollo: muestra el breakpoint actual.
     * En producción eliminaríamos esto, pero es útil para aprender.
     */
    function logBreakpoint() {
        var current = 'xs (< 480px)';
        if (breakpoints.lg.matches) current = 'lg (≥ 1024px)';
        else if (breakpoints.md.matches) current = 'md (≥ 768px)';
        else if (breakpoints.sm.matches) current = 'sm (≥ 480px)';
        console.log('[Responsive] Breakpoint actual:', current);
    }

    logBreakpoint();
    breakpoints.sm.addEventListener('change', logBreakpoint);
    breakpoints.md.addEventListener('change', logBreakpoint);
    breakpoints.lg.addEventListener('change', logBreakpoint);

    // ================================================================
    // Touch Events — Swipe para eliminar tareas
    // ================================================================

    /**
     * Touch Events: eventos específicos para pantallas táctiles.
     *
     * Los eventos de mouse (click, mousedown, mousemove) NO se disparan
     * al tocar una pantalla táctil (aunque el navegador los simula después).
     * Los touch events son más precisos y permiten gestos como swipe, pinch, etc.
     *
     * Eventos principales:
     *   touchstart  → el dedo toca la pantalla (equivale a mousedown)
     *   touchmove   → el dedo se mueve sin levantar (equivale a mousemove)
     *   touchend    → el dedo se levanta (equivale a mouseup)
     *   touchcancel → el sistema cancela el toque (ej: llamada entrante)
     *
     * Cada evento tiene una propiedad .touches que es una lista de dedos:
     *   event.touches[0].clientX → posición X del primer dedo
     *   event.touches[0].clientY → posición Y del primer dedo
     *
     * Diferencia clave con mouse events:
     *   - Mouse: un solo puntero (event.clientX)
     *   - Touch: múltiples dedos (event.touches[0].clientX, touches[1]...)
     *
     * ¿Qué es un Swipe?
     * Un gesto donde el usuario toca, mueve horizontalmente, y levanta.
     * Para detectarlo medimos:
     *   1. Posición X al tocar (touchstart)
     *   2. Posición X al levantar (touchend)
     *   3. Si la diferencia es > umbral → es un swipe
     *   4. Dirección: negativo = izquierda, positivo = derecha
     */

    // Umbral mínimo en píxeles para considerar un movimiento como "swipe"
    var SWIPE_THRESHOLD = 80;

    /**
     * Solo activamos swipe en móvil.
     * En desktop, los usuarios tienen botones visibles — no necesitan gestos.
     *
     * También verificamos 'ontouchstart' in window para saber si el
     * dispositivo soporta touch. Un desktop con pantalla grande
     * no necesita swipe aunque tenga pantalla táctil.
     */
    if (taskList) {
        /**
         * Variables para rastrear el gesto.
         * Las definimos fuera de los handlers porque touchstart
         * las escribe y touchend las lee.
         */
        var touchStartX = 0;
        var touchStartY = 0;
        var swipingTask = null;

        taskList.addEventListener('touchstart', function (e) {
            // Solo procesamos si hay exactamente un dedo
            if (e.touches.length !== 1) return;

            /**
             * closest(): busca el ancestro más cercano que coincida.
             * Desde el punto donde el usuario tocó, subimos hasta
             * encontrar el .task-item que lo contiene.
             */
            var taskItem = e.target.closest('.task-item');
            if (!taskItem) return;

            // Guardamos la posición inicial del dedo
            touchStartX = e.touches[0].clientX;
            touchStartY = e.touches[0].clientY;
            swipingTask = taskItem;
        }, { passive: true });

        /**
         * touchmove: el dedo se mueve.
         * Aquí damos feedback visual moviendo la tarea con el dedo.
         *
         * { passive: false } permite llamar a e.preventDefault().
         * Por defecto, touchmove es "passive" (no se puede cancelar)
         * por rendimiento. Necesitamos preventDefault para evitar
         * que el scroll de la página se active mientras hacemos swipe.
         */
        taskList.addEventListener('touchmove', function (e) {
            if (!swipingTask || e.touches.length !== 1) return;

            var deltaX = e.touches[0].clientX - touchStartX;
            var deltaY = e.touches[0].clientY - touchStartY;

            /**
             * Si el movimiento vertical es mayor que el horizontal,
             * el usuario está haciendo scroll, no swipe.
             * Math.abs() convierte negativo a positivo (valor absoluto).
             */
            if (Math.abs(deltaY) > Math.abs(deltaX)) {
                swipingTask.style.transform = '';
                swipingTask.style.opacity = '';
                return;
            }

            // Solo permitimos swipe hacia la izquierda (deltaX negativo)
            if (deltaX >= 0) {
                swipingTask.style.transform = '';
                swipingTask.style.opacity = '';
                return;
            }

            // Prevenir scroll mientras hacemos swipe horizontal
            e.preventDefault();

            /**
             * Feedback visual: movemos la tarea con el dedo.
             * La opacidad disminuye proporcionalmente al desplazamiento.
             *
             * Math.max(0.3, ...) asegura que nunca sea menos de 0.3
             * (siempre se ve algo, para que el usuario sepa qué está haciendo).
             */
            swipingTask.style.transform = 'translateX(' + deltaX + 'px)';
            swipingTask.style.opacity = Math.max(0.3, 1 - Math.abs(deltaX) / 300);
            swipingTask.style.transition = 'none';  // Desactivar transición durante el arrastre
        }, { passive: false });

        taskList.addEventListener('touchend', function (e) {
            if (!swipingTask) return;

            /**
             * changedTouches: los dedos que se levantaron en este evento.
             * En touchend, .touches está vacío (el dedo ya no toca la pantalla).
             * changedTouches[0] es el dedo que se acaba de levantar.
             */
            var deltaX = e.changedTouches[0].clientX - touchStartX;

            // Si el swipe supera el umbral hacia la izquierda → eliminar
            if (deltaX < -SWIPE_THRESHOLD) {
                // Animar salida
                swipingTask.style.transition = 'transform 250ms ease-out, opacity 250ms ease-out';
                swipingTask.style.transform = 'translateX(-100%)';
                swipingTask.style.opacity = '0';

                // Encontrar y enviar el formulario de delete
                var deleteForm = swipingTask.querySelector('form[action*="delete"]');
                var taskRef = swipingTask;

                taskRef.addEventListener('transitionend', function () {
                    if (deleteForm) {
                        deleteForm.submit();
                    }
                }, { once: true });
            } else {
                // No pasó el umbral: volver a la posición original con animación
                swipingTask.style.transition = 'transform 200ms ease-out, opacity 200ms ease-out';
                swipingTask.style.transform = '';
                swipingTask.style.opacity = '';
            }

            // Limpiar referencia
            swipingTask = null;
        }, { passive: true });
    }

    // ================================================================
    // Pull-to-Refresh visual
    // ================================================================

    /**
     * Pull-to-Refresh: un gesto común en apps móviles.
     * El usuario arrastra hacia abajo desde el tope de la página
     * y al soltar, la página se recarga.
     *
     * Implementamos solo la parte VISUAL (indicador + recarga).
     * Los navegadores modernos ya tienen pull-to-refresh nativo,
     * pero este ejemplo enseña cómo construirlo manualmente.
     *
     * Lógica:
     *   1. Detectar touchstart cuando scroll está en 0 (tope de la página)
     *   2. En touchmove, si arrastra hacia abajo, mostrar indicador
     *   3. En touchend, si superó el umbral, recargar
     *
     * window.scrollY (o pageYOffset): posición de scroll vertical.
     *   scrollY === 0 → estamos en el tope de la página.
     */

    var pullIndicator = document.createElement('div');
    pullIndicator.className = 'pull-indicator';
    pullIndicator.innerHTML = '<span class="pull-indicator__arrow">↓</span><span class="pull-indicator__text">Suelta para actualizar</span>';
    document.body.insertBefore(pullIndicator, document.body.firstChild);

    var pullStartY = 0;
    var isPulling = false;
    var PULL_THRESHOLD = 80;

    document.addEventListener('touchstart', function (e) {
        // Solo activar si estamos en el tope de la página
        if (window.scrollY === 0 && e.touches.length === 1) {
            pullStartY = e.touches[0].clientY;
            isPulling = true;
        }
    }, { passive: true });

    document.addEventListener('touchmove', function (e) {
        if (!isPulling) return;

        var deltaY = e.touches[0].clientY - pullStartY;

        // Solo pull-to-refresh si arrastramos hacia ABAJO (deltaY positivo)
        if (deltaY < 0) {
            isPulling = false;
            return;
        }

        // Limitar el desplazamiento máximo del indicador
        var progress = Math.min(deltaY / PULL_THRESHOLD, 1);
        var indicatorHeight = Math.min(deltaY * 0.4, 60);

        pullIndicator.style.height = indicatorHeight + 'px';
        pullIndicator.style.opacity = progress;

        // Rotar la flecha cuando se supera el umbral
        var arrow = pullIndicator.querySelector('.pull-indicator__arrow');
        if (arrow) {
            arrow.style.transform = progress >= 1 ? 'rotate(180deg)' : '';
        }

        // Cambiar texto cuando está listo para actualizar
        var text = pullIndicator.querySelector('.pull-indicator__text');
        if (text) {
            text.textContent = progress >= 1 ? 'Suelta para actualizar' : 'Arrastra para actualizar';
        }
    }, { passive: true });

    document.addEventListener('touchend', function () {
        if (!isPulling) {
            // Resetear el indicador si no estamos en pull
            pullIndicator.style.height = '0';
            pullIndicator.style.opacity = '0';
            return;
        }

        var indicatorHeight = parseInt(pullIndicator.style.height, 10) || 0;

        if (indicatorHeight >= 50) {
            // Superó el umbral: recargar la página
            pullIndicator.querySelector('.pull-indicator__text').textContent = 'Actualizando...';
            pullIndicator.querySelector('.pull-indicator__arrow').style.animation = 'spin 0.6s linear infinite';

            /**
             * location.reload(): recarga la página actual.
             * Es el equivalente a presionar F5.
             * El setTimeout da tiempo para que el usuario vea el indicador.
             */
            setTimeout(function () {
                location.reload();
            }, 500);
        } else {
            // No superó el umbral: resetear
            pullIndicator.style.height = '0';
            pullIndicator.style.opacity = '0';
        }

        isPulling = false;
    }, { passive: true });

    // ================================================================
    // ResizeObserver — Observar cambios de tamaño
    // ================================================================

    /**
     * ResizeObserver: API moderna para observar cambios de tamaño de elementos.
     *
     * ¿Por qué no usar window.onresize?
     *   - window.onresize solo detecta cambios en la VENTANA del navegador
     *   - ResizeObserver detecta cambios en CUALQUIER elemento individual
     *   - Un elemento puede cambiar de tamaño sin que la ventana cambie:
     *     ej: abrir un sidebar, expandir un panel, etc.
     *
     * Sintaxis:
     *   var observer = new ResizeObserver(function(entries) {
     *       entries.forEach(function(entry) {
     *           entry.contentRect.width  → nuevo ancho
     *           entry.contentRect.height → nuevo alto
     *           entry.target             → el elemento observado
     *       });
     *   });
     *   observer.observe(elemento);  → empezar a observar
     *   observer.unobserve(elemento); → dejar de observar
     *   observer.disconnect();        → desconectar todo
     *
     * contentRect: es un DOMRectReadOnly con las dimensiones del CONTENIDO
     * (sin padding ni border, como si usaras clientWidth/clientHeight).
     *
     * Caso de uso aquí: si la lista de tareas es muy estrecha,
     * ocultamos las descripciones para que las tareas no se vean apretadas.
     * Esto funciona incluso si el cambio de tamaño no es por la ventana.
     */

    if (taskList && typeof ResizeObserver !== 'undefined') {
        var taskListObserver = new ResizeObserver(function (entries) {
            entries.forEach(function (entry) {
                /**
                 * entry.contentRect.width: el ancho actual del contenido
                 * del elemento observado (sin padding ni border).
                 *
                 * Si el contenedor es < 400px, añadimos una clase 'compact'
                 * que oculta descripciones y reduce el tamaño del texto.
                 */
                var width = entry.contentRect.width;

                if (width < 400) {
                    entry.target.classList.add('task-list--compact');
                } else {
                    entry.target.classList.remove('task-list--compact');
                }
            });
        });

        // Empezar a observar la lista de tareas
        taskListObserver.observe(taskList);
    }

});
