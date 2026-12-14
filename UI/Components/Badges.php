<?php

if (!function_exists('badgeEstado')) {

    /**
     * Badge de estado genérico.
     *
     * Ejemplos:
     * badgeEstado($activo);
     * badgeEstado($matricula, 'Pagada', 'Pendiente');
     * badgeEstado($habilitado, 'Habilitado', 'Deshabilitado');
     */
    function badgeEstado(
        bool|int $estado,
        string $textoActivo = 'Activa',
        string $textoInactivo = 'Inactiva',
        string $iconoActivo = '🟢',
        string $iconoInactivo = '🔴'
    ): string {

        if ((bool)$estado) {
            return '
                <span class="badge badge-success">
                    ' . $iconoActivo . ' ' . e($textoActivo) . '
                </span>';
        }

        return '
            <span class="badge badge-danger">
                ' . $iconoInactivo . ' ' . e($textoInactivo) . '
            </span>';
    }
}

if (!function_exists('badgeCantidad')) {

    function badgeCantidad(
        int $cantidad,
        string $texto = 'registro'
    ): string {

        if ($cantidad === 0) {

            $class = 'badge badge-success';
            $icono = '🟢';
        } elseif ($cantidad < 20) {

            $class = 'badge badge-warning';
            $icono = '🟡';
        } else {

            $class = 'badge badge-danger';
            $icono = '🔴';
        }

        return '
            <span class="' . $class . '">
                ' . $icono . '
                ' . number_format($cantidad, 0, ',', '.') . '
                ' . e($texto) . ($cantidad === 1 ? '' : 's') . '
            </span>';
    }
}
