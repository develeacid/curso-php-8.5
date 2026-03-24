<?php
/**
 * Fase 1 — Commit 3: Estructuras de control
 *
 * Conceptos: array indexado, foreach, if/else, operador ternario
 *
 * Antes teníamos $task1, $task2... por separado y el HTML repetido 5 veces.
 * Ahora agrupamos todas las tareas en un solo array $tasks y usamos
 * foreach para recorrerlo. Con if/else controlamos las clases CSS
 * y el atributo checked según el estado de cada tarea.
 */

// -- Configuración de la página --
$appName = 'Todo App';
$appSubtitle = 'Gestiona tus tareas de forma sencilla';
$currentYear = 2026;

// -- Datos de las tareas (array de arrays asociativos) --
$tasks = [
    [
        'id' => 1,
        'title' => 'Aprender sintaxis basica de PHP',
        'description' => 'Variables, tipos de datos y operadores',
        'date' => '2026-03-24',
        'completed' => false,
    ],
    [
        'id' => 2,
        'title' => 'Estructuras de control',
        'description' => 'Condicionales, bucles y switch',
        'date' => '2026-03-24',
        'completed' => false,
    ],
    [
        'id' => 3,
        'title' => 'Instalar PHP y configurar entorno',
        'description' => 'Descargar PHP 8.5 y configurar PATH',
        'date' => '2026-03-23',
        'completed' => true,
    ],
    [
        'id' => 4,
        'title' => 'Crear repositorio del proyecto',
        'description' => 'Inicializar Git y estructura de carpetas',
        'date' => '2026-03-22',
        'completed' => true,
    ],
    [
        'id' => 5,
        'title' => 'Conectar a base de datos MySQL',
        'description' => 'Configurar PDO y crear tablas',
        'date' => '2026-03-25',
        'completed' => false,
    ],
];

// -- Estadísticas calculadas con estructuras de control --
// Inicializamos contadores en 0 antes de recorrer el array
$totalTasks = 0;
$completedTasks = 0;

// foreach recorre cada elemento del array $tasks
// En cada vuelta, $task contiene un array asociativo con los datos de una tarea
foreach ($tasks as $task) {
    // Incrementamos el total por cada tarea que encontramos
    $totalTasks++;

    // if evalúa una condición: si $task['completed'] es true, entra al bloque
    // Los booleans (true/false) se evalúan directamente, no necesitan comparación
    if ($task['completed']) {
        $completedTasks++;
    }
}

// Calculamos las pendientes restando: no necesitamos otro foreach
$pendingTasks = $totalTasks - $completedTasks;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $appName ?> - Gestión de Tareas</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <h1 class="header__title"><?= $appName ?></h1>
            <p class="header__subtitle"><?= $appSubtitle ?></p>
        </div>
    </header>

    <main class="container main">
        <!-- Estadísticas -->
        <section class="stats">
            <div class="stats__card">
                <span class="stats__number"><?= $totalTasks ?></span>
                <span class="stats__label">Total</span>
            </div>
            <div class="stats__card stats__card--success">
                <span class="stats__number"><?= $completedTasks ?></span>
                <span class="stats__label">Completadas</span>
            </div>
            <div class="stats__card stats__card--warning">
                <span class="stats__number"><?= $pendingTasks ?></span>
                <span class="stats__label">Pendientes</span>
            </div>
        </section>

        <!-- Formulario de nueva tarea -->
        <section class="task-form">
            <h2 class="task-form__title">Nueva tarea</h2>
            <form id="taskForm" class="task-form__form">
                <div class="task-form__group">
                    <label for="taskTitle" class="task-form__label">Titulo</label>
                    <input
                        type="text"
                        id="taskTitle"
                        class="task-form__input"
                        placeholder="Escribe una nueva tarea..."
                        required
                    >
                </div>
                <div class="task-form__group">
                    <label for="taskDescription" class="task-form__label">Descripcion</label>
                    <textarea
                        id="taskDescription"
                        class="task-form__textarea"
                        placeholder="Descripcion opcional..."
                        rows="3"
                    ></textarea>
                </div>
                <button type="submit" class="btn btn--primary">Agregar tarea</button>
            </form>
        </section>

        <!-- Filtros -->
        <section class="filters">
            <button class="filters__btn filters__btn--active" data-filter="all">Todas</button>
            <button class="filters__btn" data-filter="pending">Pendientes</button>
            <button class="filters__btn" data-filter="completed">Completadas</button>
        </section>

        <!--
            Lista de tareas generada con foreach
            En las vistas PHP usamos la "sintaxis alternativa":
                foreach(): ... endforeach;  en vez de foreach() { ... }
                if(): ... endif;            en vez de if() { ... }
            Esto hace el HTML más legible cuando se mezcla con PHP.
        -->
        <section class="task-list" id="taskList">
            <?php // foreach recorre $tasks; en cada vuelta $task es una tarea ?>
            <?php foreach ($tasks as $task): ?>
            <?php
                // if con sintaxis alternativa: añade la clase --completed solo si la tarea está completada
                // Esto cambia el estilo visual (texto tachado, color gris)
            ?>
            <article class="task-item<?php if ($task['completed']): ?> task-item--completed<?php endif; ?>">
                <div class="task-item__check">
                    <?php
                        // Operador ternario: condición ? valor_si_true : valor_si_false
                        // Es un if/else en una sola línea, útil para atributos HTML
                    ?>
                    <input
                        type="checkbox"
                        id="task<?= $task['id'] ?>"
                        class="task-item__checkbox"
                        <?= $task['completed'] ? 'checked' : '' ?>
                    >
                    <label for="task<?= $task['id'] ?>" class="task-item__checkmark"></label>
                </div>
                <div class="task-item__content">
                    <h3 class="task-item__title"><?= $task['title'] ?></h3>
                    <p class="task-item__description"><?= $task['description'] ?></p>
                    <span class="task-item__date"><?= $task['date'] ?></span>
                </div>
                <div class="task-item__actions">
                    <button class="btn btn--small btn--edit" title="Editar">Editar</button>
                    <button class="btn btn--small btn--danger" title="Eliminar">Eliminar</button>
                </div>
            </article>
            <?php endforeach; // Fin del bucle: vuelve arriba con la siguiente tarea ?>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; <?= $currentYear ?> Todo App — Curso PHP 8.5</p>
        </div>
    </footer>

    <script src="js/app.js"></script>
</body>
</html>
