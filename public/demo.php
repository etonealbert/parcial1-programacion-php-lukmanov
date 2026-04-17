<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use App\Services\SessionService;

$usuario      = SessionService::requireLogin();
$tituloPagina = 'Demo del sistema';
$activa       = 'demo';

// Pasos de la demo (array asociativo: ejemplifica el uso de estructuras de datos)
$pasos = [
    [
        'titulo'   => '1. Pantalla de login',
        'imagen'   => 'login-bg.png',
        'detalle'  => 'Login por email y contraseña con validación y mensajes en español.',
    ],
    [
        'titulo'   => '2. Dashboard con estadísticas',
        'imagen'   => 'hero-lukmanov.png',
        'detalle'  => 'Tarjetas con totales, disponibles, reservados y vendidos; accesos rápidos.',
    ],
    [
        'titulo'   => '3. Listado de vehículos',
        'imagen'   => 'lukmanov-executive-suv.png',
        'detalle'  => 'Cards + tabla, buscador por marca/modelo y filtro por estado.',
    ],
    [
        'titulo'   => '4. Alta / edición de vehículos',
        'imagen'   => 'lukmanov-knight-coupe.png',
        'detalle'  => 'Formulario con validación de año, precio y estado.',
    ],
    [
        'titulo'   => '5. Gestión de usuarios (admin)',
        'imagen'   => 'logo-lukmanov.png',
        'detalle'  => 'Alta de empleados con contraseña hasheada (password_hash).',
    ],
    [
        'titulo'   => '6. Control de acceso por rol',
        'imagen'   => 'hero-banner.png',
        'detalle'  => 'El empleado intenta entrar a /usuarios.php y es redirigido.',
    ],
];

require __DIR__ . '/partials/layout_top.php';
?>
    <section class="hero hero--compact">
        <div class="hero__text">
            <p class="hero__eyebrow">Galería</p>
            <h1>Demo del sistema Lukmanov Auto Group</h1>
            <p class="hero__tagline">Guion visual paso a paso &mdash; Albert Lukmanov.</p>
        </div>
        <div class="hero__image">
            <img src="assets/images/hero-lukmanov.png" alt="Demo">
        </div>
    </section>

    <section class="panel">
        <h3 class="panel__title">Flujo recomendado para la defensa</h3>
        <ol class="demo-steps">
            <li>Iniciar sesión como administrador.</li>
            <li>Mostrar el dashboard y explicar las estadísticas.</li>
            <li>Crear un vehículo nuevo y mostrar que aparece en el listado.</li>
            <li>Editar el vehículo recién creado y cambiar su estado.</li>
            <li>Eliminar un vehículo y mostrar el mensaje de confirmación.</li>
            <li>Crear un empleado desde el panel de usuarios.</li>
            <li>Cerrar sesión, loguearse como empleado e intentar entrar a <code>usuarios.php</code>.</li>
            <li>Mostrar la sección “Acerca del sistema”.</li>
        </ol>
    </section>

    <section class="panel">
        <h3 class="panel__title">Galería de capturas</h3>
        <p class="panel__hint">
            Las imágenes son placeholders del branding. Podés reemplazar los archivos en
            <code>public/assets/images/</code> por capturas reales del sistema.
        </p>
        <div class="gallery">
            <?php foreach ($pasos as $p): ?>
                <figure class="gallery__item">
                    <img src="assets/images/<?= e($p['imagen']) ?>" alt="<?= e($p['titulo']) ?>">
                    <figcaption>
                        <strong><?= e($p['titulo']) ?></strong>
                        <span><?= e($p['detalle']) ?></span>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </section>
<?php
require __DIR__ . '/partials/layout_bottom.php';
