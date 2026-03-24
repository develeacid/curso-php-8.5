<?php
/**
 * Fase 3 — Commit 11: CRUD completo (Create, Read, Update, Delete)
 *
 * CRUD son las 4 operaciones básicas sobre datos:
 *   C — Create  → INSERT INTO  (crear una tarea nueva)
 *   R — Read    → SELECT       (leer tareas) — ya lo teníamos
 *   U — Update  → UPDATE SET   (modificar una tarea existente)
 *   D — Delete  → DELETE FROM  (eliminar una tarea)
 *
 * Conceptos nuevos:
 *   - INSERT INTO: crea una nueva fila en la tabla
 *   - UPDATE SET WHERE: modifica columnas de una fila existente
 *   - DELETE FROM WHERE: elimina una fila de la tabla
 *   - lastInsertId(): obtiene el id generado por AUTO_INCREMENT
 *   - Placeholders con nombre (:title) en vez de posicionales (?)
 *     Más legible cuando hay muchos parámetros
 *
 * Todos los métodos que reciben datos externos usan prepare() + execute()
 * para prevenir SQL injection. NUNCA concatenamos variables en el SQL.
 */
class Task
{
    /**
     * Conexión a la base de datos.
     *
     * Ya no guardamos un array de tareas — ahora guardamos la conexión PDO.
     * Cada método hará su propia consulta SQL cuando lo necesite.
     */
    private PDO $db;

    /**
     * Constructor: recibe la conexión a la base de datos.
     *
     * Usamos Database::getConnection() para obtener la conexión.
     * El modelo no crea la conexión — la recibe. Esto se llama
     * "inyección de dependencias" y facilita las pruebas.
     */
    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Obtiene todas las tareas, ordenadas por fecha de creación (más recientes primero).
     *
     * query() ejecuta un SELECT y devuelve un objeto PDOStatement.
     * fetchAll() convierte ese resultado en un array de arrays asociativos.
     *
     * SQL: SELECT * FROM tasks ORDER BY created_at DESC
     *   - SELECT *: obtener todas las columnas
     *   - FROM tasks: de la tabla tasks
     *   - ORDER BY created_at DESC: ordenar por fecha, descendente (más recientes primero)
     */
    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM tasks ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }

    /**
     * Cuenta el total de tareas.
     *
     * SQL: SELECT COUNT(*) AS total FROM tasks
     *   - COUNT(*): cuenta todas las filas
     *   - AS total: le da un alias al resultado para accederlo como $row['total']
     *
     * fetch() obtiene UNA fila (en vez de fetchAll que obtiene todas).
     * Usamos fetch porque COUNT(*) siempre devuelve exactamente una fila.
     */
    public function countTotal(): int
    {
        $stmt = $this->db->query('SELECT COUNT(*) AS total FROM tasks');
        $row = $stmt->fetch();
        return (int) $row['total'];
    }

    /**
     * Cuenta las tareas completadas.
     *
     * SQL: SELECT COUNT(*) AS total FROM tasks WHERE completed = 1
     *   - WHERE completed = 1: filtra solo las tareas donde completed es 1 (true)
     */
    public function countCompleted(): int
    {
        $stmt = $this->db->query('SELECT COUNT(*) AS total FROM tasks WHERE completed = 1');
        $row = $stmt->fetch();
        return (int) $row['total'];
    }

    /**
     * Cuenta las tareas pendientes.
     */
    public function countPending(): int
    {
        $stmt = $this->db->query('SELECT COUNT(*) AS total FROM tasks WHERE completed = 0');
        $row = $stmt->fetch();
        return (int) $row['total'];
    }

    /**
     * Filtra tareas por estado.
     *
     * Aquí usamos prepare() + execute() en vez de query().
     * ¿Por qué? Porque el valor de $completed viene de fuera (parámetro).
     * NUNCA debemos poner variables directamente en el SQL:
     *
     *   MALO:  "SELECT * FROM tasks WHERE completed = $completed"  ← SQL injection!
     *   BUENO: "SELECT * FROM tasks WHERE completed = ?"           ← placeholder seguro
     *
     * prepare() + execute() protege contra SQL injection:
     *   1. prepare(): envía la estructura de la query a MySQL (sin datos)
     *   2. execute(): envía los datos por separado (MySQL los escapa automáticamente)
     */
    public function filterByStatus(bool $completed = true): array
    {
        $stmt = $this->db->prepare('SELECT * FROM tasks WHERE completed = ? ORDER BY created_at DESC');
        $stmt->execute([$completed ? 1 : 0]);
        return $stmt->fetchAll();
    }

    // =====================================================================
    // CRUD: Create, Read (ya hecho arriba), Update, Delete
    // =====================================================================

    /**
     * Busca una tarea por su id.
     *
     * SQL: SELECT * FROM tasks WHERE id = :id
     *
     * Usamos placeholder con nombre (:id) en vez de posicional (?).
     * Ambos son igual de seguros, pero los nombres son más legibles
     * cuando hay muchos parámetros.
     *
     * fetch() devuelve un array asociativo o false si no encuentra nada.
     * El tipo de retorno "array|false" indica ambas posibilidades.
     */
    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM tasks WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * CREATE: inserta una nueva tarea en la base de datos.
     *
     * SQL: INSERT INTO tasks (title, description) VALUES (:title, :description)
     *   - Solo insertamos title y description
     *   - id: lo genera MySQL automáticamente (AUTO_INCREMENT)
     *   - completed: toma el valor por defecto (0 = pendiente)
     *   - created_at/updated_at: MySQL los llena con CURRENT_TIMESTAMP
     *
     * lastInsertId(): devuelve el id que MySQL asignó a la nueva fila.
     * Lo convertimos a int porque PDO lo devuelve como string.
     *
     * @return int — el id de la tarea recién creada
     */
    public function create(string $title, string $description = ''): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO tasks (title, description) VALUES (:title, :description)'
        );
        $stmt->execute([
            'title' => $title,
            'description' => $description,
        ]);

        // lastInsertId() nos da el id auto-generado por MySQL
        return (int) $this->db->lastInsertId();
    }

    /**
     * UPDATE: modifica el título y descripción de una tarea existente.
     *
     * SQL: UPDATE tasks SET title = :title, description = :description WHERE id = :id
     *   - SET: indica qué columnas cambiar y sus nuevos valores
     *   - WHERE id = :id: MUY IMPORTANTE — sin WHERE, actualizaría TODAS las filas
     *
     * rowCount(): devuelve cuántas filas fueron afectadas.
     * Si devuelve 0, significa que el id no existe o los datos no cambiaron.
     *
     * @return bool — true si se actualizó alguna fila, false si no
     */
    public function update(int $id, string $title, string $description = ''): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE tasks SET title = :title, description = :description WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'title' => $title,
            'description' => $description,
        ]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Cambia el estado completado/pendiente de una tarea.
     *
     * SQL: UPDATE tasks SET completed = :completed WHERE id = :id
     *
     * Recibe un boolean pero lo convertimos a int (0 o 1) para MySQL,
     * porque MySQL no tiene tipo boolean nativo — usa TINYINT(1).
     */
    public function toggleComplete(int $id, bool $completed): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE tasks SET completed = :completed WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'completed' => $completed ? 1 : 0,
        ]);

        return $stmt->rowCount() > 0;
    }

    /**
     * DELETE: elimina una tarea de la base de datos.
     *
     * SQL: DELETE FROM tasks WHERE id = :id
     *   - DELETE FROM: elimina filas de la tabla
     *   - WHERE id = :id: MUY IMPORTANTE — sin WHERE, eliminaría TODAS las filas
     *
     * ¡CUIDADO! Esta operación es irreversible. Una vez eliminada,
     * la tarea no se puede recuperar (a menos que tengas un backup).
     *
     * @return bool — true si se eliminó, false si el id no existía
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tasks WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}
