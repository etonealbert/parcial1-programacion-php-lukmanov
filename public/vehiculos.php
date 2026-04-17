<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use App\Models\Vehiculo;
use App\Repositories\VehiculoRepository;
use App\Services\SessionService;

$usuario      = SessionService::requireLogin();
$tituloPagina = 'Gestión de vehículos';
$activa       = 'vehiculos';

$buscar = trim((string) ($_GET['buscar'] ?? ''));
$estado = trim((string) ($_GET['estado'] ?? ''));

$vehiculos = VehiculoRepository::getInstance()->listar(
    $buscar !== '' ? $buscar : null,
    $estado !== '' ? $estado : null
);

require __DIR__ . '/partials/layout_top.php';
?>
    <section class="toolbar">
        <form method="get" action="vehiculos.php" class="toolbar__form">
            <input
                type="search"
                name="buscar"
                value="<?= e($buscar) ?>"
                placeholder="Buscar por marca o modelo..."
                class="toolbar__input"
            >
            <select name="estado" class="toolbar__select">
                <option value="">Todos los estados</option>
                <?php foreach (Vehiculo::getEstadosPermitidos() as $est): ?>
                    <option value="<?= e($est) ?>" <?= $est === $estado ? 'selected' : '' ?>>
                        <?= e(ucfirst(strtolower($est))) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn--primary btn--small">Filtrar</button>
            <a class="btn btn--ghost btn--small" href="vehiculos.php">Limpiar</a>
        </form>
        <a class="btn btn--primary" href="vehiculo_form.php">+ Agregar vehículo</a>
    </section>

    <section class="panel">
        <div class="panel__header">
            <h3 class="panel__title">Catálogo (<?= count($vehiculos) ?> resultados)</h3>
            <p class="panel__hint">Contador estático de vehículos instanciados en esta request: <strong><?= Vehiculo::getContadorVehiculos() ?></strong></p>
        </div>

        <?php if (empty($vehiculos)): ?>
            <div class="empty">
                <p>No hay vehículos que coincidan con los filtros.</p>
            </div>
        <?php else: ?>
            <div class="grid-cars">
                <?php foreach ($vehiculos as $v): ?>
                    <article class="car-card">
                        <div class="car-card__imgwrap">
                            <img src="<?= e($v->getImagenUrl()) ?>" alt="<?= e($v->getNombreCompleto()) ?>">
                            <?= badgeEstado($v->getEstado()) ?>
                        </div>
                        <div class="car-card__body">
                            <h4><?= e($v->getNombreCompleto()) ?></h4>
                            <p class="car-card__price"><?= e($v->getPrecioFormateado()) ?></p>
                            <?php if ($v->getDescripcion()): ?>
                                <p class="car-card__desc"><?= e($v->getDescripcion()) ?></p>
                            <?php endif; ?>
                            <div class="car-card__actions">
                                <a class="btn btn--outline btn--small"
                                   href="vehiculo_form.php?id=<?= (int)$v->getId() ?>">Editar</a>
                                <form method="post" action="vehiculo_eliminar.php" class="inline-form"
                                      onsubmit="return confirm('¿Eliminar <?= e(addslashes($v->getNombreCompleto())) ?>?');">
                                    <input type="hidden" name="id" value="<?= (int)$v->getId() ?>">
                                    <button type="submit" class="btn btn--danger btn--small">Eliminar</button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Imagen</th>
                            <th>Marca</th>
                            <th>Modelo</th>
                            <th>Año</th>
                            <th>Precio</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($vehiculos as $v): ?>
                            <tr>
                                <td>
                                    <img class="table__thumb"
                                         src="<?= e($v->getImagenUrl()) ?>"
                                         alt="<?= e($v->getNombreCompleto()) ?>">
                                </td>
                                <td><?= e($v->getMarca()) ?></td>
                                <td><?= e($v->getModelo()) ?></td>
                                <td><?= (int) $v->getAnio() ?></td>
                                <td><?= e($v->getPrecioFormateado()) ?></td>
                                <td><?= badgeEstado($v->getEstado()) ?></td>
                                <td>
                                    <a class="btn btn--outline btn--xsmall"
                                       href="vehiculo_form.php?id=<?= (int)$v->getId() ?>">Editar</a>
                                    <form method="post" action="vehiculo_eliminar.php" class="inline-form"
                                          onsubmit="return confirm('¿Eliminar este vehículo?');">
                                        <input type="hidden" name="id" value="<?= (int)$v->getId() ?>">
                                        <button type="submit" class="btn btn--danger btn--xsmall">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php
require __DIR__ . '/partials/layout_bottom.php';
