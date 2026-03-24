<?php
/**
 * Fase 2 — Commit 8: Modelos (clases y objetos)
 *
 * ¿Qué es un Modelo?
 * Es la capa que representa los DATOS y la LÓGICA de negocio.
 * En MVC, el Modelo es quien sabe cómo obtener, contar y filtrar tareas.
 *
 * ¿Qué es una Clase?
 * Una clase es un "molde" para crear objetos. Define:
 *   - Propiedades: los datos que tiene (ej. $tasks)
 *   - Métodos: las acciones que puede hacer (ej. getAll(), countCompleted())
 *
 * ¿Qué es un Objeto?
 * Un objeto es una instancia de una clase. Se crea con "new":
 *   $taskModel = new Task();  // $taskModel es un objeto de la clase Task
 *   $taskModel->getAll();     // Llamamos al método getAll() del objeto
 *
 * Antes: teníamos funciones sueltas en functions.php y datos en data.php
 * Ahora: la clase Task agrupa datos + funciones relacionadas en un solo lugar
 *
 * Ventajas:
 *   1. Organización: todo lo relacionado con tareas está en un solo archivo
 *   2. Reutilización: podemos crear múltiples instancias si lo necesitamos
 *   3. Encapsulación: los datos internos están protegidos (private)
 */
class Task
{
    /**
     * Propiedades de la clase.
     *
     * "private" significa que solo los métodos de ESTA clase pueden acceder.
     * Desde fuera no puedes hacer $taskModel->tasks directamente.
     * Esto protege los datos: solo se acceden a través de métodos controlados.
     */
    private array $tasks = [];

    /**
     * Constructor: se ejecuta automáticamente al crear un objeto con "new Task()".
     *
     * Aquí cargamos los datos. Por ahora son estáticos (un array hardcodeado).
     * En la Fase 3, este constructor se conectará a la base de datos.
     */
    public function __construct()
    {
        $this->tasks = [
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
    }

    /**
     * Obtiene todas las tareas.
     *
     * "public" significa que se puede llamar desde fuera de la clase:
     *   $taskModel->getAll()
     *
     * ": array" indica que este método siempre devuelve un array.
     */
    public function getAll(): array
    {
        return $this->tasks;
    }

    /**
     * Cuenta el total de tareas.
     *
     * "$this" se refiere al objeto actual. Con "$this->tasks" accedemos
     * a la propiedad privada $tasks desde dentro de la clase.
     */
    public function countTotal(): int
    {
        return count($this->tasks);
    }

    /**
     * Cuenta las tareas completadas.
     */
    public function countCompleted(): int
    {
        $count = 0;
        foreach ($this->tasks as $task) {
            if ($task['completed']) {
                $count++;
            }
        }
        return $count;
    }

    /**
     * Cuenta las tareas pendientes.
     *
     * Reutilizamos los métodos de la propia clase con $this->método().
     */
    public function countPending(): int
    {
        return $this->countTotal() - $this->countCompleted();
    }

    /**
     * Filtra tareas por estado.
     *
     * @param bool $completed — true para completadas, false para pendientes
     */
    public function filterByStatus(bool $completed = true): array
    {
        $filtered = [];
        foreach ($this->tasks as $task) {
            if ($task['completed'] === $completed) {
                $filtered[] = $task;
            }
        }
        return $filtered;
    }
}
