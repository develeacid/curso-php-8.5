<?php
/**
 * Vista: formulario para editar tarea.
 *
 * Se renderiza dentro del layout app (layouts/app.php).
 *
 * Variables disponibles: $errors, $task, $appName, $currentYear
 */
?>

<section class="tw-card">
    <h2 class="text-lg font-bold mb-4 text-text">Editar tarea #<?= $task['id'] ?></h2>

    <?php if (!empty($errors)): ?>
    <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg p-4 mb-4">
        <ul class="m-0 pl-5">
            <?php foreach ($errors as $error): ?>
            <li class="mb-1"><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <form method="POST" action="?action=edit&id=<?= $task['id'] ?>" class="flex flex-col gap-4">
        <?= csrfField() ?>
        <div class="flex flex-col gap-1">
            <label for="title" class="form-label">Titulo</label>
            <input
                type="text"
                id="title"
                name="title"
                class="form-input"
                value="<?= $task['title'] ?>"
                required
            >
        </div>
        <div class="flex flex-col gap-1">
            <label for="description" class="form-label">Descripcion</label>
            <textarea
                id="description"
                name="description"
                class="form-input form-textarea"
                rows="3"
            ><?= $task['description'] ?></textarea>
        </div>
        <div class="flex flex-wrap gap-2 pt-1">
            <button type="submit" class="tw-btn-primary">Guardar cambios</button>
            <a href="/?action=index" class="tw-btn-secondary no-underline">Cancelar</a>
        </div>
    </form>
</section>
