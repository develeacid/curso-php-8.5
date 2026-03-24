# Fase 5 — Autenticación

## Objetivos

- Registrar usuarios con contraseñas hasheadas (password_hash)
- Implementar login con verificación segura (password_verify)
- Usar sesiones para mantener al usuario logueado
- Proteger rutas para que solo usuarios autenticados accedan
- Vincular tareas a usuarios (cada uno ve solo las suyas)

## Prerrequisitos

- Fase 4 completada (formularios con validación y CSRF)
- MySQL con la tabla users creada (`mysql -u root < database/schema.sql`)

---

## Conceptos Clave

### Hashing de contraseñas

```php
// NUNCA guardar contraseñas en texto plano
// password_hash() genera un hash bcrypt irreversible
$hash = password_hash('mi_contraseña', PASSWORD_DEFAULT);
// → '$2y$12$abc123...' (60+ caracteres)

// password_verify() compara sin exponer la contraseña
password_verify('mi_contraseña', $hash);  // true
password_verify('otra', $hash);           // false
```

### Sesiones

```php
session_start();                          // Iniciar/reanudar sesión

$_SESSION['user_id'] = $user['id'];      // Guardar dato en sesión
$userId = $_SESSION['user_id'] ?? null;   // Leer dato de sesión

session_destroy();                        // Cerrar sesión
```

### Protección de rutas

```php
function requireAuth(): void {
    if (!isset($_SESSION['user_id'])) {
        header('Location: /?action=login');
        exit;
    }
}

// En el enrutador:
case 'create':
    requireAuth();      // Si no hay sesión, redirige a login
    taskCreate($basePath);
    break;
```

### Tareas por usuario

```sql
-- Cada tarea pertenece a un usuario
SELECT * FROM tasks WHERE user_id = ?

-- Un usuario NO puede ver tareas de otro
SELECT * FROM tasks WHERE id = ? AND user_id = ?
```

---

## Prueba manual guiada

Para verificar que la autenticación funciona correctamente:

1. **Abre dos navegadores distintos** (ej. Chrome y Firefox)
2. **En el primero:** registra el usuario "Alice" (alice@test.com)
3. **En el segundo:** registra el usuario "Bob" (bob@test.com)
4. **Con Alice:** crea 3 tareas
5. **Con Bob:** crea 2 tareas diferentes
6. **Verifica:** Alice solo ve sus 3 tareas, Bob solo ve sus 2
7. **Con Alice:** intenta acceder a `?action=edit&id=X` donde X es un id de Bob → debería redirigir al listado
8. **Cierra sesión** en ambos navegadores
9. **Sin login:** intenta acceder a `http://localhost:8000/` → debería redirigir a login

---

## Commits de esta fase

| Commit | Concepto |
|--------|----------|
| 15 | Tabla users, modelo User, password_hash/verify |
| 16-18 | Registro, login, logout, rutas protegidas, tareas por usuario |

---

## Estructura final del proyecto

```
todo-app/
├── app/
│   ├── controllers/
│   │   ├── AuthController.php      ← Registro, login, logout
│   │   └── TaskController.php      ← CRUD de tareas + validación + CSRF
│   ├── models/
│   │   ├── Database.php            ← Conexión PDO (singleton)
│   │   ├── Task.php                ← CRUD con filtro por user_id
│   │   └── User.php                ← Registro y autenticación
│   └── views/
│       ├── auth/
│       │   ├── login.php           ← Formulario de login
│       │   └── register.php        ← Formulario de registro
│       └── tasks/
│           ├── index.php           ← Listado de tareas
│           ├── create.php          ← Formulario nueva tarea
│           └── edit.php            ← Formulario editar tarea
├── config/
│   └── database.php                ← Configuración de la BD
├── database/
│   ├── schema.sql                  ← Estructura de tablas
│   └── seed.php                    ← Datos de ejemplo
├── includes/
│   └── config.php                  ← Configuración de la app
├── public/
│   ├── index.php                   ← Front Controller + enrutador
│   ├── css/style.css
│   └── js/app.js
├── FASE-1.md                       ← Guía: Preparación del entorno
├── FASE-2.md                       ← Guía: Patrón MVC
├── FASE-3.md                       ← Guía: Base de datos
├── FASE-4.md                       ← Guía: Formularios
├── FASE-5.md                       ← Guía: Autenticación (este archivo)
└── SEGURIDAD.md                    ← Checklist de seguridad
```

---

**Anterior:** [Fase 4 — Formularios](FASE-4.md)
