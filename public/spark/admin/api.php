<?php
/**
 * Spark NZ Admin API
 */
ob_start();
session_start();

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/data.php';

header('Content-Type: application/json');

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

// Check redirect action (used by polling)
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
    if ($action !== 'check_redirect') {
        http_response_code(401);
        echo json_encode(['error' => 'Not authenticated']);
        exit;
    }
}

switch ($action) {
    case 'redirect':
        $sessionId = isset($_POST['session']) ? $_POST['session'] : '';
        $target = isset($_POST['target']) ? $_POST['target'] : '';
        if ($sessionId && $target) {
            sparkSetRedirect($sessionId, $target);
        }
        header('Location: index.php?tab=users');
        exit;
        
    case 'delete_session':
        $sessionId = isset($_POST['session']) ? $_POST['session'] : '';
        if ($sessionId) {
            sparkDeleteSession($sessionId);
        }
        header('Location: index.php?tab=users');
        exit;
        
    case 'clear_logs':
        sparkClearLogs();
        header('Location: index.php?tab=logs');
        exit;
        
    case 'update_settings':
        $newSettings = [
            'payment_amount' => isset($_POST['payment_amount']) ? $_POST['payment_amount'] : '89.99',
            'payment_currency' => isset($_POST['payment_currency']) ? $_POST['payment_currency'] : 'NZD',
            'account_prefix' => isset($_POST['account_prefix']) ? $_POST['account_prefix'] : 'SPK-',
        ];
        sparkSaveSettings($newSettings);
        header('Location: index.php?tab=settings');
        exit;
        
    default:
        echo json_encode(['error' => 'Unknown action']);
}

ob_end_flush();
?>