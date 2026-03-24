<?php
/**
 * Fase 3 — Commit 9: Conexión a la base de datos.
 *
 * Esta clase gestiona la conexión a MySQL usando PDO.
 *
 * ¿Por qué una clase para la conexión?
 * Porque queremos UNA sola conexión compartida por toda la aplicación.
 * Si cada modelo creara su propia conexión, tendríamos muchas conexiones
 * abiertas innecesariamente (lento y consume recursos).
 *
 * Patrón usado: Singleton simplificado.
 * La conexión se crea una vez y se reutiliza con getConnection().
 *
 * Conceptos nuevos:
 *   - static: una propiedad o método que pertenece a la CLASE, no al objeto.
 *     Se accede con self:: en vez de $this->
 *   - ?PDO: el ? indica que puede ser PDO o null (tipo nullable)
 *   - try/catch: captura errores sin que la aplicación se rompa
 */
class Database
{
    // static: esta propiedad se comparte entre todas las instancias.
    // Solo existe UNA conexión, no una por cada "new Database()".
    private static ?PDO $connection = null;

    /**
     * Obtiene la conexión a la base de datos.
     *
     * Si ya existe una conexión, la reutiliza.
     * Si no, crea una nueva usando la configuración de config/database.php.
     *
     * @return PDO — el objeto de conexión listo para hacer queries
     */
    public static function getConnection(): PDO
    {
        // Si ya tenemos conexión, la devolvemos (no creamos otra)
        if (self::$connection === null) {
            // Cargamos la configuración (variables $dsn, $dbUser, etc.)
            $configPath = dirname(__DIR__, 2) . '/config/database.php';
            require $configPath;

            // try/catch: intentamos conectar.
            // Si falla (BD no existe, contraseña incorrecta, etc.),
            // PHP lanza una PDOException que capturamos con catch.
            try {
                // new PDO() crea la conexión a MySQL
                self::$connection = new PDO($dsn, $dbUser, $dbPassword, $dbOptions);
            } catch (PDOException $e) {
                // die() detiene la aplicación y muestra el error.
                // En producción, mostrarías un mensaje genérico al usuario.
                die('Error de conexión a la base de datos: ' . $e->getMessage());
            }
        }

        return self::$connection;
    }
}
