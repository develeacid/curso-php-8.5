<?php
/**
 * Layout: App — para usuarios autenticados (dashboard de tareas).
 *
 * Commit 28 — Setup Alpine.js
 *
 * ¿Qué es Alpine.js?
 * Un framework JavaScript minimalista (~17KB) que añade reactividad
 * directamente en el HTML. Es como "Tailwind para JavaScript":
 *   - Tailwind: utilities CSS en el HTML (class="flex gap-4")
 *   - Alpine: comportamiento JS en el HTML (x-data, x-show, @click)
 *
 * ¿Por qué Alpine y no React/Vue?
 *   - React/Vue necesitan build step, JSX/SFC, bundler, etc.
 *   - Alpine se incluye con un <script> y funciona inmediatamente
 *   - Perfecto para apps server-rendered (PHP, Rails, Laravel)
 *   - Para nuestra Todo App es más que suficiente
 *
 * ¿Cuándo NO usar Alpine?
 *   - Apps muy complejas con cientos de componentes interactivos
 *   - SPAs (Single Page Applications) con routing del lado del cliente
 *   - Cuando necesitas un ecosistema grande (state management, router, SSR)
 *
 * Alpine se carga via CDN (sin build step):
 *   <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3/dist/cdn.min.js"></script>
 *
 * El atributo "defer" es importante:
 *   - Sin defer: el script se descarga y ejecuta INMEDIATAMENTE, bloqueando el HTML
 *   - Con defer: se descarga en paralelo y ejecuta DESPUÉS de parsear todo el HTML
 *   - Alpine NECESITA defer porque debe leer los atributos x-data del HTML
 *
 * Variables esperadas:
 *   $pageTitle, $viewPath, $appName, $appSubtitle, $currentYear
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? $appName ?></title>
    <link rel="stylesheet" href="css/tailwind.css">

    <!--
        Alpine.js — Carga LOCAL (sin CDN).

        ¿Por qué local y no CDN?
        Algunos navegadores (Edge, Brave) bloquean localStorage para scripts
        de dominios externos (Tracking Prevention). Como Alpine usa localStorage
        para el dark mode, lo servimos desde nuestro propio servidor.

        Alternativa CDN (funciona en la mayoría de navegadores):
          <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3/dist/cdn.min.js"></script>

        ANTES (JS vanilla — nuestro app.js):
          1. Seleccionar elementos: document.querySelector('.filters__btn')
          2. Escuchar eventos: btn.addEventListener('click', function() { ... })
          3. Modificar DOM: element.style.display = 'none'
          4. Mantener estado: var currentFilter = 'all'

        DESPUÉS (Alpine.js):
          1. Declarar estado: x-data="{ filter: 'all' }"
          2. Reaccionar a eventos: @click="filter = 'completed'"
          3. Mostrar/ocultar: x-show="filter === 'all' || ..."
          4. El estado es REACTIVO — cambiar la variable actualiza el DOM automáticamente

        La diferencia: 50 líneas de JS vanilla = 5 atributos de Alpine.
    -->
    <script defer src="js/alpine.min.js"></script>
</head>
<body class="font-sans bg-bg text-text min-h-screen flex flex-col leading-relaxed antialiased">

    <header class="bg-linear-to-br from-primary to-primary-dark text-white py-6 md:py-8">
        <div class="w-full max-w-4xl mx-auto px-4 md:px-8">
            <div class="flex flex-col md:flex-row md:justify-between items-center gap-2 md:gap-0">
                <h1 class="text-xl md:text-3xl font-extrabold tracking-tight"><?= $appName ?></h1>
                <!--
                    Dark mode con Alpine:

                    ANTES (JS vanilla — 50+ líneas en app.js):
                      var themeToggle = document.getElementById('themeToggle');
                      var currentTheme = localStorage.getItem('theme') || 'light';
                      function applyTheme(theme) {
                          document.documentElement.setAttribute('data-theme', theme);
                      }
                      themeToggle.addEventListener('click', function() { ... });

                    DESPUÉS (Alpine — inline en el HTML):
                      x-data="{ dark: localStorage.getItem('theme') === 'dark' }"
                      @click="dark = !dark; ..."

                    x-data: define un objeto reactivo. Es el "estado" del componente.
                    @click: shorthand de x-on:click — ejecuta código al hacer click.
                    x-text: actualiza el textContent del elemento reactivamente.
                -->
                <div class="flex items-center gap-3 text-sm"
                     x-data="{
                         dark: localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches),
                         toggle() {
                             this.dark = !this.dark;
                             localStorage.setItem('theme', this.dark ? 'dark' : 'light');
                             document.documentElement.setAttribute('data-theme', this.dark ? 'dark' : '');
                             if (!this.dark) document.documentElement.removeAttribute('data-theme');
                         }
                     }"
                     x-init="if (dark) document.documentElement.setAttribute('data-theme', 'dark')"
                >
                    <!--
                        @click="toggle()": al hacer click, ejecuta el método toggle.
                        x-text: cambia el emoji según el estado.

                        ANTES: themeIcon.textContent = theme === 'dark' ? '🌙' : '☀️';
                        DESPUÉS: x-text="dark ? '🌙' : '☀️'"
                    -->
                    <button @click="toggle()"
                            class="flex items-center gap-2 text-sm bg-transparent border-none text-white cursor-pointer px-2 py-1 rounded hover:bg-white/15 transition-colors"
                            aria-label="Cambiar tema">
                        <span x-text="dark ? '&#127769;' : '&#9728;&#65039;'">&#9728;&#65039;</span>
                    </button>
                    <span>Hola, <?= $_SESSION['user_name'] ?? 'Usuario' ?></span>
                    <a href="?action=logout" class="bg-white/20 border border-white/40 text-white text-xs font-semibold px-3 py-1.5 rounded hover:bg-white/30 transition-colors no-underline">Cerrar sesion</a>
                </div>
            </div>
            <p class="text-base opacity-80 text-center md:text-left mt-1"><?= $appSubtitle ?></p>
        </div>
    </header>

    <!--
        Notificaciones Toast con Alpine.

        ¿Qué es un toast?
        Un mensaje temporal que aparece en una esquina de la pantalla
        y desaparece solo despues de unos segundos. Ejemplos:
          "Tarea creada correctamente" (verde)
          "Tarea eliminada" (rojo)
          "Cambios guardados" (azul)

        ANTES (sin toasts):
          - El usuario creaba una tarea → redireccion → ¿funciono? no hay feedback
          - El unico feedback era ver la tarea en la lista

        DESPUÉS (con toasts):
          - "Tarea creada correctamente" aparece arriba por 3 segundos
          - El usuario sabe que la accion fue exitosa sin buscar en la lista

        ¿Como funciona?
          1. PHP guarda un mensaje en $_SESSION['flash'] antes de redirigir
          2. El layout lee $_SESSION['flash'] y lo pone en x-data
          3. Alpine muestra el toast con x-show y x-transition
          4. setTimeout lo oculta automaticamente despues de 3 segundos

        x-init: ejecuta codigo cuando el componente se inicializa.
          Aqui lo usamos para el auto-dismiss (desaparecer solo).
    -->
    <?php
    // Leer y limpiar el mensaje flash de la sesion
    $flashMessage = $_SESSION['flash_message'] ?? null;
    $flashType = $_SESSION['flash_type'] ?? 'success';
    unset($_SESSION['flash_message'], $_SESSION['flash_type']);
    ?>

    <?php if ($flashMessage): ?>
    <div x-data="{ show: true }"
         x-init="setTimeout(() => show = false, 3000)"
         x-show="show"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-4"
         class="fixed top-4 right-4 z-50 max-w-sm shadow-lg rounded-lg p-4 flex items-center gap-3 cursor-pointer
                <?= $flashType === 'success' ? 'bg-success text-white' : '' ?>
                <?= $flashType === 'error' ? 'bg-danger text-white' : '' ?>
                <?= $flashType === 'info' ? 'bg-primary text-white' : '' ?>"
         @click="show = false">
        <span class="text-lg">
            <?= $flashType === 'success' ? '&#10003;' : '' ?>
            <?= $flashType === 'error' ? '&#10007;' : '' ?>
            <?= $flashType === 'info' ? '&#8505;' : '' ?>
        </span>
        <span class="text-sm font-medium"><?= htmlspecialchars($flashMessage) ?></span>
    </div>
    <?php endif; ?>

    <main class="w-full max-w-4xl mx-auto px-4 md:px-8 flex-1 py-6 md:py-8 flex flex-col gap-6">
        <?php require $viewPath; ?>
    </main>

    <footer class="bg-surface border-t border-border py-5 text-center text-sm text-text-light">
        <div class="w-full max-w-4xl mx-auto px-4">
            <p>&copy; <?= $currentYear ?> <?= $appName ?> — Curso PHP 8.5</p>
        </div>
    </footer>

    <!-- app.js mantiene funcionalidades que aún no migramos a Alpine:
         animaciones stagger, swipe, pull-to-refresh, ResizeObserver, sort.
         En el commit 29 migraremos más cosas. -->
    <script src="js/app.js"></script>
</body>
</html>
