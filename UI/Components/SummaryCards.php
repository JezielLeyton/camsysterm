<?php

if (!function_exists('summaryCards')) {

    /**
     * Muestra un conjunto de tarjetas resumen.
     *
     * Ejemplo:
     *
     * summaryCards([
     *     'Total' => money(120000),
     *     'Pagado' => money(80000),
     *     'Saldo' => money(40000)
     * ]);
     */
    function summaryCards(
        array $items,
        string $class = ''
    ): string {

        $html = '<div class="summary-grid';

        if ($class !== '') {
            $html .= ' ' . e($class);
        }

        $html .= '">';

        foreach ($items as $titulo => $valor) {

            $html .= '
                <div class="summary-card">
                    <span>' . e($titulo) . '</span>
                    <strong>' . $valor . '</strong>
                </div>
            ';
        }

        $html .= '</div>';

        return $html;
    }
}
