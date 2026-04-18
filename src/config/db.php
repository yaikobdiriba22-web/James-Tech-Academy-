<?php
declare(strict_types=1);

/**
 * Returns a shared PDO connection. The website is designed to degrade
 * gracefully when MySQL is not available — callers should catch the
 * PDOException and skip DB persistence.
 */

static $pdo = null;

if ($pdo !== null) {
    return $pdo;
}

$cfg = $GLOBALS['jt_config']['db'] ?? null;
if (!is_array($cfg)) {
    return null;
}

$dsn = sprintf(
    'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
    $cfg['host'],
    $cfg['port'],
    $cfg['name'],
);

try {
    $pdo = new PDO($dsn, $cfg['user'], $cfg['pass'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (Throwable $e) {
    error_log('[james-tech] DB connect failed: ' . $e->getMessage());
    $pdo = null;
}

return $pdo;
