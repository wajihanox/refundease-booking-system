<?php
/**
 * Spark NZ Admin API
 */
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/data.php';

header('Content-Type: application/json');

$action = $_REQUEST['action'] ?? '';

// Check redirect (used by loading page polling)
if ($action === 'check_redirect') {
    $sessionId = isset($_GET['session']) ? urldecode($_GET['session']) : '';
    if ($sessionId) {
        $redirect = sparkGetRedirect($sessionId);
        if ($redirect) {
            sparkClearRedirect($sessionId);
            echo json_encode(['redirect' => $redirect]);
            exit;
        }
    }
    echo json_encode(['redirect' => null]);
    exit;
}

// Admin actions require login
if (!isset($_SESSION['spark_admin_logged_in']) || $_SESSION['spark_admin_logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}

switch ($action) {
    case 'redirect':
        $sessionId = $_POST['session'] ?? '';
        $target = $_POST['target'] ?? '';
        if ($sessionId && $target) sparkSetRedirect($sessionId, $target);
        header('Location: index.php?tab=users');
        exit;
    case 'delete_session':
        $sessionId = $_POST['session'] ?? '';
        if ($sessionId) sparkDeleteSession($sessionId);
        header('Location: index.php?tab=users');
        exit;
    case 'clear_logs':
        sparkClearLogs();
        header('Location: index.php?tab=logs');
        exit;
    case 'update_settings':
        sparkSaveSettings([
            'payment_amount' => $_POST['payment_amount'] ?? '89.99',
            'payment_currency' => $_POST['payment_currency'] ?? 'NZD',
            'account_prefix' => $_POST['account_prefix'] ?? 'SPK-',
        ]);
        header('Location: index.php?tab=settings');
        exit;
    default:
        echo json_encode(['error' => 'Unknown action']);
}
?>