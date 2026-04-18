<?php
declare(strict_types=1);

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('config')) {
    function config(string $path, mixed $default = null): mixed
    {
        $parts = explode('.', $path);
        $node  = $GLOBALS['jt_config'] ?? [];
        foreach ($parts as $p) {
            if (!is_array($node) || !array_key_exists($p, $node)) {
                return $default;
            }
            $node = $node[$p];
        }
        return $node;
    }
}

if (!function_exists('locale')) {
    function locale(): string
    {
        return $GLOBALS['jt_locale'] ?? 'en';
    }
}

if (!function_exists('theme')) {
    function theme(): string
    {
        return $GLOBALS['jt_theme'] ?? 'light';
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return $_SESSION['csrf'] ?? '';
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('csrf_verify')) {
    function csrf_verify(?string $token): bool
    {
        if (!is_string($token) || $token === '' || empty($_SESSION['csrf'])) {
            return false;
        }
        return hash_equals($_SESSION['csrf'], $token);
    }
}

if (!function_exists('url')) {
    function url(string $path = '/'): string
    {
        if (!str_starts_with($path, '/')) {
            $path = '/' . $path;
        }
        return $path;
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return '/assets/' . ltrim($path, '/');
    }
}

if (!function_exists('current_path')) {
    function current_path(): string
    {
        $p = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
        return rtrim($p, '/') ?: '/';
    }
}

if (!function_exists('is_active')) {
    function is_active(string $path): bool
    {
        $current = current_path();
        if ($path === '/') {
            return $current === '/';
        }
        return str_starts_with($current, rtrim($path, '/'));
    }
}

if (!function_exists('view')) {
    function view(string $name, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $config = $GLOBALS['jt_config'];
        $t      = static fn (string $key, ?string $fallback = null) => t($key, $fallback);
        $file   = dirname(__DIR__) . '/src/views/' . $name . '.php';
        if (!is_file($file)) {
            http_response_code(500);
            echo "View not found: $name";
            return;
        }
        require $file;
    }
}

if (!function_exists('partial')) {
    function partial(string $name, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $config = $GLOBALS['jt_config'];
        $t      = static fn (string $key, ?string $fallback = null) => t($key, $fallback);
        $file   = dirname(__DIR__) . '/src/partials/' . $name . '.php';
        if (!is_file($file)) {
            return;
        }
        require $file;
    }
}

if (!function_exists('redirect')) {
    function redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }
}

if (!function_exists('old')) {
    function old(string $key, string $default = ''): string
    {
        $data = $_SESSION['_old'] ?? [];
        return (string) ($data[$key] ?? $default);
    }
}

if (!function_exists('flash')) {
    function flash(string $key, ?string $value = null): ?string
    {
        if ($value !== null) {
            $_SESSION['_flash'][$key] = $value;
            return null;
        }
        $v = $_SESSION['_flash'][$key] ?? null;
        if ($v !== null) {
            unset($_SESSION['_flash'][$key]);
        }
        return $v;
    }
}
