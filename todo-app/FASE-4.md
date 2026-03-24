# Fase 4 — Formularios

## Objetivos

- Enviar datos del usuario al servidor con formularios HTML y $_POST
- Implementar un enrutador simple con $_GET['action']
- Validar y sanitizar datos en el servidor
- Proteger formularios con tokens CSRF

## Prerrequisitos

- Fase 3 completada (CRUD con base de datos funcionando)

---

## Conceptos Clave

### Superglobales de PHP

```php
$_GET['action']              // Parámetros de la URL (?action=create)
$_POST['title']              // Datos enviados por formulario POST
$_SERVER['REQUEST_METHOD']   // "GET" o "POST"
$_SESSION['user_id']         // Datos persistentes entre peticiones
```

### Formularios HTML → PHP

```html
<!-- El atributo "name" define la clave en $_POST -->
<form method="POST" action="?action=create">
    <input name="title" type="text">        <!-- $_POST['title'] -->
    <textarea name="description"></textarea>  <!-- $_POST['description'] -->
    <button type="submit">Crear</button>
</form>
```

### Patrón POST-Redirect-GET

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Procesar datos...
    header('Location: /');  // Redirigir
    exit;                   // SIEMPRE después de redirect
}
```

### Sanitización y validación

```php
// Sanitizar: limpiar datos peligrosos
$title = htmlspecialchars(trim($_POST['title']), ENT_QUOTES, 'UTF-8');

// Validar: comprobar reglas de negocio
if ($title === '') {
    $errors[] = 'El título es obligatorio.';
}
```

### CSRF (Cross-Site Request Forgery)

```php
// Generar token en el formulario
<input type="hidden" name="csrf_token" value="<?= $token ?>">

// Verificar token al recibir POST
if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    die('Token inválido');
}
```

---

## Commits de esta fase

| Commit | Concepto |
|--------|----------|
| 12 | $_POST, formularios funcionales, enrutador con switch |
| 13 | Validación, sanitización, htmlspecialchars |
| 14 | Tokens CSRF, sesiones, checklist de seguridad |

---

**Anterior:** [Fase 3 — Base de Datos](FASE-3.md)
**Siguiente:** [Fase 5 — Autenticación](FASE-5.md)
