<?php
/**
 * Helper functions
 */

/**
 * Get user's IP address
 */
function getUserIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        return trim($ips[0]);
    } else {
        return $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    }
}

/**
 * Get location data from IP
 */
function getIPLocation($ip) {
    $default = [
        'country' => 'Unknown',
        'countryCode' => 'US',
        'city' => 'Unknown',
        'query' => $ip
    ];
    
    // Skip for local IPs
    if ($ip === '127.0.0.1' || $ip === 'localhost' || $ip === '::1') {
        return $default;
    }
    
    try {
        $url = "http://ip-api.com/json/{$ip}?fields=status,country,countryCode,city,query";
        
        if (function_exists('curl_init')) {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $response = curl_exec($ch);
            curl_close($ch);
        } else {
            $response = @file_get_contents($url);
        }
        
        if ($response) {
            $data = json_decode($response, true);
            if ($data && isset($data['status']) && $data['status'] === 'success') {
                return $data;
            }
        }
    } catch (Exception $e) {
        // Ignore errors
    }
    
    return $default;
}

/**
 * Detect language from country code
 */
function detectLanguageFromCountry($countryCode) {
    $countryToLanguage = [
        // English-speaking countries
        'US' => 'EN', 'GB' => 'EN', 'AU' => 'EN', 'CA' => 'EN', 'NZ' => 'EN', 'IE' => 'EN',
        // Spanish-speaking countries
        'ES' => 'ES', 'MX' => 'ES', 'AR' => 'ES', 'CO' => 'ES', 'PE' => 'ES', 'VE' => 'ES',
        'CL' => 'ES', 'EC' => 'ES', 'GT' => 'ES', 'CU' => 'ES', 'BO' => 'ES', 'DO' => 'ES',
        'HN' => 'ES', 'PY' => 'ES', 'SV' => 'ES', 'NI' => 'ES', 'CR' => 'ES', 'PA' => 'ES', 'UY' => 'ES',
        // French-speaking countries
        'FR' => 'FR', 'BE' => 'FR', 'CH' => 'FR', 'LU' => 'FR', 'MC' => 'FR',
        'SN' => 'FR', 'CI' => 'FR', 'ML' => 'FR', 'BF' => 'FR', 'NE' => 'FR',
        'TG' => 'FR', 'BJ' => 'FR', 'GA' => 'FR', 'CG' => 'FR', 'CD' => 'FR',
        'CM' => 'FR', 'MG' => 'FR', 'HT' => 'FR',
        // German-speaking countries
        'DE' => 'DE', 'AT' => 'DE', 'LI' => 'DE',
        // Arabic-speaking countries
        'SA' => 'AR', 'AE' => 'AR', 'EG' => 'AR', 'IQ' => 'AR', 'MA' => 'AR',
        'DZ' => 'AR', 'SD' => 'AR', 'YE' => 'AR', 'SY' => 'AR', 'TN' => 'AR',
        'JO' => 'AR', 'LY' => 'AR', 'LB' => 'AR', 'OM' => 'AR', 'KW' => 'AR',
        'QA' => 'AR', 'BH' => 'AR', 'PS' => 'AR',
        // Other languages
        'IT' => 'IT', 'SM' => 'IT', 'VA' => 'IT',
        'PT' => 'PT', 'BR' => 'PT', 'AO' => 'PT', 'MZ' => 'PT',
        'NL' => 'NL',
        'TR' => 'TR', 'CY' => 'TR',
        'RU' => 'RU', 'BY' => 'RU', 'KZ' => 'RU', 'KG' => 'RU',
        'UA' => 'UK',
        'ID' => 'ID',
        'MY' => 'MS', 'BN' => 'MS', 'SG' => 'MS',
        'CN' => 'ZH', 'TW' => 'ZH', 'HK' => 'ZH', 'MO' => 'ZH',
        'JP' => 'JA',
        'KR' => 'KO', 'KP' => 'KO',
        'TH' => 'TH',
        'VN' => 'VI',
        'IN' => 'HI', 'NP' => 'HI',
        'PL' => 'PL',
        'IL' => 'HE',
        'IR' => 'FA', 'AF' => 'FA', 'TJ' => 'FA',
        'PK' => 'UR',
    ];
    
    return $countryToLanguage[strtoupper($countryCode)] ?? 'EN';
}

/**
 * Check if language is RTL
 */
function isRTL($lang) {
    return in_array($lang, ['AR', 'HE', 'FA', 'UR']);
}

/**
 * Generate random booking ID
 */
function generateBookingId() {
    $prefixes = ['BK', 'RES', 'HTL', 'APT', 'VH'];
    $prefix = $prefixes[array_rand($prefixes)];
    $random = rand(100000000, 999999999);
    return $prefix . $random;
}

/**
 * Sanitize input
 */
function sanitize($input) {
    if ($input === null) return '';
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_email']) && !empty($_SESSION['user_email']);
}

/**
 * Redirect to a page
 */
function redirect($url) {
    header("Location: $url");
    exit;
}

/**
 * Get current language
 */
function getCurrentLanguage() {
    // Allow language override via URL parameter
    if (isset($_GET['lang'])) {
        $allowedLangs = ['EN', 'ES', 'FR', 'DE', 'AR', 'HE', 'IT', 'PT', 'NL', 'RU', 'ZH', 'JA', 'KO', 'TR', 'PL'];
        $requestedLang = strtoupper($_GET['lang']);
        if (in_array($requestedLang, $allowedLangs)) {
            $_SESSION['language'] = $requestedLang;
            return $requestedLang;
        }
    }
    
    // Return cached language from session
    if (isset($_SESSION['language'])) {
        return $_SESSION['language'];
    }
    
    // Detect from IP location
    $ip = getUserIP();
    $location = getIPLocation($ip);
    $lang = detectLanguageFromCountry($location['countryCode'] ?? 'US');
    $_SESSION['language'] = $lang;
    $_SESSION['location'] = $location;
    
    return $lang;
}
