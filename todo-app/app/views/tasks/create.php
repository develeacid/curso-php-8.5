<?php
/**
 * Vista: formulario para crear una nueva tarea.
 *
 * Conceptos del formulario HTML:
 *   - method="POST": envía los datos en el cuerpo de la petición (no en la URL)
 *   - action="?action=create": la URL a la que se envían los datos
 *   - name="title": el nombre del campo. PHP lo recibe como $_POST['title']
 *   - required: el navegador no deja enviar si el campo está vacío (validación HTML)
 *
 * Flujo:
 *   1. El usuario llena el formulario y hace clic en "Crear tarea"
 *   2. El navegador hace POST a /?action=create
 *   3. El controlador lee $_POST['title'] y $_POST['description']
 *   4. Llama a $taskModel->create() para insertar en la BD
 *   5. Redirige al listado con header('Location: /')
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $appName ?> - Nueva Tarea</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <h1 class="header__title"><?= $appName ?></h1>
            <p class="header__subtitle">Nueva tarea</p>
        </div>
    </header>

    <main class="container main">
        <section class="task-form">
            <h2 class="task-form__title">Crear nueva tarea</h2>

            <!--
                method="POST": los datos viajan en el cuerpo de la petición HTTP.
                A diferencia de GET, no se ven en la URL y no tienen límite de tamaño.

                action="?action=create": al enviar, el navegador hace POST a esta URL.
                El front controller lee action=create y llama a taskCreate(),
                que esta vez detecta REQUEST_METHOD === POST y procesa los datos.
            -->
            <?php
                // Mostramos los errores de validación (si los hay).
                // $errors es un array que el controlador preparó.
                // Si la validación falló, contiene mensajes como "El título es obligatorio."
            ?>
            <?php if (!empty($errors)): ?>
            <div class="alert alert--error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                    <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <form method="POST" action="?action=create" class="task-form__form">
                <?= csrfField() ?>
                <div class="task-form__group">
                    <label for="title" class="task-form__label">Título</label>
                    <!--
                        name="title": define la clave en $_POST['title'].
                        value="<?= $title ?>": si hubo errores, rellenamos con lo que
                        el usuario ya escribió para que no pierda su trabajo.
                        $title ya viene sanitizado desde el controlador.
                    -->
                    <input
                        type="text"
                        id="title"
                        name="title"
                        class="task-form__input"
                        placeholder="Escribe el título de la tarea..."
                        value="<?= $title ?>"
                        required
                    >
                </div>
                <div class="task-form__group">
                    <label for="description" class="task-form__label">Descripción</label>
                    <textarea
                        id="description"
                        name="description"
                        class="task-form__textarea"
                        placeholder="Descripción opcional..."
                        rows="3"
                    ><?= $description ?></textarea>
                </div>
                <div class="task-form__actions">
                    <button type="submit" class="btn btn--primary">Crear tarea</button>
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
