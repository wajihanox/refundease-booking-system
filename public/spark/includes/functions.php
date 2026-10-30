<?php
/**
 * Spark NZ - Core Functions (Standalone)
 */

/**
 * Get geo data from IP
 */
if (!function_exists('getGeoData')) {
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
        
        return $data;
    }
}

/**
 * Map country code to language
 */
if (!function_exists('countryToLanguage')) {
    function countryToLanguage($countryCode) {
        $map = [
            'US' => 'EN', 'GB' => 'EN', 'AU' => 'EN', 'NZ' => 'EN', 'CA' => 'EN', 'IE' => 'EN',
            'ES' => 'ES', 'MX' => 'ES', 'AR' => 'ES', 'CO' => 'ES', 'CL' => 'ES', 'PE' => 'ES',
            'FR' => 'FR', 'BE' => 'FR', 'CH' => 'FR',
            'DE' => 'DE', 'AT' => 'DE',
            'IT' => 'IT',
            'PT' => 'PT', 'BR' => 'PT',
            'NL' => 'NL',
            'RU' => 'RU', 'BY' => 'RU', 'KZ' => 'RU',
            'TR' => 'TR',
            'SA' => 'AR', 'AE' => 'AR', 'EG' => 'AR', 'JO' => 'AR', 'KW' => 'AR', 'QA' => 'AR',
            'IL' => 'HE',
            'IR' => 'FA', 'AF' => 'FA',
            'PK' => 'UR',
        ];
        
        return $map[strtoupper($countryCode)] ?? 'EN';
    }
}

/**
 * Detect language from IP/geo - NO FALLBACK
 */
if (!function_exists('detectLanguage')) {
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
}

/**
 * Sanitize input
 */
if (!function_exists('sanitize')) {
    function sanitize($input) {
        if (is_array($input)) {
            return array_map('sanitize', $input);
        }
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
}

/**
 * Generate CSRF token
 */
if (!function_exists('generateCsrfToken')) {
    function generateCsrfToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

/**
 * Verify CSRF token
 */
if (!function_exists('verifyCsrfToken')) {
    function verifyCsrfToken($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}

/**
 * Format currency
 */
if (!function_exists('formatCurrency')) {
    function formatCurrency($amount, $currency = 'NZD') {
        $symbols = [
            'NZD' => '$', 'USD' => '$', 'EUR' => '€', 'GBP' => '£',
            'AUD' => 'A$', 'CAD' => 'C$', 'JPY' => '¥'
        ];
        $symbol = $symbols[$currency] ?? '$';
        return $symbol . number_format((float)$amount, 2);
    }
}
