# Plan — Nivel Básico: CSS y JS puros

## Objetivo general

Dominar los fundamentos de CSS y JavaScript vanilla construyendo componentes
reales sobre la Todo App existente. Al terminar, el alumno entiende box model,
flexbox, grid, selectores, eventos DOM, y puede crear interfaces interactivas
sin librerías externas.

---

## Commits

### Commit 1: Branding (HECHO)
- Guía de identidad visual (BRANDING.md)
- Design tokens como variables CSS
- Google Fonts Inter
- Header con gradient, transiciones parametrizadas

### Commit 2: Box model y layout
**Conceptos:** margin, padding, border, display, flexbox, grid

**Cambios:**
- Refactorizar el layout del dashboard con CSS Grid para las stats
- Mejorar el formulario con flexbox (label + input en línea en desktop)
- Añadir un contenedor con max-width responsive (clamp())
- Comentarios educativos explicando box model en cada componente

**El alumno aprende:**
- Diferencia entre margin y padding
- Cómo flexbox distribuye espacio (justify-content, align-items, gap)
- CSS Grid para layouts de columnas (grid-template-columns, repeat, fr)
- La función clamp() para valores responsive sin media queries

### Commit 3: Componentes CSS
**Conceptos:** selectores, pseudo-clases, pseudo-elementos, especificidad

**Cambios:**
- Rediseñar botones con estados visibles (:hover, :focus, :active, :disabled)
- Badges/chips para el estado de las tareas (completada, pendiente)
- Mejorar inputs con íconos usando ::before/::after
- Añadir focus-visible para accesibilidad del teclado
- Tooltips CSS puros con ::after + attr()

**El alumno aprende:**
- Pseudo-clases (:hover, :focus, :active, :first-child, :nth-child)
- Pseudo-elementos (::before, ::after, content)
- Especificidad CSS y cómo se resuelven conflictos
- Accesibilidad: focus-visible vs focus

### Commit 4: JS básico — DOM y eventos
**Conceptos:** querySelector, classList, addEventListener, event delegation

**Cambios:**
- Contador animado en las stats (cuenta de 0 al valor real)
- Búsqueda/filtro en tiempo real con input text
- Ordenar tareas por fecha o título (click en cabeceras)
- Event delegation para manejar clicks en la lista

**El alumno aprende:**
- Seleccionar elementos: getElementById, querySelector, querySelectorAll
- Modificar clases: classList.add/remove/toggle/contains
- Eventos: addEventListener, event.target, event delegation
- Manipular el DOM: textContent, innerHTML, createElement, appendChild

### Commit 5: Efectos JS
**Conceptos:** transiciones CSS + JS, requestAnimationFrame, IntersectionObserver

**Cambios:**
- Animación al agregar tarea (slide-in desde arriba)
- Animación al eliminar tarea (fade-out + slide-out)
- Animación de entrada al cargar la página (staggered: cada card aparece con delay)
- Smooth scroll al crear una tarea (scrollIntoView)

**El alumno aprende:**
- Combinar CSS transitions/animations con classList de JS
- requestAnimationFrame para animaciones fluidas
- @keyframes para definir animaciones CSS
- IntersectionObserver para animaciones al hacer scroll

### Commit 6: Dark mode
**Conceptos:** prefers-color-scheme, data attributes, localStorage

**Cambios:**
- Paleta de colores oscuros en variables CSS (data-theme="dark")
- Toggle switch en el header para cambiar tema
- Respetar preferencia del sistema (prefers-color-scheme)
- Guardar preferencia del usuario en localStorage
- Transición suave al cambiar de tema

**El alumno aprende:**
- Media query prefers-color-scheme
- Data attributes (data-theme) para cambiar variables CSS
- localStorage: getItem, setItem para persistir datos del lado del cliente
- El patrón: sistema → usuario → persistencia

---

## Resultado esperado

Al terminar el nivel básico, la Todo App tiene:
- Un sistema de diseño documentado con tokens
- Layout responsive con flexbox y grid
- Componentes con estados visuales claros
- Interacciones JS: filtrado, ordenamiento, animaciones
- Dark mode con persistencia

El alumno puede construir interfaces interactivas sin frameworks.
