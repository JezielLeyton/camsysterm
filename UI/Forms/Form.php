<?php

if (!function_exists('form')) {

    function form(
        string $action,
        array $body,
        array $buttons = [],
        string $method = 'POST',
        ?string $id = null,
        string $class = '',
        bool $autocomplete = true,
        bool $novalidate = false,
        string $enctype = 'application/x-www-form-urlencoded'
    ): string {

        $html = sprintf(
            '<form
                action="%s"
                method="%s"
                enctype="%s"
                %s
                class="%s"
                %s
                %s>',
            e($action),
            e(strtoupper($method)),
            e($enctype),
            $id ? 'id="' . e($id) . '"' : '',
            e($class),
            $autocomplete ? '' : 'autocomplete="off"',
            $novalidate ? 'novalidate' : ''
        );

        foreach ($body as $campo) {
            $html .= $campo;
        }

        if (!empty($buttons)) {

            $html .= '<div class="actions">';

            foreach ($buttons as $boton) {
                $html .= $boton;
            }

            $html .= '</div>';
        }

        $html .= '</form>';

        return $html;
    }
}
