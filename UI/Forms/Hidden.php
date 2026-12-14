<?php

if (!function_exists('hidden')) {

    function hidden(
        string $name,
        string|int|float|null $value = '',
        ?string $id = null
    ): string {

        $id ??= $name;

        return sprintf(
            '<input
                type="hidden"
                id="%s"
                name="%s"
                value="%s">',
            e($id),
            e($name),
            e((string)$value)
        );
    }
}
