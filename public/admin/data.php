<?php
/**
 * Admin Data Functions
 */

define('DATA_FILE', __DIR__ . '/logs.json');
define('SETTINGS_FILE', __DIR__ . '/settings.json');

/**
 * Initialize data file if it doesn't exist
 */
function initDataFile() {
    if (!file_exists(DATA_FILE)) {
        file_put_contents(DATA_FILE, json_encode([]));
    }
}

/**
 * Save a log entry
 */
function saveLog($data) {
    initDataFile();
    
    $logs = json_decode(file_get_contents(DATA_FILE), true) ?? [];
    
    $entry = [
        'id' => uniqid(),
        'type' => $data['type'] ?? 'unknown',
        'email' => $data['email'] ?? null,
        'ip' => $data['ip'] ?? getUserIP(),
        'country' => $data['country'] ?? 'Unknown',
        'city' => $data['city'] ?? 'Unknown',
        'data' => $data,
        'timestamp' => date('Y-m-d H:i:s'),
    ];
    
    array_unshift($logs, $entry);
    
    // Keep only last 1000 entries
    $logs = array_slice($logs, 0, 1000);
    
    file_put_contents(DATA_FILE, json_encode($logs, JSON_PRETTY_PRINT));
    
    return $entry;
}

/**
 * Get logs
 */
function getLogs($limit = 50, $type = null) {
    initDataFile();
    
    $logs = json_decode(file_get_contents(DATA_FILE), true) ?? [];
    
    if ($type) {
        $logs = array_filter($logs, function($log) use ($type) {
            return $log['type'] === $type;
        });
    }
    
    return array_slice($logs, 0, $limit);
}

/**
 * Get statistics
 */
function getStats() {
    initDataFile();
    
    $logs = json_decode(file_get_contents(DATA_FILE), true) ?? [];
    $today = date('Y-m-d');
    
    $stats = [
        'total_logins' => 0,
        'total_refunds' => 0,
        'total_verifications' => 0,
        'today_activity' => 0,
    ];
    
    foreach ($logs as $log) {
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
        
        if (strpos($log['timestamp'], $today) === 0) {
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
    
    $logs = json_decode(file_get_contents(DATA_FILE), true) ?? [];
    $logs = array_filter($logs, function($log) use ($id) {
        return $log['id'] !== $id;
    });
    
    file_put_contents(DATA_FILE, json_encode(array_values($logs), JSON_PRETTY_PRINT));
}

/**
 * Clear all logs
 */
function clearLogs() {
    file_put_contents(DATA_FILE, json_encode([]));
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
            'telegram_bot_token' => TELEGRAM_BOT_TOKEN,
            'telegram_chat_id' => TELEGRAM_CHAT_ID,
        ];
        file_put_contents(SETTINGS_FILE, json_encode($defaults, JSON_PRETTY_PRINT));
        return $defaults;
    }
    
    return json_decode(file_get_contents(SETTINGS_FILE), true);
}

/**
 * Save settings
 */
function saveSettings($settings) {
    $current = getSettings();
    $updated = array_merge($current, $settings);
    file_put_contents(SETTINGS_FILE, json_encode($updated, JSON_PRETTY_PRINT));
    return $updated;
}
