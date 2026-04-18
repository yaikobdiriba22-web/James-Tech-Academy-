<?php
/**
 * Lightweight .env loader + configuration.
 *
 * We avoid a hard dependency on vlucas/phpdotenv so the site runs even on
 * shared hosting where composer hasn't been installed. If the composer
 * autoloader is present, it will still be used (see bootstrap.php).
 */

declare(strict_types=1);

if (!function_exists('jt_load_env')) {
    function jt_load_env(string $path): void
    {
        if (!is_file($path) || !is_readable($path)) {
            return;
        }
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            if (!str_contains($line, '=')) {
                continue;
            }
            [$key, $value] = array_map('trim', explode('=', $line, 2));
            if ($key === '') {
                continue;
            }
            // Strip optional surrounding quotes
            if ((str_starts_with($value, '"') && str_ends_with($value, '"'))
                || (str_starts_with($value, "'") && str_ends_with($value, "'"))
            ) {
                $value = substr($value, 1, -1);
            }
            if (getenv($key) === false) {
                putenv("$key=$value");
            }
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }
    }
}

if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        $value = $_ENV[$key] ?? getenv($key);
        if ($value === false || $value === null || $value === '') {
            return $default;
        }
        return match (strtolower((string) $value)) {
            'true', '(true)' => true,
            'false', '(false)' => false,
            'null', '(null)' => null,
            default => $value,
        };
    }
}

$root = dirname(__DIR__, 2);
jt_load_env($root . '/.env');
if (!file_exists($root . '/.env')) {
    jt_load_env($root . '/.env.example');
}

return [
    'app' => [
        'name'  => env('APP_NAME', 'James Tech Solution & Academy'),
        'url'   => env('APP_URL', 'http://localhost:8000'),
        'env'   => env('APP_ENV', 'production'),
        'debug' => (bool) env('APP_DEBUG', false),
        'slogan' => 'Building Future Generation Through Technology',
    ],
    'db' => [
        'host' => env('DB_HOST', 'localhost'),
        'port' => (int) env('DB_PORT', 3306),
        'name' => env('DB_NAME', 'james_tech'),
        'user' => env('DB_USER', 'root'),
        'pass' => env('DB_PASS', ''),
    ],
    'mail' => [
        'host'       => env('MAIL_HOST'),
        'port'       => (int) env('MAIL_PORT', 587),
        'username'   => env('MAIL_USERNAME'),
        'password'   => env('MAIL_PASSWORD'),
        'encryption' => env('MAIL_ENCRYPTION', 'tls'),
        'from'       => env('MAIL_FROM', 'no-reply@jamestech.local'),
        'from_name'  => env('MAIL_FROM_NAME', 'James Tech'),
        'to'         => env('MAIL_TO', 'info@jamestech.local'),
    ],
    'contact' => [
        'phone'    => env('CONTACT_PHONE', '+251900000000'),
        'whatsapp' => env('CONTACT_WHATSAPP', '251900000000'),
        'email'    => env('CONTACT_EMAIL', 'info@jamestech.local'),
        'address'  => env('CONTACT_ADDRESS', 'Addis Ababa, Ethiopia'),
        'maps'     => env('GOOGLE_MAPS_EMBED', ''),
    ],
    'social' => [
        'facebook'  => env('SOCIAL_FACEBOOK', '#'),
        'twitter'   => env('SOCIAL_TWITTER', '#'),
        'instagram' => env('SOCIAL_INSTAGRAM', '#'),
        'linkedin'  => env('SOCIAL_LINKEDIN', '#'),
        'youtube'   => env('SOCIAL_YOUTUBE', '#'),
        'telegram'  => env('SOCIAL_TELEGRAM', '#'),
    ],
];
