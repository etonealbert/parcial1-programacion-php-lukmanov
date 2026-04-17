# Rúbrica de cumplimiento — Lukmanov Auto Group

Trabajo Práctico Parcial — Sistema de Gestión para Agencia de Autos
**Alumno:** Albert Lukmanov

Cada requisito del enunciado se mapea a la clase o archivo donde se implementa.

## 1. Contenidos técnicos exigidos

| # | Requisito | Implementación | Archivo(s) |
|---|-----------|----------------|------------|
| 1 | Programación orientada a objetos (clases, objetos, propiedades y métodos) | Todo el dominio en namespaces, clases con propiedades tipadas y métodos | `src/Models/*.php`, `src/Repositories/*.php`, `src/Services/*.php` |
| 2 | Constructores | Constructor en `Usuario`, heredado por `Empleado` y `Administrador`; constructor en `Vehiculo` | `src/Models/Usuario.php`, `src/Models/Vehiculo.php`, `src/Models/Empleado.php`, `src/Models/Administrador.php` |
| 3 | Visibilidad `public` / `private` / `protected` | Atributos `private` (`$id`, `$nombre`, `$email`) y `protected` (`$passwordHash`, `$rol`) en `Usuario`; `private` en `Vehiculo`; métodos `public` de la API pública; constructor `private` en `Database` | `src/Models/Usuario.php`, `src/Models/Vehiculo.php`, `src/Config/Database.php` |
| 4 | Getters y setters | Encapsulamiento completo en `Usuario` y `Vehiculo` | `src/Models/Usuario.php`, `src/Models/Vehiculo.php` |
| 5 | **Herencia** | `Empleado extends Usuario`, `Administrador extends Usuario` | `src/Models/Empleado.php`, `src/Models/Administrador.php` |
| 6 | **Interface** `Autenticable` | Usada por `Usuario` | `src/Interfaces/Autenticable.php`, `src/Models/Usuario.php` |
| 6 | **Interface** `Gestionable` | Usada por `Vehiculo` | `src/Interfaces/Gestionable.php`, `src/Models/Vehiculo.php` |
| 7 | **Métodos o propiedades estáticas (mín. 2)** | `Database::$instancia` + `getConnection()`, `Vehiculo::$contadorVehiculos` + `getContadorVehiculos()`, `Vehiculo::$estadosPermitidos` + `getEstadosPermitidos()`, `Usuario::$rolesPermitidos` + `getRolesPermitidos()` | `src/Config/Database.php`, `src/Models/Vehiculo.php`, `src/Models/Usuario.php` |
| 8 | Arrays asociativos e indexados | `Vehiculo::$estadosPermitidos` (indexado), `getPermisos()` (asociativo por rol), pasos de la demo | `src/Models/Vehiculo.php`, `src/Models/Empleado.php`, `src/Models/Administrador.php`, `public/demo.php` |
| 9 | Conexión a MySQL | PDO Singleton con `utf8mb4` | `src/Config/Database.php` |
| 10 | Formularios HTML por POST | Login, alta/edición de vehículos, alta de usuarios | `public/login.php`, `public/vehiculo_form.php`, `public/usuario_form.php` |

## 2. Funcionalidades mínimas

| Requisito | Implementación | Archivo |
|-----------|----------------|---------|
| Login con email y contraseña | `AuthService::autenticar()` + `login.php` | `src/Services/AuthService.php`, `public/login.php` |
| Distinción de roles | Constantes en `Usuario` y subclases (`Administrador`, `Empleado`) | `src/Models/Usuario.php`, `src/Models/Empleado.php`, `src/Models/Administrador.php` |
| Consulta de usuarios desde MySQL | `UsuarioRepository::buscarPorEmail` (PDO prepared) | `src/Repositories/UsuarioRepository.php` |
| Alta de vehículos | `vehiculo_form.php` (POST) + `VehiculoRepository::guardar` (INSERT) | `public/vehiculo_form.php`, `src/Repositories/VehiculoRepository.php` |
| Modificación de vehículos | Mismo form en modo edición + `VehiculoRepository::guardar` (UPDATE) | `public/vehiculo_form.php` |
| Eliminación de vehículos | `vehiculo_eliminar.php` (solo POST) + `VehiculoRepository::eliminar` | `public/vehiculo_eliminar.php` |
| Listado en tabla HTML | `<table>` + cards en `vehiculos.php` | `public/vehiculos.php` |
| Clase `Vehiculo` | Representa cada vehículo con su lógica | `src/Models/Vehiculo.php` |
| Alta de empleados (solo admin) | `usuario_form.php` con `requireAdmin()` | `public/usuario_form.php` |
| Listado de usuarios (solo admin) | `usuarios.php` con `requireAdmin()` | `public/usuarios.php` |

## 3. Extras valorados por la rúbrica

| Extra | Implementación |
|-------|----------------|
| Buscador por marca/modelo | `vehiculos.php?buscar=...` → `VehiculoRepository::listar` con `LIKE` parametrizado |
| Filtro por estado | `vehiculos.php?estado=DISPONIBLE` |
| Dashboard con estadísticas | `dashboard.php` + `VehiculoRepository::estadisticas` |
| Badges visuales por estado | Helper `badgeEstado()` + CSS `.badge--ok/warn/bad` |
| Página “Acerca del sistema” | `public/acerca.php` |
| Página “Demo” / galería | `public/demo.php` + `docs/DEMO.md` |
| Confirmación antes de eliminar | `confirm()` en el form de `vehiculos.php` |
| Mensajes flash | `SessionService::flash` + `takeFlashes` |
| Diseño responsive | CSS en `public/assets/css/styles.css` |
| Seguridad contra XSS | Helper `e()` (htmlspecialchars) usado en todas las vistas |
| Seguridad contra SQL Injection | PDO + prepared statements en todos los repositorios |
| Hashing de contraseñas | `password_hash` / `password_verify` |

## 4. Documentación

| Documento | Archivo |
|-----------|---------|
| README / instalación | `docs/README.md` |
| Documentación técnica | `docs/DOCUMENTACION.md` |
| Rúbrica de cumplimiento | `docs/RUBRICA_CUMPLIMIENTO.md` (este archivo) |
| Guía de demo / capturas | `docs/DEMO.md` + `public/demo.php` |

---

Desarrollado por **Albert Lukmanov**, 2026.
