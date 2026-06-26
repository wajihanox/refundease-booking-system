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
 * Get user's real IP
 */
function getUserIP() {
    $headers = ['HTTP_CF_CONNECTING_IP', 'HTTP_X_REAL_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_CLIENT_IP', 'REMOTE_ADDR'];
    foreach ($headers as $header) {
        if (!empty($_SERVER[$header])) {
            $ip = $_SERVER[$header];
            if (strpos($ip, ',') !== false) {
                $ip = trim(explode(',', $ip)[0]);
            }
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return $ip;
            }
        }
    }
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/**
 * Detect country from IP using multiple APIs (like React version)
 */
function detectCountryFromIP() {
    $ip = getUserIP();
    
    // Skip for local IPs
    if ($ip === '0.0.0.0' || $ip === '127.0.0.1' || strpos($ip, '192.168.') === 0 || strpos($ip, '10.') === 0) {
        return ['countryCode' => 'US', 'ip' => $ip, 'country' => 'United States', 'city' => 'Unknown'];
    }
    
    // Try multiple APIs like React version
    $apis = [
        [
            'url' => "https://ipapi.co/{$ip}/json/",
            'countryCode' => 'country_code',
            'country' => 'country_name',
            'city' => 'city',
            'ip' => 'ip'
        ],
        [
            'url' => "https://ipwho.is/{$ip}",
            'countryCode' => 'country_code',
            'country' => 'country',
            'city' => 'city',
            'ip' => 'ip'
        ],
        [
            'url' => "http://ip-api.com/json/{$ip}",
            'countryCode' => 'countryCode',
            'country' => 'country',
            'city' => 'city',
            'ip' => 'query',
            'checkSuccess' => true
        ]
    ];
    
    foreach ($apis as $api) {
        $ctx = stream_context_create(['http' => ['timeout' => 5, 'header' => "User-Agent: PHP\r\n"]]);
        $response = @file_get_contents($api['url'], false, $ctx);
        
        if ($response) {
            $data = json_decode($response, true);
            if ($data) {
                // Check for ip-api.com success status
                if (isset($api['checkSuccess']) && isset($data['status']) && $data['status'] !== 'success') {
                    continue;
                }
                
                $countryCode = $data[$api['countryCode']] ?? null;
                if ($countryCode) {
                    return [
                        'countryCode' => strtoupper($countryCode),
                        'country' => $data[$api['country']] ?? 'Unknown',
                        'city' => $data[$api['city']] ?? 'Unknown',
                        'ip' => $data[$api['ip']] ?? $ip
                    ];
                }
            }
        }
    }
    
    // Default fallback
    return ['countryCode' => 'US', 'ip' => $ip, 'country' => 'United States', 'city' => 'Unknown'];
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
    // Detect country from IP
    $geoData = detectCountryFromIP();
    $countryCode = $geoData['countryCode'];
    
    // Get language for this country
    $language = getLanguageFromCountry($countryCode);
    
    // Store in session
    $_SESSION['detected_country'] = $countryCode;
    $_SESSION['detected_language'] = $language;
    $_SESSION['geo_data'] = $geoData;
    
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
