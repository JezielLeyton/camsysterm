<?php

if (!function_exists('actions')) {

    function actions(array $botones): string
    {
        $botonesValidos = array_filter(
            $botones,
            static fn($boton): bool =>
            is_string($boton) && trim($boton) !== ''
        );

        if (empty($botonesValidos)) {
            return '';
        }

        return sprintf(
            '<div class="table-actions">%s</div>',
            implode('', $botonesValidos)
        );
    }
}
