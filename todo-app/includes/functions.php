<?php
/**
 * Funciones reutilizables de la aplicación.
 *
 * Separamos las funciones en su propio archivo para mantener el código organizado.
 * Cualquier archivo que necesite estas funciones solo tiene que hacer:
 *   require 'includes/functions.php';
 *
 * require_once vs require:
 *   - require: carga el archivo siempre, incluso si ya fue cargado antes.
 *   - require_once: carga el archivo solo la primera vez. Si ya fue cargado, lo ignora.
 *   Usamos require_once para funciones, así evitamos el error
 *   "Cannot redeclare function" si accidentalmente lo incluimos dos veces.
 */

/**
 * Cuenta el total de tareas en un array.
 *
 * count() es una función nativa de PHP que devuelve el número de elementos
 * de un array. No necesitamos un foreach para esto.
 */
function countTotalTasks(array $tasks): int
{
    return count($tasks);
}

/**
 * Cuenta las tareas completadas.
 *
 * Recorremos el array y contamos solo las que tienen 'completed' => true.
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
 */
function filterTasks(array $tasks, bool $completed = true): array
{
    $filtered = [];
    foreach ($tasks as $task) {
        if ($task['completed'] === $completed) {
            $filtered[] = $task;
        }
    }
    return $filtered;
}
