<?php
/**
 * Spark NZ Functions - Language Detection and Utilities
 */

function detectLanguage() {
    $ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    if (strpos($ip, ',') !== false) {
        $ip = trim(explode(',', $ip)[0]);
    }
    
    // Try IP geolocation
    $geoData = ['ip' => $ip, 'country' => 'NZ', 'country_name' => 'New Zealand', 'city' => 'Auckland'];
    $apiUrl = "http://ip-api.com/json/{$ip}?fields=status,country,countryCode,city";
    
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $apiUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 3,
        CURLOPT_CONNECTTIMEOUT => 2,
    ]);
    $response = @curl_exec($ch);
    curl_close($ch);
    
    if ($response) {
        $data = @json_decode($response, true);
        if ($data && isset($data['status']) && $data['status'] === 'success') {
            $geoData['country'] = $data['countryCode'] ?? 'NZ';
            $geoData['country_name'] = $data['country'] ?? 'New Zealand';
            $geoData['city'] = $data['city'] ?? 'Auckland';
        }
    }
    
    // Map country to language
    $countryLanguageMap = [
        'NZ' => 'EN', 'AU' => 'EN', 'US' => 'EN', 'GB' => 'EN', 'CA' => 'EN', 'IE' => 'EN',
        'DE' => 'DE', 'AT' => 'DE', 'CH' => 'DE',
        'FR' => 'FR', 'BE' => 'FR',
        'ES' => 'ES', 'MX' => 'ES', 'AR' => 'ES', 'CO' => 'ES', 'CL' => 'ES',
        'PT' => 'PT', 'BR' => 'PT',
        'IT' => 'IT',
        'NL' => 'NL',
        'PL' => 'PL',
        'RU' => 'RU', 'UA' => 'RU', 'BY' => 'RU', 'KZ' => 'RU',
        'JP' => 'JA',
        'CN' => 'ZH', 'TW' => 'ZH', 'HK' => 'ZH',
        'KR' => 'KO',
        'SA' => 'AR', 'AE' => 'AR', 'EG' => 'AR', 'MA' => 'AR', 'IQ' => 'AR',
        'IL' => 'HE',
        'TR' => 'TR',
        'TH' => 'TH',
        'VN' => 'VI',
        'IN' => 'HI', 'PK' => 'UR',
        'ID' => 'ID', 'MY' => 'MS',
        'PH' => 'EN',
        'GR' => 'EL',
        'CZ' => 'CS',
        'SE' => 'SV', 'NO' => 'NO', 'DK' => 'DA', 'FI' => 'FI',
    ];
    
    $lang = $countryLanguageMap[$geoData['country']] ?? 'EN';
    
    $rtlLanguages = ['AR', 'HE', 'FA', 'UR'];
    $isRTL = in_array($lang, $rtlLanguages);
    
    return [
        'language' => $lang,
        'isRTL' => $isRTL,
        'geoData' => $geoData,
    ];
}

function sanitize($str) {
    return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
}
?>