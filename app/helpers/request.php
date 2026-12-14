<?php

function get($key, $default = null)
{
    return $_GET[$key] ?? $default;
}

function post($key, $default = null)
{
    return $_POST[$key] ?? $default;
}

function request($key, $default = null)
{
    return $_POST[$key] ?? $_GET[$key] ?? $default;
}

function getInt($key, $default = null)
{
    $value = get($key);

    if ($value === null || $value === '') {
        return $default;
    }

    return filter_var($value, FILTER_VALIDATE_INT) !== false
        ? (int) $value
        : $default;
}

function postInt($key, $default = null)
{
    $value = post($key);

    if ($value === null || $value === '') {
        return $default;
    }

    return filter_var($value, FILTER_VALIDATE_INT) !== false
        ? (int) $value
        : $default;
}

function requestInt($key, $default = null)
{
    $value = request($key);

    if ($value === null || $value === '') {
        return $default;
    }

    return filter_var($value, FILTER_VALIDATE_INT) !== false
        ? (int) $value
        : $default;
}

function getString($key, $default = '')
{
    $value = get($key, $default);
    return trim((string) $value);
}

function postString($key, $default = '')
{
    $value = post($key, $default);
    return trim((string) $value);
}

function requestString($key, $default = '')
{
    $value = request($key, $default);
    return trim((string) $value);
}

function getBool($key, $default = false)
{
    $value = get($key);

    if ($value === null || $value === '') {
        return $default;
    }

    return filter_var($value, FILTER_VALIDATE_BOOLEAN);
}

function postBool($key, $default = false)
{
    $value = post($key);

    if ($value === null || $value === '') {
        return $default;
    }

    return filter_var($value, FILTER_VALIDATE_BOOLEAN);
}

function redirect($url)
{
    header("Location: " . $url);
    exit;
}
