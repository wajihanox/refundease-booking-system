<?php
/**
 * Amazon-specific functions - extends core functions
 */

// Include core functions
require_once __DIR__ . '/../../includes/functions.php';

/**
 * Generate Amazon Order ID
 */
function generateAmazonOrderId() {
    return '402-' . rand(1000000, 9999999) . '-' . rand(1000000, 9999999);
}

/**
 * Format currency for Amazon
 */
function formatAmazonCurrency($amount, $currency = 'USD') {
    $symbols = [
        'USD' => '$',
        'EUR' => '€',
        'GBP' => '£',
        'JPY' => '¥',
        'CAD' => 'CA$',
        'AUD' => 'A$',
    ];
    $symbol = $symbols[$currency] ?? $currency . ' ';
    return $symbol . number_format((float)$amount, 2);
}
