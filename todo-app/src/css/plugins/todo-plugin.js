/**
 * Plugin custom de Tailwind — Todo App
 * =====================================
 *
 * ¿Que es un plugin de Tailwind?
 * Un archivo JS que extiende Tailwind con tus propias utilidades,
 * componentes y variantes. Es como "ensenarle" nuevas clases a Tailwind.
 *
 * En Tailwind v4, los plugins se cargan con @plugin en el CSS:
 *   @plugin "./plugins/todo-plugin.js";
 *
 * ¿Por que un plugin en vez de @apply?
 * - @apply crea clases individuales (1 clase = 1 componente)
 * - Un plugin puede crear FAMILIAS de clases con logica
 * - Puede generar variantes dinamicas (task-completed:, task-pending:)
 * - Puede crear utilidades con valores arbitrarios
 *
 * API del plugin (lo que recibe la funcion):
 *   addBase()       → estilos base (como @layer base)
 *   addComponents() → componentes reutilizables (como @layer components)
 *   addUtilities()  → utilidades nuevas (como @layer utilities)
 *   addVariant()    → variantes CSS personalizadas
 *   matchUtilities()→ utilidades con valores dinamicos (ej: stagger-[100ms])
 *   theme()         → acceder a los tokens del @theme
 *
 * Diferencia entre componentes y utilidades:
 *   Componentes: tienen menor prioridad, se pueden sobreescribir con utilidades
 *   Utilidades: tienen mayor prioridad, son las "ultimas en ganar"
 *
 * Ejemplo: .badge es un componente (base), pero puedes agregar
 * utilidades encima: <span class="badge text-lg"> (text-lg gana)
 */
import plugin from 'tailwindcss/plugin';

export default plugin(function ({ addComponents, addUtilities, matchUtilities, addVariant, theme }) {

    /* ============================================
       VARIANTES PERSONALIZADAS
       ============================================
       Una variante es un "prefijo condicional" como hover:, focus:, sm:, etc.
       Creamos variantes para los estados de nuestra app:

       task-completed:  → se aplica cuando la tarea esta completada
       task-pending:    → se aplica cuando la tarea esta pendiente
       sidebar-open:    → se aplica cuando la sidebar esta abierta
       sidebar-closed:  → se aplica cuando la sidebar esta colapsada

       ¿Como funcionan?
       Cada variante genera un selector CSS. Por ejemplo:
         task-completed:opacity-60
       genera:
         .task-item--completed .task-item__content { opacity: 0.6 }

       Esto permite escribir estilos condicionales directamente en el HTML:
         <div class="task-completed:line-through task-completed:opacity-60">

       En vez de:
         <?php if ($task['completed']): ?> class="line-through opacity-60" <?php endif; ?>
    */

    // Variante: task-completed — se activa dentro de .task-item--completed
    addVariant('task-completed', '.task-item--completed &');

    // Variante: task-pending — se activa cuando NO tiene la clase completed
    addVariant('task-pending', '.task-item:not(.task-item--completed) &');

    // Variante: sidebar-open — se activa cuando la sidebar esta expandida
    addVariant('sidebar-open', '[data-sidebar]:not([data-sidebar="collapsed"]) &');

    // Variante: sidebar-closed — se activa cuando la sidebar esta colapsada
    addVariant('sidebar-closed', '[data-sidebar="collapsed"] &');

    /* ============================================
       COMPONENTES — Clases reutilizables
       ============================================
       addComponents() registra clases en la capa "components".
       Estas tienen MENOR prioridad que las utilidades.

       Eso significa que puedes hacer:
         <button class="badge badge-lg">
       Y badge-lg (si fuera una utilidad) ganaria sobre los estilos base de badge.

       ¿Cuando crear un componente con plugin vs @apply?
       - @apply: para componentes simples (1 clase, sin variaciones)
       - Plugin: para familias de componentes con multiples variaciones
         (badge + badge-success + badge-warning + badge-sm + badge-lg)
    */

    addComponents({
        /* -- Badge system --
           Familia de badges (etiquetas) para estados de tareas.
           Un badge = base + variante de color + variante de tamano.

           Uso en HTML:
             <span class="badge badge-success">Completada</span>
             <span class="badge badge-warning badge-sm">Pendiente</span>
             <span class="badge badge-danger badge-lg">Urgente</span>

           El badge base define la estructura (inline-flex, rounded, font).
           Las variantes de color aplican los colores del tema.
           Las variantes de tamano ajustan padding y font-size.
        */
        '.badge': {
            display: 'inline-flex',
            alignItems: 'center',
            gap: '0.375rem',
            padding: '0.25rem 0.625rem',
            borderRadius: theme('borderRadius.full'),
            fontSize: '0.75rem',
            fontWeight: '600',
            lineHeight: '1',
            whiteSpace: 'nowrap',
            transition: 'background-color 150ms ease, color 150ms ease',
        },

        /* Variantes de color:
           Cada una usa los tokens del @theme (--color-success, --color-warning, etc.)
           theme() accede al valor actual del token — funciona con dark mode
           porque el token cambia de valor automaticamente.
        */
        '.badge-success': {
            backgroundColor: theme('colors.success-light'),
            color: '#065f46', /* green-800 */
        },
        '.badge-warning': {
            backgroundColor: theme('colors.warning-light'),
            color: '#92400e', /* amber-800 */
        },
        '.badge-danger': {
            backgroundColor: theme('colors.danger-light'),
            color: '#991b1b', /* red-800 */
        },
        '.badge-primary': {
            backgroundColor: theme('colors.primary-light'),
            color: theme('colors.primary-dark'),
        },

        /* Variantes de tamano */
        '.badge-sm': {
            padding: '0.125rem 0.5rem',
            fontSize: '0.625rem',
        },
        '.badge-lg': {
            padding: '0.375rem 0.75rem',
            fontSize: '0.875rem',
        },

        /* Dot indicator: el puntito de color dentro del badge */
        '.badge-dot': {
            width: '0.375rem',
            height: '0.375rem',
            borderRadius: '9999px',
            flexShrink: '0',
        },

        /* -- Form input system --
           Familia de estilos para inputs del formulario.
           Centraliza la apariencia de todos los campos de entrada.

           Uso:
             <input class="form-input">
             <textarea class="form-input form-textarea">
             <select class="form-input form-select">
        */
        '.form-input': {
            width: '100%',
            padding: '0.625rem 0.75rem',
            border: `1px solid ${theme('colors.border')}`,
            borderRadius: theme('borderRadius.DEFAULT'),
            backgroundColor: theme('colors.bg'),
            color: theme('colors.text'),
            fontSize: '1rem',
            fontFamily: theme('fontFamily.sans'),
            transition: 'border-color 150ms ease, box-shadow 150ms ease',
            outline: 'none',
            '&:focus': {
                borderColor: theme('colors.primary'),
                boxShadow: `0 0 0 3px color-mix(in srgb, ${theme('colors.primary')} 15%, transparent)`,
            },
            '&::placeholder': {
                color: theme('colors.text-light'),
                opacity: '0.7',
            },
        },

        '.form-textarea': {
            resize: 'vertical',
            minHeight: '5rem',
        },

        '.form-label': {
            display: 'block',
            fontSize: '0.875rem',
            fontWeight: '600',
            color: theme('colors.text'),
            marginBottom: '0.25rem',
        },

        /* -- Nav link --
           Links de navegacion reutilizables en sidebar y menus.
           Centraliza la apariencia de la navegacion.

           Uso:
             <a class="nav-link nav-link-active">Dashboard</a>
        */
        '.nav-link': {
            display: 'flex',
            alignItems: 'center',
            gap: '0.75rem',
            padding: '0.625rem 0.75rem',
            borderRadius: theme('borderRadius.lg'),
            fontSize: '0.875rem',
            fontWeight: '500',
            textDecoration: 'none',
            transition: 'background-color 150ms ease, color 150ms ease',
            color: theme('colors.text-light'),
            '&:hover': {
                backgroundColor: theme('colors.bg'),
                color: theme('colors.text'),
            },
        },

        '.nav-link-active': {
            backgroundColor: theme('colors.primary-light'),
            color: theme('colors.primary'),
            '&:hover': {
                backgroundColor: theme('colors.primary-light'),
                color: theme('colors.primary'),
            },
        },
    });

    /* ============================================
       UTILIDADES PERSONALIZADAS
       ============================================
       addUtilities() registra clases en la capa "utilities".
       Tienen la MAYOR prioridad — siempre ganan sobre componentes.

       Creamos utilidades que no existen en Tailwind por defecto
       pero que usamos frecuentemente en nuestra app.
    */

    addUtilities({
        /* -- Scrollbar personalizada --
           Por defecto, las scrollbars del navegador son feas y grises.
           Estas utilidades permiten estilizarlas para que coincidan con el tema.

           Uso: <div class="scrollbar-thin"> o <div class="scrollbar-hidden">
        */
        '.scrollbar-thin': {
            'scrollbar-width': 'thin',
            'scrollbar-color': `${theme('colors.border')} transparent`,
            '&::-webkit-scrollbar': {
                width: '6px',
            },
            '&::-webkit-scrollbar-track': {
                background: 'transparent',
            },
            '&::-webkit-scrollbar-thumb': {
                backgroundColor: theme('colors.border'),
                borderRadius: '3px',
            },
        },

        '.scrollbar-hidden': {
            'scrollbar-width': 'none',
            '&::-webkit-scrollbar': {
                display: 'none',
            },
        },

        /* -- Focus ring personalizado --
           Un ring de focus accesible y bonito.
           Usa el color primary del tema para ser consistente.
        */
        '.focus-ring': {
            outline: 'none',
            '&:focus-visible': {
                boxShadow: `0 0 0 2px ${theme('colors.surface')}, 0 0 0 4px ${theme('colors.primary')}`,
            },
        },

        /* -- Texto truncado multilinea --
           line-clamp esta en Tailwind, pero esta version
           es mas explicita para el alumno.
        */
        '.text-truncate': {
            overflow: 'hidden',
            textOverflow: 'ellipsis',
            whiteSpace: 'nowrap',
        },
    });

    /* ============================================
       UTILIDADES DINAMICAS (matchUtilities)
       ============================================
       matchUtilities() crea utilidades que aceptan VALORES.
       Es como crear tu propia "escala" de Tailwind.

       Ejemplo: stagger-100 genera animation-delay: 100ms
       El alumno puede usar stagger-[150ms] para valores arbitrarios.

       Esto reemplaza el uso manual de style="--delay: 50ms" por algo
       mas limpio y declarativo: class="stagger-50"
    */
    matchUtilities(
        {
            /* stagger-{value}: delay para animaciones escalonadas
               Uso: <div class="stagger-50"> → animation-delay: 50ms
                    <div class="stagger-100"> → animation-delay: 100ms
                    <div class="stagger-[200ms]"> → animation-delay: 200ms */
            'stagger': (value) => ({
                '--delay': value,
                animationDelay: value,
            }),
        },
        {
            values: {
                '0': '0ms',
                '50': '50ms',
                '100': '100ms',
                '150': '150ms',
                '200': '200ms',
                '250': '250ms',
                '300': '300ms',
            },
        }
    );

    matchUtilities(
        {
            /* animate-duration-{value}: duracion de animacion
               Uso: <div class="animate-duration-200"> → animation-duration: 200ms
               Tailwind no tiene utilidades para animation-duration. */
            'animate-duration': (value) => ({
                animationDuration: value,
            }),
        },
        {
            values: {
                '75': '75ms',
                '100': '100ms',
                '150': '150ms',
                '200': '200ms',
                '300': '300ms',
                '500': '500ms',
                '700': '700ms',
                '1000': '1000ms',
            },
        }
    );
});
