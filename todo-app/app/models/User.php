<?php
/**
 * Fase 5 — Commit 15: Modelo User — autenticación segura
 *
 * ¿Cómo se almacenan contraseñas de forma segura?
 * NUNCA guardamos la contraseña en texto plano. Usamos un "hash":
 *
 *   password_hash('mi_contraseña', PASSWORD_DEFAULT)
 *   → '$2y$10$abc123...'  (string irreversible de ~60 caracteres)
 *
 * El hash es como una huella digital: no puedes reconstruir la contraseña
 * a partir del hash, pero puedes verificar si una contraseña coincide:
 *
 *   password_verify('mi_contraseña', '$2y$10$abc123...')
 *   → true (coincide)
 *
 *   password_verify('otra_contraseña', '$2y$10$abc123...')
 *   → false (no coincide)
 *
 * ¿Por qué no usar md5() o sha1()?
 * Son funciones de hash rápidas, diseñadas para integridad de datos.
 * Un atacante puede probar millones de contraseñas por segundo.
 * password_hash() usa bcrypt, que es LENTO a propósito (configurable con "cost").
 * Eso hace que un ataque de fuerza bruta tarde años en vez de segundos.
 */
class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Busca un usuario por email.
     *
     * Email es UNIQUE en la BD, así que solo puede haber uno.
     * Devuelve el array del usuario o false si no existe.
     */
    public function findByEmail(string $email): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    /**
     * Busca un usuario por id.
     */
    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Registra un nuevo usuario.
     *
     * password_hash() genera un hash seguro de la contraseña.
     * PASSWORD_DEFAULT: usa el algoritmo recomendado actualmente (bcrypt).
     * Si PHP actualiza el algoritmo en el futuro, PASSWORD_DEFAULT lo usará
     * automáticamente — tus contraseñas futuras serán aún más seguras.
     *
     * @return int — el id del usuario creado
     */
    public function create(string $name, string $email, string $password): int
    {
        // Hasheamos la contraseña ANTES de guardarla
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare(
            'INSERT INTO users (name, email, password) VALUES (:name, :email, :password)'
        );
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => $hashedPassword,
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Intenta autenticar un usuario con email y contraseña.
     *
     * password_verify() compara la contraseña en texto plano con el hash guardado.
     * Internamente extrae el algoritmo y salt del hash para hacer la comparación.
     *
     * @return array|false — datos del usuario si la autenticación es correcta, false si no
     */
    public function authenticate(string $email, string $password): array|false
    {
        $user = $this->findByEmail($email);

        // Si el usuario no existe, retornamos false
        if ($user === false) {
            return false;
        }

        // Verificamos la contraseña contra el hash guardado en la BD
        if (!password_verify($password, $user['password'])) {
            return false;
        }

        // Autenticación exitosa — devolvemos los datos del usuario
        return $user;
    }

    /**
     * Verifica si un email ya está registrado.
     */
    public function emailExists(string $email): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) AS total FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();
        return (int) $row['total'] > 0;
    }
}
