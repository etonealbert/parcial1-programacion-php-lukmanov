# Lukmanov Auto Group

Sistema de gestión para agencia de autos desarrollado en **PHP 8 orientado a objetos** y **MySQL 8**, sin frameworks ni dependencias externas.

- **Alumno:** Albert Lukmanov
- **Materia:** Programación / PHP orientado a objetos
- **Tipo de trabajo:** Trabajo Práctico Parcial
- **Sistema:** Lukmanov Auto Group (concesionaria premium)

## Descripción general

Aplicación web con autenticación, roles (**Administrador** / **Empleado**), gestión completa de vehículos (CRUD + búsqueda + filtros) y gestión de usuarios exclusiva para administradores. Diseño visual tipo concesionaria premium (oscuro + dorado), totalmente en español.

## Tecnologías utilizadas

- PHP 8.x (clases, herencia, interfaces, métodos estáticos)
- MySQL 8.x con PDO y prepared statements
- HTML5 + CSS3 (responsive)
- JavaScript vanilla (mejoras de UX, opcional)
- `password_hash` / `password_verify` para las contraseñas
- Autoloader PSR-4 propio (sin Composer)

## Requisitos

- Windows (el proyecto funciona también en Linux/Mac)
- **PHP 8.0 o superior** (probado con PHP 8.5)
- **MySQL 8.x** corriendo en `localhost:3306`
- Rutas típicas en el entorno del alumno:
  - `C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe`
  - `php` disponible en el `PATH`

## Instalación paso a paso (Windows)

1. **Clonar o copiar el proyecto** a una carpeta local, por ejemplo:
   ```
   C:\Users\alber\CodeBase\Davinchi\pp-programacion-avans
   ```
2. **Verificar credenciales de MySQL** en `src/Config/Database.php`.
   Por defecto:
   ```
   host:     localhost
   database: lukmanov_auto_group
   user:     root
   password: (vacío)
   ```
   Si tu MySQL usa usuario/contraseña distintos, actualizalos.

3. **Crear la base y cargar datos iniciales.** Hay dos opciones:

   **Opción A (recomendada) – usando PHP:**
   ```powershell
   php database\setup.php
   ```
   Este script:
   - Ejecuta `database/schema.sql` (crea la base y las tablas).
   - Inserta los usuarios de prueba con `password_hash()` (hashes válidos).
   - Carga los vehículos de ejemplo.

   **Opción B – usando MySQL directamente:**
   ```powershell
   "C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe" -u root -p < database\schema.sql
   php database\generar_hash.php Admin1234
   php database\generar_hash.php Empleado1234
   ```
   Luego reemplazar los marcadores `{{HASH_ADMIN}}` y `{{HASH_EMPLEADO}}` en `database/seed.sql` por los hashes generados y correr:
   ```powershell
   "C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe" -u root -p lukmanov_auto_group < database\seed.sql
   ```

4. **Levantar el servidor PHP integrado:**
   ```powershell
   php -S localhost:8000 -t public
   ```

5. **Abrir en el navegador:**
   ```
   http://localhost:8000
   ```

## Usuarios de prueba

| Rol           | Email                         | Contraseña     |
| ------------- | ----------------------------- | -------------- |
| Administrador | admin@lukmanovauto.com        | Admin1234      |
| Empleado      | empleado@lukmanovauto.com     | Empleado1234   |

Las contraseñas se guardan siempre con `password_hash()` y se verifican con `password_verify()`.

## Estructura del proyecto

```
pp-programacion-avans/
├── public/                 (raíz web; servida por php -S)
│   ├── index.php
│   ├── login.php / logout.php
│   ├── dashboard.php
│   ├── vehiculos.php / vehiculo_form.php / vehiculo_eliminar.php
│   ├── usuarios.php / usuario_form.php
│   ├── acerca.php / demo.php
│   ├── partials/           (layout compartido)
│   └── assets/             (css, js, imágenes)
├── src/
│   ├── bootstrap.php       (autoloader + helpers + sesión)
│   ├── Config/Database.php
│   ├── Interfaces/         (Autenticable, Gestionable)
│   ├── Models/             (Usuario, Empleado, Administrador, Vehiculo)
│   ├── Repositories/       (UsuarioRepository, VehiculoRepository)
│   ├── Services/           (AuthService, SessionService)
│   └── Helpers/            (functions.php, validators.php)
├── database/
│   ├── schema.sql
│   ├── seed.sql
│   ├── setup.php           (seeder en PHP)
│   └── generar_hash.php
└── docs/
    ├── README.md
    ├── DOCUMENTACION.md
    ├── RUBRICA_CUMPLIMIENTO.md
    └── DEMO.md
```

## Capturas / demo

En `public/demo.php` hay una galería con el guion sugerido de la defensa. Para la entrega final, reemplazar las imágenes del branding por capturas reales del sistema o grabar un video corto (ver `docs/DEMO.md`).

## Licencia / autoría

© 2026 **Albert Lukmanov**. Proyecto académico — Trabajo Práctico Parcial.
