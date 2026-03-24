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
     * Id del usuario dueño de las tareas.
     *
     * Ahora cada tarea pertenece a un usuario. Todos los métodos
     * filtran por user_id para que un usuario solo vea SUS tareas.
     */
    private int $userId;

    /**
     * Constructor: recibe la conexión y el id del usuario.
     */
    public function __construct(int $userId)
    {
        $this->db = Database::getConnection();
        $this->userId = $userId;
    }

    /**
     * Obtiene todas las tareas DEL USUARIO, ordenadas por fecha.
     *
     * WHERE user_id = ?: cada usuario solo ve sus propias tareas.
     */
    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM tasks WHERE user_id = ? ORDER BY created_at DESC');
        $stmt->execute([$this->userId]);
        return $stmt->fetchAll();
    }

    /**
     * Cuenta el total de tareas del usuario.
     */
    public function countTotal(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) AS total FROM tasks WHERE user_id = ?');
        $stmt->execute([$this->userId]);
        $row = $stmt->fetch();
        return (int) $row['total'];
    }

    /**
     * Cuenta las tareas completadas del usuario.
     */
    public function countCompleted(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) AS total FROM tasks WHERE user_id = ? AND completed = 1');
        $stmt->execute([$this->userId]);
        $row = $stmt->fetch();
        return (int) $row['total'];
    }

    /**
     * Cuenta las tareas pendientes del usuario.
     */
    public function countPending(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) AS total FROM tasks WHERE user_id = ? AND completed = 0');
        $stmt->execute([$this->userId]);
        $row = $stmt->fetch();
        return (int) $row['total'];
    }

    /**
     * Filtra tareas del usuario por estado.
     */
    public function filterByStatus(bool $completed = true): array
    {
        $stmt = $this->db->prepare('SELECT * FROM tasks WHERE user_id = ? AND completed = ? ORDER BY created_at DESC');
        $stmt->execute([$this->userId, $completed ? 1 : 0]);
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
    /**
     * Busca una tarea por id, verificando que pertenezca al usuario.
     *
     * AND user_id = ?: un usuario NO puede ver/editar/eliminar tareas de otro.
     * Esto es una protección a nivel de datos (defense in depth).
     */
    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM tasks WHERE id = :id AND user_id = :user_id');
        $stmt->execute(['id' => $id, 'user_id' => $this->userId]);
        return $stmt->fetch();
    }

    /**
     * CREATE: inserta una nueva tarea vinculada al usuario.
     *
     * Ahora incluimos user_id para que la tarea pertenezca al usuario logueado.
     */
    public function create(string $title, string $description = ''): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO tasks (user_id, title, description) VALUES (:user_id, :title, :description)'
        );
        $stmt->execute([
            'user_id' => $this->userId,
            'title' => $title,
            'description' => $description,
        ]);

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
