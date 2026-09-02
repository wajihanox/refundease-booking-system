<?php
/**
 * Amazon-specific translations - extends core translations
 */

// Include core translations
require_once __DIR__ . '/../../includes/translations.php';

/**
 * Get Amazon-specific translations merged with core
 */
function getAmazonTranslations($lang = 'EN') {
    // Get core translations
    $core = getTranslations($lang);
    
    // Amazon-specific overrides/additions can go here
    $amazonSpecific = [
        'EN' => [
            'appName' => 'Amazon Refund Center',
        ],
        // Add other languages as needed
    ];
    
    $specific = $amazonSpecific[strtoupper($lang)] ?? $amazonSpecific['EN'];
    
    return array_merge($core, $specific);
}
