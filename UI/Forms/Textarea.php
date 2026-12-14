<?php

if (!function_exists('textarea')) {

    function textarea(
        string $name,
        string $label,
        string $value = '',
        string $placeholder = '',
        int $rows = 4,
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

                <textarea
                    id="%s"
                    class="%s"
                    name="%s"
                    rows="%d"
                    placeholder="%s"
                    %s
                    %s
                    %s>%s</textarea>

            </div>
            ',
            e($id),
            e($label),
            e($id),
            e($class),
            e($name),
            $rows,
            e($placeholder),
            $required ? 'required' : '',
            $readonly ? 'readonly' : '',
            $disabled ? 'disabled' : '',
            e($value)
        );
    }
}
