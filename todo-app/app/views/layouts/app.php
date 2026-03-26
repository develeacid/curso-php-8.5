<?php
/**
 * Layout: App — para usuarios autenticados (dashboard de tareas).
 *
 * Este es el layout principal de la aplicación.
 * Incluye el header con el nombre del usuario, toggle de tema,
 * y botón de cerrar sesión.
 *
 * En commits futuros, aquí añadiremos:
 *   - Sidebar colapsable (Commit 30)
 *   - Bottom navigation en mobile (Commit 32)
 *
 * Variables esperadas:
 *   $pageTitle  — título de la pestaña
 *   $viewPath   — ruta a la vista
 *   $appName, $appSubtitle, $currentYear
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? $appName ?></title>
    <link rel="stylesheet" href="css/tailwind.css">
</head>
<body class="font-sans bg-bg text-text min-h-screen flex flex-col leading-relaxed antialiased">

    <header class="bg-linear-to-br from-primary to-primary-dark text-white py-6 md:py-8">
        <div class="w-full max-w-4xl mx-auto px-4 md:px-8">
            <div class="flex flex-col md:flex-row md:justify-between items-center gap-2 md:gap-0">
                <h1 class="text-xl md:text-3xl font-extrabold tracking-tight"><?= $appName ?></h1>
                <div class="flex items-center gap-3 text-sm">
                    <button id="themeToggle" class="flex items-center gap-2 text-sm bg-transparent border-none text-white cursor-pointer px-2 py-1 rounded hover:bg-white/15 transition-colors" aria-label="Cambiar tema">
                        <span class="theme-toggle__icon">&#9728;&#65039;</span>
                    </button>
                    <span>Hola, <?= $_SESSION['user_name'] ?? 'Usuario' ?></span>
                    <a href="?action=logout" class="bg-white/20 border border-white/40 text-white text-xs font-semibold px-3 py-1.5 rounded hover:bg-white/30 transition-colors no-underline">Cerrar sesion</a>
                </div>
            </div>
            <p class="text-base opacity-80 text-center md:text-left mt-1"><?= $appSubtitle ?></p>
        </div>
    </header>

    <main class="w-full max-w-4xl mx-auto px-4 md:px-8 flex-1 py-6 md:py-8 flex flex-col gap-6">
        <?php require $viewPath; ?>
    </main>

    <footer class="bg-surface border-t border-border py-5 text-center text-sm text-text-light">
        <div class="w-full max-w-4xl mx-auto px-4">
            <p>&copy; <?= $currentYear ?> <?= $appName ?> — Curso PHP 8.5</p>
        </div>
    </footer>

    <script src="js/app.js"></script>
</body>
</html>
