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
                            <th>Estado</th>
                            <th>Fecha de creación</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $u): ?>
                            <tr class="<?= $u->estaBloqueado() ? 'row--blocked' : '' ?>">
                                <td><?= e($u->getNombre()) ?></td>
                                <td><?= e($u->getEmail()) ?></td>
                                <td>
                                    <span class="badge <?= $u->esAdministrador() ? 'badge--admin' : 'badge--emp' ?>">
                                        <?= e($u->getNombreRol()) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($u->estaActivo()): ?>
                                        <span class="badge badge--ok">Activo</span>
                                    <?php else: ?>
                                        <span class="badge badge--blocked">Bloqueado</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= e((string) $u->getCreadoEn()) ?></td>
                                <td>
                                    <?php if ($u->getId() !== $usuario->getId()):
                                        $accionTexto = $u->estaActivo() ? 'Bloquear' : 'Desbloquear';
                                    ?>
                                        <form method="post" action="usuario_bloquear.php" class="inline-form form-confirmar"
                                              data-mensaje="<?= e($accionTexto) ?> a <?= e($u->getNombre()) ?>">
                                            <input type="hidden" name="id" value="<?= (int)$u->getId() ?>">
                                            <?php if ($u->estaActivo()): ?>
                                                <button type="submit" class="btn btn--danger btn--xsmall">🔒 Bloquear</button>
                                            <?php else: ?>
                                                <button type="submit" class="btn btn--outline btn--xsmall">🔓 Desbloquear</button>
                                            <?php endif; ?>
                                        </form>
                                    <?php else: ?>
                                        <span class="badge badge--admin" style="font-size:.7rem">Yo</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <script>
    document.querySelectorAll('.form-confirmar').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            var mensaje = form.getAttribute('data-mensaje');
            if (!confirm('¿' + mensaje + '?')) {
                e.preventDefault();
            }
        });
    });
    </script>
<?php
require __DIR__ . '/partials/layout_bottom.php';
