<?php
/**
 * Fase 3 — Commit 9: Configuración de la base de datos.
 *
 * ¿Qué es PDO?
 * PDO (PHP Data Objects) es la forma recomendada de conectar PHP a bases de datos.
 * Funciona con MySQL, PostgreSQL, SQLite y más — si cambias de BD, tu código casi no cambia.
 *
 * ¿Qué es un DSN?
 * DSN (Data Source Name) es un string que indica a PDO dónde y cómo conectarse:
 *   "mysql:host=127.0.0.1;port=3306;dbname=todo_app;charset=utf8mb4"
 *    └─tipo─┘ └──servidor──┘ └puerto┘ └──base de datos──┘ └─codificación─┘
 */

// -- Datos de conexión --
// En producción, estos valores deberían venir de variables de entorno.
// Para el curso, los dejamos aquí por simplicidad.
$dbHost = '127.0.0.1';
$dbPort = 3306;
$dbName = 'todo_app';
$dbUser = 'root';
$dbPassword = '';  // Cambia esto por tu contraseña de MySQL

// DSN: el string de conexión que PDO necesita
$dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";

// Opciones de PDO (configuración recomendada)
$dbOptions = [
    // ERRMODE_EXCEPTION: si hay un error SQL, PDO lanza una excepción.
    // Sin esto, los errores se ignoran silenciosamente (difícil de depurar).
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

    // FETCH_ASSOC: los resultados se devuelven como arrays asociativos.
    // En vez de $row[0], accedes con $row['title'] (más legible).
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

    // EMULATE_PREPARES false: usa prepared statements reales del servidor MySQL.
    // Esto es más seguro contra SQL injection.
    PDO::ATTR_EMULATE_PREPARES => false,
];
