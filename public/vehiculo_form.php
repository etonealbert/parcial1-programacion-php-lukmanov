<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use App\Models\Vehiculo;
use App\Repositories\VehiculoRepository;
use App\Services\SessionService;

$usuario = SessionService::requireLogin();
$activa  = 'vehiculos';

$repo = VehiculoRepository::getInstance();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$modoEdicion = $id > 0;

$vehiculo = $modoEdicion ? $repo->buscarPorId($id) : new Vehiculo();
if ($modoEdicion && $vehiculo === null) {
    SessionService::flash('error', 'El vehículo solicitado no existe.');
    redirect('vehiculos.php');
}

$tituloPagina = $modoEdicion ? 'Editar vehículo' : 'Agregar vehículo';
$errores      = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = [
        'marca'       => trim((string) ($_POST['marca']  ?? '')),
        'modelo'      => trim((string) ($_POST['modelo'] ?? '')),
        'anio'        => (int)   ($_POST['anio']   ?? 0),
        'precio'      => (float) ($_POST['precio'] ?? 0),
        'imagen'      => trim((string) ($_POST['imagen']      ?? '')),
        'descripcion' => trim((string) ($_POST['descripcion'] ?? '')),
        'estado'      => (string) ($_POST['estado'] ?? Vehiculo::ESTADO_DISPONIBLE),
    ];

    $errores = validarVehiculo($datos);

    if (empty($errores)) {
        $vehiculo->setMarca($datos['marca']);
        $vehiculo->setModelo($datos['modelo']);
        $vehiculo->setAnio($datos['anio']);
        $vehiculo->setPrecio($datos['precio']);
        $vehiculo->setImagen($datos['imagen'] !== '' ? $datos['imagen'] : null);
        $vehiculo->setDescripcion($datos['descripcion'] !== '' ? $datos['descripcion'] : null);
        $vehiculo->setEstado($datos['estado']);

        if ($vehiculo->guardar()) {
            SessionService::flash(
                'ok',
                $modoEdicion ? 'Vehículo actualizado correctamente.' : 'Vehículo creado correctamente.'
            );
            redirect('vehiculos.php');
        }
        $errores[] = 'No se pudo guardar el vehículo. Intentalo de nuevo.';
    } else {
        // Mantener lo cargado en el form
        $vehiculo->setMarca($datos['marca']);
        $vehiculo->setModelo($datos['modelo']);
        $vehiculo->setAnio($datos['anio']);
        $vehiculo->setPrecio($datos['precio']);
        $vehiculo->setImagen($datos['imagen'] !== '' ? $datos['imagen'] : null);
        $vehiculo->setDescripcion($datos['descripcion'] !== '' ? $datos['descripcion'] : null);
        $vehiculo->setEstado($datos['estado']);
    }
}

require __DIR__ . '/partials/layout_top.php';
?>
    <section class="panel panel--narrow">
        <div class="panel__header">
            <h3 class="panel__title"><?= $modoEdicion ? 'Editar' : 'Nuevo' ?> vehículo</h3>
            <a class="btn btn--ghost btn--small" href="vehiculos.php">← Volver al listado</a>
        </div>

        <?php if (!empty($errores)): ?>
            <div class="flash flash--error">
                <?php foreach ($errores as $err): ?>
                    <div><?= e($err) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" class="form form--grid" novalidate>
            <?php if ($modoEdicion): ?>
                <input type="hidden" name="id" value="<?= (int) $vehiculo->getId() ?>">
            <?php endif; ?>

            <label class="form__label">
                <span>Marca *</span>
                <input type="text" name="marca" required maxlength="80"
                       value="<?= e($vehiculo->getMarca()) ?>">
            </label>

            <label class="form__label">
                <span>Modelo *</span>
                <input type="text" name="modelo" required maxlength="80"
                       value="<?= e($vehiculo->getModelo()) ?>">
            </label>

            <label class="form__label">
                <span>Año *</span>
                <input type="number" name="anio" required
                       min="1900" max="<?= (int) date('Y') + 1 ?>"
                       value="<?= (int) ($vehiculo->getAnio() ?: date('Y')) ?>">
            </label>

            <label class="form__label">
                <span>Precio (USD) *</span>
                <input type="number" name="precio" required step="0.01" min="0"
                       value="<?= e((string) $vehiculo->getPrecio()) ?>">
            </label>

            <label class="form__label">
                <span>Imagen (archivo en assets/images/)</span>
                <input type="text" name="imagen" maxlength="255"
                       placeholder="ej: lukmanov-executive-suv.png"
                       value="<?= e((string) $vehiculo->getImagen()) ?>">
                <small class="form__hint">Si lo dejás vacío se usará el placeholder.</small>
            </label>

            <label class="form__label">
                <span>Estado</span>
                <select name="estado">
                    <?php foreach (Vehiculo::getEstadosPermitidos() as $est): ?>
                        <option value="<?= e($est) ?>" <?= $est === $vehiculo->getEstado() ? 'selected' : '' ?>>
                            <?= e(ucfirst(strtolower($est))) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label class="form__label form__label--full">
                <span>Descripción</span>
                <textarea name="descripcion" rows="4" maxlength="1000"
                          placeholder="Motor, equipamiento, detalles..."><?= e((string) $vehiculo->getDescripcion()) ?></textarea>
            </label>

            <div class="form__actions form__label--full">
                <button type="submit" class="btn btn--primary">
                    <?= $modoEdicion ? 'Actualizar vehículo' : 'Crear vehículo' ?>
                </button>
                <a class="btn btn--ghost" href="vehiculos.php">Cancelar</a>
            </div>
        </form>
    </section>
<?php
require __DIR__ . '/partials/layout_bottom.php';
