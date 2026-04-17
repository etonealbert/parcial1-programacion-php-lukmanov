<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use App\Services\SessionService;

SessionService::logout();
SessionService::flash('ok', 'Sesión cerrada correctamente.');
redirect('login.php');
