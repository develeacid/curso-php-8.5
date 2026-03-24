# Implementation Plan — PHP 8.5: Todo App

## Visión General

Tutorial progresivo que construye una aplicación de gestión de tareas paso a paso.
Cada commit introduce un concepto nuevo de PHP puro, partiendo de un template
HTML/CSS/JS ya proporcionado.

---

## FASE 1: Fundamentos PHP

> **Objetivo:** Aprender la sintaxis básica de PHP y cómo genera HTML dinámico.

### Commit 1 — `init: template base HTML/CSS/JS`

- [ ] Template responsive con HTML semántico
- [ ] CSS con variables, flexbox/grid
- [ ] JS básico
- [ ] Estructura de carpetas inicial: `css/`, `js/`, `images/`
- [ ] Página estática de la Todo App funcionando sin backend

### Commit 2 — `feat: primer archivo PHP y sintaxis básica`

- [ ] Renombrar `index.html` → `index.php`
- [ ] Variables, tipos de datos, operadores
- [ ] `echo` y concatenación para renderizar HTML dinámico
- [ ] Interpolación en strings, comillas simples vs dobles
- [ ] Mostrar fecha/hora actual en el footer con `date()`

### Commit 3 — `feat: estructuras de control`

- [ ] Condicionales: `if/else`, `switch`, operador ternario
- [ ] Bucles: `for`, `while`, `foreach`
- [ ] Renderizar una lista de tareas desde un array hardcodeado
- [ ] Sintaxis alternativa para templates: `<?php if(): ?>...<?php endif; ?>`

### Commit 4 — `feat: funciones y arrays`

- [ ] Funciones propias: filtrar tareas completadas, contar pendientes
- [ ] Arrays asociativos para representar cada tarea (título, estado, fecha)
- [ ] Funciones de array: `array_filter`, `array_map`, `count`
- [ ] Mostrar estadísticas en el dashboard (total, completadas, pendientes)

### Commit 5 — `feat: includes y reutilización`

- [ ] `include` / `require` / `require_once`
- [ ] Separar header, footer, sidebar en archivos parciales (`partials/`)
- [ ] Archivo `config.php` para constantes de la app
- [ ] Estructura: `partials/header.php`, `partials/footer.php`

---

## FASE 2: Patrón MVC

> **Objetivo:** Entender la separación de responsabilidades con el patrón Modelo-Vista-Controlador.

### Commit 6 — `refactor: estructura MVC`

- [ ] Explicación teórica del patrón MVC
- [ ] Reorganizar carpetas:
  ```
  app/controllers/
  app/models/
  app/views/layouts/
  app/views/tasks/
  public/index.php  ← entry point único
  config/
  ```
- [ ] Router básico manual (`switch` sobre `$_GET['action']`)
- [ ] `public/index.php` como front controller

### Commit 7 — `feat: controladores y vistas`

- [ ] `TaskController.php` con métodos: `index()`, `show()`, `create()`
- [ ] Vistas separadas: `views/tasks/index.php`, `views/tasks/create.php`
- [ ] Layout principal que envuelve las vistas
- [ ] Pasar datos del controlador a la vista con `extract()`

### Commit 8 — `feat: modelos con datos estáticos`

- [ ] `Task.php` como modelo con métodos: `all()`, `find()`, `create()`
- [ ] Usa arrays estáticos (simula base de datos)
- [ ] Flujo completo MVC funcionando sin base de datos real

---

## FASE 3: Base de Datos

> **Objetivo:** Conectar la app a MySQL usando PDO con buenas prácticas de seguridad.

### Commit 9 — `feat: conexión a MySQL con PDO`

- [ ] Crear base de datos `todo_app` y tabla `tasks`
- [ ] Script SQL: `database/schema.sql`
- [ ] Clase `Database.php` con conexión PDO (singleton)
- [ ] Archivo `config/database.php` con credenciales
- [ ] Manejo de errores con `try/catch`

### Commit 10 — `feat: consultas SELECT`

- [ ] `SELECT * FROM tasks` — obtener todas las tareas
- [ ] `SELECT ... WHERE id = ?` — obtener una tarea por ID
- [ ] Prepared statements y prevención de SQL injection
- [ ] Métodos `fetchAll()` y `fetch()` de PDO
- [ ] Actualizar modelo `Task` para usar base de datos real

### Commit 11 — `feat: consultas INSERT, UPDATE, DELETE`

- [ ] Crear tarea: `INSERT INTO tasks ...`
- [ ] Actualizar estado: `UPDATE tasks SET ... WHERE id = ?`
- [ ] Eliminar tarea: `DELETE FROM tasks WHERE id = ?`
- [ ] Bind de parámetros con `execute([$params])`
- [ ] Métodos correspondientes en el modelo

---

## FASE 4: Formularios

> **Objetivo:** Manejar datos enviados por el usuario con validación y seguridad.

### Commit 12 — `feat: formulario de crear tarea`

- [ ] Formulario HTML con `method="POST"` y `action`
- [ ] `$_POST` para recibir datos en el controlador
- [ ] Validación básica en servidor (campos vacíos, longitud)
- [ ] Mostrar errores de validación en la vista
- [ ] Redirección con `header('Location: ...')` tras éxito

### Commit 13 — `feat: editar y eliminar tareas`

- [ ] Formulario de edición pre-rellenado con datos existentes
- [ ] Campo oculto para identificar acción (`$_POST['_method']`)
- [ ] Botón eliminar con confirmación JS
- [ ] Sanitización: `htmlspecialchars()`, `trim()`, `filter_input()`
- [ ] Protección CSRF básica con tokens en formularios

### Commit 14 — `feat: marcar tarea como completada`

- [ ] Toggle de estado completada/pendiente
- [ ] Actualización parcial vía formulario
- [ ] Filtros en la vista: todas, pendientes, completadas
- [ ] Parámetros GET para filtros: `?action=index&filter=completed`

---

## FASE 5: Autenticación

> **Objetivo:** Implementar registro, login y protección de rutas con sesiones PHP.

### Commit 15 — `feat: tabla users y registro`

- [ ] Tabla `users`: `id`, `name`, `email`, `password`, `created_at`
- [ ] Script SQL actualizado: `database/schema.sql`
- [ ] Modelo `User.php` y `AuthController.php`
- [ ] Formulario de registro
- [ ] `password_hash()` — nunca guardar contraseñas en texto plano

### Commit 16 — `feat: login y sesiones`

- [ ] `session_start()` y cómo funcionan las sesiones en PHP
- [ ] Formulario de login con email y contraseña
- [ ] `password_verify()` para comprobar credenciales
- [ ] Guardar usuario en `$_SESSION` tras login exitoso
- [ ] Redirección a dashboard tras login

### Commit 17 — `feat: protección de rutas y logout`

- [ ] Middleware básico: verificar sesión antes de rutas protegidas
- [ ] Función `requireAuth()` que redirige a login si no hay sesión
- [ ] Logout: `session_destroy()` y redirección
- [ ] Navbar dinámica: nombre de usuario o enlaces login/registro
- [ ] Cada usuario solo ve sus tareas: `WHERE user_id = ?`

### Commit 18 — `feat: mejoras finales y pulido`

- [ ] Mensajes flash en sesión ("Tarea creada correctamente")
- [ ] Página 404 personalizada
- [ ] Paginación básica de tareas
- [ ] `README.md` con instrucciones de instalación y ejecución

---

## Progreso General

| Fase                    | Commits | Estado       |
| ----------------------- | ------- | ------------ |
| Fase 1: Fundamentos PHP | 1–5     | ⬜ Pendiente |
| Fase 2: Patrón MVC      | 6–8     | ⬜ Pendiente |
| Fase 3: Base de Datos   | 9–11    | ⬜ Pendiente |
| Fase 4: Formularios     | 12–14   | ⬜ Pendiente |
| Fase 5: Autenticación   | 15–18   | ⬜ Pendiente |

---

## Notas

- Cada commit debe ser atómico: **un concepto = un commit**
- Usar `git log --oneline` para ver la progresión completa
- No avanzar a la siguiente fase sin completar y entender la anterior
- Iniciar servidor local: `php -S localhost:8000 -t public/`
