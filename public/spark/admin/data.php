<?php
/**
 * Spark NZ Admin Data Functions
 * All data/session/log management for the Spark admin panel
 */

if (!defined('SPARK_DATA_LOADED')) {
    define('SPARK_DATA_LOADED', true);
    
    $sparkDataDir = __DIR__ . '/data';
    
    if (!is_dir($sparkDataDir)) {
        @mkdir($sparkDataDir, 0777, true);
    }
    
    /**
     * Get all active sessions
     */
    function sparkGetSessions() {
        global $sparkDataDir;
        $file = $sparkDataDir . '/sessions.json';
        if (!file_exists($file)) return [];
        $data = @file_get_contents($file);
        return $data ? json_decode($data, true) : [];
    }
    
    /**
     * Save/update a session
     */
    function sparkSaveSession($sessionId, $data) {
        global $sparkDataDir;
        $file = $sparkDataDir . '/sessions.json';
        $sessions = sparkGetSessions();
        $sessions[$sessionId] = array_merge(
            isset($sessions[$sessionId]) ? $sessions[$sessionId] : [],
            $data,
            ['timestamp' => date('Y-m-d H:i:s')]
        );
        @file_put_contents($file, json_encode($sessions, JSON_PRETTY_PRINT));
    }
    
    /**
     * Delete a session
     */
    function sparkDeleteSession($sessionId) {
        global $sparkDataDir;
        $file = $sparkDataDir . '/sessions.json';
        $sessions = sparkGetSessions();
        unset($sessions[$sessionId]);
        @file_put_contents($file, json_encode($sessions, JSON_PRETTY_PRINT));
        
        // Also clear any pending redirect
        sparkClearRedirect($sessionId);
    }
    
    /**
     * Set redirect for a session
     */
    function sparkSetRedirect($sessionId, $target) {
        global $sparkDataDir;
        $file = $sparkDataDir . '/redirects.json';
        $redirects = [];
        if (file_exists($file)) {
            $data = @file_get_contents($file);
            $redirects = $data ? json_decode($data, true) : [];
        }
        $redirects[$sessionId] = $target;
        @file_put_contents($file, json_encode($redirects, JSON_PRETTY_PRINT));
    }
    
    /**
     * Get redirect for a session
     */
    function sparkGetRedirect($sessionId) {
        global $sparkDataDir;
        $file = $sparkDataDir . '/redirects.json';
        if (!file_exists($file)) return null;
        $data = @file_get_contents($file);
        $redirects = $data ? json_decode($data, true) : [];
        return isset($redirects[$sessionId]) ? $redirects[$sessionId] : null;
    }
    
    /**
     * Clear redirect for a session
     */
    function sparkClearRedirect($sessionId) {
        global $sparkDataDir;
        $file = $sparkDataDir . '/redirects.json';
        if (!file_exists($file)) return;
        $data = @file_get_contents($file);
        $redirects = $data ? json_decode($data, true) : [];
        unset($redirects[$sessionId]);
        @file_put_contents($file, json_encode($redirects, JSON_PRETTY_PRINT));
    }
    
    /**
     * Get all logs
     */
    function sparkGetLogs() {
        global $sparkDataDir;
        $file = $sparkDataDir . '/logs.json';
        if (!file_exists($file)) return [];
        $data = @file_get_contents($file);
        return $data ? json_decode($data, true) : [];
    }
    
    /**
     * Save a log entry
     */
    function sparkSaveLog($entry) {
        global $sparkDataDir;
        $file = $sparkDataDir . '/logs.json';
        $logs = sparkGetLogs();
        $entry['timestamp'] = date('Y-m-d H:i:s');
        $logs[] = $entry;
        // Keep only last 1000 logs
        if (count($logs) > 1000) {
            $logs = array_slice($logs, -1000);
        }
        @file_put_contents($file, json_encode($logs, JSON_PRETTY_PRINT));
    }
    
    /**
     * Clear all logs
     */
    function sparkClearLogs() {
        global $sparkDataDir;
        $file = $sparkDataDir . '/logs.json';
        @file_put_contents($file, '[]');
    }
    
    /**
     * Log a visitor
     */
    function sparkLogVisitor($data) {
        sparkSaveLog(array_merge(['type' => 'visitor'], $data));
    }
    
    /**
     * Get settings
     */
    function sparkGetSettings() {
        global $sparkDataDir;
        $file = $sparkDataDir . '/settings.json';
        $defaults = [
            'payment_amount' => '89.99',
            'payment_currency' => 'NZD',
            'account_prefix' => 'SPK-',
        ];
        if (!file_exists($file)) return $defaults;
        $data = @file_get_contents($file);
        $settings = $data ? json_decode($data, true) : [];
        return array_merge($defaults, $settings);
    }
    
    /**
     * Save settings
     */
    function sparkSaveSettings($settings) {
        global $sparkDataDir;
        $file = $sparkDataDir . '/settings.json';
        @file_put_contents($file, json_encode($settings, JSON_PRETTY_PRINT));
    }
}
?>