<?php
/**
 * Spark NZ Admin API
 */
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/data.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'check_redirect':
        $sessionId = $_GET['session'] ?? '';
        $ip = $_SERVER['HTTP_CF_CONNECTING_IP'] 
            ?? $_SERVER['HTTP_X_FORWARDED_FOR'] 
            ?? $_SERVER['HTTP_X_REAL_IP'] 
            ?? $_SERVER['REMOTE_ADDR'] 
            ?? '';
        
        // Check for redirect
        $redirect = sparkGetRedirect($sessionId, $ip);
        if ($redirect) {
            // Clear after use
            sparkClearRedirect($sessionId);
            sparkClearRedirect('ip_' . $ip);
            echo json_encode(['redirect' => $redirect]);
        } else {
            echo json_encode(['redirect' => null]);
        }
        break;
        
    case 'set_redirect':
        // Admin only
        session_start();
        if (empty($_SESSION['spark_admin'])) {
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }
        
        $key = $_POST['key'] ?? '';
        $page = $_POST['page'] ?? '';
        
        if ($key && $page) {
            sparkSetRedirect($key, $page);
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['error' => 'Missing parameters']);
        }
        break;
        
    case 'get_sessions':
        session_start();
        if (empty($_SESSION['spark_admin'])) {
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }
        
        $sessions = sparkGetSessions();
        $activeSessions = [];
        $threshold = time() - 300; // 5 minutes
        
        foreach ($sessions as $id => $data) {
            if (($data['updated'] ?? 0) > $threshold) {
                $data['session_id'] = $id;
                $activeSessions[] = $data;
            }
        }
        
        echo json_encode($activeSessions);
        break;
        
    case 'get_logs':
        session_start();
        if (empty($_SESSION['spark_admin'])) {
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }
        
        $limit = intval($_GET['limit'] ?? 100);
        echo json_encode(sparkGetLogs($limit));
        break;
        
    case 'get_settings':
        session_start();
        if (empty($_SESSION['spark_admin'])) {
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }
        
        echo json_encode(sparkGetSettings());
        break;
        
    case 'save_settings':
        session_start();
        if (empty($_SESSION['spark_admin'])) {
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }
        
        $settings = [
            'payment_amount' => $_POST['payment_amount'] ?? '89.99',
            'payment_currency' => $_POST['payment_currency'] ?? 'NZD',
            'account_prefix' => $_POST['account_prefix'] ?? 'SPK-',
            'telegram_enabled' => !empty($_POST['telegram_enabled']),
            'telegram_bot_token' => $_POST['telegram_bot_token'] ?? '',
            'telegram_chat_id' => $_POST['telegram_chat_id'] ?? '',
        ];
        
        sparkSaveSettings($settings);
        echo json_encode(['success' => true]);
        break;
        
    case 'get_stats':
        session_start();
        if (empty($_SESSION['spark_admin'])) {
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }
        
        $logs = sparkGetLogs(1000);
        $today = date('Y-m-d');
        $todayLogs = array_filter($logs, fn($l) => str_starts_with($l['timestamp'] ?? '', $today));
        
        echo json_encode([
            'online' => sparkGetOnlineUsers(),
            'total_logs' => count($logs),
            'today_logs' => count($todayLogs),
            'payments' => count(array_filter($logs, fn($l) => ($l['type'] ?? '') === 'payment_form')),
        ]);
        break;
        
    default:
        echo json_encode(['error' => 'Invalid action']);
}