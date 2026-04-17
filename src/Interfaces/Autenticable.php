<?php
declare(strict_types=1);

namespace App\Interfaces;

/**
 * Interface Autenticable
 * -------------------------------------------------------------
 * Todo objeto que pueda iniciar sesión debe implementar esta interface.
 * Se usa en la clase abstracta Usuario (y por herencia en Empleado y Administrador).
 */
interface Autenticable
{
    /** Verifica la contraseña plana contra el hash almacenado. */
    public function verificarPassword(string $password): bool;

    /** Devuelve el rol del usuario (ADMINISTRADOR / EMPLEADO). */
    public function getRol(): string;
}
