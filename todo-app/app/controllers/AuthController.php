<?php
/**
 * Fase 5 — Commits 16-17: Controlador de autenticación
 *
 * Gestiona registro, login y logout de usuarios.
 * Usa sesiones ($_SESSION) para recordar al usuario entre peticiones.
 *
 * ¿Cómo funcionan las sesiones?
 *   1. session_start() crea o reanuda una sesión (ya se llama en public/index.php)
 *   2. Al hacer login, guardamos el id del usuario en $_SESSION['user_id']
 *   3. En cada petición, verificamos si $_SESSION['user_id'] existe
 *   4. Al hacer logout, destruimos la sesión con session_destroy()
 *
 * $_SESSION es un array superglobal que persiste entre peticiones.
 * PHP guarda los datos en el servidor y le da al navegador una cookie (PHPSESSID).
 */

/**
 * Acción: registrar un nuevo usuario.
 */
function authRegister(string $basePath): void
{
    global $appName, $appSubtitle, $currentYear;

    $errors = [];
    $name = '';
    $email = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $errors[] = 'Token de seguridad inválido.';
        } else {
            $name = sanitize($_POST['name'] ?? '');
            $email = sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $passwordConfirm = $_POST['password_confirm'] ?? '';

            // Validaciones
            if ($name === '') {
                $errors[] = 'El nombre es obligatorio.';
            }

            // filter_var() valida formato de email.
            // FILTER_VALIDATE_EMAIL verifica que tenga @ y dominio válido.
            // Es una función nativa de PHP para validar formatos comunes.
            if ($email === '') {
                $errors[] = 'El email es obligatorio.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'El email no tiene un formato válido.';
            }

            if (mb_strlen($password) < 6) {
                $errors[] = 'La contraseña debe tener al menos 6 caracteres.';
            }

            if ($password !== $passwordConfirm) {
                $errors[] = 'Las contraseñas no coinciden.';
            }

            // Verificar que el email no esté registrado
            if (empty($errors)) {
                $userModel = new User();
                if ($userModel->emailExists($email)) {
                    $errors[] = 'Este email ya está registrado.';
                }
            }

            // Si no hay errores, crear el usuario y hacer login automático
            if (empty($errors)) {
                $userModel = new User();
                $userId = $userModel->create($name, $email, $password);

                // Guardar el id en la sesión = usuario logueado
                $_SESSION['user_id'] = $userId;
                $_SESSION['user_name'] = $name;

                header('Location: /?action=index');
                exit;
            }
        }
    }

    // Renderizar con el layout auth (card centrada)
    $pageTitle = $appName . ' - Registro';
    $viewPath = $basePath . '/app/views/auth/register.php';
    require $basePath . '/app/views/layouts/auth.php';
}

/**
 * Acción: iniciar sesión.
 */
function authLogin(string $basePath): void
{
    global $appName, $appSubtitle, $currentYear;

    $errors = [];
    $email = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $errors[] = 'Token de seguridad inválido.';
        } else {
            $email = sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($email === '' || $password === '') {
                $errors[] = 'Email y contraseña son obligatorios.';
            }

            if (empty($errors)) {
                $userModel = new User();
                $user = $userModel->authenticate($email, $password);

                if ($user === false) {
                    // Mensaje genérico a propósito: no revelamos si el email existe o no.
                    // Si dijéramos "email no encontrado", un atacante podría descubrir
                    // qué emails están registrados.
                    $errors[] = 'Email o contraseña incorrectos.';
                } else {
                    // Login exitoso — guardar en sesión
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];

                    header('Location: /?action=index');
                    exit;
                }
            }
        }
    }

    // Renderizar con el layout auth (card centrada)
    $pageTitle = $appName . ' - Iniciar Sesion';
    $viewPath = $basePath . '/app/views/auth/login.php';
    require $basePath . '/app/views/layouts/auth.php';
}

/**
 * Acción: cerrar sesión.
 *
 * session_destroy() elimina todos los datos de la sesión en el servidor.
 * Pero la cookie PHPSESSID sigue en el navegador hasta que expire.
 * Por eso también limpiamos $_SESSION y regeneramos el id.
 */
function authLogout(): void
{
    // Vaciar el array de sesión
    $_SESSION = [];

    // Eliminar la cookie de sesión del navegador
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    // Destruir la sesión en el servidor
    session_destroy();

    header('Location: /?action=login');
    exit;
}

/**
 * Verifica si hay un usuario logueado.
 *
 * Función helper que usaremos para proteger rutas.
 * Si no hay sesión activa, redirige al login.
 */
function requireAuth(): void
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: /?action=login');
        exit;
    }
}

/**
 * Devuelve el id del usuario logueado o null.
 */
function currentUserId(): ?int
{
    return $_SESSION['user_id'] ?? null;
}
