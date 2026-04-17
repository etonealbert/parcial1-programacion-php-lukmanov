<?php
/**
 * partials/layout_top.php
 * Cabecera y navbar compartida por las páginas internas.
 *
 * Espera que $usuario (App\Models\Usuario) y $tituloPagina estén definidos.
 */
use App\Services\SessionService;

$usuario      = $usuario      ?? SessionService::currentUser();
$tituloPagina = $tituloPagina ?? 'Lukmanov Auto Group';
$activa       = $activa       ?? '';

$flashes = SessionService::takeFlashes();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($tituloPagina) ?> · Lukmanov Auto Group</title>
    <link rel="icon" type="image/png" href="assets/images/favicon-lukmanov.png">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="app">
    <aside class="sidebar">
        <div class="sidebar__brand">
            <img src="assets/images/logo-lukmanov.png" alt="Logo Lukmanov Auto Group" class="sidebar__logo">
            <div>
                <h1 class="sidebar__title">Lukmanov</h1>
                <span class="sidebar__subtitle">Auto Group</span>
            </div>
        </div>

        <nav class="sidebar__nav">
            <a href="dashboard.php" class="nav-link <?= $activa === 'dashboard' ? 'is-active' : '' ?>">
                <span class="nav-link__icon">■</span> Dashboard
            </a>
            <a href="vehiculos.php" class="nav-link <?= $activa === 'vehiculos' ? 'is-active' : '' ?>">
                <span class="nav-link__icon">▣</span> Vehículos
            </a>
            <?php if ($usuario && $usuario->esAdministrador()): ?>
                <a href="usuarios.php" class="nav-link <?= $activa === 'usuarios' ? 'is-active' : '' ?>">
                    <span class="nav-link__icon">♦</span> Usuarios
                </a>
            <?php endif; ?>
            <a href="acerca.php" class="nav-link <?= $activa === 'acerca' ? 'is-active' : '' ?>">
                <span class="nav-link__icon">ⓘ</span> Acerca
            </a>
            <a href="demo.php" class="nav-link <?= $activa === 'demo' ? 'is-active' : '' ?>">
                <span class="nav-link__icon">▶</span> Demo
            </a>
        </nav>

        <div class="sidebar__user">
            <div class="sidebar__user-info">
                <strong><?= e($usuario?->getNombre() ?? '') ?></strong>
                <small><?= e($usuario?->getNombreRol() ?? '') ?></small>
            </div>
            <a class="btn btn--ghost btn--small" href="logout.php">Salir</a>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div>
                <p class="topbar__eyebrow">Panel de administración</p>
                <h2 class="topbar__title"><?= e($tituloPagina) ?></h2>
            </div>
            <div class="topbar__meta">
                <span class="topbar__chip">Sesión activa</span>
                <span class="topbar__chip topbar__chip--dark"><?= e($usuario?->getEmail() ?? '') ?></span>
            </div>
        </header>

        <?php if (!empty($flashes)): ?>
            <div class="flash-stack">
                <?php foreach ($flashes as $f): ?>
                    <div class="flash flash--<?= e($f['tipo']) ?>">
                        <?= e($f['mensaje']) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="page">
