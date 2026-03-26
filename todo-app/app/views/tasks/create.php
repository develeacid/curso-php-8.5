<?php
/**
 * Vista: formulario para crear nueva tarea.
 *
 * Se renderiza dentro del layout app (layouts/app.php).
 *
 * Variables disponibles: $errors, $title, $description, $appName, $currentYear
 */
?>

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
            <label for="title" class="text-sm font-semibold text-text">Titulo</label>
            <input
                type="text"
                id="title"
                name="title"
                class="px-3 py-2.5 border border-border rounded bg-surface text-text text-base font-sans focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-colors"
                placeholder="Escribe el titulo de la tarea..."
                value="<?= $title ?>"
                required
            >
        </div>
        <div class="flex flex-col gap-1">
            <label for="description" class="text-sm font-semibold text-text">Descripcion</label>
            <textarea
                id="description"
                name="description"
                class="px-3 py-2.5 border border-border rounded bg-surface text-text text-base font-sans resize-y min-h-15 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-colors"
                placeholder="Descripcion opcional..."
                rows="3"
            ><?= $description ?></textarea>
        </div>
        <div class="flex flex-wrap gap-2 pt-1">
            <button type="submit" class="tw-btn-primary">Crear tarea</button>
            <a href="/?action=index" class="inline-flex items-center justify-center rounded font-semibold text-sm cursor-pointer transition-all px-5 py-2.5 bg-bg text-text border border-border hover:bg-border no-underline">Cancelar</a>
        </div>
    </form>
</section>
