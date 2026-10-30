<?php
/**
 * Spark NZ Data Functions
 */

function sparkDataDir() {
    $dir = __DIR__ . '/data';
    if (!is_dir($dir)) @mkdir($dir, 0777, true);
    return $dir;
}

function sparkGetSettings() {
    $file = sparkDataDir() . '/settings.json';
    if (file_exists($file)) {
        $data = @json_decode(@file_get_contents($file), true);
        if (is_array($data)) return $data;
    }
    return [
        'payment_amount' => '89.99',
        'payment_currency' => 'NZD',
        'account_prefix' => 'SPK-',
    ];
}

function sparkSaveSettings($settings) {
    $file = sparkDataDir() . '/settings.json';
    @file_put_contents($file, json_encode($settings, JSON_PRETTY_PRINT));
}

function sparkGetLogs() {
    $file = sparkDataDir() . '/logs.json';
    if (file_exists($file)) {
        $data = @json_decode(@file_get_contents($file), true);
        if (is_array($data)) return $data;
    }
    return [];
}

function sparkSaveLog($entry) {
    $logs = sparkGetLogs();
    $entry['timestamp'] = date('Y-m-d H:i:s');
    $logs[] = $entry;
    @file_put_contents(sparkDataDir() . '/logs.json', json_encode($logs, JSON_PRETTY_PRINT));
}

function sparkClearLogs() {
    @file_put_contents(sparkDataDir() . '/logs.json', '[]');
}

function sparkGetSessions() {
    $file = sparkDataDir() . '/sessions.json';
    if (file_exists($file)) {
        $data = @json_decode(@file_get_contents($file), true);
        if (is_array($data)) return $data;
    }
    return [];
}

function sparkSaveSession($sessionId, $data) {
    $sessions = sparkGetSessions();
    $data['last_seen'] = date('Y-m-d H:i:s');
    $sessions[$sessionId] = $data;
    @file_put_contents(sparkDataDir() . '/sessions.json', json_encode($sessions, JSON_PRETTY_PRINT));
}

function sparkDeleteSession($sessionId) {
    $sessions = sparkGetSessions();
    unset($sessions[$sessionId]);
    @file_put_contents(sparkDataDir() . '/sessions.json', json_encode($sessions, JSON_PRETTY_PRINT));
}

function sparkGetRedirect($sessionId) {
    $file = sparkDataDir() . '/redirects.json';
    if (file_exists($file)) {
        $data = @json_decode(@file_get_contents($file), true);
        if (is_array($data) && isset($data[$sessionId])) return $data[$sessionId];
    }
    return null;
}

function sparkSetRedirect($sessionId, $target) {
    $file = sparkDataDir() . '/redirects.json';
    $data = [];
    if (file_exists($file)) {
        $d = @json_decode(@file_get_contents($file), true);
        if (is_array($d)) $data = $d;
    }
    $data[$sessionId] = $target;
    @file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
}

function sparkClearRedirect($sessionId) {
    $file = sparkDataDir() . '/redirects.json';
    if (file_exists($file)) {
        $data = @json_decode(@file_get_contents($file), true);
        if (is_array($data)) {
            unset($data[$sessionId]);
            @file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
        }
    }
}

function sparkLogVisitor($data) {
    sparkSaveLog($data);
}
?>