<?php
declare(strict_types=1);

/**
 * index.php
 * Redirección inteligente: si hay sesión, al dashboard;
 * si no, al login.
 */

require_once __DIR__ . '/../src/bootstrap.php';

use App\Services\SessionService;

if (SessionService::isLoggedIn()) {
    redirect('dashboard.php');
}
redirect('login.php');
