<?php
/**
 * Layout: Público — para la landing page.
 *
 * Commit 27 — Múltiples layouts
 *
 * ¿Por qué una app necesita más de un layout?
 * Porque no todas las páginas tienen la misma estructura:
 *   - Landing page: sin header de app, con navegación pública
 *   - Login/Registro: centrado vertical, sin navegación completa
 *   - Dashboard: header con usuario, sidebar (futuro), contenido
 *
 * Un layout es un "envoltorio" que comparten varias páginas.
 * La vista solo define el contenido; el layout pone el marco.
 *
 * ¿Cómo funciona?
 * 1. El controlador prepara los datos ($pageTitle, etc.)
 * 2. El controlador hace require del LAYOUT (no de la vista directamente)
 * 3. El layout renderiza head, nav, footer...
 * 4. En el medio, hace require de la VISTA con el contenido específico
 *
 * Variables esperadas:
 *   $pageTitle  — título de la pestaña del navegador
 *   $viewPath   — ruta al archivo de vista que va dentro del layout
 *   $appName, $currentYear — de config.php
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? $appName ?></title>
    <?php require_once dirname(__DIR__, 3) . '/includes/vite.php'; ?>
    <?= vite('src/js/main.js') ?>
</head>
<body class="font-sans bg-bg text-text min-h-screen flex flex-col leading-relaxed antialiased">

    <!--
        Navegación pública — visible para visitantes no logueados.
        Diferente del header de la app (que muestra el nombre del usuario).
        Usa position: sticky para que se quede arriba al hacer scroll.
    -->
    <nav class="bg-white/80 backdrop-blur-md border-b border-border sticky top-0 z-50">
        <div class="w-full max-w-5xl mx-auto px-4 md:px-8 flex items-center justify-between h-16">
            <a href="/" class="text-xl font-extrabold text-primary no-underline tracking-tight"><?= $appName ?></a>
            <div class="flex items-center gap-3">
                <a href="?action=login" class="text-sm font-medium text-text-light hover:text-primary transition-colors no-underline">Iniciar sesion</a>
                <a href="?action=register" class="text-sm font-semibold bg-primary text-white px-4 py-2 rounded hover:bg-primary-dark transition-colors no-underline">Crear cuenta</a>
            </div>
        </div>
    </nav>

    <!-- Contenido de la vista específica -->
    <main class="flex-1">
        <?php require $viewPath; ?>
    </main>

    <footer class="bg-surface border-t border-border py-8 text-center text-sm text-text-light">
        <div class="w-full max-w-5xl mx-auto px-4">
            <p>&copy; <?= $currentYear ?> <?= $appName ?> — Curso PHP 8.5</p>
        </div>
    </footer>
</body>
</html>
