-- =============================================================
-- Fase 3 — Commit 9: Esquema de la base de datos
--
-- Este archivo define la estructura de las tablas.
-- Ejecútalo una sola vez para crear la base de datos y las tablas.
--
-- Cómo ejecutarlo:
--   mysql -u root -p < database/schema.sql
--
-- O copia y pega el contenido en tu cliente MySQL.
-- =============================================================

-- Crear la base de datos si no existe
-- CHARACTER SET utf8mb4: soporta emojis y caracteres especiales
-- COLLATE utf8mb4_unicode_ci: comparaciones sin distinguir mayúsculas/minúsculas
CREATE DATABASE IF NOT EXISTS todo_app
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- Seleccionar la base de datos para trabajar con ella
USE todo_app;

-- Crear la tabla de tareas
-- Cada columna define: nombre, tipo de dato y restricciones
CREATE TABLE IF NOT EXISTS tasks (
    -- id: identificador único, se autoincrementa con cada INSERT
    id INT AUTO_INCREMENT PRIMARY KEY,

    -- title: el título de la tarea, obligatorio (NOT NULL), máximo 255 caracteres
    title VARCHAR(255) NOT NULL,

    -- description: descripción opcional (puede ser NULL por defecto)
    description TEXT NULL,

    -- completed: estado de la tarea (0 = pendiente, 1 = completada)
    -- TINYINT(1) funciona como boolean en MySQL
    -- DEFAULT 0: si no se especifica, la tarea nace como pendiente
    completed TINYINT(1) NOT NULL DEFAULT 0,

    -- created_at: fecha de creación, se llena automáticamente
    -- CURRENT_TIMESTAMP: MySQL pone la fecha/hora actual al insertar
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    -- updated_at: fecha de última modificación, se actualiza automáticamente
    -- ON UPDATE CURRENT_TIMESTAMP: MySQL actualiza la fecha al modificar la fila
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
