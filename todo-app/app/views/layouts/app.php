<?php
/**
 * Layout: App — para usuarios autenticados.
 *
 * Commit 30 — Sidebar colapsable
 *
 * ¿Qué cambia en el layout?
 *
 * ANTES (commits 27-29): layout de una columna
 *   ┌──────────────────────────┐
 *   │        HEADER            │
 *   ├──────────────────────────┤
 *   │                          │
 *   │        CONTENIDO         │
 *   │                          │
 *   ├──────────────────────────┤
 *   │        FOOTER            │
 *   └──────────────────────────┘
 *
 * DESPUÉS (commit 30): layout de dos columnas con sidebar
 *   ┌────────────────────────────────┐
 *   │           HEADER               │
 *   ├────────┬───────────────────────┤
 *   │        │                       │
 *   │ SIDEBAR│     CONTENIDO         │
 *   │        │                       │
 *   ├────────┴───────────────────────┤
 *   │           FOOTER               │
 *   └────────────────────────────────┘
 *
 * La sidebar:
 *   - Expandida: muestra iconos + texto (~240px)
 *   - Colapsada: muestra solo iconos (~64px)
 *   - La transicion es suave (CSS transition en width)
 *   - El contenido principal se ajusta automaticamente (flex)
 *   - En mobile se oculta (se vera en commit 32 como overlay)
 *
 * Patron de layout:
 *   Usamos Flexbox (no Grid) porque:
 *   - Solo hay 2 columnas (sidebar + contenido)
 *   - La sidebar cambia de ancho dinamicamente
 *   - Flexbox maneja esto mejor: el contenido toma el espacio restante
 *
 * Variables esperadas:
 *   $pageTitle, $viewPath, $appName, $appSubtitle, $currentYear
 */

// Determinar la accion actual para resaltar el item activo en la sidebar
$currentAction = $_GET['action'] ?? 'index';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? $appName ?></title>
    <link rel="stylesheet" href="css/tailwind.css">
    <script defer src="js/alpine.min.js"></script>
    <!--
        x-cloak: Alpine añade este atributo a elementos que no deben
        verse hasta que Alpine se inicialice. Sin esto, el usuario ve
        un "flash" del estado inicial antes de que Alpine lo procese.

        Necesitamos esta regla CSS porque Alpine no la incluye por defecto.
    -->
    <style>[x-cloak] { display: none !important; }</style>
    <!--
        Script bloqueante (sin defer) que se ejecuta ANTES de renderizar.
        Aplica el tema y el ancho de sidebar inmediatamente, evitando
        el "flash" donde se ve el estado incorrecto por un instante.
    -->
    <script>
        if (localStorage.getItem('theme') === 'dark' ||
            (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.setAttribute('data-theme', 'dark');
        }
        if (localStorage.getItem('sidebarOpen') === 'false') {
            document.documentElement.setAttribute('data-sidebar', 'collapsed');
        }
    </script>
    <style>
        [data-sidebar="collapsed"] .sidebar-collapsible { width: 4rem !important; }
    </style>
</head>
<!--
    x-data en el body: estado global del layout.
    - sidebarOpen: controla si la sidebar esta expandida o colapsada
    - Guardamos la preferencia en localStorage (como el dark mode)

    x-init: al cargar, aplicamos dark mode y leemos preferencia de sidebar
-->
<body class="font-sans bg-bg text-text min-h-screen flex flex-col leading-relaxed antialiased"
      x-data="{
          sidebarOpen: localStorage.getItem('sidebarOpen') !== 'false',
          dark: localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches),
          toggleSidebar() {
              this.sidebarOpen = !this.sidebarOpen;
              localStorage.setItem('sidebarOpen', this.sidebarOpen);
              if (!this.sidebarOpen) {
                  document.documentElement.setAttribute('data-sidebar', 'collapsed');
              } else {
                  document.documentElement.removeAttribute('data-sidebar');
              }
          },
          toggleDark() {
              this.dark = !this.dark;
              localStorage.setItem('theme', this.dark ? 'dark' : 'light');
              if (this.dark) {
                  document.documentElement.setAttribute('data-theme', 'dark');
              } else {
                  document.documentElement.removeAttribute('data-theme');
              }
          }
      }"
      x-init="if (dark) document.documentElement.setAttribute('data-theme', 'dark')">

    <!--
        Header: ahora mas compacto para dejar espacio a la sidebar.
        Incluye el boton hamburguesa para colapsar/expandir.
    -->
    <header class="bg-linear-to-br from-primary to-primary-dark text-white py-3 md:py-4">
        <div class="w-full mx-auto px-4 md:px-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <!--
                        Boton hamburguesa: colapsa/expande la sidebar.

                        ¿Por que un boton hamburguesa?
                        Es el patron universal para "toggle de navegacion".
                        Tres lineas horizontales (☰) → todo el mundo lo reconoce.

                        hidden md:flex: solo visible en desktop.
                        En mobile la sidebar se oculta completamente (commit 32).
                    -->
                    <button @click="toggleSidebar()"
                            class="hidden md:flex items-center justify-center w-8 h-8 rounded hover:bg-white/15 transition-colors text-white bg-transparent border-none cursor-pointer"
                            aria-label="Toggle sidebar">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                        </svg>
                    </button>
                    <h1 class="text-lg md:text-xl font-extrabold tracking-tight"><?= $appName ?></h1>
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <button @click="toggleDark()"
                            class="flex items-center gap-2 text-sm bg-transparent border-none text-white cursor-pointer px-2 py-1 rounded hover:bg-white/15 transition-colors"
                            aria-label="Cambiar tema">
                        <span x-text="dark ? '&#127769;' : '&#9728;&#65039;'">&#9728;&#65039;</span>
                    </button>
                    <span class="hidden sm:inline">Hola, <?= $_SESSION['user_name'] ?? 'Usuario' ?></span>
                    <a href="?action=logout" class="bg-white/20 border border-white/40 text-white text-xs font-semibold px-3 py-1.5 rounded hover:bg-white/30 transition-colors no-underline">Salir</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Toast de notificaciones -->
    <?php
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

    <!--
        Layout de dos columnas: sidebar + contenido.

        flex-1: toma todo el espacio vertical restante (empuja el footer abajo).
        flex: los hijos (sidebar + main) se colocan en fila.

        En mobile (< md): la sidebar se oculta con hidden md:flex.
        El contenido ocupa el 100%.
    -->
    <div class="flex-1 flex">

        <!--
            Sidebar colapsable.

            ¿Como funciona la transicion de ancho?
            - transition-all duration-300: CSS transiciona TODAS las propiedades en 300ms
            - El ancho cambia entre w-60 (240px) y w-16 (64px)
            - El texto tiene overflow-hidden + whitespace-nowrap para que no salte de linea
            - opacity-100/opacity-0 hace fade in/out del texto

            ¿Por que no usamos x-show para la sidebar?
            Porque queremos que se COLAPSE (se haga mas estrecha), no que DESAPAREZCA.
            x-show agrega display:none — la sidebar se va completamente.
            Con :class cambiamos el ancho y el contenido se adapta.

            Anatomia de un item de navegacion:
            ┌──────────────────────────┐
            │  [icono]  Texto del item │  ← expandida
            └──────────────────────────┘
            ┌────────┐
            │ [icono] │  ← colapsada (texto oculto)
            └────────┘
        -->
        <aside class="sidebar-collapsible hidden md:flex flex-col bg-surface border-r border-border transition-all duration-300 shrink-0 h-full sticky top-0 max-h-[calc(100vh-3.5rem)]"
               :class="sidebarOpen ? 'w-60' : 'w-16'"

            <!-- Navegacion principal -->
            <nav class="flex-1 py-4 flex flex-col gap-1 px-2 overflow-y-auto">
                <!--
                    Cada item de navegacion:
                    - flex items-center gap-3: icono + texto en linea
                    - El texto se oculta con overflow-hidden cuando colapsada
                    - :class condicional resalta el item activo con bg-primary-light

                    Los iconos son SVG inline (Heroicons).
                    Podriamos usar una libreria de iconos, pero SVG inline:
                    - No necesita dependencias externas
                    - Se puede estilizar con CSS (currentColor)
                    - Es mas rapido (no hay peticion HTTP adicional)
                -->

                <!-- Dashboard / Inicio -->
                <a href="?action=index"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors no-underline
                          <?= $currentAction === 'index' ? 'bg-primary-light text-primary' : 'text-text-light hover:bg-bg hover:text-text' ?>"
                   :class="!sidebarOpen && 'justify-center'"
                   title="Dashboard">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/>
                    </svg>
                    <span class="whitespace-nowrap overflow-hidden transition-all duration-300"
                          :class="sidebarOpen ? 'opacity-100 w-auto' : 'opacity-0 w-0'">
                        Dashboard
                    </span>
                </a>

                <!-- Nueva tarea -->
                <a href="?action=create"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors no-underline
                          <?= $currentAction === 'create' ? 'bg-primary-light text-primary' : 'text-text-light hover:bg-bg hover:text-text' ?>"
                   :class="!sidebarOpen && 'justify-center'"
                   title="Nueva tarea">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    <span class="whitespace-nowrap overflow-hidden transition-all duration-300"
                          :class="sidebarOpen ? 'opacity-100 w-auto' : 'opacity-0 w-0'">
                        Nueva tarea
                    </span>
                </a>

                <!-- Separador -->
                <div class="border-t border-border my-2"></div>

                <!-- Filtros rapidos (enlaces que van al dashboard con filtro) -->
                <a href="?action=index&filter=pending"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors no-underline text-text-light hover:bg-bg hover:text-text"
                   :class="!sidebarOpen && 'justify-center'"
                   title="Pendientes">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0 text-warning" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                    <span class="whitespace-nowrap overflow-hidden transition-all duration-300"
                          :class="sidebarOpen ? 'opacity-100 w-auto' : 'opacity-0 w-0'">
                        Pendientes
                    </span>
                </a>

                <a href="?action=index&filter=completed"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors no-underline text-text-light hover:bg-bg hover:text-text"
                   :class="!sidebarOpen && 'justify-center'"
                   title="Completadas">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0 text-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                    <span class="whitespace-nowrap overflow-hidden transition-all duration-300"
                          :class="sidebarOpen ? 'opacity-100 w-auto' : 'opacity-0 w-0'">
                        Completadas
                    </span>
                </a>
            </nav>

            <!--
                Pie de sidebar: avatar con dropdown.

                Commit 31 — Dropdowns y modales

                ¿Qué es un dropdown?
                Un menu que aparece al hacer click en un elemento "trigger".
                Se posiciona debajo (o arriba) del trigger usando CSS:
                  - El contenedor tiene position: relative
                  - El menu tiene position: absolute
                  - Asi el menu se posiciona RELATIVO al contenedor

                ¿Como cerrarlo al hacer click fuera?
                Alpine tiene @click.outside: se ejecuta cuando el click
                ocurre FUERA del elemento. Es el patron "click outside".

                ANTES (JS vanilla):
                  document.addEventListener('click', function(e) {
                      if (!dropdown.contains(e.target)) {
                          dropdown.style.display = 'none';
                      }
                  });

                DESPUÉS (Alpine):
                  @click.outside="open = false"
            -->
            <div class="border-t border-border p-3">
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open"
                            class="flex items-center gap-3 w-full bg-transparent border-none cursor-pointer p-0 text-left"
                            :class="!sidebarOpen && 'justify-center'">
                        <div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center text-sm font-bold shrink-0">
                            <?= strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)) ?>
                        </div>
                        <div class="whitespace-nowrap overflow-hidden transition-all duration-300"
                             :class="sidebarOpen ? 'opacity-100 w-auto' : 'opacity-0 w-0'">
                            <p class="text-sm font-medium text-text leading-tight"><?= $_SESSION['user_name'] ?? 'Usuario' ?></p>
                            <p class="text-xs text-text-light">Ver opciones</p>
                        </div>
                    </button>

                    <!--
                        Dropdown menu.
                        - bottom-full mb-2: aparece ARRIBA del trigger (porque esta abajo)
                        - left-0: alineado a la izquierda
                        - @click.outside: cierra al hacer click fuera
                        - z-50: encima de todo lo demas

                        Posicionamiento:
                          position: relative (contenedor padre)
                          └── position: absolute (dropdown)
                              bottom: 100% → justo arriba del padre
                    -->
                    <div x-show="open"
                         @click.outside="open = false"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute bottom-full mb-2 left-0 w-48 bg-surface border border-border rounded-lg shadow-lg py-1 z-50"
                         style="display: none;">
                        <div class="px-3 py-2 border-b border-border">
                            <p class="text-sm font-semibold text-text"><?= $_SESSION['user_name'] ?? 'Usuario' ?></p>
                            <p class="text-xs text-text-light">Cuenta personal</p>
                        </div>
                        <a href="?action=index" @click="open = false"
                           class="flex items-center gap-2 px-3 py-2 text-sm text-text-light hover:bg-bg hover:text-text transition-colors no-underline">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/>
                            </svg>
                            Dashboard
                        </a>
                        <button @click="toggleDark(); open = false"
                                class="flex items-center gap-2 px-3 py-2 text-sm text-text-light hover:bg-bg hover:text-text transition-colors w-full bg-transparent border-none cursor-pointer text-left">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z"/>
                            </svg>
                            <span x-text="dark ? 'Tema claro' : 'Tema oscuro'">Tema oscuro</span>
                        </button>
                        <div class="border-t border-border my-1"></div>
                        <a href="?action=logout"
                           class="flex items-center gap-2 px-3 py-2 text-sm text-danger hover:bg-danger-light transition-colors no-underline">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/>
                            </svg>
                            Cerrar sesion
                        </a>
                    </div>
                </div>
            </div>
        </aside>

        <!--
            Contenido principal.
            flex-1: toma todo el espacio restante (despues de la sidebar).
            overflow-y-auto: scroll independiente del sidebar.
            Cuando la sidebar se colapsa, el contenido se expande automaticamente.
        -->
        <div class="flex-1 overflow-y-auto">
            <main class="w-full max-w-4xl mx-auto px-4 md:px-8 py-6 md:py-8 flex flex-col gap-6">
                <?php require $viewPath; ?>
            </main>
        </div>
    </div>

    <footer class="bg-surface border-t border-border py-4 text-center text-sm text-text-light">
        <div class="w-full max-w-4xl mx-auto px-4">
            <p>&copy; <?= $currentYear ?> <?= $appName ?> — Curso PHP 8.5</p>
        </div>
    </footer>

    <script src="js/app.js"></script>
</body>
</html>
