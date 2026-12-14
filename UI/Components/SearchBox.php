<?php

if (!function_exists('searchBox')) {

    function searchBox(
        string $action,
        string $name = 'buscar',
        string $value = '',
        string $placeholder = 'Buscar...',
        string $label = 'Buscar',
        string $textoBoton = 'Buscar'
    ): string {
        $id = 'search-' . preg_replace(
            '/[^a-zA-Z0-9\-_]/',
            '-',
            $name
        );

        $botonLimpiar = '';

        if (trim($value) !== '') {
            $botonLimpiar = btnCancelar(
                url: $action,
                texto: 'Limpiar'
            );
        }

        return '
            <form
                class="search-box"
                method="GET"
                action="' . e($action) . '"
            >
                <div class="search-box-field">
                    <label for="' . e($id) . '">
                        ' . e($label) . '
                    </label>

                    <input
                        id="' . e($id) . '"
                        class="search-input"
                        type="search"
                        name="' . e($name) . '"
                        value="' . e($value) . '"
                        placeholder="' . e($placeholder) . '"
                    >
                </div>

                <div class="search-box-actions">
                    <button class="btn" type="submit">
                        🔍 ' . e($textoBoton) . '
                    </button>

                    ' . $botonLimpiar . '
                </div>
            </form>
        ';
    }
}
