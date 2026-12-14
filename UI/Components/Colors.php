<?php
if (!function_exists('colorChip')) {

    function colorChip(string $color): string
    {
        return '
            <span
                class="color-chip"
                style="background:' . e($color) . ';">
            </span>';
    }
}
