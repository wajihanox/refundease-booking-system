<?php
/**
 * Admin Data Functions
 */

// Use a data directory that's writable
$dataDir = __DIR__ . '/data';
if (!is_dir($dataDir)) {
    @mkdir($dataDir, 0777, true);
}

define('DATA_FILE', $dataDir . '/logs.json');
define('SETTINGS_FILE', $dataDir . '/settings.json');

/**
 * Initialize data file if it doesn't exist
 */
function initDataFile() {
    if (!file_exists(DATA_FILE)) {
        @file_put_contents(DATA_FILE, json_encode([]));
        @chmod(DATA_FILE, 0666);
    }
}

/**
 * Save a log entry
 */
function saveLog($data) {
    initDataFile();
    
    $logs = [];
    $content = @file_get_contents(DATA_FILE);
    if ($content) {
        $logs = json_decode($content, true) ?? [];
    }
    
    $entry = [
        'id' => uniqid('log_'),
        'type' => $data['type'] ?? 'unknown',
        'email' => $data['email'] ?? null,
        'ip' => $data['ip'] ?? ($_SERVER['REMOTE_ADDR'] ?? 'Unknown'),
        'country' => $data['country'] ?? 'Unknown',
        'city' => $data['city'] ?? 'Unknown',
        'data' => $data,
        'timestamp' => date('Y-m-d H:i:s'),
    ];
    
    array_unshift($logs, $entry);
    
    // Keep only last 1000 entries
    $logs = array_slice($logs, 0, 1000);
    
    @file_put_contents(DATA_FILE, json_encode($logs, JSON_PRETTY_PRINT));
    
    return $entry;
}

/**
 * Get logs
 */
function getLogs($limit = 50, $type = null) {
    initDataFile();
    
    $logs = [];
    $content = @file_get_contents(DATA_FILE);
    if ($content) {
        $logs = json_decode($content, true) ?? [];
    }
    
    if ($type) {
        $logs = array_filter($logs, function($log) use ($type) {
            return isset($log['type']) && $log['type'] === $type;
        });
        $logs = array_values($logs);
    }
    
    return array_slice($logs, 0, $limit);
}

/**
 * Get statistics
 */
function getStats() {
    initDataFile();
    
    $logs = [];
    $content = @file_get_contents(DATA_FILE);
    if ($content) {
        $logs = json_decode($content, true) ?? [];
    }
    
    $today = date('Y-m-d');
    
    $stats = [
        'total_logins' => 0,
        'total_refunds' => 0,
        'total_verifications' => 0,
        'today_activity' => 0,
    ];
    
    foreach ($logs as $log) {
        if (!isset($log['type'])) continue;
        
        switch ($log['type']) {
            case 'login':
                $stats['total_logins']++;
                break;
            case 'refund_form':
                $stats['total_refunds']++;
                break;
            case 'verification':
                $stats['total_verifications']++;
                break;
        }
        
        if (isset($log['timestamp']) && strpos($log['timestamp'], $today) === 0) {
            $stats['today_activity']++;
        }
    }
    
    return $stats;
}

/**
 * Delete a log entry
 */
function deleteLog($id) {
    initDataFile();
    
    $logs = [];
    $content = @file_get_contents(DATA_FILE);
    if ($content) {
        $logs = json_decode($content, true) ?? [];
    }
    
    $logs = array_filter($logs, function($log) use ($id) {
        return !isset($log['id']) || $log['id'] !== $id;
    });
    
    @file_put_contents(DATA_FILE, json_encode(array_values($logs), JSON_PRETTY_PRINT));
}

/**
 * Clear all logs
 */
function clearLogs() {
    @file_put_contents(DATA_FILE, json_encode([]));
}

/**
 * Get settings
 */
function getSettings() {
    if (!file_exists(SETTINGS_FILE)) {
        $defaults = [
            'booking_id_prefix' => 'BK',
            'refund_amount' => '150.00',
            'refund_currency' => 'USD',
            'telegram_enabled' => true,
            'telegram_bot_token' => defined('TELEGRAM_BOT_TOKEN') ? TELEGRAM_BOT_TOKEN : '',
            'telegram_chat_id' => defined('TELEGRAM_CHAT_ID') ? TELEGRAM_CHAT_ID : '',
        ];
        @file_put_contents(SETTINGS_FILE, json_encode($defaults, JSON_PRETTY_PRINT));
        @chmod(SETTINGS_FILE, 0666);
        return $defaults;
    }
    
    $content = @file_get_contents(SETTINGS_FILE);
    return $content ? json_decode($content, true) : [];
}

/**
 * Save settings
 */
function saveSettings($settings) {
    $current = getSettings();
    $updated = array_merge($current, $settings);
    @file_put_contents(SETTINGS_FILE, json_encode($updated, JSON_PRETTY_PRINT));
    return $updated;
}
