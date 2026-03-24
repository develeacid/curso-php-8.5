<?php
/**
 * Vista: formulario de registro.
 *
 * Variables disponibles: $errors, $name, $email, $appName, $currentYear
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $appName ?> - Registro</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <h1 class="header__title"><?= $appName ?></h1>
            <p class="header__subtitle">Crear cuenta</p>
        </div>
    </header>

    <main class="container main">
        <section class="task-form">
            <h2 class="task-form__title">Registro</h2>

            <?php if (!empty($errors)): ?>
            <div class="alert alert--error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                    <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <form method="POST" action="?action=register" class="task-form__form">
                <?= csrfField() ?>
                <div class="task-form__group">
                    <label for="name" class="task-form__label">Nombre</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="task-form__input"
                        placeholder="Tu nombre..."
                        value="<?= $name ?>"
                        required
                    >
                </div>
                <div class="task-form__group">
                    <label for="email" class="task-form__label">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="task-form__input"
                        placeholder="tu@email.com"
                        value="<?= $email ?>"
                        required
                    >
                </div>
                <div class="task-form__group">
                    <label for="password" class="task-form__label">Contraseña</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="task-form__input"
                        placeholder="Mínimo 6 caracteres..."
                        required
                        minlength="6"
                    >
                </div>
                <div class="task-form__group">
                    <label for="password_confirm" class="task-form__label">Confirmar contraseña</label>
                    <input
                        type="password"
                        id="password_confirm"
                        name="password_confirm"
                        class="task-form__input"
                        placeholder="Repite la contraseña..."
                        required
                    >
                </div>
                <div class="task-form__actions">
                    <button type="submit" class="btn btn--primary">Crear cuenta</button>
                    <a href="?action=login" class="btn">Ya tengo cuenta</a>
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
