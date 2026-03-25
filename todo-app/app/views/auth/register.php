<?php
/**
 * Vista: formulario de registro — Migrada a Tailwind CSS v4.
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
    <link rel="stylesheet" href="css/tailwind.css">
</head>
<body class="font-sans bg-bg text-text min-h-screen flex flex-col leading-relaxed antialiased">
    <header class="bg-linear-to-br from-primary to-primary-dark text-white py-6 md:py-8 text-center">
        <div class="w-full max-w-4xl mx-auto px-4 md:px-8">
            <h1 class="text-xl md:text-3xl font-extrabold tracking-tight"><?= $appName ?></h1>
            <p class="text-base opacity-80 mt-1">Crear cuenta</p>
        </div>
    </header>

    <main class="w-full max-w-4xl mx-auto px-4 md:px-8 flex-1 py-6 md:py-8 flex flex-col gap-6">
        <section class="tw-card">
            <h2 class="text-lg font-bold mb-4 text-text">Registro</h2>

            <?php if (!empty($errors)): ?>
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg p-4 mb-4">
                <ul class="m-0 pl-5">
                    <?php foreach ($errors as $error): ?>
                    <li class="mb-1"><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <form method="POST" action="?action=register" class="flex flex-col gap-4">
                <?= csrfField() ?>
                <div class="flex flex-col gap-1">
                    <label for="name" class="text-sm font-semibold text-text">Nombre</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="px-3 py-2.5 border border-border rounded bg-surface text-text text-base font-sans focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-colors"
                        placeholder="Tu nombre..."
                        value="<?= $name ?>"
                        required
                    >
                </div>
                <div class="flex flex-col gap-1">
                    <label for="email" class="text-sm font-semibold text-text">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="px-3 py-2.5 border border-border rounded bg-surface text-text text-base font-sans focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-colors"
                        placeholder="tu@email.com"
                        value="<?= $email ?>"
                        required
                    >
                </div>
                <div class="flex flex-col gap-1">
                    <label for="password" class="text-sm font-semibold text-text">Contraseña</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="px-3 py-2.5 border border-border rounded bg-surface text-text text-base font-sans focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-colors"
                        placeholder="Mínimo 6 caracteres..."
                        required
                        minlength="6"
                    >
                </div>
                <div class="flex flex-col gap-1">
                    <label for="password_confirm" class="text-sm font-semibold text-text">Confirmar contraseña</label>
                    <input
                        type="password"
                        id="password_confirm"
                        name="password_confirm"
                        class="px-3 py-2.5 border border-border rounded bg-surface text-text text-base font-sans focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-colors"
                        placeholder="Repite la contraseña..."
                        required
                    >
                </div>
                <div class="flex flex-wrap gap-2 pt-1">
                    <button type="submit" class="tw-btn-primary">Crear cuenta</button>
                    <a href="?action=login" class="inline-flex items-center justify-center rounded font-semibold text-sm cursor-pointer transition-all px-5 py-2.5 bg-bg text-text border border-border hover:bg-border no-underline">Ya tengo cuenta</a>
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
