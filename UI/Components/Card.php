<?php

if (!function_exists('card')) {

    function card(
        string $contenido,
        ?string $titulo = null,
        ?string $icono = null,
        ?string $footer = null,
        string $class = ''
    ): string {

        $html = '<div class="card';

        if ($class !== '') {
            $html .= ' ' . e($class);
        }

        $html .= '">';

        if ($titulo !== null) {

            $html .= '<div class="card-header">';

            if ($icono !== null && $icono !== '') {
                $html .= '<span class="card-icon">'
                    . e($icono)
                    . '</span>';
            }

            $html .= '<h3 class="card-title">'
                . e($titulo)
                . '</h3>';

            $html .= '</div>';
        }

        $html .= '<div class="card-body">';
        $html .= $contenido;
        $html .= '</div>';

        if ($footer !== null && $footer !== '') {

            $html .= '<div class="card-footer">';
            $html .= $footer;
            $html .= '</div>';
        }

        $html .= '</div>';

        return $html;
    }
}
