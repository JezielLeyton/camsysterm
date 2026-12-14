<?php

if (!function_exists('section')) {

    function section(
        string $contenido,
        ?string $titulo = null,
        ?string $icono = null,
        ?string $class = null
    ): string {

        $html = '<section class="section';

        if ($class !== null && $class !== '') {
            $html .= ' ' . e($class);
        }

        $html .= '">';

        if ($titulo !== null) {

            $html .= '<div class="section-header">';

            if ($icono !== null && $icono !== '') {

                $html .= '<span class="section-icon">'
                    . e($icono)
                    . '</span>';
            }

            $html .= '<h2 class="section-title">'
                . e($titulo)
                . '</h2>';

            $html .= '</div>';
        }

        $html .= '<div class="section-body">';
        $html .= $contenido;
        $html .= '</div>';

        $html .= '</section>';

        return $html;
    }
}
