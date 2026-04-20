<?php
declare(strict_types=1);

namespace App\Models;

use App\Interfaces\Autenticable;

/**
 * Clase ABSTRACTA Usuario
 * -------------------------------------------------------------
 * Modelo base de los usuarios del sistema.
 *
 * Conceptos OOP demostrados:
 *  - Clase ABSTRACTA (no se puede instanciar directamente).
 *  - Implementa la INTERFACE Autenticable.
 *  - ENCAPSULAMIENTO: atributos privados/protegidos + getters y setters.
 *  - CONSTRUCTOR con promoción de propiedades clásica.
 *  - Propiedad y método ESTÁTICO (getRolesPermitidos).
 *  - Se usa HERENCIA: Empleado y Administrador extienden de esta clase.
 */
abstract class Usuario implements Autenticable
{
    public const ROL_ADMIN    = 'ADMINISTRADOR';
    public const ROL_EMPLEADO = 'EMPLEADO';

    /** Lista estática de roles válidos del sistema. */
    private static array $rolesPermitidos = [
        self::ROL_ADMIN,
        self::ROL_EMPLEADO,
    ];

    private int    $id;
    private string $nombre;
    private string $email;
    protected string $passwordHash;
    protected string $rol;
    private bool    $activo;
    private ?string $creadoEn;

    public function __construct(
        int $id,
        string $nombre,
        string $email,
        string $passwordHash,
        string $rol,
        bool $activo = true,
        ?string $creadoEn = null
    ) {
        $this->id           = $id;
        $this->nombre       = $nombre;
        $this->email        = $email;
        $this->passwordHash = $passwordHash;
        $this->rol          = $rol;
        $this->activo       = $activo;
        $this->creadoEn     = $creadoEn;
    }

    // ---------- Getters ----------
    public function getId(): int            { return $this->id; }
    public function getNombre(): string     { return $this->nombre; }
    public function getEmail(): string      { return $this->email; }
    public function getPasswordHash(): string { return $this->passwordHash; }
    public function getRol(): string        { return $this->rol; }
    public function getActivo(): bool       { return $this->activo; }
    public function getCreadoEn(): ?string  { return $this->creadoEn; }

    // ---------- Setters ----------
    public function setId(int $id): void          { $this->id = $id; }
    public function setNombre(string $nombre): void { $this->nombre = $nombre; }
    public function setEmail(string $email): void   { $this->email = $email; }
    public function setPasswordHash(string $hash): void { $this->passwordHash = $hash; }
    public function setRol(string $rol): void     { $this->rol = $rol; }
    public function setActivo(bool $activo): void  { $this->activo = $activo; }

    /**
     * Implementación de Autenticable::verificarPassword().
     * Usa password_verify sobre el hash almacenado (nunca texto plano).
     */
    public function verificarPassword(string $password): bool
    {
        return password_verify($password, $this->passwordHash);
    }

    /** ¿Es administrador? Facilita controles en las vistas. */
    public function esAdministrador(): bool
    {
        return $this->rol === self::ROL_ADMIN;
    }

    /** ¿Está activo el usuario? */
    public function estaActivo(): bool
    {
        return $this->activo;
    }

    /** ¿Está bloqueado el usuario? */
    public function estaBloqueado(): bool
    {
        return !$this->activo;
    }

    /** Devuelve una etiqueta legible del rol para mostrar en pantalla. */
    public function getNombreRol(): string
    {
        return $this->esAdministrador() ? 'Administrador' : 'Empleado';
    }

    /** Cada subclase define qué puede hacer en concreto. */
    abstract public function getPermisos(): array;

    // ---------- Métodos estáticos ----------

    /** Lista de roles permitidos en el sistema (método estático). */
    public static function getRolesPermitidos(): array
    {
        return self::$rolesPermitidos;
    }

    /** Valida si un rol recibido desde un formulario es válido. */
    public static function esRolValido(string $rol): bool
    {
        return in_array($rol, self::$rolesPermitidos, true);
    }
}
