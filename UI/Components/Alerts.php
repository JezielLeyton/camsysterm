<?php

if (!function_exists('alert')) {

    function alert(
        string $mensaje,
        string $tipo = 'info'
    ): string {
        $tiposPermitidos = [
            'success',
            'danger',
            'warning',
            'info'
        ];

        if (!in_array($tipo, $tiposPermitidos, true)) {
            $tipo = 'info';
        }

        return '
            <div class="alert alert-' . e($tipo) . '">
                ' . e($mensaje) . '
            </div>
        ';
    }
}

if (!function_exists('alertSuccess')) {

    function alertSuccess(string $mensaje): string
    {
        return alert($mensaje, 'success');
    }
}

if (!function_exists('alertDanger')) {

    function alertDanger(string $mensaje): string
    {
        return alert($mensaje, 'danger');
    }
}

if (!function_exists('alertWarning')) {

    function alertWarning(string $mensaje): string
    {
        return alert($mensaje, 'warning');
    }
}

if (!function_exists('alertInfo')) {

    function alertInfo(string $mensaje): string
    {
        return alert($mensaje, 'info');
    }
}
