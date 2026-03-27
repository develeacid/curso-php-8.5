<?php
/**
 * Layout: Auth — para login y registro.
 *
 * Diferencia con el layout público:
 *   - Centrado vertical (el formulario flota en el centro de la pantalla)
 *   - Fondo con gradiente sutil
 *   - Sin navegación completa, solo un enlace al inicio
 *   - Card flotante con sombra más pronunciada
 *
 * Es como la pantalla de login de Gmail o GitHub:
 * fondo limpio + card centrada + logo arriba.
 *
 * Variables esperadas:
 *   $pageTitle  — título de la pestaña
 *   $viewPath   — ruta a la vista (login.php o register.php)
 *   $appName, $currentYear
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
<!--
    Layout centrado:
    - min-h-screen: ocupa toda la pantalla
    - flex flex-col items-center justify-center: centra vertical y horizontal
    - bg-linear-to-br from-indigo-50 to-bg: gradiente sutil de fondo
    - p-4: padding para que en mobile no toque los bordes
-->
<body class="font-sans min-h-screen flex flex-col items-center justify-center bg-linear-to-br from-indigo-50 to-bg text-text leading-relaxed antialiased p-4">

    <div class="w-full max-w-md">
        <!--
            Logo/marca arriba del formulario.
            Enlace al inicio para que el usuario pueda volver.
        -->
        <div class="text-center mb-8">
            <a href="/" class="text-3xl font-extrabold text-primary no-underline tracking-tight"><?= $appName ?></a>
            <p class="text-text-light text-sm mt-1">Gestiona tus tareas de forma sencilla</p>
        </div>

        <!--
            Card flotante — contiene el formulario.
            - shadow-lg: sombra más pronunciada que las cards normales
            - rounded-lg: bordes redondeados
            - bg-surface: fondo blanco
        -->
        <div class="bg-surface rounded-lg shadow-lg p-6 md:p-8">
            <?php require $viewPath; ?>
        </div>

        <!-- Enlace de vuelta al inicio -->
        <p class="text-center text-sm text-text-light mt-6">
            <a href="/" class="text-primary hover:text-primary-dark transition-colors no-underline">&larr; Volver al inicio</a>
        </p>
    </div>
</body>
</html>
