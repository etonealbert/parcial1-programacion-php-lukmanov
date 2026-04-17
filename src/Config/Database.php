<?php
declare(strict_types=1);

namespace App\Config;

use PDO;
use PDOException;
use RuntimeException;

/**
 * Clase Database
 * -------------------------------------------------------------
 * Centraliza la conexión a MySQL usando PDO.
 *
 * Conceptos OOP demostrados:
 *  - Propiedad ESTÁTICA PRIVADA ($instancia) que guarda la conexión PDO.
 *  - Método ESTÁTICO público getConnection() (patrón Singleton simple).
 *  - ENCAPSULAMIENTO: la conexión no se puede crear dos veces.
 *  - Uso de prepared statements a través del PDO retornado.
 *
 * Si tu MySQL usa usuario/contraseña distintos, cámbialos abajo.
 */
final class Database
{
    /** @var PDO|null Instancia única de la conexión (propiedad estática privada). */
    private static ?PDO $instancia = null;

    private const HOST     = 'localhost';
    private const PUERTO   = 3306;
    private const BASE     = 'lukmanov_auto_group';
    private const USUARIO  = 'root';
    private const PASSWORD = '';
    private const CHARSET  = 'utf8mb4';

    /** Constructor privado: evita instanciar la clase desde fuera. */
    private function __construct() {}

    /**
     * Devuelve la conexión PDO única.
     * Método ESTÁTICO.
     */
    public static function getConnection(): PDO
    {
        if (self::$instancia === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                self::HOST,
                self::PUERTO,
                self::BASE,
                self::CHARSET
            );

            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instancia = new PDO($dsn, self::USUARIO, self::PASSWORD, $opciones);
            } catch (PDOException $e) {
                throw new RuntimeException(
                    'No se pudo conectar a MySQL: ' . $e->getMessage()
                );
            }
        }

        return self::$instancia;
    }
}
