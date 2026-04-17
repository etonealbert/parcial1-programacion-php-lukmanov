<?php
declare(strict_types=1);

namespace App\Models;

use App\Interfaces\Gestionable;
use App\Repositories\VehiculoRepository;

/**
 * Clase Vehiculo
 * -------------------------------------------------------------
 * Representa un vehículo de la concesionaria.
 *
 * Conceptos OOP demostrados:
 *  - Implementa la INTERFACE Gestionable (guardar / eliminar).
 *  - ENCAPSULAMIENTO: atributos privados + getters y setters.
 *  - CONSTRUCTOR con valores por defecto.
 *  - Propiedad ESTÁTICA: $contadorVehiculos.
 *  - Métodos ESTÁTICOS: getContadorVehiculos(), incrementarContador(),
 *    getEstadosPermitidos().
 */
class Vehiculo implements Gestionable
{
    public const ESTADO_DISPONIBLE = 'DISPONIBLE';
    public const ESTADO_RESERVADO  = 'RESERVADO';
    public const ESTADO_VENDIDO    = 'VENDIDO';

    /** Contador global de vehículos instanciados (propiedad estática). */
    private static int $contadorVehiculos = 0;

    /** Estados válidos permitidos por el sistema. */
    private static array $estadosPermitidos = [
        self::ESTADO_DISPONIBLE,
        self::ESTADO_RESERVADO,
        self::ESTADO_VENDIDO,
    ];

    private int     $id;
    private string  $marca;
    private string  $modelo;
    private int     $anio;
    private float   $precio;
    private ?string $imagen;
    private ?string $descripcion;
    private string  $estado;

    public function __construct(
        int $id = 0,
        string $marca = '',
        string $modelo = '',
        int $anio = 0,
        float $precio = 0.0,
        ?string $imagen = null,
        ?string $descripcion = null,
        string $estado = self::ESTADO_DISPONIBLE
    ) {
        $this->id          = $id;
        $this->marca       = $marca;
        $this->modelo      = $modelo;
        $this->anio        = $anio;
        $this->precio      = $precio;
        $this->imagen      = $imagen;
        $this->descripcion = $descripcion;
        $this->estado      = $estado;

        // Cada vez que se crea un Vehiculo aumenta el contador estático.
        self::incrementarContador();
    }

    // ---------- Getters ----------
    public function getId(): int                { return $this->id; }
    public function getMarca(): string          { return $this->marca; }
    public function getModelo(): string         { return $this->modelo; }
    public function getAnio(): int              { return $this->anio; }
    public function getPrecio(): float          { return $this->precio; }
    public function getImagen(): ?string        { return $this->imagen; }
    public function getDescripcion(): ?string   { return $this->descripcion; }
    public function getEstado(): string         { return $this->estado; }

    // ---------- Setters ----------
    public function setId(int $id): void                  { $this->id = $id; }
    public function setMarca(string $marca): void         { $this->marca = $marca; }
    public function setModelo(string $modelo): void       { $this->modelo = $modelo; }
    public function setAnio(int $anio): void              { $this->anio = $anio; }
    public function setPrecio(float $precio): void        { $this->precio = $precio; }
    public function setImagen(?string $imagen): void      { $this->imagen = $imagen; }
    public function setDescripcion(?string $descripcion): void { $this->descripcion = $descripcion; }
    public function setEstado(string $estado): void       { $this->estado = $estado; }

    /** Concatena marca + modelo + año para mostrar en pantalla. */
    public function getNombreCompleto(): string
    {
        return sprintf('%s %s (%d)', $this->marca, $this->modelo, $this->anio);
    }

    /** Formatea el precio como moneda USD. */
    public function getPrecioFormateado(): string
    {
        return 'USD ' . number_format($this->precio, 2, ',', '.');
    }

    /**
     * Devuelve la URL de la imagen; si no hay, retorna el placeholder.
     * El parámetro $basePath permite ajustar la ruta según dónde se llame.
     */
    public function getImagenUrl(string $basePath = 'assets/images/'): string
    {
        if ($this->imagen !== null && trim($this->imagen) !== '') {
            // Si ya es una URL absoluta o relativa válida, se usa tal cual.
            if (preg_match('#^https?://#i', $this->imagen) || str_starts_with($this->imagen, '/')) {
                return $this->imagen;
            }
            return $basePath . $this->imagen;
        }
        return $basePath . 'car-placeholder.png';
    }

    // ---------- Implementación de Gestionable ----------

    /** Delega la persistencia en el repositorio. */
    public function guardar(): bool
    {
        return VehiculoRepository::getInstance()->guardar($this);
    }

    /** Delega la eliminación en el repositorio. */
    public function eliminar(): bool
    {
        return VehiculoRepository::getInstance()->eliminar($this->id);
    }

    // ---------- Métodos estáticos ----------

    /** Devuelve el contador global de vehículos instanciados. */
    public static function getContadorVehiculos(): int
    {
        return self::$contadorVehiculos;
    }

    /** Incrementa manualmente el contador (usado en el constructor). */
    public static function incrementarContador(): void
    {
        self::$contadorVehiculos++;
    }

    /** Lista de estados válidos (útil para formularios y validación). */
    public static function getEstadosPermitidos(): array
    {
        return self::$estadosPermitidos;
    }

    /** Valida si un estado recibido desde un formulario es válido. */
    public static function esEstadoValido(string $estado): bool
    {
        return in_array($estado, self::$estadosPermitidos, true);
    }
}
