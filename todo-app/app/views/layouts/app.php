<?php
/**
 * Layout: App — para usuarios autenticados.
 *
 * Commit 32 — Layout mobile tipo Notion
 *
 * ¿Qué cambia respecto al commit 30-31?
 *
 * DESKTOP (md+): sidebar fija full-height + contenido con scroll
 *   ┌──────────────────────────────────┐
 *   │            HEADER                │
 *   ├─────────┬────────────────────────┤
 *   │         │                        │
 *   │ SIDEBAR │     CONTENIDO          │  ← sidebar 100% alto, contenido scrollea
 *   │ (fija)  │     (scroll)           │
 *   │         │                        │
 *   ├─────────┴────────────────────────┤
 *   │            FOOTER                │
 *   └──────────────────────────────────┘
 *
 * MOBILE (<md): sin sidebar visible, overlay + bottom nav
 *   ┌────────────────────┐
 *   │      HEADER        │  ← hamburguesa abre sidebar overlay
 *   ├────────────────────┤
 *   │                    │
 *   │    CONTENIDO       │
 *   │                    │         ┌─────────┐
 *   │                    │         │   FAB   │  ← boton flotante
 *   ├────────────────────┤         └─────────┘
 *   │  HOME │ + │ ✓ │ 👤 │  ← bottom nav
 *   └────────────────────┘
 *
 * Conceptos nuevos:
 *   - Overlay sidebar: position fixed + translateX para deslizar
 *   - Bottom navigation: patron Material Design para mobile
 *   - FAB (Floating Action Button): boton circular flotante
 *   - Dos paradigmas: sidebar en desktop, bottom nav en mobile
 *
 * Variables esperadas:
 *   $pageTitle, $viewPath, $appName, $appSubtitle, $currentYear
 */

$currentAction = $_GET['action'] ?? 'index';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? $appName ?></title>
    <?php
    /*
     * Commit 35 — Vite reemplaza los tags estaticos:
     *
     * ANTES (archivos estaticos):
     *   <link rel="stylesheet" href="css/tailwind.css">
     *   <script defer src="js/alpine.min.js"></script>
     *   <script src="js/app.js"></script>  (al final del body)
     *
     * DESPUES (Vite):
     *   vite('src/js/main.js')
     *   → En desarrollo: conecta al servidor Vite con HMR
     *   → En produccion: carga assets optimizados con hash
     *
     * Un solo helper reemplaza 3 tags. Y ademas obtienes:
     * - HMR: cambios CSS/JS sin recargar la pagina
     * - Cache-busting: hashes automaticos en produccion
     * - Tree-shaking: solo el codigo que usas
     *
     * IMPORTANTE: los comentarios HTML (<!-- -->) NO protegen codigo PHP.
     * <?= vite() ?> dentro de un <!-- --> se ejecuta igual.
     * Para comentar codigo PHP, usa comentarios PHP: /* o //
     */
    require_once dirname(__DIR__, 3) . '/includes/vite.php';
    ?>
    <?= vite('src/js/main.js') ?>
    <style>[x-cloak] { display: none !important; }</style>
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
<body class="font-sans bg-bg text-text h-screen flex flex-col overflow-hidden leading-relaxed antialiased"
      x-data="{
          sidebarOpen: localStorage.getItem('sidebarOpen') !== 'false',
          mobileMenu: false,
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

    <!-- Header -->
    <header class="bg-linear-to-br from-primary to-primary-dark text-white py-3 md:py-4 shrink-0">
        <div class="w-full mx-auto px-4 md:px-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <!--
                        Boton hamburguesa:
                        - En MOBILE: abre el overlay sidebar (mobileMenu)
                        - En DESKTOP: colapsa/expande la sidebar (sidebarOpen)

                        Usamos un solo boton con comportamiento diferente:
                        @click verifica el ancho de pantalla con window.innerWidth.
                    -->
                    <button @click="window.innerWidth < 768 ? mobileMenu = !mobileMenu : toggleSidebar()"
                            class="flex items-center justify-center w-8 h-8 rounded hover:bg-white/15 transition-colors text-white bg-transparent border-none cursor-pointer"
                            aria-label="Toggle menu">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                        </svg>
                    </button>
                    <h1 class="text-lg md:text-xl font-extrabold tracking-tight"><?= $appName ?></h1>
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <button @click="toggleDark()"
                            class="flex items-center text-sm bg-transparent border-none text-white cursor-pointer px-2 py-1 rounded hover:bg-white/15 transition-colors"
                            aria-label="Cambiar tema">
                        <span x-text="dark ? '&#127769;' : '&#9728;&#65039;'">&#9728;&#65039;</span>
                    </button>
                    <span class="hidden sm:inline">Hola, <?= $_SESSION['user_name'] ?? 'Usuario' ?></span>
                    <a href="?action=logout" class="hidden sm:inline-flex bg-white/20 border border-white/40 text-white text-xs font-semibold px-3 py-1.5 rounded hover:bg-white/30 transition-colors no-underline">Salir</a>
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
        Contenedor principal: sidebar + contenido.
        flex-1 min-h-0: toma el espacio restante, permite que los hijos tengan scroll.
        min-h-0 es CLAVE con flexbox: sin el, flex-1 no restringe la altura
        y los hijos con overflow no funcionan correctamente.
    -->
    <div class="flex-1 flex overflow-hidden">

        <!--
            ============================================
            SIDEBAR OVERLAY — Solo mobile (<md)
            ============================================
            En mobile, la sidebar es un overlay que:
            1. Desliza desde la izquierda (translateX)
            2. Tiene un backdrop oscuro detras
            3. Se cierra con click en backdrop, Escape, o swipe

            ¿Por que overlay en mobile y sidebar fija en desktop?
            - En mobile no hay espacio para una sidebar permanente
            - El usuario quiere ver el CONTENIDO, no la navegacion
            - El overlay aparece solo cuando se necesita y desaparece

            Patron: translateX(-100%) → translateX(0)
              -100% mueve el elemento completamente fuera de la pantalla (izquierda)
              0 lo pone en su posicion natural
              La transicion CSS anima el movimiento suavemente
        -->
        <!-- Backdrop mobile -->
        <div x-show="mobileMenu"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="mobileMenu = false"
             class="md:hidden fixed inset-0 bg-black/50 z-40"
             style="display: none;">
        </div>

        <!-- Sidebar mobile (overlay) -->
        <aside x-show="mobileMenu"
               x-transition:enter="transition ease-out duration-300"
               x-transition:enter-start="-translate-x-full"
               x-transition:enter-end="translate-x-0"
               x-transition:leave="transition ease-in duration-200"
               x-transition:leave-start="translate-x-0"
               x-transition:leave-end="-translate-x-full"
               @keydown.escape.window="mobileMenu = false"
               class="md:hidden fixed top-0 left-0 bottom-0 w-72 bg-surface z-50 flex flex-col shadow-lg"
               style="display: none;">

            <!-- Header del menu mobile -->
            <div class="flex items-center justify-between p-4 border-b border-border">
                <span class="text-lg font-extrabold text-primary"><?= $appName ?></span>
                <button @click="mobileMenu = false"
                        class="text-text-light hover:text-text transition-colors bg-transparent border-none cursor-pointer p-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Navegacion mobile -->
            <nav class="flex-1 py-4 flex flex-col gap-1 px-3 overflow-y-auto scrollbar-thin">
                <a href="?action=index" @click="mobileMenu = false"
                   class="flex items-center gap-3 px-3 py-3 rounded-lg text-sm font-medium transition-colors no-underline
                          <?= $currentAction === 'index' ? 'bg-primary-light text-primary' : 'text-text-light hover:bg-bg hover:text-text' ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/>
                    </svg>
                    Dashboard
                </a>
                <a href="?action=create" @click="mobileMenu = false"
                   class="flex items-center gap-3 px-3 py-3 rounded-lg text-sm font-medium transition-colors no-underline
                          <?= $currentAction === 'create' ? 'bg-primary-light text-primary' : 'text-text-light hover:bg-bg hover:text-text' ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    Nueva tarea
                </a>
                <div class="border-t border-border my-2"></div>
                <a href="?action=index&filter=pending" @click="mobileMenu = false"
                   class="flex items-center gap-3 px-3 py-3 rounded-lg text-sm font-medium transition-colors no-underline text-text-light hover:bg-bg hover:text-text">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0 text-warning" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                    Pendientes
                </a>
                <a href="?action=index&filter=completed" @click="mobileMenu = false"
                   class="flex items-center gap-3 px-3 py-3 rounded-lg text-sm font-medium transition-colors no-underline text-text-light hover:bg-bg hover:text-text">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0 text-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                    Completadas
                </a>
                <div class="border-t border-border my-2"></div>
                <button @click="toggleDark(); mobileMenu = false"
                        class="flex items-center gap-3 px-3 py-3 rounded-lg text-sm font-medium transition-colors text-text-light hover:bg-bg hover:text-text w-full bg-transparent border-none cursor-pointer text-left">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z"/>
                    </svg>
                    <span x-text="dark ? 'Tema claro' : 'Tema oscuro'">Tema oscuro</span>
                </button>
            </nav>

            <!-- Pie del menu mobile -->
            <div class="border-t border-border p-4">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-primary text-white flex items-center justify-center text-sm font-bold shrink-0">
                        <?= strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)) ?>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-text"><?= $_SESSION['user_name'] ?? 'Usuario' ?></p>
                        <a href="?action=logout" class="text-xs text-danger hover:text-red-700 transition-colors no-underline">Cerrar sesion</a>
                    </div>
                </div>
            </div>
        </aside>

        <!--
            ============================================
            SIDEBAR DESKTOP — Solo desktop (md+)
            ============================================
            Sidebar fija que ocupa todo el alto disponible.
            Se colapsa a solo iconos con el boton hamburguesa.
        -->
        <aside class="sidebar-collapsible hidden md:flex flex-col bg-surface border-r border-border transition-all duration-300 shrink-0"
               :class="sidebarOpen ? 'w-60' : 'w-16'">

            <nav class="flex-1 py-4 flex flex-col gap-1 px-2 overflow-y-auto scrollbar-thin">
                <a href="?action=index"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors no-underline
                          <?= $currentAction === 'index' ? 'bg-primary-light text-primary' : 'text-text-light hover:bg-bg hover:text-text' ?>"
                   :class="!sidebarOpen && 'justify-center'"
                   title="Dashboard">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/>
                    </svg>
                    <span class="whitespace-nowrap overflow-hidden transition-all duration-300"
                          :class="sidebarOpen ? 'opacity-100 w-auto' : 'opacity-0 w-0'">Dashboard</span>
                </a>
                <a href="?action=create"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors no-underline
                          <?= $currentAction === 'create' ? 'bg-primary-light text-primary' : 'text-text-light hover:bg-bg hover:text-text' ?>"
                   :class="!sidebarOpen && 'justify-center'"
                   title="Nueva tarea">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    <span class="whitespace-nowrap overflow-hidden transition-all duration-300"
                          :class="sidebarOpen ? 'opacity-100 w-auto' : 'opacity-0 w-0'">Nueva tarea</span>
                </a>
                <div class="border-t border-border my-2"></div>
                <a href="?action=index&filter=pending"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors no-underline text-text-light hover:bg-bg hover:text-text"
                   :class="!sidebarOpen && 'justify-center'"
                   title="Pendientes">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0 text-warning" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                    <span class="whitespace-nowrap overflow-hidden transition-all duration-300"
                          :class="sidebarOpen ? 'opacity-100 w-auto' : 'opacity-0 w-0'">Pendientes</span>
                </a>
                <a href="?action=index&filter=completed"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors no-underline text-text-light hover:bg-bg hover:text-text"
                   :class="!sidebarOpen && 'justify-center'"
                   title="Completadas">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0 text-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                    <span class="whitespace-nowrap overflow-hidden transition-all duration-300"
                          :class="sidebarOpen ? 'opacity-100 w-auto' : 'opacity-0 w-0'">Completadas</span>
                </a>
            </nav>

            <!-- Avatar con dropdown (desktop) -->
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

        <!-- Contenido principal — scrollbar-thin del plugin (Commit 34) -->
        <div class="flex-1 overflow-y-auto scrollbar-thin">
            <main class="w-full max-w-4xl mx-auto px-4 md:px-8 py-6 md:py-8 pb-24 md:pb-8 flex flex-col gap-6">
                <?php require $viewPath; ?>
            </main>
        </div>
    </div>

    <!--
        ============================================
        BOTTOM NAVIGATION — Solo mobile (<md)
        ============================================
        Patron Material Design: barra de navegacion fija en la parte inferior.
        Reemplaza la sidebar en mobile porque:
          - El pulgar del usuario esta ABAJO, no arriba
          - Es mas facil de alcanzar que un menu hamburguesa
          - Es el patron standard en apps moviles (Instagram, Twitter, etc.)

        fixed bottom-0: pegada al fondo de la pantalla.
        pb-24 en el main: padding-bottom para que el contenido no quede tapado.
        z-40: encima del contenido pero debajo de modales (z-50).
    -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 bg-surface border-t border-border z-40">
        <div class="flex items-center justify-around h-14">
            <a href="?action=index"
               class="flex flex-col items-center justify-center gap-0.5 flex-1 h-full no-underline transition-colors
                      <?= $currentAction === 'index' ? 'text-primary' : 'text-text-light' ?>">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/>
                </svg>
                <span class="text-[10px] font-medium">Inicio</span>
            </a>
            <a href="?action=index&filter=pending"
               class="flex flex-col items-center justify-center gap-0.5 flex-1 h-full no-underline transition-colors text-text-light">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                <span class="text-[10px] font-medium">Pendientes</span>
            </a>
            <!-- Espacio para el FAB (el boton flotante se superpone aqui) -->
            <div class="flex-1"></div>
            <a href="?action=index&filter=completed"
               class="flex flex-col items-center justify-center gap-0.5 flex-1 h-full no-underline transition-colors text-text-light">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                <span class="text-[10px] font-medium">Hechas</span>
            </a>
            <button @click="mobileMenu = true"
                    class="flex flex-col items-center justify-center gap-0.5 flex-1 h-full text-text-light bg-transparent border-none cursor-pointer">
                <div class="w-5 h-5 rounded-full bg-primary text-white flex items-center justify-center text-[10px] font-bold">
                    <?= strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)) ?>
                </div>
                <span class="text-[10px] font-medium">Perfil</span>
            </button>
        </div>
    </nav>

    <!--
        ============================================
        FAB — Floating Action Button (solo mobile)
        ============================================
        Boton circular prominente que flota sobre el bottom nav.
        Accion principal de la pantalla: crear nueva tarea.

        ¿Por que un FAB?
        - Es el patron mas reconocido para "accion principal" en mobile
        - Gmail, Google Maps, WhatsApp... todos usan FABs
        - Se posiciona donde el pulgar lo alcanza facilmente
        - Destaca visualmente del resto de la interfaz

        Posicionamiento:
          fixed bottom-18: justo encima del bottom nav (h-14 + margen)
          left-1/2 -translate-x-1/2: centrado horizontalmente
          El efecto es que el FAB "flota" sobre el hueco central del bottom nav.
    -->
    <a href="?action=create"
       class="md:hidden fixed bottom-17 left-1/2 -translate-x-1/2 z-40 w-14 h-14 bg-primary text-white rounded-full shadow-lg flex items-center justify-center hover:bg-primary-dark hover:shadow-xl transition-all no-underline active:scale-95">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
        </svg>
    </a>

    <!-- Footer solo visible en desktop -->
    <footer class="hidden md:block bg-surface border-t border-border py-4 text-center text-sm text-text-light">
        <div class="w-full max-w-4xl mx-auto px-4">
            <p>&copy; <?= $currentYear ?> <?= $appName ?> — Curso PHP 8.5</p>
        </div>
    </footer>

    <!-- app.js ahora se importa desde src/js/main.js via Vite -->
</body>
</html>
