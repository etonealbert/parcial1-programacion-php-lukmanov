<?php
declare(strict_types=1);

/**
 * Funciones de validación reutilizables.
 * Todas devuelven un array de errores (strings). Vacío = válido.
 */

if (!function_exists('validarVehiculo')) {
    function validarVehiculo(array $datos): array
    {
        $errores = [];

        $marca  = trim((string) ($datos['marca']  ?? ''));
        $modelo = trim((string) ($datos['modelo'] ?? ''));
        $anio   = (int)   ($datos['anio']   ?? 0);
        $precio = (float) ($datos['precio'] ?? 0);
        $estado = trim((string) ($datos['estado'] ?? ''));

        if ($marca === '')  { $errores[] = 'La marca es obligatoria.'; }
        if ($modelo === '') { $errores[] = 'El modelo es obligatorio.'; }

        $anioActual = (int) date('Y');
        if ($anio < 1900 || $anio > $anioActual + 1) {
            $errores[] = 'El año debe estar entre 1900 y ' . ($anioActual + 1) . '.';
        }

        if ($precio <= 0) {
            $errores[] = 'El precio debe ser mayor que cero.';
        }

        if ($estado !== '' && !\App\Models\Vehiculo::esEstadoValido($estado)) {
            $errores[] = 'El estado seleccionado no es válido.';
        }

        return $errores;
    }
}

if (!function_exists('validarUsuario')) {
    function validarUsuario(array $datos, bool $requiereClave = true): array
    {
        $errores = [];

        $nombre = trim((string) ($datos['nombre'] ?? ''));
        $email  = trim((string) ($datos['email']  ?? ''));
        $rol    = trim((string) ($datos['rol']    ?? ''));
        $clave  = (string) ($datos['password'] ?? '');

        if ($nombre === '') {
            $errores[] = 'El nombre es obligatorio.';
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'Debe ingresar un email válido.';
        }
        if (!\App\Models\Usuario::esRolValido($rol)) {
            $errores[] = 'El rol seleccionado no es válido.';
        }
        if ($requiereClave) {
            if (strlen($clave) < 8) {
                $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
            }
        }

        return $errores;
    }
}
