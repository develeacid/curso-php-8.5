<?php
/**
 * Fase 3 — Commit 10: SELECT — leer tareas desde la base de datos
 *
 * ¿Qué cambió?
 * Antes: los datos estaban hardcodeados en un array dentro del constructor.
 * Ahora: los datos vienen de MySQL usando PDO y sentencias SQL.
 *
 * Conceptos nuevos:
 *   - PDO::query(): ejecuta una consulta SQL y devuelve los resultados
 *   - PDO::prepare(): prepara una consulta con placeholders (más seguro)
 *   - fetchAll(): obtiene TODAS las filas como un array de arrays
 *   - fetch(): obtiene UNA sola fila
 *   - COUNT(*): función SQL que cuenta filas
 *   - WHERE: filtra resultados por condición
 *   - ORDER BY: ordena los resultados
 *
 * La interfaz pública del modelo NO cambia:
 *   $taskModel->getAll()        — sigue funcionando igual
 *   $taskModel->countTotal()    — sigue funcionando igual
 * El controlador y la vista no necesitan cambios.
 * Esa es la ventaja de MVC: puedes cambiar cómo se obtienen los datos
 * sin tocar el resto de la aplicación.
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
}
