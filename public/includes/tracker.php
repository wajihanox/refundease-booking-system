<?php
/**
 * User tracking - Include this at the top of every page
 */

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/functions.php';

// Include admin data functions
$dataFile = __DIR__ . '/../admin/data.php';
if (file_exists($dataFile)) {
    require_once $dataFile;
}

/**
 * Track the current user and check for redirects
 */
function trackAndCheckRedirect($pageName) {
    // Get or create session ID for tracking
    if (!isset($_SESSION['tracker_id'])) {
        $_SESSION['tracker_id'] = uniqid('user_', true);
    }
    
    $sessionId = $_SESSION['tracker_id'];
    
    // Get user location
    $ip = getUserIP();
    $location = getIPLocation($ip);
    
    // Track user online
    if (function_exists('trackUserOnline')) {
        trackUserOnline($sessionId, [
            'email' => $_SESSION['user_email'] ?? null,
            'phone' => $_SESSION['user_phone'] ?? null,
            'ip' => $ip,
            'country' => $location['country'] ?? 'Unknown',
            'city' => $location['city'] ?? 'Unknown',
            'page' => $pageName,
        ]);
    }
    
    // Check for redirect
    if (function_exists('checkUserRedirect')) {
        $redirectUrl = checkUserRedirect($sessionId);
        if ($redirectUrl) {
            header("Location: $redirectUrl");
            exit;
        }
    }
    
    return $sessionId;
}
