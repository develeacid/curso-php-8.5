/**
 * Design Tokens — Fuente unica de verdad compartida con JS
 * =========================================================
 *
 * Commit 34 — ¿Por que este archivo?
 *
 * Los design tokens (colores, spacing, shadows) se definen en CSS (@theme en app.css).
 * Pero a veces JavaScript necesita esos mismos valores:
 *   - Canvas/WebGL que no puede leer CSS
 *   - Charts/graficas que necesitan colores del tema
 *   - Animaciones JS que necesitan duraciones consistentes
 *   - Validar que un color es del tema (no arbitrario)
 *
 * PROBLEMA: si defines colores en CSS y TAMBIEN en JS, tienes dos fuentes.
 * Si cambias uno y olvidas el otro, el diseno se desincroniza.
 *
 * SOLUCION: exportar los tokens desde UN SOLO lugar.
 * Este archivo exporta los valores que coinciden con el @theme de app.css.
 *
 * ¿Como se mantienen sincronizados?
 * Opcion A (actual): manual — si cambias @theme, actualiza aqui tambien.
 * Opcion B (produccion): con Vite (commit 19), se puede automatizar con
 *   un plugin que lee el CSS y genera el JS. Pero eso es el siguiente commit.
 *
 * Uso en JS:
 *   import { colors, spacing, animation } from '../src/css/tokens.js';
 *   chart.setColor(colors.primary);
 *   element.style.setProperty('--delay', animation.stagger.step);
 *
 * Uso alternativo (leer desde CSS en runtime):
 *   getComputedStyle(document.documentElement).getPropertyValue('--color-primary')
 *   Esto SIEMPRE da el valor actual (incluyendo dark mode), pero es mas lento.
 *   Para valores estaticos, usar este archivo. Para valores dinamicos, usar CSS.
 */

export const colors = {
    // Colores semanticos — light mode
    primary:      '#6366f1',
    primaryDark:  '#4f46e5',
    primaryLight: '#e0e7ff',

    success:      '#10b981',
    successDark:  '#059669',
    successLight: '#d1fae5',

    warning:      '#f59e0b',
    warningDark:  '#d97706',
    warningLight: '#fef3c7',

    danger:       '#ef4444',
    dangerDark:   '#dc2626',
    dangerLight:  '#fee2e2',

    // Superficies
    bg:        '#f8fafc',
    surface:   '#ffffff',
    text:      '#0f172a',
    textLight: '#64748b',
    border:    '#e2e8f0',
};

export const colorsDark = {
    primary:      '#818cf8',
    primaryDark:  '#6366f1',
    primaryLight: '#312e81',

    success:      '#34d399',
    successDark:  '#10b981',
    successLight: '#064e3b',

    warning:      '#fbbf24',
    warningDark:  '#f59e0b',
    warningLight: '#78350f',

    danger:       '#fca5a5',
    dangerDark:   '#ef4444',
    dangerLight:  '#7f1d1d',

    bg:        '#0f172a',
    surface:   '#1e293b',
    text:      '#f1f5f9',
    textLight: '#94a3b8',
    border:    '#334155',
};

export const typography = {
    fontSans: "'Inter', system-ui, -apple-system, sans-serif",
    fontMono: "'JetBrains Mono', 'Fira Code', 'Consolas', monospace",
};

export const radius = {
    xs:   '4px',
    sm:   '6px',
    base: '8px',
    lg:   '12px',
    xl:   '16px',
    full: '9999px',
};

export const shadows = {
    xs: '0 1px 2px rgba(0, 0, 0, 0.03)',
    sm: '0 1px 2px rgba(0, 0, 0, 0.05)',
    base: '0 1px 3px rgba(0, 0, 0, 0.1), 0 1px 2px rgba(0, 0, 0, 0.06)',
    md: '0 4px 6px rgba(0, 0, 0, 0.07), 0 2px 4px rgba(0, 0, 0, 0.06)',
    lg: '0 10px 15px rgba(0, 0, 0, 0.1), 0 4px 6px rgba(0, 0, 0, 0.05)',
    xl: '0 20px 25px rgba(0, 0, 0, 0.1), 0 8px 10px rgba(0, 0, 0, 0.04)',
};

export const animation = {
    // Duraciones estandar
    duration: {
        fast:    '150ms',
        normal:  '200ms',
        slow:    '300ms',
        slower:  '500ms',
    },

    // Curvas de easing
    easing: {
        bounce:  'cubic-bezier(0.34, 1.56, 0.64, 1)',
        snappy:  'cubic-bezier(0.2, 0, 0, 1)',
        gentle:  'cubic-bezier(0.4, 0, 0.2, 1)',
    },

    // Stagger: delay entre elementos en animaciones escalonadas
    stagger: {
        step: '50ms',   // delay entre cada elemento
        max:  '300ms',  // delay maximo (para listas largas)
    },
};

/**
 * Helper: obtener los colores correctos segun el tema actual.
 *
 * Uso:
 *   import { getThemeColors } from '../src/css/tokens.js';
 *   const theme = getThemeColors(); // detecta automaticamente light/dark
 *   chart.setColor(theme.primary);
 */
export function getThemeColors() {
    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    return isDark ? colorsDark : colors;
}
