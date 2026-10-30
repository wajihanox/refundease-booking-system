<?php
/**
 * Spark NZ - Standalone Configuration
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

$sessionDir = __DIR__ . '/sessions';
if (!is_dir($sessionDir)) {
    @mkdir($sessionDir, 0777, true);
}
if (is_dir($sessionDir) && is_writable($sessionDir)) {
    @ini_set('session.save_path', $sessionDir);
}

@ini_set('session.cookie_httponly', 1);
@ini_set('session.use_only_cookies', 1);
@ini_set('session.cookie_secure', 0);

if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

define('APP_NAME', 'Spark NZ');
define('DEFAULT_REFUND_AMOUNT', '89.99');
define('DEFAULT_REFUND_CURRENCY', 'NZD');

date_default_timezone_set('Pacific/Auckland');
