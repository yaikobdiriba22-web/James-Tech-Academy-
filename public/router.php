<?php
/**
 * Router for PHP's built-in server:
 *   php -S localhost:8000 -t public public/router.php
 *
 * Apache production uses public/.htaccess instead.
 */
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$file = __DIR__ . $path;

// Let the server handle real static files/dirs
if ($path !== '/' && is_file($file)) {
    return false;
}

require __DIR__ . '/index.php';
