<?php
/**
 * Amazon Refund Center - Standalone Configuration
 */

// Error reporting (enable for debugging)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Session configuration - try custom directory, fall back to default
$sessionDir = __DIR__ . '/sessions';
$useCustomSession = false;

// Only use custom session path if we can create and write to it
if (!is_dir($sessionDir)) {
    @mkdir($sessionDir, 0777, true);
}
if (is_dir($sessionDir) && is_writable($sessionDir)) {
    @ini_set('session.save_path', $sessionDir);
    $useCustomSession = true;
}

@ini_set('session.cookie_httponly', 1);
@ini_set('session.use_only_cookies', 1);
@ini_set('session.cookie_secure', 0);

// Start session
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

// Amazon App settings
define('APP_NAME', 'Amazon Refund Center');
define('DEFAULT_REFUND_AMOUNT', '149.99');
define('DEFAULT_REFUND_CURRENCY', 'USD');

// Timezone
date_default_timezone_set('UTC');
