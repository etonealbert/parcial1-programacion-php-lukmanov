<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use App\Repositories\VehiculoRepository;
use App\Services\SessionService;

SessionService::requireLogin();

// Solo aceptamos POST para evitar eliminación accidental por GET.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    SessionService::flash('error', 'Acción no permitida.');
    redirect('vehiculos.php');
}

$id = (int) ($_POST['id'] ?? 0);
if ($id <= 0) {
    SessionService::flash('error', 'Id de vehículo inválido.');
    redirect('vehiculos.php');
}

$repo = VehiculoRepository::getInstance();
$vehiculo = $repo->buscarPorId($id);

if ($vehiculo === null) {
    SessionService::flash('error', 'El vehículo no existe.');
    redirect('vehiculos.php');
}

if ($vehiculo->eliminar()) {
    SessionService::flash('ok', 'Vehículo eliminado correctamente.');
} else {
    SessionService::flash('error', 'No se pudo eliminar el vehículo.');
}

redirect('vehiculos.php');
