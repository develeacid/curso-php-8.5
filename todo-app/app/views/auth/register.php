<?php
/**
 * Vista: formulario de registro.
 *
 * Se renderiza dentro del layout auth (layouts/auth.php).
 * Solo contiene el formulario — el layout pone el marco visual.
 *
 * Variables disponibles: $errors, $name, $email, $appName, $currentYear
 */
?>

<h2 class="text-xl font-bold mb-6 text-text text-center">Crear cuenta</h2>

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
            class="px-3 py-2.5 border border-border rounded bg-bg text-text text-base font-sans focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-colors"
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
            class="px-3 py-2.5 border border-border rounded bg-bg text-text text-base font-sans focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-colors"
            placeholder="tu@email.com"
            value="<?= $email ?>"
            required
        >
    </div>
    <div class="flex flex-col gap-1">
        <label for="password" class="text-sm font-semibold text-text">Contrasena</label>
        <input
            type="password"
            id="password"
            name="password"
            class="px-3 py-2.5 border border-border rounded bg-bg text-text text-base font-sans focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-colors"
            placeholder="Minimo 6 caracteres..."
            required
            minlength="6"
        >
    </div>
    <div class="flex flex-col gap-1">
        <label for="password_confirm" class="text-sm font-semibold text-text">Confirmar contrasena</label>
        <input
            type="password"
            id="password_confirm"
            name="password_confirm"
            class="px-3 py-2.5 border border-border rounded bg-bg text-text text-base font-sans focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-colors"
            placeholder="Repite la contrasena..."
            required
        >
    </div>
    <button type="submit" class="tw-btn-primary w-full justify-center mt-2">Crear cuenta</button>
</form>

<p class="text-center text-sm text-text-light mt-4">
    ¿Ya tienes cuenta?
    <a href="?action=login" class="text-primary font-semibold hover:text-primary-dark transition-colors no-underline">Iniciar sesion</a>
</p>
