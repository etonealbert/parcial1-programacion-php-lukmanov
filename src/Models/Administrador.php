<?php
declare(strict_types=1);

namespace App\Models;

/**
 * Clase Administrador
 * -------------------------------------------------------------
 * HEREDA de Usuario.
 * Tiene permisos completos: gestión de vehículos y de usuarios.
 */
class Administrador extends Usuario
{
    public function __construct(
        int $id,
        string $nombre,
        string $email,
        string $passwordHash,
        bool $activo = true,
        ?string $creadoEn = null
    ) {
        parent::__construct($id, $nombre, $email, $passwordHash, self::ROL_ADMIN, $activo, $creadoEn);
    }

    /** Permisos concretos del administrador. */
    public function getPermisos(): array
    {
        return [
            'ver_vehiculos'     => true,
            'crear_vehiculos'   => true,
            'editar_vehiculos'  => true,
            'eliminar_vehiculos'=> true,
            'gestionar_usuarios'=> true,
        ];
    }
}
