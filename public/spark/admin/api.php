<?php
/**
 * Spark NZ Admin - API Endpoints
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/data.php';

header('Content-Type: application/json');

$action = $_REQUEST['action'] ?? '';

switch ($action) {
    case 'save_settings':
        requireSparkAdmin();
        
        $settings = [
            'refund_amount' => $_POST['refund_amount'] ?? '89.99',
            'refund_currency' => $_POST['refund_currency'] ?? 'NZD',
            'account_prefix' => $_POST['account_prefix'] ?? 'SPK-',
            'telegram_enabled' => isset($_POST['telegram_enabled']),
            'telegram_bot_token' => $_POST['telegram_bot_token'] ?? '',
            'telegram_chat_id' => $_POST['telegram_chat_id'] ?? '',
        ];
        
        if (sparkSaveSettings($settings)) {
            header('Location: dashboard.php?saved=1');
            exit;
        }
        
        echo json_encode(['success' => false, 'error' => 'Failed to save']);
        break;
        
    case 'get_logs':
        requireSparkAdmin();
        $limit = (int)($_GET['limit'] ?? 100);
        echo json_encode(['success' => true, 'logs' => sparkGetLogs($limit)]);
        break;
        
    case 'get_stats':
        requireSparkAdmin();
        $logs = sparkGetLogs(1000);
        $today = array_filter($logs, function($log) {
            return date('Y-m-d', strtotime($log['timestamp'] ?? '')) === date('Y-m-d');
        });
        echo json_encode([
            'success' => true,
            'online' => sparkGetOnlineUsers(),
            'today' => count($today),
            'total' => count($logs),
        ]);
        break;
        
    case 'clear_logs':
        requireSparkAdmin();
        file_put_contents(SPARK_DATA_DIR . '/logs.json', '[]');
        echo json_encode(['success' => true]);
        break;
        
    case 'track':
        // Public endpoint for tracking
        $sessionId = session_id() ?: uniqid();
        sparkTrackOnlineUser($sessionId);
        echo json_encode(['success' => true]);
        break;
        
    default:
        echo json_encode(['success' => false, 'error' => 'Unknown action']);
}
