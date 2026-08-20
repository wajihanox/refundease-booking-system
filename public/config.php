<?php
/**
 * Configuration file
 */

// Error reporting (enable for debugging)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0);

// Try custom session directory first, fall back to system default
$sessionDir = __DIR__ . '/sessions';
if (!is_dir($sessionDir)) {
    @mkdir($sessionDir, 0777, true);
}
if (is_dir($sessionDir) && is_writable($sessionDir)) {
    ini_set('session.save_path', $sessionDir);
}

// Start session
if (session_status() === PHP_SESSION_NONE) {
    if (!@session_start()) {
        // If session fails, try without custom path
        ini_set('session.save_path', '');
        @session_start();
    }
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
