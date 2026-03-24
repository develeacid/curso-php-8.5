<?php
/**
 * Configuración general de la aplicación.
 *
 * Este archivo se carga con require al inicio de index.php.
 * Centralizar la configuración facilita cambiar valores sin tocar el resto del código.
 *
 * require vs include:
 *   - require: si el archivo no existe, PHP lanza un error FATAL y se detiene.
 *   - include: si el archivo no existe, PHP lanza un WARNING pero sigue ejecutando.
 *   Usamos require para archivos esenciales (sin ellos la app no funciona).
 */

$appName = 'Todo App';
$appSubtitle = 'Gestiona tus tareas de forma sencilla';
$currentYear = 2026;
