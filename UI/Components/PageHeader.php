<?php

if (!function_exists('pageHeader')) {

    function pageHeader(
        string $titulo,
        string $icono = '',
        array $acciones = [],
        ?string $subtitulo = null
    ): string {

        $html = '<div class="page-header">';

        $html .= '<div class="page-header-info">';

        $html .= '<h1>';

        if ($icono !== '') {
            $html .= e($icono) . ' ';
        }

        $html .= e($titulo);

        $html .= '</h1>';

        if ($subtitulo !== null) {
            $html .= '<p class="page-subtitle">'
                . e($subtitulo)
                . '</p>';
        }

        $html .= '</div>';

        if (!empty($acciones)) {

            $html .= '<div class="page-actions">';

            foreach ($acciones as $accion) {
                $html .= $accion;
            }

            $html .= '</div>';
        }

        $html .= '</div>';

        return $html;
    }
}
