<?php

if (!function_exists('input')) {

    function input(
        string $name,
        string $label,
        string $type = 'text',
        string|int|float|null $value = '',
        string $placeholder = '',
        bool $required = false,
        bool $readonly = false,
        bool $disabled = false,
        ?string $id = null,
        string $class = 'form-control'
    ): string {

        $id ??= $name;

        return sprintf(
            '
            <div class="form-group">
                <label class="form-label" for="%s">%s</label>

                <input
                    id="%s"
                    class="%s"
                    type="%s"
                    name="%s"
                    value="%s"
                    placeholder="%s"
                    %s
                    %s
                    %s
                >
            </div>
            ',
            e($id),
            e($label),
            e($id),
            e($class),
            e($type),
            e($name),
            e((string)$value),
            e($placeholder),
            $required ? 'required' : '',
            $readonly ? 'readonly' : '',
            $disabled ? 'disabled' : ''
        );
    }
}
