<?php
declare(strict_types=1);

namespace App\Models;

/**
 * Clase Empleado
 * -------------------------------------------------------------
 * HEREDA de Usuario.
 * Representa al empleado común de la concesionaria.
 * Puede gestionar vehículos, pero NO puede gestionar usuarios.
 */
class Empleado extends Usuario
{
    public function __construct(
        int $id,
        string $nombre,
        string $email,
        string $passwordHash,
        bool $activo = true,
        ?string $creadoEn = null
    ) {
        parent::__construct($id, $nombre, $email, $passwordHash, self::ROL_EMPLEADO, $activo, $creadoEn);
    }

    /** Permisos concretos del empleado. */
    public function getPermisos(): array
    {
        return [
            'ver_vehiculos'     => true,
            'crear_vehiculos'   => true,
            'editar_vehiculos'  => true,
            'eliminar_vehiculos'=> true,
            'gestionar_usuarios'=> false,
        ];
    }
}
