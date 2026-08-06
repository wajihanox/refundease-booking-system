<?php
/**
 * Configuration file
 */

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Custom session directory (writable)
$sessionDir = __DIR__ . '/sessions';
if (!is_dir($sessionDir)) {
    @mkdir($sessionDir, 0777, true);
}

// Session configuration
ini_set('session.save_path', $sessionDir);
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0);

// Start session
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

// Telegram configuration
define('TELEGRAM_BOT_TOKEN', '7515873516:AAHoN1bLMpHagfyXOHjvB77KXwHFGdwMjac');
define('TELEGRAM_CHAT_ID', '6aboromr');

// App settings
define('APP_NAME', 'Booking.com');
define('DEFAULT_REFUND_AMOUNT', '150.00');
define('DEFAULT_REFUND_CURRENCY', 'USD');

// Timezone
date_default_timezone_set('UTC');
