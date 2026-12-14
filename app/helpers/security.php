<?php

function e($value): string
{
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function validarId($id)
{
    return isset($id) && filter_var($id, FILTER_VALIDATE_INT) !== false && (int)$id > 0;
}

function limpiarTexto($value)
{
    return trim(strip_tags((string) ($value ?? '')));
}
