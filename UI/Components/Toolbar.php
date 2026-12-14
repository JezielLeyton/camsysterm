<?php

if (!function_exists('toolbar')) {

    function toolbar(
        string $izquierda = '',
        string $derecha = ''
    ): string {
        if (
            trim($izquierda) === '' &&
            trim($derecha) === ''
        ) {
            return '';
        }

        return '
            <div class="toolbar">
                <div class="toolbar-left">
                    ' . $izquierda . '
                </div>

                <div class="toolbar-right">
                    ' . $derecha . '
                </div>
            </div>
        ';
    }
}
