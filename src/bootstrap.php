<?php
declare(strict_types=1);

/**
 * bootstrap.php
 * -------------------------------------------------------------
 * Punto de arranque de la aplicación:
 *  - Registra un autoloader PSR-4 manual para el namespace App\.
 *  - Carga helpers globales.
 *  - Inicia la sesión centralizadamente.
 *
 * Todas las páginas de public/ incluyen este archivo.
 */

spl_autoload_register(static function (string $clase): void {
    $prefijo = 'App\\';
    if (!str_starts_with($clase, $prefijo)) {
        return;
    }
    $relativa = substr($clase, strlen($prefijo));
    $ruta = __DIR__ . DIRECTORY_SEPARATOR
          . str_replace('\\', DIRECTORY_SEPARATOR, $relativa) . '.php';
    if (is_file($ruta)) {
        require_once $ruta;
    }
});

require_once __DIR__ . '/Helpers/functions.php';
require_once __DIR__ . '/Helpers/validators.php';

\App\Services\SessionService::start();
