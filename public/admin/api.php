<?php
/**
 * Admin API - Handles all API requests for tracking and redirects
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Cache-Control: no-cache, no-store, must-revalidate');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once __DIR__ . '/data.php';

// Initialize data files
initDataFiles();

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    
    // ============================================
    // USER TRACKING
    // ============================================
    
    case 'track':
        // Track user presence on any page
        $sessionId = $_GET['session_id'] ?? $_POST['session_id'] ?? session_id();
        $data = [
            'email' => $_GET['email'] ?? $_POST['email'] ?? null,
            'phone' => $_GET['phone'] ?? $_POST['phone'] ?? null,
            'ip' => $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['HTTP_X_REAL_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? 'Unknown',
            'country' => $_GET['country'] ?? $_POST['country'] ?? 'Unknown',
            'city' => $_GET['city'] ?? $_POST['city'] ?? 'Unknown',
            'page' => $_GET['page'] ?? $_POST['page'] ?? 'unknown',
        ];
        
        $user = trackUserOnline($sessionId, $data);
        
        // Check if there's a redirect for this session
        $redirect = checkUserRedirect($sessionId);
        
        echo json_encode([
            'success' => true,
            'redirect' => $redirect,
            'session_id' => $sessionId
        ]);
        break;
    
    case 'check_redirect':
        // Check for redirect (used by loading pages)
        $sessionId = $_GET['session_id'] ?? $_POST['session_id'] ?? session_id();
        $email = $_GET['email'] ?? $_POST['email'] ?? '';
        
        // Also try to find session by email if provided
        if ($email) {
            $onlineUsers = getOnlineUsers();
            foreach ($onlineUsers as $id => $user) {
                if (isset($user['email']) && $user['email'] === $email) {
                    $sessionId = $id;
                    break;
                }
            }
        }
        
        $redirect = checkUserRedirect($sessionId);
        
        echo json_encode([
            'success' => true,
            'redirect' => $redirect
        ]);
        break;
    
    // ============================================
    // ADMIN: GET ONLINE USERS
    // ============================================
    
    case 'get_online_users':
        $users = getOnlineUsers();
        echo json_encode([
            'success' => true,
            'users' => array_values($users),
            'count' => count($users)
        ]);
        break;
    
    // ============================================
    // ADMIN: SET REDIRECT
    // ============================================
    
    case 'set_redirect':
        $sessionId = $_GET['session_id'] ?? $_POST['session_id'] ?? '';
        $url = $_GET['url'] ?? $_POST['url'] ?? '';
        
        if (empty($sessionId) || empty($url)) {
            echo json_encode(['success' => false, 'error' => 'Missing session_id or url']);
            break;
        }
        
        setUserRedirect($sessionId, $url);
        
        echo json_encode(['success' => true]);
        break;
    
    // ============================================
    // ADMIN: GET LOGS
    // ============================================
    
    case 'get_logs':
        $limit = intval($_GET['limit'] ?? 50);
        $type = $_GET['type'] ?? null;
        $logs = getLogs($limit, $type);
        echo json_encode([
            'success' => true,
            'logs' => $logs
        ]);
        break;
    
    // ============================================
    // ADMIN: GET STATS
    // ============================================
    
    case 'get_stats':
        $stats = getStats();
        $onlineCount = count(getOnlineUsers());
        $stats['online_users'] = $onlineCount;
        echo json_encode([
            'success' => true,
            'stats' => $stats
        ]);
        break;
    
    // ============================================
    // ADMIN: DELETE LOG
    // ============================================
    
    case 'delete_log':
        $id = $_GET['id'] ?? $_POST['id'] ?? '';
        if ($id) {
            deleteLog($id);
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Missing id']);
        }
        break;
    
    // ============================================
    // ADMIN: CLEAR LOGS
    // ============================================
    
    case 'clear_logs':
        clearLogs();
        echo json_encode(['success' => true]);
        break;
    
    // ============================================
    // ADMIN: GET/SAVE SETTINGS
    // ============================================
    
    case 'get_settings':
        $settings = getSettings();
        echo json_encode([
            'success' => true,
            'settings' => $settings
        ]);
        break;
    
    case 'save_settings':
        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $settings = saveSettings($input);
        echo json_encode([
            'success' => true,
            'settings' => $settings
        ]);
        break;
    
    default:
        echo json_encode(['success' => false, 'error' => 'Unknown action']);
}
