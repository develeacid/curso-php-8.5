# Implementation Plan — PHP 8.5: Todo App

## Visión General

Tutorial progresivo que construye una aplicación de gestión de tareas paso a paso.
Cada commit introduce un concepto nuevo de PHP puro, partiendo de un template
HTML/CSS/JS ya proporcionado. Tras completar PHP, el curso continúa con CSS/JS
desde nivel básico hasta herramientas profesionales.

---

## FASE 1: Fundamentos PHP

> **Objetivo:** Aprender la sintaxis básica de PHP y cómo genera HTML dinámico.

### Commit 1 — `init: template base HTML/CSS/JS`

- [x] Template responsive con HTML semántico
- [x] CSS con variables, flexbox/grid
- [x] JS básico
- [x] Estructura de carpetas inicial: `css/`, `js/`, `images/`
- [x] Página estática de la Todo App funcionando sin backend

### Commit 2 — `feat: variables y tipos de datos PHP`

- [x] Renombrar `index.html` → `index.php`
- [x] Variables, tipos de datos, operadores
- [x] `echo` y concatenación para renderizar HTML dinámico
- [x] Interpolación en strings, comillas simples vs dobles
- [x] Arrays asociativos para representar cada tarea

### Commit 3 — `feat: estructuras de control`

- [x] Bucles: `foreach`
- [x] Renderizar una lista de tareas desde un array hardcodeado
- [x] Sintaxis alternativa para templates: `<?php if(): ?>...<?php endif; ?>`

### Commit 4 — `feat: funciones y arrays`

- [x] Funciones propias: filtrar tareas completadas, contar pendientes
- [x] Funciones de array: `array_filter`, `array_map`, `count`
- [x] Mostrar estadísticas en el dashboard (total, completadas, pendientes)

### Commit 5 — `feat: includes y reutilización`

- [x] `include` / `require` / `require_once`
- [x] Separar código en archivos con responsabilidades claras
- [x] Archivo `config.php` para constantes de la app

---

## FASE 2: Patrón MVC

> **Objetivo:** Entender la separación de responsabilidades con el patrón Modelo-Vista-Controlador.

### Commit 6 — `feat: front controller`

- [x] `public/index.php` como punto de entrada único
- [x] Router básico manual (`switch` sobre `$_GET['action']`)

### Commit 7 — `feat: controladores y vistas`

- [x] `TaskController.php` con métodos: `index()`, `show()`, `create()`
- [x] Vistas separadas: `views/tasks/index.php`, `views/tasks/create.php`
- [x] Layout principal que envuelve las vistas
- [x] Pasar datos del controlador a la vista con `extract()`

### Commit 8 — `feat: modelo Task`

- [x] `Task.php` como modelo con métodos: `all()`, `find()`, `create()`
- [x] Usa arrays estáticos (simula base de datos)
- [x] Flujo completo MVC funcionando sin base de datos real

---

## FASE 3: Base de Datos

> **Objetivo:** Conectar la app a MySQL usando PDO con buenas prácticas de seguridad.

### Commit 9 — `feat: conexión a MySQL con PDO`

- [x] Crear base de datos `todo_app` y tabla `tasks`
- [x] Script SQL: `database/schema.sql`
- [x] Clase `Database.php` con conexión PDO (singleton)
- [x] Archivo `config/database.php` con credenciales
- [x] Manejo de errores con `try/catch`

### Commit 10 — `feat: consultas SELECT`

- [x] `SELECT * FROM tasks` — obtener todas las tareas
- [x] `SELECT ... WHERE id = ?` — obtener una tarea por ID
- [x] Prepared statements y prevención de SQL injection
- [x] Métodos `fetchAll()` y `fetch()` de PDO
- [x] Actualizar modelo `Task` para usar base de datos real

### Commit 11 — `feat: CRUD completo`

- [x] Crear tarea: `INSERT INTO tasks ...`
- [x] Actualizar estado: `UPDATE tasks SET ... WHERE id = ?`
- [x] Eliminar tarea: `DELETE FROM tasks WHERE id = ?`
- [x] Bind de parámetros con `execute([$params])`
- [x] Métodos correspondientes en el modelo

---

## FASE 4: Formularios

> **Objetivo:** Manejar datos enviados por el usuario con validación y seguridad.

### Commit 12 — `feat: formularios y $_POST`

- [x] Formulario HTML con `method="POST"` y `action`
- [x] `$_POST` para recibir datos en el controlador
- [x] CRUD funcional desde el navegador
- [x] Redirección con `header('Location: ...')` tras éxito

### Commit 13 — `feat: validación y sanitización`

- [x] Validación básica en servidor (campos vacíos, longitud)
- [x] Sanitización: `htmlspecialchars()`, `trim()`, `filter_input()`
- [x] Mostrar errores de validación en la vista

### Commit 14 — `feat: tokens CSRF y sesiones`

- [x] Protección CSRF con tokens en formularios POST
- [x] `session_start()` para manejar tokens
- [x] Verificación de token en cada petición POST

---

## FASE 5: Autenticación

> **Objetivo:** Implementar registro, login y protección de rutas con sesiones PHP.

### Commit 15 — `feat: tabla users y modelo User`

- [x] Tabla `users`: `id`, `name`, `email`, `password`, `created_at`
- [x] Script SQL actualizado: `database/schema.sql`
- [x] Modelo `User.php`
- [x] `password_hash()` / `password_verify()`

### Commit 16 — `feat: autenticación completa`

- [x] `AuthController.php` con registro, login, logout
- [x] Formularios de registro y login
- [x] Guardar usuario en `$_SESSION` tras login exitoso
- [x] Middleware: verificar sesión antes de rutas protegidas
- [x] Función `requireAuth()` que redirige a login si no hay sesión
- [x] Navbar dinámica: nombre de usuario o enlaces login/registro
- [x] Cada usuario solo ve sus tareas: `WHERE user_id = ?`

---

## FASE 6: CSS Básico — Diseño y Componentes

> **Objetivo:** Dominar los fundamentos de CSS y JavaScript vanilla sobre la Todo App.

### Commit 17 — `feat: branding y design tokens`

- [x] Guía de identidad visual (BRANDING.md)
- [x] Design tokens como variables CSS
- [x] Google Fonts Inter
- [x] Header con gradient, transiciones parametrizadas

### Commit 18 — `feat: box model y layout`

- [x] Refactorizar layout con CSS Grid para stats
- [x] Formulario con flexbox (label + input en línea en desktop)
- [x] Contenedor con max-width responsive (`clamp()`)
- [x] Comentarios educativos explicando box model

### Commit 19 — `feat: componentes CSS`

- [x] Botones con estados visibles (:hover, :focus, :active, :disabled)
- [x] Badges/chips para estado de tareas
- [x] Focus-visible para accesibilidad del teclado
- [x] Tooltips CSS puros con ::after + attr()

### Commit 20 — `feat: JS básico — DOM y eventos`

- [x] Contador animado en las stats
- [x] Búsqueda/filtro en tiempo real
- [x] Ordenar tareas por fecha o título
- [x] Event delegation para clicks en la lista

### Commit 21 — `feat: efectos JS`

- [x] Animación al agregar tarea (slide-in)
- [x] Animación al eliminar tarea (fade-out + slide-out)
- [x] Animación de entrada staggered al cargar
- [x] Smooth scroll al crear tarea

### Commit 22 — `feat: dark mode`

- [x] Paleta oscura en variables CSS (data-theme="dark")
- [x] Toggle switch en el header
- [x] Respetar prefers-color-scheme del sistema
- [x] Persistir preferencia en localStorage

---

## FASE 7: CSS Intermedio — Responsividad y Tailwind

> **Objetivo:** Dominar responsividad manual y luego migrar a herramientas profesionales.

### Commit 23 — `feat: media queries y mobile-first`

- [x] Enfoque mobile-first (estilos base = mobile, media queries = desktop)
- [x] Breakpoints: sm (640px), md (768px), lg (1024px)
- [x] Stats, task items y formularios adaptables
- [x] Menú hamburguesa CSS puro

### Commit 24 — `feat: JS responsive`

- [x] matchMedia() para detectar breakpoints desde JS
- [x] Touch events: swipe left para eliminar tarea en mobile
- [x] Pull-to-refresh visual
- [x] ResizeObserver para adaptar componentes

### Commit 25 — `feat: setup Tailwind CSS v4`

- [x] npm init y dependencias
- [x] Configurar Tailwind con colores del branding
- [x] Script de build en package.json
- [x] Archivo de entrada CSS con design tokens

### Commit 26 — `feat: refactor a Tailwind CSS`

- [x] Migración completa de todas las vistas
- [x] Responsive con prefijos (sm:, md:, lg:)
- [x] Dark mode con prefijo dark:
- [x] Eliminación de CSS custom redundante

---

## FASE 8: CSS Avanzado — Layout Profesional ⬅️ SIGUIENTE

> **Objetivo:** Construir una interfaz profesional tipo Notion con herramientas modernas.

### Commit 27 — `feat: layout público y landing page`

- [ ] Layout público para páginas sin autenticación (login, registro, landing)
- [ ] Landing page: hero section, features, call-to-action
- [ ] Layout auth: centrado vertical, card flotante
- [ ] Sistema para elegir layout desde PHP según la ruta

### Commit 28 — `feat: setup Alpine.js`

- [ ] Incluir Alpine.js via CDN
- [ ] Reimplementar filtros con x-data y x-show
- [ ] Toggle dark mode con Alpine
- [ ] Mostrar/ocultar elementos con x-show + transiciones

### Commit 29 — `feat: refactor a Alpine.js`

- [ ] Búsqueda en tiempo real con x-model
- [ ] Modal de confirmación con Alpine (x-show + x-transition)
- [ ] Notificaciones toast con auto-dismiss
- [ ] $store para estado global (tema dark/light)

### Commit 30 — `feat: sidebar colapsable`

- [ ] Layout: sidebar izquierda + contenido principal
- [ ] Navegación: inicio, tareas, completadas, pendientes
- [ ] Colapsar/expandir con transición suave
- [ ] Sidebar colapsada muestra solo íconos

### Commit 31 — `feat: dropdowns y modales`

- [ ] Dropdown en avatar/nombre del usuario
- [ ] Menú contextual en tareas (editar, eliminar, duplicar)
- [ ] Modal de eliminación (reemplaza confirm() nativo)
- [ ] Modal de creación rápida
- [ ] Focus trap y click outside

### Commit 32 — `feat: layout mobile tipo Notion`

- [ ] Sidebar como overlay en mobile (desliza desde la izquierda)
- [ ] Swipe-right desde el borde para abrir sidebar
- [ ] Bottom navigation bar en mobile
- [ ] Floating action button (FAB)

### Commit 33 — `feat: transiciones avanzadas`

- [ ] Page transitions entre vistas
- [ ] Skeleton loading
- [ ] Micro-interacciones: checkbox bounce, ripple effect
- [ ] prefers-reduced-motion para accesibilidad

### Commit 34 — `feat: Tailwind theme avanzado`

- [ ] Theme completo en tailwind config
- [ ] Plugin custom de Tailwind
- [ ] Variantes personalizadas
- [ ] Animaciones custom en config

### Commit 35 — `feat: Vite — bundler moderno`

- [ ] Migrar a PHP + Vite
- [ ] Hot Module Replacement
- [ ] Entry points: main.js importa CSS y Alpine
- [ ] Build de producción: minificación, hashing
- [ ] manifest.json para integración con PHP

---

## Progreso General

| Fase                                 | Commits | Estado         |
| ------------------------------------ | ------- | -------------- |
| Fase 1: Fundamentos PHP             | 1–5     | ✅ Completada  |
| Fase 2: Patrón MVC                  | 6–8     | ✅ Completada  |
| Fase 3: Base de Datos               | 9–11    | ✅ Completada  |
| Fase 4: Formularios                 | 12–14   | ✅ Completada  |
| Fase 5: Autenticación               | 15–16   | ✅ Completada  |
| Fase 6: CSS Básico                  | 17–22   | ✅ Completada  |
| Fase 7: CSS Intermedio + Tailwind   | 23–26   | ✅ Completada  |
| Fase 8: CSS Avanzado + Layout Prof. | 27–35   | ⬜ Pendiente   |

---

## Notas

- Cada commit debe ser atómico: **un concepto = un commit**
- Usar `git log --oneline` para ver la progresión completa
- No avanzar a la siguiente fase sin completar y entender la anterior
- Iniciar servidor local: `php -S localhost:8000 -t public/`
- Build CSS: `cd todo-app && npm run build`
