<?php
/**
 * Vista: formulario para crear nueva tarea — Migrada a Tailwind CSS v4.
 *
 * Variables disponibles: $errors, $title, $description, $appName, $currentYear
 *
 * Comparación de formularios CSS manual vs Tailwind:
 *
 *   ANTES (CSS manual — cada clase necesita definición en style.css):
 *     <form class="task-form__form">
 *       <div class="task-form__group">
 *         <label class="task-form__label">
 *         <input class="task-form__input">
 *
 *   DESPUÉS (Tailwind — las utilities se describen solas):
 *     <form class="flex flex-col gap-4">
 *       <div class="flex flex-col gap-1">
 *         <label class="text-sm font-semibold">
 *         <input class="px-3 py-2.5 border border-border rounded ...">
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $appName ?> - Nueva Tarea</title>
    <link rel="stylesheet" href="css/tailwind.css">
</head>
<body class="font-sans bg-bg text-text min-h-screen flex flex-col leading-relaxed antialiased">
    <header class="bg-linear-to-br from-primary to-primary-dark text-white py-6 md:py-8 text-center">
        <div class="w-full max-w-4xl mx-auto px-4 md:px-8">
            <h1 class="text-xl md:text-3xl font-extrabold tracking-tight"><?= $appName ?></h1>
            <p class="text-base opacity-80 mt-1">Nueva tarea</p>
        </div>
    </header>

    <main class="w-full max-w-4xl mx-auto px-4 md:px-8 flex-1 py-6 md:py-8 flex flex-col gap-6">
        <section class="tw-card">
            <h2 class="text-lg font-bold mb-4 text-text">Crear nueva tarea</h2>

            <?php if (!empty($errors)): ?>
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg p-4 mb-4">
                <ul class="m-0 pl-5">
                    <?php foreach ($errors as $error): ?>
                    <li class="mb-1"><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <form method="POST" action="?action=create" class="flex flex-col gap-4">
                <?= csrfField() ?>
                <div class="flex flex-col gap-1">
                    <label for="title" class="text-sm font-semibold text-text">Título</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        class="px-3 py-2.5 border border-border rounded bg-surface text-text text-base font-sans focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-colors"
                        placeholder="Escribe el título de la tarea..."
                        value="<?= $title ?>"
                        required
                    >
                </div>
                <div class="flex flex-col gap-1">
                    <label for="description" class="text-sm font-semibold text-text">Descripción</label>
                    <textarea
                        id="description"
                        name="description"
                        class="px-3 py-2.5 border border-border rounded bg-surface text-text text-base font-sans resize-y min-h-15 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-colors"
                        placeholder="Descripción opcional..."
                        rows="3"
                    ><?= $description ?></textarea>
                </div>
                <div class="flex flex-wrap gap-2 pt-1">
                    <button type="submit" class="tw-btn-primary">Crear tarea</button>
                    <a href="/" class="inline-flex items-center justify-center rounded font-semibold text-sm cursor-pointer transition-all px-5 py-2.5 bg-bg text-text border border-border hover:bg-border no-underline">Cancelar</a>
                </div>
            </form>
        </section>
    </main>

    <footer class="bg-surface border-t border-border py-5 text-center text-sm text-text-light">
        <div class="w-full max-w-4xl mx-auto px-4">
            <p>&copy; <?= $currentYear ?> Todo App — Curso PHP 8.5</p>
        </div>
    </footer>
</body>
</html>
