<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use App\Models\Usuario;
use App\Repositories\UsuarioRepository;
use App\Services\SessionService;

$usuario      = SessionService::requireAdmin();
$tituloPagina = 'Agregar empleado';
$activa       = 'usuarios';

$errores = [];
$nombre  = '';
$email   = '';
$rol     = Usuario::ROL_EMPLEADO;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim((string) ($_POST['nombre'] ?? ''));
    $email  = trim((string) ($_POST['email']  ?? ''));
    $rol    = trim((string) ($_POST['rol']    ?? ''));
    $clave  = (string)      ($_POST['password'] ?? '');

    $errores = validarUsuario([
        'nombre'   => $nombre,
        'email'    => $email,
        'rol'      => $rol,
        'password' => $clave,
    ], true);

    $repo = UsuarioRepository::getInstance();
    if (empty($errores) && $repo->existeEmail($email)) {
        $errores[] = 'Ya existe un usuario con ese email.';
    }

    if (empty($errores)) {
        if ($repo->crear($nombre, $email, $clave, $rol)) {
            SessionService::flash('ok', "Usuario '{$nombre}' creado correctamente.");
            redirect('usuarios.php');
        }
        $errores[] = 'No se pudo crear el usuario. Intentalo de nuevo.';
    }
}

require __DIR__ . '/partials/layout_top.php';
?>
    <section class="panel panel--narrow">
        <div class="panel__header">
            <h3 class="panel__title">Nuevo usuario</h3>
            <a class="btn btn--ghost btn--small" href="usuarios.php">← Volver</a>
        </div>

        <?php if (!empty($errores)): ?>
            <div class="flash flash--error">
                <?php foreach ($errores as $err): ?>
                    <div><?= e($err) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" class="form form--grid" novalidate>
            <label class="form__label form__label--full">
                <span>Nombre completo *</span>
                <input type="text" name="nombre" required maxlength="100" value="<?= e($nombre) ?>">
            </label>

            <label class="form__label">
                <span>Email *</span>
                <input type="email" name="email" required maxlength="120" value="<?= e($email) ?>">
            </label>

            <label class="form__label">
                <span>Rol *</span>
                <select name="rol" required>
                    <?php foreach (Usuario::getRolesPermitidos() as $r): ?>
                        <option value="<?= e($r) ?>" <?= $r === $rol ? 'selected' : '' ?>>
                            <?= e(ucfirst(strtolower($r))) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label class="form__label form__label--full">
                <span>Contraseña * (mínimo 8 caracteres)</span>
                <input type="password" name="password" required minlength="8">
            </label>

            <div class="form__actions form__label--full">
                <button type="submit" class="btn btn--primary">Crear usuario</button>
                <a class="btn btn--ghost" href="usuarios.php">Cancelar</a>
            </div>
        </form>
    </section>
<?php
require __DIR__ . '/partials/layout_bottom.php';
