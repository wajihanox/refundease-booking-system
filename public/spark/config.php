<?php
/**
 * Spark NZ - Standalone Configuration
 */

// Force error display
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Session setup
if (session_status() === PHP_SESSION_NONE) {
    $sessionDir = __DIR__ . '/sessions';
    if (!is_dir($sessionDir)) {
        @mkdir($sessionDir, 0777, true);
    }
    
    // Only set session path if directory is writable
    if (is_dir($sessionDir) && is_writable($sessionDir)) {
        ini_set('session.save_path', $sessionDir);
    }
    
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_only_cookies', '1');
    
    session_start();
}

// Constants
if (!defined('APP_NAME')) {
    define('APP_NAME', 'Spark NZ');
}

date_default_timezone_set('Pacific/Auckland');
