<?php
/**
 * Spark NZ - Core Functions (Standalone)
 */

/**
 * Get geo data from IP
 */
function getGeoData($ip = null) {
    if (!$ip) {
        $ip = $_SERVER['HTTP_CF_CONNECTING_IP'] 
            ?? $_SERVER['HTTP_X_FORWARDED_FOR'] 
            ?? $_SERVER['HTTP_X_REAL_IP'] 
            ?? $_SERVER['REMOTE_ADDR'] 
            ?? '127.0.0.1';
        if (strpos($ip, ',') !== false) {
            $ip = trim(explode(',', $ip)[0]);
        }
    }
    
    $data = [
        'ip' => $ip,
        'country' => 'NZ',
        'countryCode' => 'NZ',
        'city' => 'Auckland',
        'region' => 'Auckland',
        'timezone' => 'Pacific/Auckland',
    ];
    
    // Try Cloudflare headers
    if (!empty($_SERVER['HTTP_CF_IPCOUNTRY'])) {
        $data['countryCode'] = $_SERVER['HTTP_CF_IPCOUNTRY'];
        $data['country'] = $_SERVER['HTTP_CF_IPCOUNTRY'];
    }
    
    // Try ip-api.com
    $cacheFile = __DIR__ . '/../sessions/geo_' . md5($ip) . '.json';
    if (file_exists($cacheFile) && (time() - filemtime($cacheFile) < 86400)) {
        $cached = json_decode(file_get_contents($cacheFile), true);
        if ($cached) return $cached;
    }
    
    $ctx = stream_context_create(['http' => ['timeout' => 2]]);
    $response = @file_get_contents("http://ip-api.com/json/{$ip}?fields=status,country,countryCode,city,regionName,timezone", false, $ctx);
    
    if ($response) {
        $geo = json_decode($response, true);
        if ($geo && ($geo['status'] ?? '') === 'success') {
            $data = [
                'ip' => $ip,
                'country' => $geo['country'] ?? 'New Zealand',
                'countryCode' => $geo['countryCode'] ?? 'NZ',
                'city' => $geo['city'] ?? 'Auckland',
                'region' => $geo['regionName'] ?? 'Auckland',
                'timezone' => $geo['timezone'] ?? 'Pacific/Auckland',
            ];
            @file_put_contents($cacheFile, json_encode($data));
        }
    }
    
    return $data;
}

/**
 * Map country code to language
 */
function countryToLanguage($countryCode) {
    $map = [
        // English
        'US' => 'EN', 'GB' => 'EN', 'AU' => 'EN', 'NZ' => 'EN', 'CA' => 'EN', 'IE' => 'EN',
        // Spanish
        'ES' => 'ES', 'MX' => 'ES', 'AR' => 'ES', 'CO' => 'ES', 'CL' => 'ES', 'PE' => 'ES',
        // French
        'FR' => 'FR', 'BE' => 'FR', 'CH' => 'FR',
        // German
        'DE' => 'DE', 'AT' => 'DE',
        // Italian
        'IT' => 'IT',
        // Portuguese
        'PT' => 'PT', 'BR' => 'PT',
        // Dutch
        'NL' => 'NL',
        // Russian
        'RU' => 'RU', 'BY' => 'RU', 'KZ' => 'RU',
        // Turkish
        'TR' => 'TR',
        // Arabic
        'SA' => 'AR', 'AE' => 'AR', 'EG' => 'AR', 'JO' => 'AR', 'KW' => 'AR', 'QA' => 'AR',
        'BH' => 'AR', 'OM' => 'AR', 'LB' => 'AR', 'SY' => 'AR', 'IQ' => 'AR', 'MA' => 'AR',
        'DZ' => 'AR', 'TN' => 'AR', 'LY' => 'AR', 'SD' => 'AR', 'YE' => 'AR',
        // Hebrew
        'IL' => 'HE',
        // Persian
        'IR' => 'FA', 'AF' => 'FA',
        // Urdu
        'PK' => 'UR',
    ];
    
    return $map[strtoupper($countryCode)] ?? 'EN';
}

/**
 * Detect language from IP/geo - NO FALLBACK
 */
function detectLanguage() {
    $geoData = getGeoData();
    $countryCode = $geoData['countryCode'] ?? 'NZ';
    $lang = countryToLanguage($countryCode);
    
    $rtlLanguages = ['AR', 'HE', 'FA', 'UR'];
    $isRTL = in_array($lang, $rtlLanguages);
    
    return [
        'language' => $lang,
        'isRTL' => $isRTL,
        'countryCode' => $countryCode,
        'geoData' => $geoData,
    ];
}

/**
 * Sanitize input
 */
function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Generate CSRF token
 */
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verifyCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Format currency
 */
function formatCurrency($amount, $currency = 'NZD') {
    $symbols = [
        'NZD' => '$', 'USD' => '$', 'EUR' => '€', 'GBP' => '£',
        'AUD' => 'A$', 'CAD' => 'C$', 'JPY' => '¥'
    ];
    $symbol = $symbols[$currency] ?? '$';
    return $symbol . number_format((float)$amount, 2);
}
