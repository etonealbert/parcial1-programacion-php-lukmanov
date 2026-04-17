<?php
declare(strict_types=1);

/**
 * database/generar_hash.php
 * -------------------------------------------------------------
 * Utilidad CLI para obtener un hash bcrypt de una contraseña.
 *
 * Uso:
 *     php database\generar_hash.php Admin1234
 *
 * Pegá el resultado en seed.sql si preferís cargar los usuarios
 * manualmente con MySQL en lugar de usar setup.php.
 */

if ($argc < 2) {
    echo "Uso: php database\\generar_hash.php <password>\n";
    exit(1);
}

$password = $argv[1];
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Password:     {$password}\n";
echo "Hash bcrypt:  {$hash}\n";
