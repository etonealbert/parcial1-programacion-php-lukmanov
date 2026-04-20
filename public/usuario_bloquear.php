<?php
declare(strict_types=1);

/**
 * usuario_bloquear.php
 * Alterna el estado activo/bloqueado de un usuario.
 * Solo acepta POST y requiere rol administrador.
 * Un admin no puede bloquearse a sí mismo.
 */

require_once __DIR__ . '/../src/bootstrap.php';

use App\Repositories\UsuarioRepository;
use App\Services\SessionService;

$admin = SessionService::requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('usuarios.php');
}

$id = (int) ($_POST['id'] ?? 0);

if ($id <= 0) {
    SessionService::flash('error', 'ID de usuario inválido.');
    redirect('usuarios.php');
}

// No permitir que un admin se bloquee a sí mismo.
if ($id === $admin->getId()) {
    SessionService::flash('error', 'No podés bloquear tu propia cuenta.');
    redirect('usuarios.php');
}

$repo = UsuarioRepository::getInstance();
$objetivo = $repo->buscarPorId($id);

if ($objetivo === null) {
    SessionService::flash('error', 'El usuario no existe.');
    redirect('usuarios.php');
}

$estabaActivo = $objetivo->estaActivo();

if ($repo->toggleActivo($id)) {
    $accion = $estabaActivo ? 'bloqueado' : 'desbloqueado';
    SessionService::flash('ok', "Usuario '{$objetivo->getNombre()}' {$accion} correctamente.");
} else {
    SessionService::flash('error', 'No se pudo cambiar el estado del usuario.');
}

redirect('usuarios.php');
