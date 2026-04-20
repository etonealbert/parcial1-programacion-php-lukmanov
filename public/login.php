<?php
declare(strict_types=1);

/**
 * login.php
 * Pantalla de inicio de sesión (pública).
 */

require_once __DIR__ . '/../src/bootstrap.php';

use App\Services\AuthService;
use App\Services\SessionService;

if (SessionService::isLoggedIn()) {
    redirect('dashboard.php');
}

$errores    = [];
$email      = '';
$bloqueado  = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim((string) ($_POST['email']    ?? ''));
    $password = (string)        ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $errores[] = 'Ingresá tu email y contraseña.';
    } else {
        $auth = new AuthService();
        $resultado = $auth->autenticar($email, $password);

        if ($resultado === 'bloqueado') {
            $bloqueado = true;
        } elseif ($resultado === null) {
            $errores[] = 'Las credenciales son incorrectas.';
        } else {
            SessionService::login($resultado);
            SessionService::flash('ok', 'Bienvenido/a, ' . $resultado->getNombre() . '.');
            redirect('dashboard.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión · Lukmanov Auto Group</title>
    <link rel="icon" type="image/png" href="assets/images/favicon-lukmanov.png">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="login-body" style="background-image: url('assets/images/login-bg.png');">
    <div class="login-wrapper">
        <section class="login-card">
            <div class="login-card__brand">
                <img src="assets/images/logo-lukmanov.png" alt="Lukmanov Auto Group" class="login-card__logo">
                <div>
                    <h1>Lukmanov Auto Group</h1>
                    <p>Gestión inteligente de vehículos</p>
                </div>
            </div>

            <h2 class="login-card__title">Iniciar sesión</h2>
            <p class="login-card__subtitle">Accedé al panel de administración</p>

            <?php if ($bloqueado): ?>
                <div class="flash flash--blocked">
                    <div class="flash__icon">🔒</div>
                    <div>
                        <strong>Cuenta bloqueada</strong>
                        <p>Tu cuenta ha sido desactivada por un administrador. Contactá al responsable del sistema para más información.</p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($errores)): ?>
                <div class="flash flash--error">
                    <?php foreach ($errores as $err): ?>
                        <div><?= e($err) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post" action="login.php" class="form" novalidate>
                <label class="form__label">
                    <span>Email</span>
                    <input
                        type="email"
                        name="email"
                        required
                        autofocus
                        autocomplete="username"
                        value="<?= e($email) ?>"
                        placeholder="admin@lukmanovauto.com"
                    >
                </label>

                <label class="form__label">
                    <span>Contraseña</span>
                    <input
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                    >
                </label>

                <button type="submit" class="btn btn--primary btn--block">Ingresar</button>
            </form>

            <div class="login-card__hint">
                <strong>Usuarios de prueba:</strong>
                <div>Admin: <code>admin@lukmanovauto.com</code> / <code>Admin1234</code></div>
                <div>Empleado: <code>empleado@lukmanovauto.com</code> / <code>Empleado1234</code></div>
            </div>
        </section>

        <aside class="login-hero">
            <img src="assets/images/hero-lukmanov.png" alt="Lukmanov Auto" class="login-hero__image">
            <h3>Vehículos premium, control profesional.</h3>
            <p>Sistema desarrollado por <strong>Albert Lukmanov</strong>.</p>
        </aside>
    </div>

    <footer class="login-footer">
        &copy; 2026 Lukmanov Auto Group &mdash; Desarrollado por Albert Lukmanov
    </footer>
</body>
</html>
