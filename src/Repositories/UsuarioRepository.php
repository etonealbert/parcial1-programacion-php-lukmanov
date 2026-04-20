<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Config\Database;
use App\Models\Administrador;
use App\Models\Empleado;
use App\Models\Usuario;
use PDO;

/**
 * UsuarioRepository
 * -------------------------------------------------------------
 * Responsable de leer/escribir usuarios en la base de datos.
 * Siempre usa PDO + prepared statements para evitar SQL injection.
 *
 * Patrón Singleton ligero (método estático getInstance) para
 * facilitar su uso en todo el proyecto sin variables globales.
 */
final class UsuarioRepository
{
    private static ?self $instancia = null;
    private PDO $db;

    private function __construct()
    {
        $this->db = Database::getConnection();
    }

    public static function getInstance(): self
    {
        if (self::$instancia === null) {
            self::$instancia = new self();
        }
        return self::$instancia;
    }

    /**
     * Busca un usuario por email. Devuelve la subclase correcta
     * (Administrador o Empleado) según el rol.
     */
    public function buscarPorEmail(string $email): ?Usuario
    {
        $stmt = $this->db->prepare(
            'SELECT id, nombre, email, password_hash, rol, activo, creado_en
             FROM usuarios WHERE email = :email LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        $fila = $stmt->fetch();

        return $fila ? $this->hidratar($fila) : null;
    }

    /** Busca un usuario por ID. */
    public function buscarPorId(int $id): ?Usuario
    {
        $stmt = $this->db->prepare(
            'SELECT id, nombre, email, password_hash, rol, activo, creado_en
             FROM usuarios WHERE id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $fila = $stmt->fetch();

        return $fila ? $this->hidratar($fila) : null;
    }

    /**
     * Lista todos los usuarios registrados.
     * @return Usuario[]
     */
    public function listarTodos(): array
    {
        $stmt = $this->db->query(
            'SELECT id, nombre, email, password_hash, rol, activo, creado_en
             FROM usuarios ORDER BY creado_en DESC'
        );
        $usuarios = [];
        foreach ($stmt->fetchAll() as $fila) {
            $usuarios[] = $this->hidratar($fila);
        }
        return $usuarios;
    }

    /** Cuenta total de usuarios. */
    public function contar(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM usuarios')->fetchColumn();
    }

    /**
     * Crea un usuario nuevo. Recibe la contraseña en texto plano
     * y la hashea con password_hash antes de guardar.
     */
    public function crear(string $nombre, string $email, string $passwordPlano, string $rol): bool
    {
        $hash = password_hash($passwordPlano, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare(
            'INSERT INTO usuarios (nombre, email, password_hash, rol)
             VALUES (:nombre, :email, :hash, :rol)'
        );

        return $stmt->execute([
            ':nombre' => $nombre,
            ':email'  => $email,
            ':hash'   => $hash,
            ':rol'    => $rol,
        ]);
    }

    /** ¿Existe un usuario con este email? Útil para validar alta. */
    public function existeEmail(string $email): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM usuarios WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        return (bool) $stmt->fetchColumn();
    }

    /**
     * Cambia el estado activo/bloqueado de un usuario.
     * Devuelve true si se actualizó correctamente.
     */
    public function toggleActivo(int $id): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE usuarios SET activo = NOT activo WHERE id = :id'
        );
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Convierte una fila de la base en el objeto Usuario correcto
     * (Administrador o Empleado) usando polimorfismo.
     */
    private function hidratar(array $fila): Usuario
    {
        $id       = (int) $fila['id'];
        $nombre   = (string) $fila['nombre'];
        $email    = (string) $fila['email'];
        $hash     = (string) $fila['password_hash'];
        $activo   = (bool) ($fila['activo'] ?? true);
        $creado   = $fila['creado_en'] ?? null;
        $rol      = (string) $fila['rol'];

        return $rol === Usuario::ROL_ADMIN
            ? new Administrador($id, $nombre, $email, $hash, $activo, $creado)
            : new Empleado($id, $nombre, $email, $hash, $activo, $creado);
    }
}
