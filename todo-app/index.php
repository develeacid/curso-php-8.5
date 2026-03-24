<?php
/**
 * Fase 1 — Commit 4: Funciones
 *
 * Conceptos: function, parámetros, return, valores por defecto, tipo de retorno
 *
 * Antes la lógica de contar tareas estaba suelta en el archivo.
 * Ahora la encapsulamos en funciones reutilizables. Una función:
 *   1. Recibe datos (parámetros)
 *   2. Procesa esos datos
 *   3. Devuelve un resultado (return)
 *
 * Ventaja: si necesitamos contar tareas en otro lugar, llamamos a la función
 * en vez de copiar y pegar el foreach.
 */

// -- Configuración de la página --
$appName = 'Todo App';
$appSubtitle = 'Gestiona tus tareas de forma sencilla';
$currentYear = 2026;

// -- Funciones --

/**
 * Cuenta el total de tareas en un array.
 *
 * count() es una función nativa de PHP que devuelve el número de elementos
 * de un array. No necesitamos un foreach para esto.
 *
 * @param array $tasks — el array de tareas a contar
 * @return int — el número total de tareas
 */
function countTotalTasks(array $tasks): int
{
    return count($tasks);
}

/**
 * Cuenta las tareas completadas.
 *
 * Recorremos el array y contamos solo las que tienen 'completed' => true.
 * La función recibe el array como parámetro y devuelve un integer.
 *
 * @param array $tasks — el array de tareas
 * @return int — el número de tareas completadas
 */
function countCompletedTasks(array $tasks): int
{
    $count = 0;
    foreach ($tasks as $task) {
        if ($task['completed']) {
            $count++;
        }
    }
    return $count;
}

/**
 * Calcula las tareas pendientes.
 *
 * Reutilizamos las funciones anteriores en vez de repetir lógica.
 * Una función puede llamar a otras funciones.
 *
 * @param array $tasks — el array de tareas
 * @return int — el número de tareas pendientes
 */
function countPendingTasks(array $tasks): int
{
    return countTotalTasks($tasks) - countCompletedTasks($tasks);
}

/**
 * Filtra tareas por estado (completadas o pendientes).
 *
 * El segundo parámetro $completed tiene un valor por defecto (true).
 * Si llamas filterTasks($tasks) sin segundo argumento, filtra las completadas.
 * Si llamas filterTasks($tasks, false), filtra las pendientes.
 *
 * @param array $tasks — el array de tareas
 * @param bool $completed — el estado a filtrar (por defecto: true)
 * @return array — un nuevo array solo con las tareas que coinciden
 */
function filterTasks(array $tasks, bool $completed = true): array
{
    $filtered = [];
    foreach ($tasks as $task) {
        if ($task['completed'] === $completed) {
            $filtered[] = $task; // [] añade al final del array
        }
    }
    return $filtered;
}

// -- Datos de las tareas --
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

// -- Estadísticas: ahora usamos funciones en vez de código suelto --
$totalTasks = countTotalTasks($tasks);
$completedTasks = countCompletedTasks($tasks);
$pendingTasks = countPendingTasks($tasks);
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
