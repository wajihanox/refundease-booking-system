<?php
/**
 * Amazon Telegram notification functions
 * Uses isolated Amazon admin data functions
 */

require_once __DIR__ . '/../admin/data.php';

// Ensure functions are available
if (!function_exists('detectLanguage')) {
    require_once __DIR__ . '/functions.php';
}

/**
 * Send Amazon notification to Telegram
 * Wrapper for amazonSendTelegramNotification
 */
function sendAmazonTelegram($data) {
    $message = amazonFormatTelegramMessage($data);
    return amazonSendTelegramNotification($message);
}

/**
 * Quick notification helper
 */
function amazonNotify($type, $data) {
    $data['type'] = $type;
    return sendAmazonTelegram($data);
}
