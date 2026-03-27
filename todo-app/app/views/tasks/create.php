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
        <!--
            Formulario con componentes del plugin (Commit 34):
              form-label:    estilo centralizado para labels
              form-input:    estilo centralizado para inputs
              form-textarea: extiende form-input con resize y min-height
              tw-btn-secondary: boton secundario del @layer components
        -->
        <div class="flex flex-col gap-1">
            <label for="title" class="form-label">Titulo</label>
            <input
                type="text"
                id="title"
                name="title"
                class="form-input"
                placeholder="Escribe el titulo de la tarea..."
                value="<?= $title ?>"
                required
            >
        </div>
        <div class="flex flex-col gap-1">
            <label for="description" class="form-label">Descripcion</label>
            <textarea
                id="description"
                name="description"
                class="form-input form-textarea"
                placeholder="Descripcion opcional..."
                rows="3"
            ><?= $description ?></textarea>
        </div>
        <div class="flex flex-wrap gap-2 pt-1">
            <button type="submit" class="tw-btn-primary">Crear tarea</button>
            <a href="/?action=index" class="tw-btn-secondary no-underline">Cancelar</a>
        </div>
    </form>
</section>
