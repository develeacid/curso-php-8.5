# Plan — Nivel Avanzado: Layout Notion + Temas Selectos

## Objetivo general

Construir una interfaz de nivel profesional inspirada en Notion: sidebar
colapsable, dropdowns, transiciones fluidas, y layout adaptable entre
escritorio y móvil. Al final, empaquetar todo con Vite para producción.

---

## Commits

### Commit 13: Refactor a Alpine
**Conceptos:** x-for, x-model, $store, x-transition, Alpine plugins

**Cambios:**
- Búsqueda en tiempo real con x-model (sin addEventListener manual)
- Confirmación de eliminación con modal Alpine (x-show + x-transition)
- Notificaciones toast con Alpine (auto-dismiss)
- $store para estado global (tema dark/light)
- Comparar: "antes (JS vanilla)" vs "después (Alpine)"

**El alumno aprende:**
- x-model: two-way binding (input ↔ variable)
- x-transition: animaciones declarativas
- $store: estado compartido entre componentes
- La diferencia: 50 líneas de JS vanilla = 5 líneas de Alpine
- Cuándo Alpine es suficiente vs cuándo necesitas React/Vue

### Commit 14: Sidebar colapsable
**Conceptos:** layout con sidebar, position fixed/sticky, CSS transitions

**Cambios:**
- Reestructurar el layout: sidebar izquierda + contenido principal
- Sidebar con navegación: inicio, tareas, completadas, pendientes
- Botón para colapsar/expandir sidebar (icono hamburguesa → X)
- Transición suave al colapsar (width + opacity del texto)
- Sidebar colapsada muestra solo íconos
- El contenido principal se ajusta automáticamente (flex/grid)

**El alumno aprende:**
- Layout de dos columnas con CSS Grid o Flexbox
- position: fixed vs sticky para sidebars
- Transiciones de width y opacity combinadas
- Cómo el contenido principal reacciona al cambio de sidebar

### Commit 15: Dropdowns y modales
**Conceptos:** position absolute/relative, z-index, backdrop, focus trap

**Cambios:**
- Dropdown en el avatar/nombre del usuario (perfil, configuración, logout)
- Menú contextual al hacer click derecho en una tarea (editar, eliminar, duplicar)
- Modal de confirmación para eliminar (reemplaza el confirm() nativo)
- Modal de creación rápida de tarea (sin navegar a otra página)
- Cerrar dropdowns al hacer click fuera (click outside pattern)
- Focus trap en modales (Tab no sale del modal)

**El alumno aprende:**
- Posicionamiento: absolute dentro de relative
- z-index y stacking contexts
- Backdrop (overlay semitransparente detrás del modal)
- Focus trap para accesibilidad
- Click outside: detectar clicks fuera de un elemento

### Commit 16: Layout Notion mobile
**Conceptos:** overlay sidebar, swipe gestures, bottom navigation

**Cambios:**
- En mobile: sidebar se convierte en overlay (desliza desde la izquierda)
- Gesto swipe-right desde el borde para abrir sidebar
- Bottom navigation bar en mobile (inicio, crear, perfil)
- Floating action button (FAB) para crear tarea rápida
- Transiciones de entrada/salida del overlay (translateX + backdrop)

**El alumno aprende:**
- Sidebar como overlay en mobile vs sidebar fija en desktop
- Touch gestures con touchstart/touchmove/touchend
- Bottom navigation patterns (material design)
- FAB (floating action button) — cuándo y cómo usarlo
- Responsive layout que cambia de paradigma (sidebar → bottom nav)

### Commit 17: Transiciones avanzadas
**Conceptos:** @keyframes, animation, cubic-bezier, will-change, GPU acceleration

**Cambios:**
- Page transitions: fade al navegar entre vistas (crear, editar, listado)
- Skeleton loading: placeholder animado mientras cargan los datos
- Animación de reordenamiento al filtrar tareas (flip animation)
- Micro-interacciones: checkbox bounce, botón ripple effect
- Animación de entrada escalonada (stagger) para la lista de tareas
- Reducir movimiento para accesibilidad (prefers-reduced-motion)

**El alumno aprende:**
- @keyframes para definir pasos de una animación
- animation: nombre duración timing-function delay
- cubic-bezier para curvas de easing personalizadas
- will-change y transform para animaciones en GPU (60fps)
- prefers-reduced-motion: respetar preferencias del usuario

### Commit 18: Tailwind theme avanzado
**Conceptos:** extend, plugins, design tokens, CSS-in-config

**Cambios:**
- Configurar theme completo en tailwind.config.js (colores, fuentes, espaciado)
- Crear plugin custom de Tailwind para componentes del proyecto
- Variantes personalizadas (grupo-hover, estado de tarea)
- Animaciones custom definidas en el config
- Modo oscuro avanzado con variantes por componente
- Design tokens exportados desde el config (JS → CSS sincronizado)

**El alumno aprende:**
- theme.extend vs theme (extender vs reemplazar)
- Crear plugins de Tailwind (addUtilities, addComponents)
- Variantes personalizadas para estados específicos
- Cómo Tailwind genera solo el CSS que usas (tree-shaking)
- Arquitectura de tokens: un solo lugar define todo el sistema visual

### Commit 19: Vite — bundler moderno
**Conceptos:** HMR, ES modules, build de producción, tree-shaking, code splitting

**Cambios:**
- Migrar de "PHP + archivos estáticos" a "PHP + Vite"
- Instalar y configurar Vite con el plugin PHP
- Hot Module Replacement: cambios CSS/JS se ven sin recargar
- Entry points: main.js importa CSS y Alpine
- Build de producción: minificación, hashing, compresión
- Configurar PHP para usar los assets de Vite (manifest.json)

**El alumno aprende:**
- Qué es un bundler y por qué se usa (módulos, optimización)
- ES modules: import/export en el navegador
- HMR: feedback instantáneo durante desarrollo
- Build de producción: minify, hash, tree-shake
- manifest.json: cómo PHP sabe qué archivo cargar
- La diferencia entre desarrollo (Vite dev) y producción (Vite build)

---

## Resultado esperado

Al terminar el nivel avanzado, la Todo App tiene:
- Layout profesional tipo Notion (sidebar + contenido)
- Funciona perfectamente en desktop y mobile (dos paradigmas)
- Dropdowns, modales y menús contextuales
- Transiciones y animaciones fluidas (60fps)
- Sistema de diseño completo en Tailwind config
- Build moderno con Vite (HMR en desarrollo, optimizado en producción)

El alumno puede construir interfaces de nivel producción con herramientas modernas.

---

## Resumen de la progresión completa

| Nivel | Herramientas | Commits |
|-------|-------------|---------|
| Básico | CSS puro + JS vanilla | 1-6 |
| Intermedio | Media queries → Tailwind + Alpine + Layout público | 7-12 |
| Avanzado | Alpine refactor + Layout Notion + Vite | 13-19 |

**Total:** 19 commits que llevan al alumno de "cero CSS/JS" a "interfaz profesional con tooling moderno".
