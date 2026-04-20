-- =====================================================================
-- Lukmanov Auto Group - Esquema de base de datos
-- Alumno: Albert Lukmanov
-- Motor: MySQL 8.x
-- =====================================================================

CREATE DATABASE IF NOT EXISTS lukmanov_auto_group
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE lukmanov_auto_group;

-- ---------------------------------------------------------------------
-- Tabla: usuarios
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS auditoria;
DROP TABLE IF EXISTS vehiculos;
DROP TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    nombre         VARCHAR(100) NOT NULL,
    email          VARCHAR(120) NOT NULL UNIQUE,
    password_hash  VARCHAR(255) NOT NULL,
    rol            ENUM('ADMINISTRADOR', 'EMPLEADO') NOT NULL,
    activo         BOOLEAN NOT NULL DEFAULT TRUE,
    creado_en      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Tabla: vehiculos
-- ---------------------------------------------------------------------
CREATE TABLE vehiculos (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    marca           VARCHAR(80) NOT NULL,
    modelo          VARCHAR(80) NOT NULL,
    anio            INT NOT NULL,
    precio          DECIMAL(12, 2) NOT NULL,
    imagen          VARCHAR(255) NULL,
    descripcion     TEXT NULL,
    estado          ENUM('DISPONIBLE', 'RESERVADO', 'VENDIDO') DEFAULT 'DISPONIBLE',
    creado_en       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    actualizado_en  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Tabla opcional: auditoria
-- Registra acciones relevantes realizadas por los usuarios del sistema.
-- ---------------------------------------------------------------------
CREATE TABLE auditoria (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id  INT NULL,
    accion      VARCHAR(60) NOT NULL,
    entidad     VARCHAR(60) NOT NULL,
    entidad_id  INT NULL,
    creado_en   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_auditoria_usuario
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
