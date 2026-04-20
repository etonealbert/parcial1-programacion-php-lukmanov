<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Usuario;
use App\Repositories\UsuarioRepository;

/**
 * AuthService
 * -------------------------------------------------------------
 * Encargado de autenticar a los usuarios contra la base de datos.
 * Recibe email + contraseña, busca el usuario y verifica el hash.
 */
final class AuthService
{
    private UsuarioRepository $repo;

    public function __construct(?UsuarioRepository $repo = null)
    {
        $this->repo = $repo ?? UsuarioRepository::getInstance();
    }

    /**
     * Intenta autenticar al usuario.
     * Devuelve el objeto Usuario si tiene éxito, o null si no.
     * Devuelve la cadena 'bloqueado' si el usuario está bloqueado.
     *
     * @return Usuario|string|null
     */
    public function autenticar(string $email, string $password): Usuario|string|null
    {
        $email = trim(mb_strtolower($email));
        if ($email === '' || $password === '') {
            return null;
        }

        $usuario = $this->repo->buscarPorEmail($email);
        if ($usuario === null) {
            return null;
        }

        if (!$usuario->verificarPassword($password)) {
            return null;
        }

        // Si el usuario está bloqueado, no permitir el acceso.
        if ($usuario->estaBloqueado()) {
            return 'bloqueado';
        }

        return $usuario;
    }
}
