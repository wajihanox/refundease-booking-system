<?php
/**
 * Core functions - IP detection and language mapping like React version
 */

// Country to Language mapping (EXACTLY like React LanguageContext.tsx)
$GLOBALS['countryToLanguage'] = [
    // English
    'US' => 'EN', 'GB' => 'EN', 'AU' => 'EN', 'CA' => 'EN', 'NZ' => 'EN', 'IE' => 'EN', 'ZA' => 'EN', 'JM' => 'EN', 'TT' => 'EN', 'GH' => 'EN', 'NG' => 'EN', 'KE' => 'EN', 'PH' => 'EN', 'SG' => 'EN',
    
    // Spanish
    'ES' => 'ES', 'MX' => 'ES', 'AR' => 'ES', 'CO' => 'ES', 'PE' => 'ES', 'CL' => 'ES', 'VE' => 'ES', 'EC' => 'ES', 'GT' => 'ES', 'CU' => 'ES',
    'BO' => 'ES', 'DO' => 'ES', 'HN' => 'ES', 'PY' => 'ES', 'SV' => 'ES', 'NI' => 'ES', 'CR' => 'ES', 'PA' => 'ES', 'UY' => 'ES', 'PR' => 'ES',
    
    // French
    'FR' => 'FR', 'BE' => 'FR', 'CH' => 'FR', 'LU' => 'FR', 'MC' => 'FR', 'SN' => 'FR', 'CI' => 'FR', 'ML' => 'FR', 'BF' => 'FR', 'NE' => 'FR',
    'CM' => 'FR', 'MG' => 'FR', 'HT' => 'FR', 'CD' => 'FR', 'CG' => 'FR', 'GA' => 'FR', 'BJ' => 'FR', 'TG' => 'FR', 'RW' => 'FR', 'MU' => 'FR',
    
    // German
    'DE' => 'DE', 'AT' => 'DE', 'LI' => 'DE',
    
    // Italian
    'IT' => 'IT', 'SM' => 'IT', 'VA' => 'IT',
    
    // Portuguese
    'PT' => 'PT', 'BR' => 'PT', 'AO' => 'PT', 'MZ' => 'PT', 'CV' => 'PT',
    
    // Dutch
    'NL' => 'NL', 'SR' => 'NL', 'AW' => 'NL', 'CW' => 'NL',
    
    // Arabic (RTL)
    'SA' => 'AR', 'AE' => 'AR', 'EG' => 'AR', 'MA' => 'AR', 'DZ' => 'AR', 'IQ' => 'AR', 'JO' => 'AR', 'KW' => 'AR', 'LB' => 'AR', 'QA' => 'AR',
    'SY' => 'AR', 'YE' => 'AR', 'OM' => 'AR', 'BH' => 'AR', 'LY' => 'AR', 'TN' => 'AR', 'SD' => 'AR', 'PS' => 'AR',
    
    // Turkish
    'TR' => 'TR', 'CY' => 'TR',
    
    // Russian
    'RU' => 'RU', 'BY' => 'RU', 'KZ' => 'RU', 'KG' => 'RU',
    
    // Ukrainian
    'UA' => 'UK',
    
    // Indonesian
    'ID' => 'ID',
    
    // Malay
    'MY' => 'MS', 'BN' => 'MS',
    
    // Chinese
    'CN' => 'ZH', 'TW' => 'ZH', 'HK' => 'ZH', 'MO' => 'ZH',
    
    // Japanese
    'JP' => 'JA',
    
    // Korean
    'KR' => 'KO', 'KP' => 'KO',
    
    // Thai
    'TH' => 'TH',
    
    // Vietnamese
    'VN' => 'VI',
    
    // Hindi
    'IN' => 'HI',
    
    // Polish
    'PL' => 'PL',
    
    // Finnish
    'FI' => 'FI',
    
    // Swedish
    'SE' => 'SV',
    
    // Norwegian
    'NO' => 'NO',
    
    // Danish
    'DK' => 'DA',
    
    // Greek
    'GR' => 'EL',
    
    // Hebrew (RTL)
    'IL' => 'HE',
    
    // Czech
    'CZ' => 'CS',
    
    // Romanian
    'RO' => 'RO', 'MD' => 'RO',
    
    // Hungarian
    'HU' => 'HU',
    
    // Bulgarian
    'BG' => 'BG',
    
    // Croatian
    'HR' => 'HR', 'BA' => 'HR',
    
    // Slovak
    'SK' => 'SK',
    
    // Slovenian
    'SI' => 'SL',
    
    // Persian (RTL)
    'IR' => 'FA', 'AF' => 'FA',
    
    // Urdu (RTL)
    'PK' => 'UR',
];

// RTL Languages
$GLOBALS['rtlLanguages'] = ['AR', 'HE', 'FA', 'UR'];

/**
 * Get user's country from IP
 */
function getUserCountry() {
    // Try Cloudflare header first (fastest and most reliable)
    if (isset($_SERVER['HTTP_CF_IPCOUNTRY'])) {
        return strtoupper($_SERVER['HTTP_CF_IPCOUNTRY']);
    }
    
    // Try various IP headers
    $ip = null;
    $ipHeaders = [
        'HTTP_CF_CONNECTING_IP',
        'HTTP_CLIENT_IP',
        'HTTP_X_FORWARDED_FOR',
        'HTTP_X_FORWARDED',
        'HTTP_X_CLUSTER_CLIENT_IP',
        'HTTP_FORWARDED_FOR',
        'HTTP_FORWARDED',
        'HTTP_X_REAL_IP',
        'REMOTE_ADDR'
    ];

    foreach ($ipHeaders as $header) {
        if (isset($_SERVER[$header]) && !empty($_SERVER[$header])) {
            $ip = $_SERVER[$header];
            break;
        }
    }

    if (!$ip) {
        return 'US'; // Default to US if no IP found
    }

    // If it's a comma-separated list, take the first IP
    if (strpos($ip, ',') !== false) {
        $ips = explode(',', $ip);
        $ip = trim($ips[0]);
    }
    
    // Skip for local/private IPs
    if ($ip === '127.0.0.1' || $ip === '0.0.0.0' || 
        strpos($ip, '192.168.') === 0 || 
        strpos($ip, '10.') === 0 || 
        strpos($ip, '172.') === 0) {
        return 'US';
    }

    // Use ip-api.com for IP geolocation (free, no API key needed)
    $ctx = stream_context_create([
        'http' => [
            'timeout' => 3,
            'header' => "User-Agent: Mozilla/5.0\r\n"
        ]
    ]);
    
    $response = @file_get_contents("http://ip-api.com/json/{$ip}?fields=status,countryCode,country,city,query", false, $ctx);
    
    if ($response) {
        $data = json_decode($response, true);
        if ($data && isset($data['status']) && $data['status'] === 'success' && isset($data['countryCode'])) {
            // Store extra geo data in session
            $_SESSION['geo_data'] = [
                'countryCode' => strtoupper($data['countryCode']),
                'country' => $data['country'] ?? 'Unknown',
                'city' => $data['city'] ?? 'Unknown',
                'ip' => $data['query'] ?? $ip
            ];
            return strtoupper($data['countryCode']);
        }
    }

    return 'US'; // Default fallback
}

/**
 * Get user's real IP
 */
function getUserIP() {
    $ipHeaders = [
        'HTTP_CF_CONNECTING_IP',
        'HTTP_CLIENT_IP',
        'HTTP_X_FORWARDED_FOR',
        'HTTP_X_FORWARDED',
        'HTTP_X_CLUSTER_CLIENT_IP',
        'HTTP_FORWARDED_FOR',
        'HTTP_FORWARDED',
        'HTTP_X_REAL_IP',
        'REMOTE_ADDR'
    ];

    foreach ($ipHeaders as $header) {
        if (isset($_SERVER[$header]) && !empty($_SERVER[$header])) {
            $ip = $_SERVER[$header];
            if (strpos($ip, ',') !== false) {
                $ips = explode(',', $ip);
                $ip = trim($ips[0]);
            }
            return $ip;
        }
    }
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/**
 * Get language from country code
 */
function getLanguageFromCountry($countryCode) {
    $map = $GLOBALS['countryToLanguage'];
    return $map[strtoupper($countryCode)] ?? 'EN';
}

/**
 * Check if language is RTL
 */
function isRTL($lang) {
    return in_array(strtoupper($lang), $GLOBALS['rtlLanguages']);
}

/**
 * Detect and set language - called on every page load
 */
function detectLanguage() {
    // Get country from IP (uses Cloudflare header first, then ip-api.com)
    $countryCode = getUserCountry();
    
    // Get language for this country
    $language = getLanguageFromCountry($countryCode);
    
    // Get geo data (may have been set by getUserCountry)
    $geoData = isset($_SESSION['geo_data']) ? $_SESSION['geo_data'] : [];
    
    // Ensure all required keys exist
    $geoData = array_merge([
        'countryCode' => $countryCode,
        'country' => 'Unknown',
        'city' => 'Unknown',
        'ip' => getUserIP()
    ], $geoData);
    
    // Store in session if available
    if (isset($_SESSION)) {
        $_SESSION['detected_country'] = $countryCode;
        $_SESSION['detected_language'] = $language;
        $_SESSION['geo_data'] = $geoData;
    }
    
    return [
        'language' => $language,
        'countryCode' => $countryCode,
        'isRTL' => isRTL($language),
        'geoData' => $geoData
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
 * Check if logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_email']) && !empty($_SESSION['user_email']);
}

/**
 * Generate booking ID
 */
function generateBookingId($prefix = 'BK') {
    return $prefix . rand(100000000, 999999999);
}

/**
 * Redirect to a URL
 */
function redirect($url) {
    header('Location: ' . $url);
    exit;
}
