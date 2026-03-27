<?php
/**
 * Vista: formulario de login.
 *
 * Commit 27 — Esta vista ahora se renderiza DENTRO del layout auth.
 * Ya no incluye <!DOCTYPE>, <head>, <body> ni <footer>.
 * El layout (layouts/auth.php) pone el marco: card centrada, logo, fondo.
 *
 * ANTES (cada vista era un documento HTML completo):
 *   <!DOCTYPE html>
 *   <html><head>...</head>
 *   <body>
 *     <header>...</header>
 *     <main><!-- formulario --></main>
 *     <footer>...</footer>
 *   </body></html>
 *
 * DESPUÉS (la vista solo tiene el contenido específico):
 *   <h2>Login</h2>
 *   <form>...</form>
 *
 * Ventajas:
 *   - Si cambias el footer, lo cambias en UN solo archivo (el layout)
 *   - Las vistas son más cortas y fáciles de leer
 *   - Puedes cambiar el layout sin tocar las vistas
 *
 * Variables disponibles: $errors, $email, $appName, $currentYear
 */
?>

<h2 class="text-xl font-bold mb-6 text-text text-center">Iniciar sesion</h2>

<?php if (!empty($errors)): ?>
<div class="bg-red-50 border border-red-200 text-red-800 rounded-lg p-4 mb-4">
    <ul class="m-0 pl-5">
        <?php foreach ($errors as $error): ?>
        <li class="mb-1"><?= $error ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<form method="POST" action="?action=login" class="flex flex-col gap-4">
    <?= csrfField() ?>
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
            placeholder="Tu contrasena..."
            required
        >
    </div>
    <button type="submit" class="tw-btn-primary w-full justify-center mt-2">Iniciar sesion</button>
</form>

<p class="text-center text-sm text-text-light mt-4">
    ¿No tienes cuenta?
    <a href="?action=register" class="text-primary font-semibold hover:text-primary-dark transition-colors no-underline">Crear cuenta</a>
</p>
