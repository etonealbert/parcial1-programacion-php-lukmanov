<?php
declare(strict_types=1);

/**
 * Helpers generales.
 * Funciones utilitarias usadas por las vistas.
 */

if (!function_exists('e')) {
    /**
     * Escapa texto para mostrarlo en HTML (evita XSS).
     * Alias corto de htmlspecialchars.
     */
    function e(?string $texto): string
    {
        return htmlspecialchars((string) $texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('redirect')) {
    /** Redirección HTTP simple. */
    function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }
}

if (!function_exists('asset')) {
    /** Prefija la ruta a assets (relativa a public/). */
    function asset(string $path): string
    {
        return 'assets/' . ltrim($path, '/');
    }
}

if (!function_exists('badgeEstado')) {
    /** Devuelve el HTML de un badge de estado de vehículo. */
    function badgeEstado(string $estado): string
    {
        $mapa = [
            'DISPONIBLE' => ['clase' => 'badge badge--ok',   'texto' => 'Disponible'],
            'RESERVADO'  => ['clase' => 'badge badge--warn', 'texto' => 'Reservado'],
            'VENDIDO'    => ['clase' => 'badge badge--bad',  'texto' => 'Vendido'],
        ];
        $info = $mapa[$estado] ?? ['clase' => 'badge', 'texto' => $estado];
        return '<span class="' . $info['clase'] . '">' . e($info['texto']) . '</span>';
    }
}
