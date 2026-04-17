<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use App\Repositories\UsuarioRepository;
use App\Services\SessionService;

$usuario      = SessionService::requireAdmin();
$tituloPagina = 'Gestión de usuarios';
$activa       = 'usuarios';

$usuarios = UsuarioRepository::getInstance()->listarTodos();

require __DIR__ . '/partials/layout_top.php';
?>
    <section class="toolbar">
        <p class="toolbar__info">Sección exclusiva para administradores.</p>
        <a class="btn btn--primary" href="usuario_form.php">+ Agregar empleado</a>
    </section>

    <section class="panel">
        <div class="panel__header">
            <h3 class="panel__title">Usuarios del sistema (<?= count($usuarios) ?>)</h3>
        </div>

        <?php if (empty($usuarios)): ?>
            <div class="empty"><p>No hay usuarios registrados.</p></div>
        <?php else: ?>
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Rol</th>
                            <th>Fecha de creación</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $u): ?>
                            <tr>
                                <td><?= e($u->getNombre()) ?></td>
                                <td><?= e($u->getEmail()) ?></td>
                                <td>
                                    <span class="badge <?= $u->esAdministrador() ? 'badge--admin' : 'badge--emp' ?>">
                                        <?= e($u->getNombreRol()) ?>
                                    </span>
                                </td>
                                <td><?= e((string) $u->getCreadoEn()) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php
require __DIR__ . '/partials/layout_bottom.php';
