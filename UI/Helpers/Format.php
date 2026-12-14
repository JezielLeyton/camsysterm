<?php

declare(strict_types=1);

if (!function_exists('money')) {

    function money(float|int $monto): string
    {
        return '$' . number_format($monto, 0, ',', '.');
    }
}

if (!function_exists('fecha')) {

    function fecha(string $fecha): string
    {
        return date('d/m/Y', strtotime($fecha));
    }
}
