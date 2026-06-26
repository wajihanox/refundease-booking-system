<?php
/**
 * User Ping API - Updates online status
 * Called by JavaScript every 10 seconds to keep user marked as online
 */
header('Content-Type: application/json');
header('Cache-Control: no-cache, no-store, must-revalidate');

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../admin/data.php';

// Get or create session ID
if (!isset($_SESSION['tracker_id'])) {
    $_SESSION['tracker_id'] = uniqid('user_', true);
}

$sessionId = $_SESSION['tracker_id'];

// Get current page from request
$page = $_GET['page'] ?? 'unknown';

// Get user location
$ip = getUserIP();
$location = getIPLocation($ip);

// Track user online
trackUserOnline($sessionId, [
    'email' => $_SESSION['user_email'] ?? null,
    'phone' => $_SESSION['user_phone'] ?? null,
    'ip' => $ip,
    'country' => $location['country'] ?? 'Unknown',
    'city' => $location['city'] ?? 'Unknown',
    'page' => $page,
]);

// Check for redirect
$redirectUrl = checkUserRedirect($sessionId);

echo json_encode([
    'success' => true,
    'redirect' => $redirectUrl,
    'session_id' => $sessionId,
]);
