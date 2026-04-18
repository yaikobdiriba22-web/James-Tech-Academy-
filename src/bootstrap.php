<?php
/**
 * Bootstrap the James Tech application.
 * - Loads config
 * - Starts session
 * - Sets locale from query/session/cookie
 * - Exposes $config and $t (translator) to views
 */

declare(strict_types=1);

// Composer autoload (optional)
$autoload = dirname(__DIR__) . '/vendor/autoload.php';
if (is_file($autoload)) {
    require_once $autoload;
}

$config = require __DIR__ . '/config/config.php';

date_default_timezone_set('UTC');

if ($config['app']['debug']) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
    ini_set('display_errors', '0');
}

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 60 * 60 * 24 * 30,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/i18n.php';

// Handle language switch via ?lang=xx
if (isset($_GET['lang'])) {
    $lang = (string) $_GET['lang'];
    if (in_array($lang, ['en', 'om', 'am'], true)) {
        $_SESSION['lang'] = $lang;
        setcookie('lang', $lang, [
            'expires'  => time() + 60 * 60 * 24 * 365,
            'path'     => '/',
            'httponly' => false,
            'samesite' => 'Lax',
        ]);
    }
    // Redirect back to clean URL
    $ref = $_SERVER['HTTP_REFERER'] ?? '/';
    $url = parse_url($ref);
    $path = $url['path'] ?? '/';
    header('Location: ' . $path);
    exit;
}

// Handle theme switch via ?theme=xx
if (isset($_GET['theme'])) {
    $theme = (string) $_GET['theme'];
    if (in_array($theme, ['dark', 'light'], true)) {
        $_SESSION['theme'] = $theme;
        setcookie('theme', $theme, [
            'expires'  => time() + 60 * 60 * 24 * 365,
            'path'     => '/',
            'httponly' => false,
            'samesite' => 'Lax',
        ]);
    }
    $ref = $_SERVER['HTTP_REFERER'] ?? '/';
    $url = parse_url($ref);
    $path = $url['path'] ?? '/';
    header('Location: ' . $path);
    exit;
}

$locale = $_SESSION['lang']
    ?? $_COOKIE['lang']
    ?? 'en';
if (!in_array($locale, ['en', 'om', 'am'], true)) {
    $locale = 'en';
}
$_SESSION['lang'] = $locale;

$theme = $_SESSION['theme'] ?? $_COOKIE['theme'] ?? 'light';
if (!in_array($theme, ['dark', 'light'], true)) {
    $theme = 'light';
}
$_SESSION['theme'] = $theme;

$GLOBALS['jt_config']   = $config;
$GLOBALS['jt_locale']   = $locale;
$GLOBALS['jt_theme']    = $theme;
$GLOBALS['jt_strings']  = jt_load_locale($locale);

// CSRF token
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
