# Documentación técnica — Lukmanov Auto Group

**Alumno:** Albert Lukmanov
**Materia:** Programación / PHP orientado a objetos
**Fecha:** 2026

Este documento explica cómo está diseñado el sistema, dónde se cumple cada requisito del enunciado y cómo corre la aplicación de principio a fin.

---

## 1. Objetivo del sistema

Gestionar una concesionaria premium, **Lukmanov Auto Group**, permitiendo:

- Iniciar sesión por email y contraseña con dos roles (Administrador / Empleado).
- Administrar un catálogo de vehículos (alta, edición, eliminación, listado, búsqueda, filtro por estado).
- Administrar usuarios del sistema (solo administrador).
- Todo desde una interfaz web limpia, en español, responsive y con buena UX.

---

## 2. Arquitectura y carpetas

El proyecto separa claramente **vistas** (`public/`) de **lógica de dominio** (`src/`) y de la **base de datos** (`database/`).

```
public/         → punto de entrada HTTP, formularios y vistas (PHP + HTML)
src/Config/     → conexión PDO centralizada (Database)
src/Interfaces/ → Autenticable, Gestionable
src/Models/     → Usuario (abstracta), Empleado, Administrador, Vehiculo
src/Repositories/ → acceso a la BD (CRUD) con prepared statements
src/Services/   → AuthService, SessionService
src/Helpers/    → funciones utilitarias y validadores
database/       → schema.sql, seed.sql, setup.php, generar_hash.php
docs/           → documentación del TP
```

`src/bootstrap.php` centraliza:
- el **autoloader PSR-4** (sin Composer),
- la carga de helpers (`functions.php`, `validators.php`),
- y el inicio de sesión (`session_start` centralizado).

Todas las páginas de `public/` lo incluyen con:
```php
require_once __DIR__ . '/../src/bootstrap.php';
```

---

## 3. Explicación de las clases principales

### 3.1 `App\Config\Database`
- Conexión **PDO** única a MySQL (patrón Singleton simple).
- Propiedad **estática privada** `self::$instancia`.
- Método **estático público** `getConnection(): PDO`.
- Lanza `RuntimeException` si no se puede conectar.
- Usa `ERRMODE_EXCEPTION` y deshabilita `EMULATE_PREPARES` para máxima seguridad.

### 3.2 Interfaces
- `App\Interfaces\Autenticable`
  - `verificarPassword(string $password): bool`
  - `getRol(): string`
- `App\Interfaces\Gestionable`
  - `guardar(): bool`
  - `eliminar(): bool`

### 3.3 Clase abstracta `App\Models\Usuario`
- **Abstracta**: no se instancia directamente; se usan sus subclases.
- Implementa **`Autenticable`**.
- Atributos:
  - `private int $id`
  - `private string $nombre`
  - `private string $email`
  - `protected string $passwordHash`
  - `protected string $rol`
- **Constructor** con todos los parámetros.
- Getters/setters completos.
- Método abstracto `getPermisos(): array` (cada rol decide qué puede hacer).
- Método `verificarPassword()` usa `password_verify`.
- **Estáticos**:
  - `getRolesPermitidos(): array`
  - `esRolValido(string $rol): bool`
- Constantes `ROL_ADMIN` y `ROL_EMPLEADO`.

### 3.4 `App\Models\Empleado extends Usuario`
- Hereda toda la base.
- Implementa `getPermisos()` → puede gestionar vehículos pero NO usuarios.

### 3.5 `App\Models\Administrador extends Usuario`
- Hereda toda la base.
- Implementa `getPermisos()` → acceso completo (vehículos + usuarios).

### 3.6 `App\Models\Vehiculo`
- Implementa **`Gestionable`**.
- Atributos **privados** + getters/setters.
- Constructor con defaults.
- **Propiedad estática** `private static int $contadorVehiculos = 0`.
- **Métodos estáticos**:
  - `getContadorVehiculos(): int`
  - `incrementarContador(): void`
  - `getEstadosPermitidos(): array`
  - `esEstadoValido(string $estado): bool`
- Métodos útiles: `getNombreCompleto()`, `getPrecioFormateado()`, `getImagenUrl()`.
- `guardar()` y `eliminar()` delegan en `VehiculoRepository` (separación de responsabilidades).

### 3.7 Repositorios
- `UsuarioRepository` y `VehiculoRepository` son **Singletons** (conexión única).
- Solo ellos tocan la BD; todas las consultas son **preparadas** (`prepare` + `execute`).
- Hidratan objetos de dominio (`Administrador`, `Empleado`, `Vehiculo`) desde filas.

### 3.8 Servicios
- `AuthService::autenticar(email, password)`:
  1. Busca el usuario por email.
  2. Ejecuta `verificarPassword` (que usa `password_verify`).
  3. Devuelve el objeto `Usuario` (polimórfico) o `null`.
- `SessionService`:
  - `start()`, `login(Usuario)`, `logout()`
  - `currentUser()`, `isLoggedIn()`, `isAdmin()`
  - `requireLogin()`, `requireAdmin()` → redirigen si no corresponde.
  - `flash(tipo, mensaje)` + `takeFlashes()` para mensajes de éxito/error.

---

## 4. Dónde se evidencian los conceptos de OOP

| Concepto                  | Dónde verlo                                                                                     |
| ------------------------- | ----------------------------------------------------------------------------------------------- |
| Clases, objetos, métodos  | Toda `src/Models/`, `src/Repositories/`, `src/Services/`                                        |
| Constructor               | `Usuario::__construct`, `Vehiculo::__construct`, subclases `Empleado`/`Administrador`           |
| `public` / `private` / `protected` | Atributos privados/protegidos en `Usuario` y `Vehiculo`; métodos `public` en interfaces |
| Getters / setters         | `Usuario` y `Vehiculo` (todos los atributos)                                                    |
| **Herencia**              | `Empleado extends Usuario` y `Administrador extends Usuario`                                    |
| **Interfaces**            | `Autenticable` (implementada por `Usuario`), `Gestionable` (implementada por `Vehiculo`)        |
| **Métodos estáticos**     | `Database::getConnection()`, `Vehiculo::getContadorVehiculos()`, `Usuario::getRolesPermitidos()` |
| **Propiedades estáticas** | `Database::$instancia`, `Vehiculo::$contadorVehiculos`, `Usuario::$rolesPermitidos`             |
| Polimorfismo              | `UsuarioRepository::hidratar()` devuelve `Administrador` o `Empleado` según el rol              |
| Encapsulamiento           | Atributos privados; la lógica de negocio está dentro de los objetos                             |
| Arrays asoc. / indexados  | `Vehiculo::$estadosPermitidos`, permisos en `getPermisos()`, pasos de `demo.php`                |

---

## 5. Flujo de login

1. El usuario entra en `public/login.php`.
2. Completa email + contraseña y envía por **POST**.
3. Se instancia `AuthService` y se llama `autenticar()`.
4. `UsuarioRepository::buscarPorEmail` recupera la fila (prepared statement).
5. Según el `rol`, el repositorio hidrata un `Administrador` o un `Empleado`.
6. Se llama `$usuario->verificarPassword($password)` → `password_verify`.
7. Si es válido, `SessionService::login()` guarda `user_id`, `user_rol` y `user_nombre` en la sesión y regenera el ID.
8. Redirige a `dashboard.php`.
9. Las páginas internas llaman `SessionService::requireLogin()` o `requireAdmin()` al principio.

---

## 6. Flujo de gestión de vehículos

1. `vehiculos.php` lista vehículos usando `VehiculoRepository::listar($buscar, $estado)`.
2. Se muestran en **cards** (grid responsive) y también en una **tabla HTML** con acciones.
3. `vehiculo_form.php` sirve tanto para alta (`id = 0`) como para edición (`id > 0`).
4. En POST se validan los datos con `validarVehiculo()`:
   - Marca y modelo no vacíos
   - Año entre 1900 y año actual + 1
   - Precio > 0
   - Estado válido
5. Se setean los atributos del objeto `Vehiculo` y se llama `$vehiculo->guardar()`, que delega en `VehiculoRepository::guardar()` (INSERT o UPDATE según el id).
6. `vehiculo_eliminar.php` **solo acepta POST**; nunca elimina por GET.

---

## 7. Flujo de gestión de usuarios

1. `usuarios.php` y `usuario_form.php` llaman `SessionService::requireAdmin()`.
2. Si quien intenta entrar no es administrador, es redirigido al dashboard con un flash de error.
3. El formulario valida email único, rol válido y contraseña mínima de 8 caracteres.
4. Al guardar, `UsuarioRepository::crear()` aplica `password_hash` antes de insertar.
5. No se guarda jamás la contraseña en texto plano.

---

## 8. Seguridad aplicada

- **PDO + prepared statements** → protección contra SQL Injection.
- **`htmlspecialchars`** (helper `e()`) → protección contra XSS en todas las vistas.
- **`password_hash` / `password_verify`** → contraseñas siempre hasheadas (bcrypt).
- **Sesiones**: `session_regenerate_id(true)` al loguearse.
- **Eliminación por POST** exclusivamente.
- **Control de acceso** en cada página interna (`requireLogin` / `requireAdmin`).
- **Validaciones en servidor** en todos los formularios.

---

## 9. Base de datos

Ver `database/schema.sql` para el DDL completo. Tablas:

- `usuarios(id, nombre, email UNIQUE, password_hash, rol ENUM, creado_en)`
- `vehiculos(id, marca, modelo, anio, precio, imagen, descripcion, estado ENUM, creado_en, actualizado_en)`
- `auditoria(id, usuario_id FK, accion, entidad, entidad_id, creado_en)` — opcional

`database/setup.php` crea todo (esquema + usuarios con hash + vehículos). `database/generar_hash.php` permite generar hashes bcrypt para cargar usuarios manualmente.

---

## 10. Ejecución

```powershell
php database\setup.php
php -S localhost:8000 -t public
```

Y entrar en `http://localhost:8000`.

---

Desarrollado por **Albert Lukmanov**, 2026.
