# Fase 3 — Base de Datos

## Objetivos

- Conectar PHP a MySQL usando PDO
- Ejecutar consultas SQL (SELECT, INSERT, UPDATE, DELETE)
- Usar prepared statements para prevenir SQL injection
- Crear un seed para datos de ejemplo

## Prerrequisitos

- Fase 2 completada (MVC funcionando)
- MySQL instalado y corriendo
- Extensión `pdo_mysql` habilitada en php.ini

---

## Preparar la base de datos

```bash
# 1. Crear la base de datos y tabla
mysql -u root < database/schema.sql

# 2. Insertar datos de ejemplo
php database/seed.php
```

## Conceptos Clave

### PDO (PHP Data Objects)

```php
// Crear conexión
$pdo = new PDO($dsn, $user, $password, $options);

// query(): ejecutar SQL directo (solo para consultas sin datos del usuario)
$stmt = $pdo->query('SELECT * FROM tasks');
$tasks = $stmt->fetchAll();

// prepare() + execute(): consultas seguras con datos del usuario
$stmt = $pdo->prepare('SELECT * FROM tasks WHERE id = ?');
$stmt->execute([$id]);
$task = $stmt->fetch();
```

### CRUD en SQL

| Operación | SQL | Método del modelo |
|-----------|-----|-------------------|
| **C**reate | `INSERT INTO tasks (title) VALUES (?)` | `create()` |
| **R**ead | `SELECT * FROM tasks` | `getAll()`, `findById()` |
| **U**pdate | `UPDATE tasks SET title = ? WHERE id = ?` | `update()`, `toggleComplete()` |
| **D**elete | `DELETE FROM tasks WHERE id = ?` | `delete()` |

### SQL Injection (lo que prevenimos)

```php
// MALO — vulnerable a SQL injection:
$pdo->query("SELECT * FROM tasks WHERE id = $id");

// BUENO — prepared statement (seguro):
$stmt = $pdo->prepare('SELECT * FROM tasks WHERE id = ?');
$stmt->execute([$id]);
```

---

## Commits de esta fase

| Commit | Concepto |
|--------|----------|
| 9 | Conexión PDO, schema.sql, seed.php, modelo Database |
| 10 | SELECT — leer tareas desde MySQL |
| 11 | INSERT, UPDATE, DELETE — CRUD completo |

---

## Verificar que funciona

```bash
cd todo-app
php -S localhost:8000 -t public/
```

Las tareas ahora vienen de MySQL. Puedes verificarlo modificando datos con:

```bash
mysql -u root -e "USE todo_app; SELECT * FROM tasks;"
```

---

**Anterior:** [Fase 2 — Patrón MVC](FASE-2.md)
**Siguiente:** Fase 4 — Formularios *(próximamente)*
