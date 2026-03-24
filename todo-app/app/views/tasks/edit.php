<?php
/**
 * Vista: formulario para editar una tarea existente.
 *
 * Similar a create.php, pero los campos vienen prellenados con los datos
 * actuales de la tarea (variable $task preparada por el controlador).
 *
 * Diferencias con create.php:
 *   - Los inputs tienen value="..." con los datos actuales
 *   - El action apunta a ?action=edit&id=X (incluye el id)
 *   - El textarea tiene contenido entre las etiquetas (no value)
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $appName ?> - Editar Tarea</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <h1 class="header__title"><?= $appName ?></h1>
            <p class="header__subtitle">Editar tarea</p>
        </div>
    </header>

    <main class="container main">
        <section class="task-form">
            <h2 class="task-form__title">Editar tarea #<?= $task['id'] ?></h2>

            <!--
                El action incluye el id en la URL para que el controlador
                sepa qué tarea actualizar: $_GET['id'].
            -->
            <?php if (!empty($errors)): ?>
            <div class="alert alert--error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                    <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <form method="POST" action="?action=edit&id=<?= $task['id'] ?>" class="task-form__form">
                <?= csrfField() ?>
                <div class="task-form__group">
                    <label for="title" class="task-form__label">Título</label>
                    <!--
                        value="...": prellenamos el input con el título actual.
                        Al enviar, PHP recibe el valor (modificado o no) en $_POST['title'].
                    -->
                    <input
                        type="text"
                        id="title"
                        name="title"
                        class="task-form__input"
                        value="<?= $task['title'] ?>"
                        required
                    >
                </div>
                <div class="task-form__group">
                    <label for="description" class="task-form__label">Descripción</label>
                    <!--
                        Los textarea no usan "value". El contenido va entre las etiquetas.
                        Por eso ponemos <?= $task['description'] ?> dentro del textarea.
                    -->
                    <textarea
                        id="description"
                        name="description"
                        class="task-form__textarea"
                        rows="3"
                    ><?= $task['description'] ?></textarea>
                </div>
                <div class="task-form__actions">
                    <button type="submit" class="btn btn--primary">Guardar cambios</button>
                    <a href="/" class="btn">Cancelar</a>
                </div>
            </form>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; <?= $currentYear ?> Todo App — Curso PHP 8.5</p>
        </div>
    </footer>
</body>
</html>
