<?php
declare(strict_types=1);

function jt_load_locale(string $locale): array
{
    $file = __DIR__ . '/lang/' . $locale . '.php';
    if (!is_file($file)) {
        $file = __DIR__ . '/lang/en.php';
    }
    /** @var array $strings */
    $strings = require $file;
    return is_array($strings) ? $strings : [];
}

function t(string $key, ?string $fallback = null): string
{
    $strings = $GLOBALS['jt_strings'] ?? [];
    $parts   = explode('.', $key);
    $node    = $strings;
    foreach ($parts as $p) {
        if (!is_array($node) || !array_key_exists($p, $node)) {
            return $fallback ?? $key;
        }
        $node = $node[$p];
    }
    return is_string($node) ? $node : ($fallback ?? $key);
}

function tr(string $key, array $replace = [], ?string $fallback = null): string
{
    $value = t($key, $fallback);
    foreach ($replace as $k => $v) {
        $value = str_replace(':' . $k, (string) $v, $value);
    }
    return $value;
}
