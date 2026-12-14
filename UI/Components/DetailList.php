<?php

if (!function_exists('detailList')) {

    /**
     * Muestra una lista de datos tipo ficha.
     *
     * @param array $items
     * [
     *   'Nombre' => 'Juan Pérez',
     *   'Email' => 'juan@mail.com',
     *   'Estado' => badgeEstado(...)
     * ]
     */
    function detailList(
        array $items,
        int $columns = 1
    ): string {

        $columns = max(1, $columns);

        $html = '<div class="detail-list columns-' . $columns . '">';

        foreach ($items as $label => $value) {

            $html .= '<div class="detail-item">';

            $html .= '<div class="detail-label">'
                . e($label)
                . '</div>';

            // No escapamos porque puede venir un badge(),
            // un botón o cualquier componente HTML.
            $html .= '<div class="detail-value">'
                . $value
                . '</div>';

            $html .= '</div>';
        }

        $html .= '</div>';

        return $html;
    }
}
