<?php
declare(strict_types=1);

namespace App\Interfaces;

/**
 * Interface Gestionable
 * -------------------------------------------------------------
 * Contrato para entidades que se pueden persistir y eliminar.
 * La implementa la clase Vehiculo; los repositorios se encargan
 * de traducir estas operaciones a SQL.
 */
interface Gestionable
{
    /** Guarda (alta o modificación) y devuelve true si fue exitoso. */
    public function guardar(): bool;

    /** Elimina la entidad de la base de datos. */
    public function eliminar(): bool;
}
