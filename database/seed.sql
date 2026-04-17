-- =====================================================================
-- Lukmanov Auto Group - Datos iniciales (seed)
-- =====================================================================
-- IMPORTANTE:
-- Los hashes de contraseña DEBEN generarse con password_hash() de PHP.
-- Por eso, la forma recomendada de poblar la base es ejecutar:
--     php database\setup.php
-- Ese script crea usuarios con password_hash() de forma segura y
-- también inserta los vehículos de ejemplo.
--
-- Si preferís hacerlo por SQL, podés:
--   1) Ejecutar este archivo para insertar vehículos.
--   2) Generar el hash con:  php database\generar_hash.php Admin1234
--   3) Reemplazar los marcadores {{HASH_ADMIN}} y {{HASH_EMPLEADO}}.
-- =====================================================================

USE lukmanov_auto_group;

-- ---------------------------------------------------------------------
-- Usuarios de prueba (reemplazar hashes antes de ejecutar por SQL)
-- ---------------------------------------------------------------------
-- INSERT INTO usuarios (nombre, email, password_hash, rol) VALUES
--   ('Albert Lukmanov', 'admin@lukmanovauto.com',    '{{HASH_ADMIN}}',    'ADMINISTRADOR'),
--   ('Empleado Demo',   'empleado@lukmanovauto.com', '{{HASH_EMPLEADO}}', 'EMPLEADO');

-- ---------------------------------------------------------------------
-- Vehículos iniciales
-- ---------------------------------------------------------------------
INSERT INTO vehiculos (marca, modelo, anio, precio, imagen, descripcion, estado) VALUES
    ('Lukmanov', 'Executive SUV',  2025, 145000.00, 'lukmanov-executive-suv.png',
     'SUV premium con tracción integral, tapizado en cuero nappa y asistentes de conducción de nivel 2.',
     'DISPONIBLE'),

    ('Lukmanov', 'Knight Coupe',   2024, 189500.00, 'lukmanov-knight-coupe.png',
     'Coupé deportivo de edición limitada, motor V8 biturbo, 0-100 km/h en 3.4 segundos.',
     'RESERVADO'),

    ('Lukmanov', 'Apex Hypercar',  2026, 420000.00, 'lukmanov-apex-hypercar.png',
     'Hypercar insignia de la marca, chasis de fibra de carbono y aerodinámica activa.',
     'DISPONIBLE'),

    ('Albert',   'Sovereign',      2024,  98500.00, 'car-placeholder.png',
     'Sedán ejecutivo con acabado premium y tecnología de última generación.',
     'VENDIDO'),

    ('Albert',   'Velocity GT',    2025, 132000.00, 'car-placeholder.png',
     'Gran turismo con motor híbrido de alto rendimiento y 650 caballos combinados.',
     'DISPONIBLE');
