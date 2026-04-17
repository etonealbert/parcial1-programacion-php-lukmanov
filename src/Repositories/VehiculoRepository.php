<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Config\Database;
use App\Models\Vehiculo;
use PDO;

/**
 * VehiculoRepository
 * -------------------------------------------------------------
 * Responsable de leer/escribir vehículos en la base de datos.
 * Siempre usa PDO + prepared statements.
 */
final class VehiculoRepository
{
    private static ?self $instancia = null;
    private PDO $db;

    private function __construct()
    {
        $this->db = Database::getConnection();
    }

    public static function getInstance(): self
    {
        if (self::$instancia === null) {
            self::$instancia = new self();
        }
        return self::$instancia;
    }

    /**
     * Lista vehículos con filtros opcionales.
     * @param string|null $buscar Texto a buscar en marca/modelo.
     * @param string|null $estado Estado exacto (DISPONIBLE/RESERVADO/VENDIDO).
     * @return Vehiculo[]
     */
    public function listar(?string $buscar = null, ?string $estado = null): array
    {
        $sql = 'SELECT id, marca, modelo, anio, precio, imagen, descripcion, estado
                FROM vehiculos WHERE 1=1';
        $params = [];

        if ($buscar !== null && trim($buscar) !== '') {
            $sql .= ' AND (marca LIKE :buscar OR modelo LIKE :buscar)';
            $params[':buscar'] = '%' . $buscar . '%';
        }

        if ($estado !== null && $estado !== '' && Vehiculo::esEstadoValido($estado)) {
            $sql .= ' AND estado = :estado';
            $params[':estado'] = $estado;
        }

        $sql .= ' ORDER BY creado_en DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        $resultado = [];
        foreach ($stmt->fetchAll() as $fila) {
            $resultado[] = $this->hidratar($fila);
        }
        return $resultado;
    }

    public function buscarPorId(int $id): ?Vehiculo
    {
        $stmt = $this->db->prepare(
            'SELECT id, marca, modelo, anio, precio, imagen, descripcion, estado
             FROM vehiculos WHERE id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $fila = $stmt->fetch();
        return $fila ? $this->hidratar($fila) : null;
    }

    /** Guarda: inserta si id == 0, actualiza en caso contrario. */
    public function guardar(Vehiculo $v): bool
    {
        if ($v->getId() === 0) {
            $stmt = $this->db->prepare(
                'INSERT INTO vehiculos (marca, modelo, anio, precio, imagen, descripcion, estado)
                 VALUES (:marca, :modelo, :anio, :precio, :imagen, :descripcion, :estado)'
            );
            $ok = $stmt->execute([
                ':marca'       => $v->getMarca(),
                ':modelo'      => $v->getModelo(),
                ':anio'        => $v->getAnio(),
                ':precio'      => $v->getPrecio(),
                ':imagen'      => $v->getImagen(),
                ':descripcion' => $v->getDescripcion(),
                ':estado'      => $v->getEstado(),
            ]);
            if ($ok) {
                $v->setId((int) $this->db->lastInsertId());
            }
            return $ok;
        }

        $stmt = $this->db->prepare(
            'UPDATE vehiculos
             SET marca = :marca, modelo = :modelo, anio = :anio, precio = :precio,
                 imagen = :imagen, descripcion = :descripcion, estado = :estado
             WHERE id = :id'
        );
        return $stmt->execute([
            ':id'          => $v->getId(),
            ':marca'       => $v->getMarca(),
            ':modelo'      => $v->getModelo(),
            ':anio'        => $v->getAnio(),
            ':precio'      => $v->getPrecio(),
            ':imagen'      => $v->getImagen(),
            ':descripcion' => $v->getDescripcion(),
            ':estado'      => $v->getEstado(),
        ]);
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM vehiculos WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    /** Total de vehículos. */
    public function contar(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM vehiculos')->fetchColumn();
    }

    /** Total por estado específico. */
    public function contarPorEstado(string $estado): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM vehiculos WHERE estado = :estado');
        $stmt->execute([':estado' => $estado]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Devuelve estadísticas básicas para el dashboard.
     * @return array{total:int, disponibles:int, reservados:int, vendidos:int}
     */
    public function estadisticas(): array
    {
        return [
            'total'       => $this->contar(),
            'disponibles' => $this->contarPorEstado(Vehiculo::ESTADO_DISPONIBLE),
            'reservados'  => $this->contarPorEstado(Vehiculo::ESTADO_RESERVADO),
            'vendidos'    => $this->contarPorEstado(Vehiculo::ESTADO_VENDIDO),
        ];
    }

    private function hidratar(array $fila): Vehiculo
    {
        return new Vehiculo(
            (int) $fila['id'],
            (string) $fila['marca'],
            (string) $fila['modelo'],
            (int) $fila['anio'],
            (float) $fila['precio'],
            $fila['imagen'] ?? null,
            $fila['descripcion'] ?? null,
            (string) $fila['estado']
        );
    }
}
