<?php

if (!function_exists('selected')) {

    function selected($valor, $actual): string
    {
        return $valor == $actual ? 'selected' : '';
    }
}

if (!function_exists('checked')) {

    function checked($valor, $actual): string
    {
        return $valor == $actual ? 'checked' : '';
    }
}
