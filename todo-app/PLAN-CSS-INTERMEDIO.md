# Plan — Nivel Intermedio: Responsividad + Tailwind/Alpine

## Objetivo general

Pasar de CSS/JS puro a herramientas profesionales. El alumno primero domina
responsividad manual (media queries, mobile-first), y luego experimenta el
"antes/después" al refactorizar a Tailwind CSS y Alpine.js, entendiendo
por qué existen estas herramientas y cuándo usarlas.

---

## Commits

### Commit 7: Media queries y mobile-first
**Conceptos:** media queries, breakpoints, mobile-first, unidades relativas

**Cambios:**
- Rediseñar con enfoque mobile-first (estilos base = mobile, media queries = desktop)
- Definir breakpoints: sm (640px), md (768px), lg (1024px)
- Stats: 1 columna en mobile → 3 columnas en desktop
- Task items: layout vertical en mobile → horizontal en desktop
- Formularios: inputs apilados en mobile → en línea en desktop
- Menú hamburguesa CSS puro (checkbox hack)

**El alumno aprende:**
- Mobile-first vs desktop-first (por qué mobile-first es mejor)
- @media (min-width: Xpx) para estilos progresivos
- Viewport units (vw, vh, dvh)
- El checkbox hack para toggles sin JS

### Commit 8: JS responsive
**Conceptos:** matchMedia, touch events, ResizeObserver

**Cambios:**
- matchMedia() para detectar breakpoints desde JS
- Touch events: swipe left para eliminar tarea en mobile
- Pull-to-refresh visual (animación al hacer pull-down)
- ResizeObserver para adaptar componentes dinámicamente

**El alumno aprende:**
- window.matchMedia() como alternativa JS a media queries
- Touch events: touchstart, touchmove, touchend
- Diferencia entre touch y mouse events
- ResizeObserver para observar cambios de tamaño de elementos

### Commit 9: Setup Tailwind CSS
**Conceptos:** npm, Node.js, build tools, utility-first CSS

**Cambios:**
- npm init en el proyecto
- Instalar tailwindcss como dependencia de desarrollo
- Configurar tailwind.config.js con los colores del BRANDING.md
- Crear archivo de entrada CSS con @tailwind directives
- Script de build en package.json
- Mantener el CSS actual funcionando en paralelo (migración gradual)

**El alumno aprende:**
- Qué es npm y package.json
- Dependencias de desarrollo (devDependencies) vs producción
- Cómo funciona un build de CSS (input → procesamiento → output)
- La filosofía utility-first: clases pequeñas y componibles

### Commit 10: Refactor a Tailwind
**Conceptos:** utility classes, @apply, responsive prefixes (sm:, md:, lg:)

**Cambios:**
- Migrar componente por componente (stats → buttons → forms → task list)
- Mostrar "antes (CSS puro)" vs "después (Tailwind)" en comentarios
- Responsive con prefijos: `grid-cols-1 md:grid-cols-3`
- Dark mode con prefijo: `dark:bg-gray-900 dark:text-white`
- Extraer componentes repetidos con @apply

**El alumno aprende:**
- Leer y escribir clases utility (flex, gap-4, p-4, rounded-lg, etc.)
- Responsive con prefijos (sm:, md:, lg:)
- Dark mode con prefijo dark:
- Cuándo usar @apply vs clases directas
- Por qué 200 líneas de CSS custom = 0 líneas con Tailwind

### Commit 11: Layout público
**Conceptos:** múltiples layouts, layout auth vs layout app, composición de vistas

**Cambios:**
- Layout público para páginas sin autenticación (login, registro, landing)
- Landing page sencilla: hero section, features, call-to-action
- Layout auth: centrado vertical, card flotante, fondo con patrón/gradient
- Layout app (existente): header + contenido (dashboard de tareas)
- Sistema para elegir layout desde PHP según la ruta
- Ambos layouts construidos con Tailwind

**El alumno aprende:**
- Por qué una app necesita más de un layout (público vs privado)
- Composición: un layout es un "envoltorio" que comparten varias páginas
- Cómo implementar layouts en PHP puro (include condicional)
- Diseño de landing pages: hero, features, CTA
- Consistencia visual entre layouts (mismos tokens, distinta estructura)

### Commit 12: Setup Alpine.js
**Conceptos:** declarative JS, x-data, x-show, x-on, x-bind

**Cambios:**
- Incluir Alpine.js via CDN (sin build step)
- Reimplementar filtros con x-data y x-show
- Toggle de dark mode con Alpine en vez de JS vanilla
- Mostrar/ocultar elementos con x-show + transiciones

**El alumno aprende:**
- Qué es un framework declarativo vs imperativo
- x-data: definir estado reactivo en el HTML
- x-show/x-if: mostrar/ocultar según condición
- x-on (@click): manejar eventos inline
- x-bind (:class): clases dinámicas

---

## Resultado esperado

Al terminar el nivel intermedio, la Todo App tiene:
- Diseño 100% responsive (mobile-first)
- Tailwind CSS como framework de estilos
- Dos layouts: público (landing/auth) y privado (dashboard)
- Alpine.js para interactividad declarativa
- Build process con npm
- El alumno entiende POR QUÉ se usan estas herramientas (vivió el antes/después)
