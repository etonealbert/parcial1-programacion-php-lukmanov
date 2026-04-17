<?php
declare(strict_types=1);

/**
 * database/setup.php
 * -------------------------------------------------------------
 * Script de inicialización en PHP puro.
 *
 * Crea la base de datos + tablas y carga los datos iniciales
 * (usuarios con password_hash y vehículos de ejemplo).
 *
 * Se ejecuta una sola vez desde la raíz del proyecto:
 *     php database\setup.php
 *
 * Es la forma recomendada porque se asegura de que los hashes
 * de las contraseñas sean válidos para password_verify() de PHP.
 */

// Autoloader manual (no usamos bootstrap.php porque abre sesión y acá
// estamos en CLI; queremos solo las clases).
spl_autoload_register(static function (string $clase): void {
    $prefijo = 'App\\';
    if (!str_starts_with($clase, $prefijo)) return;
    $relativa = substr($clase, strlen($prefijo));
    $ruta = __DIR__ . '/../src/' . str_replace('\\', '/', $relativa) . '.php';
    if (is_file($ruta)) {
        require_once $ruta;
    }
});

use App\Config\Database;
use App\Models\Usuario;

$host     = 'localhost';
$puerto   = 3306;
$usuario  = 'root';
$password = '';
$base     = 'lukmanov_auto_group';

echo "==============================================\n";
echo " Lukmanov Auto Group - Setup de base de datos\n";
echo "==============================================\n\n";

try {
    // 1) Conexión inicial SIN base (para crearla).
    $pdoServer = new PDO(
        "mysql:host={$host};port={$puerto};charset=utf8mb4",
        $usuario,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "[OK] Conectado a MySQL en {$host}:{$puerto}\n";

    // 2) Ejecutar schema.sql
    $schema = file_get_contents(__DIR__ . '/schema.sql');
    if ($schema === false) {
        throw new RuntimeException('No se pudo leer schema.sql');
    }
    // MySQL permite múltiples statements separados por ';'
    $pdoServer->exec($schema);
    echo "[OK] Esquema creado / recreado (base '{$base}' lista)\n";

    // 3) Conectarse ya a la base creada usando nuestra clase Database.
    $db = Database::getConnection();

    // 4) Insertar usuarios con password_hash()
    echo "[..] Creando usuarios de prueba...\n";
    $db->exec('DELETE FROM usuarios');

    $stmt = $db->prepare(
        'INSERT INTO usuarios (nombre, email, password_hash, rol)
         VALUES (:nombre, :email, :hash, :rol)'
    );

    $stmt->execute([
        ':nombre' => 'Albert Lukmanov',
        ':email'  => 'admin@lukmanovauto.com',
        ':hash'   => password_hash('Admin1234', PASSWORD_DEFAULT),
        ':rol'    => Usuario::ROL_ADMIN,
    ]);

    $stmt->execute([
        ':nombre' => 'Empleado Demo',
        ':email'  => 'empleado@lukmanovauto.com',
        ':hash'   => password_hash('Empleado1234', PASSWORD_DEFAULT),
        ':rol'    => Usuario::ROL_EMPLEADO,
    ]);

    echo "[OK] Usuarios creados:\n";
    echo "     - admin@lukmanovauto.com    / Admin1234\n";
    echo "     - empleado@lukmanovauto.com / Empleado1234\n";

    // 5) Insertar vehículos desde seed.sql (si existen inserts de vehiculos).
    echo "[..] Cargando vehículos de ejemplo...\n";
    $db->exec('DELETE FROM vehiculos');

    $vehiculos = [
        ['Lukmanov', 'Executive SUV', 2025, 145000.00, 'lukmanov-executive-suv.png',
         'SUV premium con tracción integral, tapizado en cuero nappa y asistentes de conducción de nivel 2.',
         'DISPONIBLE'],
        ['Lukmanov', 'Knight Coupe',  2024, 189500.00, 'lukmanov-knight-coupe.png',
         'Coupé deportivo de edición limitada, motor V8 biturbo, 0-100 km/h en 3.4 segundos.',
         'RESERVADO'],
        ['Lukmanov', 'Apex Hypercar', 2026, 420000.00, 'lukmanov-apex-hypercar.png',
         'Hypercar insignia de la marca, chasis de fibra de carbono y aerodinámica activa.',
         'DISPONIBLE'],
        ['Albert',   'Sovereign',     2024,  98500.00, 'car-placeholder.png',
         'Sedán ejecutivo con acabado premium y tecnología de última generación.',
         'VENDIDO'],
        ['Albert',   'Velocity GT',   2025, 132000.00, 'car-placeholder.png',
         'Gran turismo con motor híbrido de alto rendimiento y 650 caballos combinados.',
         'DISPONIBLE'],
    ];

    $ins = $db->prepare(
        'INSERT INTO vehiculos (marca, modelo, anio, precio, imagen, descripcion, estado)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    foreach ($vehiculos as $v) {
        $ins->execute($v);
    }
    echo "[OK] " . count($vehiculos) . " vehículos insertados\n\n";

    echo "========== Setup finalizado con éxito ==========\n";
    echo "Ahora podés iniciar el servidor con:\n";
    echo "    php -S localhost:8000 -t public\n";
} catch (Throwable $e) {
    echo "\n[ERROR] " . $e->getMessage() . "\n";
    exit(1);
}
