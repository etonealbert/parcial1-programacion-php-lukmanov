<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use App\Services\SessionService;

$usuario      = SessionService::requireLogin();
$tituloPagina = 'Acerca del sistema';
$activa       = 'acerca';

require __DIR__ . '/partials/layout_top.php';
?>
    <section class="hero hero--compact">
        <div class="hero__text">
            <p class="hero__eyebrow">Acerca del sistema</p>
            <h1>Lukmanov Auto Group</h1>
            <p class="hero__tagline">Sistema académico de gestión para concesionaria premium.</p>
        </div>
        <div class="hero__image">
            <img src="assets/images/logo-lukmanov.png" alt="Logo Lukmanov">
        </div>
    </section>

    <section class="panel">
        <h3 class="panel__title">Ficha del proyecto</h3>
        <dl class="info-grid">
            <div><dt>Alumno</dt><dd>Albert Lukmanov</dd></div>
            <div><dt>Materia</dt><dd>Programación / PHP orientado a objetos</dd></div>
            <div><dt>Tipo de trabajo</dt><dd>Trabajo Práctico Parcial</dd></div>
            <div><dt>Sistema</dt><dd>Gestión integral de agencia de autos</dd></div>
            <div><dt>Versión PHP</dt><dd>8.x (requiere 8.0+)</dd></div>
            <div><dt>Motor de BD</dt><dd>MySQL 8.x</dd></div>
        </dl>
    </section>

    <section class="panel">
        <h3 class="panel__title">Tecnologías utilizadas</h3>
        <ul class="tech-list">
            <li>PHP 8 orientado a objetos (namespaces, clases abstractas, interfaces)</li>
            <li>MySQL 8 + PDO con prepared statements</li>
            <li>Sessions y password_hash / password_verify</li>
            <li>HTML5, CSS3 y un poco de JavaScript vanilla</li>
            <li>Sin frameworks ni Composer (autoloader PSR-4 propio)</li>
        </ul>
    </section>

    <section class="panel">
        <h3 class="panel__title">Conceptos de OOP aplicados</h3>
        <div class="concepts-grid">
            <article class="concept">
                <h4>Encapsulamiento</h4>
                <p>Atributos privados y protegidos en <code>Usuario</code> y <code>Vehiculo</code> con getters y setters.</p>
            </article>
            <article class="concept">
                <h4>Herencia</h4>
                <p><code>Empleado</code> y <code>Administrador</code> extienden la clase abstracta <code>Usuario</code>.</p>
            </article>
            <article class="concept">
                <h4>Interfaces</h4>
                <p><code>Autenticable</code> (en Usuario) y <code>Gestionable</code> (en Vehiculo).</p>
            </article>
            <article class="concept">
                <h4>Métodos y propiedades estáticas</h4>
                <p><code>Vehiculo::getContadorVehiculos()</code>, <code>Usuario::getRolesPermitidos()</code>, <code>Database::getConnection()</code>.</p>
            </article>
            <article class="concept">
                <h4>Constructores</h4>
                <p>Inicialización explícita de todas las entidades del dominio.</p>
            </article>
            <article class="concept">
                <h4>Polimorfismo</h4>
                <p>El repositorio hidrata <code>Administrador</code> o <code>Empleado</code> según el rol.</p>
            </article>
        </div>
    </section>

    <section class="panel">
        <h3 class="panel__title">Roles del sistema</h3>
        <div class="role-grid">
            <article class="role">
                <h4>Administrador</h4>
                <ul>
                    <li>Gestión completa de vehículos</li>
                    <li>Alta y listado de usuarios</li>
                    <li>Acceso a todos los paneles</li>
                </ul>
            </article>
            <article class="role">
                <h4>Empleado</h4>
                <ul>
                    <li>Ver, crear, editar y eliminar vehículos</li>
                    <li>Sin acceso al panel de usuarios</li>
                </ul>
            </article>
        </div>
    </section>
<?php
require __DIR__ . '/partials/layout_bottom.php';
