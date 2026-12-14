<?php

if (!function_exists('select')) {

    function select(
        string $name,
        string $label,
        array $options,
        string|int|array|null $selected = null,
        bool $required = false,
        bool $multiple = false,
        bool $disabled = false,
        ?string $id = null,
        string $class = 'form-control'
    ): string {

        $id ??= $name;

        $html = sprintf(
            '<div class="form-group">
                <label class="form-label" for="%s">%s</label>',
            e($id),
            e($label)
        );

        $html .= sprintf(
            '<select
                id="%s"
                name="%s%s"
                class="%s"
                %s
                %s
                %s>',
            e($id),
            e($name),
            $multiple ? '[]' : '',
            e($class),
            $required ? 'required' : '',
            $multiple ? 'multiple' : '',
            $disabled ? 'disabled' : ''
        );

        foreach ($options as $value => $text) {

            $isSelected = false;

            if (is_array($selected)) {
                $isSelected = in_array((string)$value, array_map('strval', $selected), true);
            } else {
                $isSelected = ((string)$value === (string)$selected);
            }

            $html .= sprintf(
                '<option value="%s"%s>%s</option>',
                e((string)$value),
                $isSelected ? ' selected' : '',
                e($text)
            );
        }

        $html .= '</select>';
        $html .= '</div>';

        return $html;
    }
}
