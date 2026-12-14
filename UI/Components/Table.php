<?php

if (!function_exists('table')) {

    function table(
        array $columnas,
        array $filas,
        string $empty = 'No hay registros.',
        ?string $caption = null,
        array $columnClasses = [],
        string $class = 'table',
        ?string $id = null
    ): string {

        $html = sprintf(
            '<table class="%s"%s>',
            e($class),
            $id ? ' id="' . e($id) . '"' : ''
        );

        if ($caption !== null) {
            $html .= sprintf(
                '<caption>%s</caption>',
                e($caption)
            );
        }

        $html .= '<thead><tr>';

        foreach ($columnas as $indice => $columna) {

            $classCol = $columnClasses[$indice] ?? '';

            $html .= sprintf(
                '<th class="%s">%s</th>',
                e($classCol),
                e($columna)
            );
        }

        $html .= '</tr></thead>';

        $html .= '<tbody>';

        if (empty($filas)) {

            $html .= sprintf(
                '<tr class="table-empty">
                    <td colspan="%d">%s</td>
                </tr>',
                count($columnas),
                e($empty)
            );
        } else {

            foreach ($filas as $fila) {

                $html .= '<tr>';

                foreach ($fila as $indice => $celda) {

                    $classCol = $columnClasses[$indice] ?? '';

                    $html .= sprintf(
                        '<td class="%s">%s</td>',
                        e($classCol),
                        $celda
                    );
                }

                $html .= '</tr>';
            }
        }

        $html .= '</tbody>';
        $html .= '</table>';

        return $html;
    }
}
