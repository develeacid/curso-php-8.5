<?php
/**
 * Vista: listado de tareas — Migrada a Tailwind CSS v4.
 *
 * Variables disponibles (preparadas por el controlador):
 *   $tasks, $totalTasks, $completedTasks, $pendingTasks
 *   $appName, $appSubtitle, $currentYear
 *
 * Migración CSS manual → Tailwind:
 *   Esta vista usa SOLO clases utility de Tailwind en lugar del CSS manual.
 *   Comparación rápida:
 *
 *   ANTES (CSS manual):
 *     <div class="stats__card">  →  necesita .stats__card en style.css
 *
 *   DESPUÉS (Tailwind):
 *     <div class="bg-surface rounded-lg shadow p-6 text-center border-l-4 border-primary">
 *     →  NO necesita CSS custom. Las utilities describen el estilo inline.
 *
 *   Ventajas de Tailwind:
 *   1. No inventas nombres de clases (.stats__card--success-highlighted...)
 *   2. Ves el estilo directamente en el HTML (no necesitas ir al CSS)
 *   3. Responsive con prefijos: sm:grid-cols-2 md:grid-cols-3
 *   4. Dark mode con prefijo: dark:bg-gray-900
 *   5. Estados con prefijo: hover:bg-primary-dark
 *   6. El CSS final solo incluye las clases que USAS (~12KB vs ~50KB)
 *
 *   Desventajas:
 *   1. HTML más largo (muchas clases por elemento)
 *   2. Necesita build step (npm run css:build)
 *   3. Curva de aprendizaje: memorizar las clases
 *
 *   Nota: mantenemos algunas clases originales (task-item, filters__btn, etc.)
 *   porque el JavaScript las usa para manipular el DOM.
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $appName ?> - Gestión de Tareas</title>
    <!--
        Cargamos Tailwind en vez del CSS manual.
        tailwind.css se genera con: npm run css:build
        Contiene SOLO las clases que usamos en nuestras vistas PHP.

        ANTES:  <link rel="stylesheet" href="css/style.css">
        DESPUÉS: <link rel="stylesheet" href="css/tailwind.css">
    -->
    <link rel="stylesheet" href="css/tailwind.css">
</head>
<!--
    Clases de Tailwind en el body:
    - font-sans        → font-family: Inter, system-ui... (definida en @theme)
    - bg-bg            → background-color: var(--color-bg) = #f8fafc
    - text-text        → color: var(--color-text) = #0f172a
    - min-h-screen     → min-height: 100vh (toda la pantalla)
    - flex flex-col    → display: flex; flex-direction: column
    - leading-relaxed  → line-height: 1.625
    - antialiased      → -webkit-font-smoothing: antialiased

    Comparar con el CSS manual:
    body {
        font-family: var(--font-family);
        background-color: var(--color-bg);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }
-->
<body class="font-sans bg-bg text-text min-h-screen flex flex-col leading-relaxed antialiased">

    <!-- ============================================
         Header
         ============================================
         ANTES (CSS manual):
           <header class="header">
             <div class="container">
               <div class="header__top">

         DESPUÉS (Tailwind):
           Las clases describen visualmente qué hace cada elemento:
           - bg-linear-to-br: gradiente de arriba-izq a abajo-der
           - from-primary to-primary-dark: colores del gradiente
           - py-8: padding vertical 2rem
           - text-center: centrar texto
         ============================================ -->
    <header class="bg-linear-to-br from-primary to-primary-dark text-white py-6 md:py-8">
        <!--
            Container responsive con Tailwind:
            - w-full: width: 100%
            - max-w-4xl: max-width: 896px (similar a nuestros 800px)
            - mx-auto: margin-left/right: auto (centrar)
            - px-4 md:px-8: padding horizontal 1rem en mobile, 2rem en tablet+
              El prefijo md: es equivalente a @media (min-width: 768px)
        -->
        <div class="w-full max-w-4xl mx-auto px-4 md:px-8">
            <!--
                Responsive con prefijos:
                - flex flex-col: en mobile, apilado verticalmente
                - md:flex-row md:justify-between: en tablet+, horizontal con espacio entre
                - items-center: centrar verticalmente
                - gap-2 md:gap-0: gap en mobile, sin gap en desktop
            -->
            <div class="flex flex-col md:flex-row md:justify-between items-center gap-2 md:gap-0">
                <!--
                    Título responsive:
                    - text-xl: 1.25rem en mobile (más pequeño)
                    - md:text-3xl: 1.875rem en tablet+ (más grande)
                    Equivale a lo que hacíamos con media queries:
                      .header__title { font-size: var(--font-size-lg); }
                      @media (min-width: 768px) { font-size: var(--font-size-xl); }
                -->
                <h1 class="text-xl md:text-3xl font-extrabold tracking-tight"><?= $appName ?></h1>
                <!--
                    Menú de usuario:
                    - hidden md:flex: OCULTO en mobile, FLEX en tablet+
                    - En mobile, necesitaríamos un menú hamburguesa (Alpine.js lo hará)
                -->
                <div class="flex items-center gap-3 text-sm">
                    <button id="themeToggle" class="flex items-center gap-2 text-sm bg-transparent border-none text-white cursor-pointer px-2 py-1 rounded hover:bg-white/15 transition-colors" aria-label="Cambiar tema">
                        <span class="theme-toggle__icon">☀️</span>
                    </button>
                    <span>Hola, <?= $_SESSION['user_name'] ?? 'Usuario' ?></span>
                    <!--
                        Botón con Tailwind:
                        - bg-white/20: fondo blanco con 20% de opacidad (rgba)
                        - border border-white/40: borde blanco semitransparente
                        - hover:bg-white/30: más opaco al pasar el mouse
                        - transition-colors: transición suave solo en colores
                        - text-xs px-3 py-1.5: tamaño pequeño

                        ANTES: class="btn btn--small"
                        DESPUÉS: todas las utilities inline
                    -->
                    <a href="?action=logout" class="bg-white/20 border border-white/40 text-white text-xs font-semibold px-3 py-1.5 rounded hover:bg-white/30 transition-colors no-underline">Cerrar sesión</a>
                </div>
            </div>
            <!-- opacity-80: equivale a opacity: 0.8 -->
            <p class="text-base opacity-80 text-center md:text-left mt-1"><?= $appSubtitle ?></p>
        </div>
    </header>

    <!-- ============================================
         Main
         ============================================
         - flex-1: flex-grow: 1 (empuja el footer abajo)
         - py-8 px-4: padding
         - flex flex-col gap-6: hijos apilados con espacio
         ============================================ -->
    <main class="w-full max-w-4xl mx-auto px-4 md:px-8 flex-1 py-6 md:py-8 flex flex-col gap-6">

        <!-- ============================================
             Stats — Grid responsive con prefijos
             ============================================
             ANTES (CSS manual):
               .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); }

             DESPUÉS (Tailwind):
               grid grid-cols-1 sm:grid-cols-3 gap-4

             Desglose de los prefijos responsive:
               grid-cols-1      → 1 columna (base = mobile)
               sm:grid-cols-3   → 3 columnas desde 480px+

             Es exactamente lo mismo que:
               .stats { grid-template-columns: 1fr; }
               @media (min-width: 480px) { grid-template-columns: repeat(3, 1fr); }

             Pero en UNA línea de clases, sin escribir CSS.
             ============================================ -->
        <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <!--
                Stats card con Tailwind:
                ANTES: <div class="stats__card">
                  Requería en style.css:
                    .stats__card { background-color: var(--color-surface); border-radius: ...; }

                DESPUÉS:
                  bg-surface → background-color: var(--color-surface)
                  rounded-lg → border-radius: 12px
                  shadow     → box-shadow: var(--shadow)
                  p-6        → padding: 1.5rem
                  text-center
                  border-l-4 border-primary → borde izquierdo de 4px color primary
            -->
            <div class="bg-surface rounded-lg shadow p-6 text-center border-l-4 border-primary">
                <span class="stats__number block text-3xl font-bold leading-tight"><?= $totalTasks ?></span>
                <span class="text-xs text-text-light uppercase tracking-wider mt-1 block">Total</span>
            </div>
            <!-- border-success: cambia el color del borde izquierdo a verde -->
            <div class="bg-surface rounded-lg shadow p-6 text-center border-l-4 border-success">
                <span class="stats__number block text-3xl font-bold leading-tight"><?= $completedTasks ?></span>
                <span class="text-xs text-text-light uppercase tracking-wider mt-1 block">Completadas</span>
            </div>
            <div class="bg-surface rounded-lg shadow p-6 text-center border-l-4 border-warning">
                <span class="stats__number block text-3xl font-bold leading-tight"><?= $pendingTasks ?></span>
                <span class="text-xs text-text-light uppercase tracking-wider mt-1 block">Pendientes</span>
            </div>
        </section>

        <!-- ============================================
             Toolbar: búsqueda + filtros
             ============================================ -->
        <section class="flex flex-col gap-2">
            <div>
                <input
                    type="text"
                    id="searchInput"
                    class="w-full px-3 py-2.5 border border-border rounded bg-surface text-text text-base font-sans focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-colors"
                    placeholder="Buscar tareas..."
                >
            </div>
            <!--
                Responsive en toolbar:
                - flex-col sm:flex-row: apilado en mobile, fila en tablet+
                - gap-2: espacio entre filtros y botón
            -->
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2">
                <!--
                    Filtros — mantenemos la clase "filters__btn" para que el JS funcione.
                    En Tailwind, los estilos del botón van inline.
                    filters__btn--active se mantiene para el toggle de JS.
                -->
                <div class="filters flex flex-wrap gap-2">
                    <button class="filters__btn filters__btn--active px-4 py-2 border border-border rounded bg-surface text-text-light text-sm font-medium cursor-pointer transition-all hover:border-primary hover:text-primary" data-filter="all">Todas</button>
                    <button class="filters__btn px-4 py-2 border border-border rounded bg-surface text-text-light text-sm font-medium cursor-pointer transition-all hover:border-primary hover:text-primary" data-filter="pending">Pendientes</button>
                    <button class="filters__btn px-4 py-2 border border-border rounded bg-surface text-text-light text-sm font-medium cursor-pointer transition-all hover:border-primary hover:text-primary" data-filter="completed">Completadas</button>
                </div>
                <!--
                    Botón primario con Tailwind:
                    ANTES: class="btn btn--primary"
                    DESPUÉS: utilities que describen cada propiedad visual

                    - w-full sm:w-auto: ancho completo en mobile, auto en tablet+
                -->
                <a href="?action=create" class="tw-btn-primary w-full sm:w-auto text-center no-underline">Nueva tarea</a>
            </div>
        </section>

        <!-- Ordenamiento -->
        <div class="flex items-center gap-2 text-sm flex-wrap">
            <span class="text-text-light font-medium">Ordenar:</span>
            <button class="sort-bar__btn bg-transparent border-none text-text-light text-sm font-sans cursor-pointer px-2 py-1 rounded-sm transition-colors hover:text-primary hover:bg-primary-light" data-sort="title">Título</button>
            <button class="sort-bar__btn bg-transparent border-none text-text-light text-sm font-sans cursor-pointer px-2 py-1 rounded-sm transition-colors hover:text-primary hover:bg-primary-light" data-sort="date">Fecha</button>
        </div>

        <!-- ============================================
             Lista de tareas
             ============================================
             Mantenemos id="taskList" y clase "task-item" para el JS.
             Los estilos se definen con utilities de Tailwind.
             ============================================ -->
        <section class="task-list flex flex-col gap-2" id="taskList">
            <?php foreach ($tasks as $task): ?>
            <article
                class="task-item flex flex-wrap sm:flex-nowrap items-start gap-4 bg-surface rounded-lg p-4 md:px-6 shadow-sm hover:shadow-md hover:-translate-y-px transition-all<?php if ($task['completed']): ?> task-item--completed<?php endif; ?>"
                data-title="<?= strtolower($task['title']) ?>"
                data-date="<?= $task['created_at'] ?>"
            >
                <div class="shrink-0 pt-0.5">
                    <form method="POST" action="?action=toggle">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= $task['id'] ?>">
                        <input
                            type="checkbox"
                            id="task<?= $task['id'] ?>"
                            class="task-item__checkbox hidden"
                            name="completed"
                            <?= $task['completed'] ? 'checked' : '' ?>
                            onchange="this.form.submit()"
                        >
                        <label for="task<?= $task['id'] ?>" class="task-item__checkmark block w-5.5 h-5.5 border-2 border-border rounded-full cursor-pointer transition-all hover:border-primary"></label>
                    </form>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="task-item__title text-base font-semibold mb-0.5<?php if ($task['completed']): ?> line-through text-text-light<?php endif; ?>"><?= $task['title'] ?></h3>
                    <p class="task-item__description text-sm text-text-light mb-1<?php if ($task['completed']): ?> line-through opacity-60<?php endif; ?>"><?= $task['description'] ?></p>
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-xs text-text-light opacity-70"><?= $task['created_at'] ?></span>
                        <?php if ($task['completed']): ?>
                        <!--
                            Badge con Tailwind:
                            ANTES: class="badge badge--completed"
                              Requería: .badge { display: inline-flex; ... }
                                        .badge--completed { background-color: ... }
                                        .badge::before { content: ''; width: 6px; ... }

                            DESPUÉS: utilities + un span para el punto
                              No necesitamos ::before — usamos un <span> real.
                              Es más explícito y fácil de entender.
                        -->
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-success-light text-green-800">
                            <span class="w-1.5 h-1.5 rounded-full bg-success"></span>
                            Completada
                        </span>
                        <?php else: ?>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-warning-light text-amber-800">
                            <span class="w-1.5 h-1.5 rounded-full bg-warning"></span>
                            Pendiente
                        </span>
                        <?php endif; ?>
                    </div>
                </div>
                <!--
                    Acciones responsive:
                    En mobile (flex-wrap activo), los botones van debajo.
                    En tablet+ (sm:flex-nowrap), quedan a la derecha.
                -->
                <div class="task-item__actions flex gap-1.5 shrink-0 w-full sm:w-auto justify-end sm:mt-0 mt-2 pt-2 sm:pt-0 border-t sm:border-t-0 border-border">
                    <a href="?action=edit&id=<?= $task['id'] ?>" class="inline-flex items-center justify-center px-3 py-1 rounded text-xs font-semibold bg-warning-light text-amber-700 hover:bg-amber-200 transition-colors no-underline" title="Editar tarea">Editar</a>
                    <form method="POST" action="?action=delete" class="inline">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= $task['id'] ?>">
                        <button type="submit" class="inline-flex items-center justify-center px-3 py-1 rounded text-xs font-semibold bg-danger-light text-red-600 hover:bg-red-200 transition-colors cursor-pointer border-none"
                            onclick="return confirm('¿Eliminar esta tarea?')" title="Eliminar tarea">
                            Eliminar
                        </button>
                    </form>
                </div>
            </article>
            <?php endforeach; ?>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-surface border-t border-border py-5 text-center text-sm text-text-light">
        <div class="w-full max-w-4xl mx-auto px-4">
            <p>&copy; <?= $currentYear ?> Todo App — Curso PHP 8.5</p>
        </div>
    </footer>

    <script src="js/app.js"></script>
</body>
</html>
