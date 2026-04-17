<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use App\Repositories\UsuarioRepository;
use App\Repositories\VehiculoRepository;
use App\Services\SessionService;

$usuario      = SessionService::requireLogin();
$tituloPagina = 'Dashboard';
$activa       = 'dashboard';

$stats         = VehiculoRepository::getInstance()->estadisticas();
$cantUsuarios  = $usuario->esAdministrador()
    ? UsuarioRepository::getInstance()->contar()
    : null;

require __DIR__ . '/partials/layout_top.php';
?>
    <section class="hero">
        <div class="hero__text">
            <p class="hero__eyebrow">Bienvenido/a</p>
            <h1><?= e($usuario->getNombre()) ?></h1>
            <p class="hero__role">Rol: <strong><?= e($usuario->getNombreRol()) ?></strong></p>
            <p class="hero__tagline">
                “Gestión inteligente de vehículos” &mdash; panel de
                <?= $usuario->esAdministrador() ? 'administración completa' : 'operación diaria' ?>.
            </p>
            <div class="hero__actions">
                <a class="btn btn--primary" href="vehiculos.php">Ver vehículos</a>
                <a class="btn btn--outline" href="vehiculo_form.php">Agregar vehículo</a>
                <?php if ($usuario->esAdministrador()): ?>
                    <a class="btn btn--ghost" href="usuarios.php">Gestionar usuarios</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="hero__image">
            <img src="assets/images/hero-lukmanov.png" alt="Lukmanov Auto">
        </div>
    </section>

    <section class="cards">
        <article class="card">
            <p class="card__label">Vehículos totales</p>
            <h3 class="card__value"><?= (int) $stats['total'] ?></h3>
            <span class="card__hint">Inventario completo</span>
        </article>
        <article class="card card--ok">
            <p class="card__label">Disponibles</p>
            <h3 class="card__value"><?= (int) $stats['disponibles'] ?></h3>
            <span class="card__hint">Listos para la venta</span>
        </article>
        <article class="card card--warn">
            <p class="card__label">Reservados</p>
            <h3 class="card__value"><?= (int) $stats['reservados'] ?></h3>
            <span class="card__hint">Con seña del cliente</span>
        </article>
        <article class="card card--bad">
            <p class="card__label">Vendidos</p>
            <h3 class="card__value"><?= (int) $stats['vendidos'] ?></h3>
            <span class="card__hint">Cerrados este ciclo</span>
        </article>
        <?php if ($cantUsuarios !== null): ?>
            <article class="card card--alt">
                <p class="card__label">Usuarios del sistema</p>
                <h3 class="card__value"><?= (int) $cantUsuarios ?></h3>
                <span class="card__hint">Administradores + empleados</span>
            </article>
        <?php endif; ?>
    </section>

    <section class="panel">
        <h3 class="panel__title">Accesos rápidos</h3>
        <div class="quick-grid">
            <a class="quick" href="vehiculos.php">
                <span class="quick__icon">▣</span>
                <h4>Gestión de vehículos</h4>
                <p>Listar, filtrar y actualizar el inventario.</p>
            </a>
            <a class="quick" href="vehiculo_form.php">
                <span class="quick__icon">＋</span>
                <h4>Cargar vehículo nuevo</h4>
                <p>Agregar marca, modelo, año y precio al catálogo.</p>
            </a>
            <?php if ($usuario->esAdministrador()): ?>
                <a class="quick" href="usuarios.php">
                    <span class="quick__icon">♦</span>
                    <h4>Usuarios del sistema</h4>
                    <p>Alta y seguimiento de empleados y administradores.</p>
                </a>
            <?php endif; ?>
            <a class="quick" href="acerca.php">
                <span class="quick__icon">ⓘ</span>
                <h4>Acerca del sistema</h4>
                <p>Información técnica y académica del proyecto.</p>
            </a>
        </div>
    </section>
<?php
require __DIR__ . '/partials/layout_bottom.php';
