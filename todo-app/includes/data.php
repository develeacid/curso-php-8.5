<?php
/**
 * Datos de las tareas (fuente de datos estática).
 *
 * En fases posteriores, estos datos vendrán de una base de datos MySQL.
 * Por ahora los definimos aquí como un array de arrays asociativos.
 *
 * Separar los datos de la lógica y la presentación es un principio fundamental:
 *   - datos (data.php) → ¿QUÉ se muestra?
 *   - funciones (functions.php) → ¿CÓMO se procesan?
 *   - vista (index.php) → ¿CÓMO se presenta al usuario?
 */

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
