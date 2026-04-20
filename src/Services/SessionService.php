<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Usuario;
use App\Repositories\UsuarioRepository;

/**
 * SessionService
 * -------------------------------------------------------------
 * Maneja la sesión del usuario logueado y los controles de acceso.
 * Todas las páginas internas la usan para protegerse.
 */
final class SessionService
{
    /** Inicia la sesión si todavía no está iniciada. */
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /** Guarda el usuario autenticado en la sesión (solo el id). */
    public static function login(Usuario $usuario): void
    {
        self::start();
        session_regenerate_id(true);
        $_SESSION['user_id'] = $usuario->getId();
        $_SESSION['user_rol'] = $usuario->getRol();
        $_SESSION['user_nombre'] = $usuario->getNombre();
    }

    /** Cierra la sesión completamente. */
    public static function logout(): void
    {
        self::start();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
    }

    /** Devuelve el usuario actual o null. */
    public static function currentUser(): ?Usuario
    {
        self::start();
        if (!isset($_SESSION['user_id'])) {
            return null;
        }
        return UsuarioRepository::getInstance()->buscarPorId((int) $_SESSION['user_id']);
    }

    /** Devuelve si hay un usuario logueado. */
    public static function isLoggedIn(): bool
    {
        self::start();
        return isset($_SESSION['user_id']);
    }

    /** Devuelve true si el usuario actual es administrador. */
    public static function isAdmin(): bool
    {
        self::start();
        return (($_SESSION['user_rol'] ?? '') === Usuario::ROL_ADMIN);
    }

    /** Obliga a estar logueado. Si no, redirige a login. */
    public static function requireLogin(): Usuario
    {
        self::start();
        if (!self::isLoggedIn()) {
            self::flash('error', 'Debes iniciar sesión para continuar.');
            header('Location: login.php');
            exit;
        }
        $usuario = self::currentUser();
        if ($usuario === null) {
            self::logout();
            header('Location: login.php');
            exit;
        }
        // Si el usuario fue bloqueado desde otra sesión, forzar cierre.
        if ($usuario->estaBloqueado()) {
            self::logout();
            self::start();
            self::flash('error', 'Tu cuenta ha sido bloqueada por un administrador.');
            header('Location: login.php');
            exit;
        }
        return $usuario;
    }

    /** Exige que el usuario actual sea administrador. */
    public static function requireAdmin(): Usuario
    {
        $usuario = self::requireLogin();
        if (!$usuario->esAdministrador()) {
            self::flash('error', 'Acceso restringido: solo administradores.');
            header('Location: dashboard.php');
            exit;
        }
        return $usuario;
    }

    // ---------- Mensajes flash ----------

    /** Guarda un mensaje flash para mostrar en la siguiente página. */
    public static function flash(string $tipo, string $mensaje): void
    {
        self::start();
        $_SESSION['flash'][] = ['tipo' => $tipo, 'mensaje' => $mensaje];
    }

    /** Lee y limpia los mensajes flash. */
    public static function takeFlashes(): array
    {
        self::start();
        $flashes = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $flashes;
    }
}
