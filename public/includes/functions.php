<?php
/**
 * Helper functions
 */

/**
 * Get user's real IP address
 */
function getUserIP() {
    $headers = [
        'HTTP_CF_CONNECTING_IP',     // Cloudflare
        'HTTP_X_REAL_IP',            // Nginx proxy
        'HTTP_X_FORWARDED_FOR',      // Load balancer
        'HTTP_CLIENT_IP',
        'REMOTE_ADDR'
    ];
    
    foreach ($headers as $header) {
        if (!empty($_SERVER[$header])) {
            $ip = $_SERVER[$header];
            // Handle comma-separated IPs (X-Forwarded-For)
            if (strpos($ip, ',') !== false) {
                $ip = trim(explode(',', $ip)[0]);
            }
            // Validate IP
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return $ip;
            }
        }
    }
    
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/**
 * Get location data from IP using multiple APIs (like React version)
 */
function getIPLocation($ip) {
    $default = [
        'ip' => $ip,
        'country' => 'Unknown',
        'countryCode' => 'US',
        'city' => 'Unknown',
        'isp' => 'Unknown'
    ];
    
    // Skip for local/private IPs
    if (empty($ip) || $ip === '0.0.0.0' || !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
        return $default;
    }
    
    // Try multiple APIs like React version
    $apis = [
        [
            'url' => "https://ipapi.co/{$ip}/json/",
            'countryCode' => 'country_code',
            'country' => 'country_name',
            'city' => 'city',
            'isp' => 'org'
        ],
        [
            'url' => "https://ipwho.is/{$ip}",
            'countryCode' => 'country_code',
            'country' => 'country',
            'city' => 'city',
            'isp' => 'connection.isp'
        ],
        [
            'url' => "http://ip-api.com/json/{$ip}",
            'countryCode' => 'countryCode',
            'country' => 'country',
            'city' => 'city',
            'isp' => 'isp',
            'checkSuccess' => 'status'
        ]
    ];
    
    foreach ($apis as $api) {
        try {
            $context = stream_context_create([
                'http' => [
                    'timeout' => 5,
                    'header' => "User-Agent: PHP\r\nAccept: application/json\r\n"
                ]
            ]);
            
            $response = @file_get_contents($api['url'], false, $context);
            
            if ($response) {
                $data = json_decode($response, true);
                
                if ($data) {
                    // Check if API returned success (for ip-api.com)
                    if (isset($api['checkSuccess']) && isset($data[$api['checkSuccess']]) && $data[$api['checkSuccess']] !== 'success') {
                        continue;
                    }
                    
                    $countryCode = $data[$api['countryCode']] ?? null;
                    
                    if ($countryCode) {
                        // Handle nested ISP (for ipwho.is)
                        $isp = 'Unknown';
                        if (strpos($api['isp'], '.') !== false) {
                            $parts = explode('.', $api['isp']);
                            $isp = $data[$parts[0]][$parts[1]] ?? 'Unknown';
                        } else {
                            $isp = $data[$api['isp']] ?? 'Unknown';
                        }
                        
                        return [
                            'ip' => $ip,
                            'country' => $data[$api['country']] ?? 'Unknown',
                            'countryCode' => strtoupper($countryCode),
                            'city' => $data[$api['city']] ?? 'Unknown',
                            'isp' => $isp
                        ];
                    }
                }
            }
        } catch (Exception $e) {
            continue;
        }
    }
    
    return $default;
}

/**
 * Country to Language mapping (same as React version)
 */
function getCountryLanguageMap() {
    return [
        // English
        'US' => 'EN', 'GB' => 'EN', 'AU' => 'EN', 'CA' => 'EN', 'NZ' => 'EN', 'IE' => 'EN', 'ZA' => 'EN', 'JM' => 'EN', 'GH' => 'EN', 'NG' => 'EN', 'KE' => 'EN', 'PH' => 'EN', 'SG' => 'EN',
        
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
        
        // Arabic
        'SA' => 'AR', 'AE' => 'AR', 'EG' => 'AR', 'MA' => 'AR', 'DZ' => 'AR', 'IQ' => 'AR', 'JO' => 'AR', 'KW' => 'AR', 'LB' => 'AR', 'QA' => 'AR',
        'SY' => 'AR', 'YE' => 'AR', 'OM' => 'AR', 'BH' => 'AR', 'LY' => 'AR', 'TN' => 'AR', 'SD' => 'AR', 'PS' => 'AR',
        
        // Turkish
        'TR' => 'TR', 'CY' => 'TR',
        
        // Russian
        'RU' => 'RU', 'BY' => 'RU', 'KZ' => 'RU', 'KG' => 'RU',
        
        // Chinese
        'CN' => 'ZH', 'TW' => 'ZH', 'HK' => 'ZH', 'MO' => 'ZH',
        
        // Japanese
        'JP' => 'JA',
        
        // Korean
        'KR' => 'KO', 'KP' => 'KO',
        
        // Polish
        'PL' => 'PL',
        
        // Hebrew
        'IL' => 'HE',
        
        // Ukrainian
        'UA' => 'UK',
        
        // Thai
        'TH' => 'TH',
        
        // Vietnamese
        'VN' => 'VI',
        
        // Hindi
        'IN' => 'HI',
        
        // Indonesian
        'ID' => 'ID',
        
        // Malay
        'MY' => 'MS', 'BN' => 'MS',
        
        // Persian
        'IR' => 'FA', 'AF' => 'FA',
        
        // Urdu
        'PK' => 'UR',
    ];
}

/**
 * Get language from country code
 */
function getLanguageFromCountry($countryCode) {
    $map = getCountryLanguageMap();
    return $map[strtoupper($countryCode)] ?? 'EN';
}

/**
 * Check if language is RTL
 */
function isRTL($lang) {
    return in_array(strtoupper($lang), ['AR', 'HE', 'FA', 'UR']);
}

/**
 * Detect and get current language (auto-detect from IP)
 */
function getCurrentLanguage() {
    // Check if already detected this session
    if (isset($_SESSION['detected_language']) && isset($_SESSION['detected_country'])) {
        return $_SESSION['detected_language'];
    }
    
    // Get IP and location
    $ip = getUserIP();
    $location = getIPLocation($ip);
    
    // Get language from country
    $lang = getLanguageFromCountry($location['countryCode']);
    
    // Store in session
    $_SESSION['detected_language'] = $lang;
    $_SESSION['detected_country'] = $location['countryCode'];
    $_SESSION['detected_location'] = $location;
    
    return $lang;
}

/**
 * Get stored location data
 */
function getDetectedLocation() {
    if (isset($_SESSION['detected_location'])) {
        return $_SESSION['detected_location'];
    }
    
    // Force detection
    getCurrentLanguage();
    return $_SESSION['detected_location'] ?? [
        'ip' => 'Unknown',
        'country' => 'Unknown', 
        'countryCode' => 'US',
        'city' => 'Unknown',
        'isp' => 'Unknown'
    ];
}

/**
 * Generate random booking ID
 */
function generateBookingId($prefix = 'BK') {
    return $prefix . rand(100000000, 999999999);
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
 * Redirect helper
 */
function redirect($url) {
    header("Location: $url");
    exit;
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_email']) && !empty($_SESSION['user_email']);
}

/**
 * Format card number (mask middle digits)
 */
function formatCardNumber($number) {
    $clean = preg_replace('/\D/', '', $number);
    if (strlen($clean) >= 4) {
        return '**** **** **** ' . substr($clean, -4);
    }
    return $number;
}

/**
 * Get currency symbol
 */
function getCurrencySymbol($code) {
    $symbols = [
        'USD' => '$',
        'EUR' => '\u20ac',
        'GBP' => '\u00a3',
        'JPY' => '\u00a5',
        'AUD' => 'A$',
        'CAD' => 'C$',
        'CHF' => 'CHF',
        'CNY' => '\u00a5',
        'INR' => '\u20b9',
        'RUB' => '\u20bd',
        'BRL' => 'R$',
        'SAR' => 'SAR',
        'AED' => 'AED',
        'ILS' => '\u20aa',
    ];
    return $symbols[$code] ?? $code;
}
