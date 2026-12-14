<?php

if (!function_exists('money')) {

    function money(
        float|int|string|null $valor,
        string $simbolo = '$',
        int $decimales = 0
    ): string {
        $numero = is_numeric($valor)
            ? (float) $valor
            : 0;

        return $simbolo . number_format(
            $numero,
            $decimales,
            ',',
            '.'
        );
    }
}
