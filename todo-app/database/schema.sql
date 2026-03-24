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

-- =============================================================
-- Fase 5 — Tabla de usuarios
-- =============================================================

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,

    -- name: nombre del usuario para mostrar en la interfaz
    name VARCHAR(100) NOT NULL,

    -- email: se usa como identificador para login (UNIQUE = no se puede repetir)
    email VARCHAR(255) NOT NULL UNIQUE,

    -- password: almacena el HASH de la contraseña, NUNCA la contraseña en texto plano.
    -- password_hash() de PHP genera strings de ~60 caracteres, usamos 255 por seguridad futura
    password VARCHAR(255) NOT NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Añadir columna user_id a tasks para vincular tareas con usuarios.
-- FOREIGN KEY: garantiza que el user_id exista en la tabla users.
-- ON DELETE CASCADE: si se elimina un usuario, se eliminan sus tareas automáticamente.
-- Usamos un procedimiento para verificar si la columna ya existe antes de añadirla.
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = 'todo_app' AND TABLE_NAME = 'tasks' AND COLUMN_NAME = 'user_id');

SET @sql = IF(@col_exists = 0,
    'ALTER TABLE tasks ADD COLUMN user_id INT NULL AFTER id, ADD CONSTRAINT fk_tasks_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE',
    'SELECT 1');

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
