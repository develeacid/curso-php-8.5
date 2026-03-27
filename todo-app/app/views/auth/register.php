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
        <label for="name" class="form-label">Nombre</label>
        <input
            type="text"
            id="name"
            name="name"
            class="form-input"
            placeholder="Tu nombre..."
            value="<?= $name ?>"
            required
        >
    </div>
    <div class="flex flex-col gap-1">
        <label for="email" class="form-label">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            class="form-input"
            placeholder="tu@email.com"
            value="<?= $email ?>"
            required
        >
    </div>
    <div class="flex flex-col gap-1">
        <label for="password" class="form-label">Contrasena</label>
        <input
            type="password"
            id="password"
            name="password"
            class="form-input"
            placeholder="Minimo 6 caracteres..."
            required
            minlength="6"
        >
    </div>
    <div class="flex flex-col gap-1">
        <label for="password_confirm" class="form-label">Confirmar contrasena</label>
        <input
            type="password"
            id="password_confirm"
            name="password_confirm"
            class="form-input"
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
