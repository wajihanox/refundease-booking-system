<?php
/**
 * Spark NZ Loading Page - Mauve Theme
 * Waits for admin redirect - no auto-redirect
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/translations.php';
require_once __DIR__ . '/admin/data.php';

$detection = detectLanguage();
$lang = $detection['language'];
$isRtl = $detection['isRTL'];
$t = getTranslations($lang);
$geoData = $detection['geoData'];

// Track session for admin redirect
$sessionId = session_id();
sparkSaveSession($sessionId, [
    'page' => 'loading',
    'ip' => $geoData['ip'],
    'country' => $geoData['country'],
    'city' => isset($geoData['city']) ? $geoData['city'] : 'Unknown',
]);

$dirAttr = $isRtl ? 'rtl' : 'ltr';
$tProcessing = isset($t['processing']) ? $t['processing'] : 'Processing';
$tSecureCheckout = isset($t['secureCheckout']) ? $t['secureCheckout'] : 'Secure checkout';
$tProcessingPayment = isset($t['processingPayment']) ? $t['processingPayment'] : 'Processing your payment';
$tHangTight = isset($t['hangTight']) ? $t['hangTight'] : "Hang tight, we're confirming your payment";
$tDontClose = isset($t['dontClose']) ? $t['dontClose'] : "Please don't close or refresh this page";
?>
<!DOCTYPE html>
<html lang="<?php echo strtolower($lang); ?>" dir="<?php echo $dirAttr; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spark NZ - <?php echo htmlspecialchars($tProcessing); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Manrope', system-ui, sans-serif; 
            background: #2D1A2B; 
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #FFFFFF;
        }
        .header {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .logo-icon {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #B5467C, #D17FAE);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .logo-icon svg {
            width: 20px;
            height: 20px;
            fill: white;
        }
        .logo-text {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.02em;
        }
        .secure-badge {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #C7B0BE;
            font-size: 14px;
        }
        .secure-badge svg {
            width: 16px;
            height: 16px;
            fill: currentColor;
        }
        .main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .card {
            width: 100%;
            max-width: 440px;
            background: #EFF0F1;
            border-radius: 20px;
            padding: 56px;
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        .spinner {
            width: 64px;
            height: 64px;
            margin: 0 auto 32px;
            position: relative;
        }
        .spinner svg {
            width: 100%;
            height: 100%;
            animation: spin 1s linear infinite;
        }
        .spinner-track {
            stroke: #D9DFEA;
            fill: none;
            stroke-width: 4;
        }
        .spinner-arc {
            stroke: #B5467C;
            fill: none;
            stroke-width: 4;
            stroke-linecap: round;
            stroke-dasharray: 80 200;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .title {
            font-size: 22px;
            font-weight: 700;
            color: #2D1A2B;
            margin-bottom: 12px;
            letter-spacing: -0.02em;
        }
        .subtitle {
            font-size: 15px;
            color: #5B6679;
            line-height: 1.5;
            margin-bottom: 24px;
        }
        .dots {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-bottom: 32px;
        }
        .dot {
            width: 10px;
            height: 10px;
            background: #B5467C;
            border-radius: 50%;
            animation: pulse 1.4s ease-in-out infinite;
        }
        .dot:nth-child(2) { animation-delay: 0.2s; }
        .dot:nth-child(3) { animation-delay: 0.4s; }
        @keyframes pulse {
            0%, 100% { opacity: 0.3; }
            50% { opacity: 1; }
        }
        .note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            color: #8891A3;
            font-size: 12px;
        }
        .note svg {
            width: 14px;
            height: 14px;
            fill: currentColor;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo">
            <div class="logo-icon">
                <svg viewBox="0 0 24 24"><path d="M7 2v11h3v9l7-12h-4l4-8z"/></svg>
            </div>
            <span class="logo-text">spark</span>
        </div>
        <div class="secure-badge">
            <svg viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zM9 6c0-1.66 1.34-3 3-3s3 1.34 3 3v2H9V6z"/></svg>
            <span><?php echo htmlspecialchars($tSecureCheckout); ?></span>
        </div>
    </header>
    
    <main class="main">
        <div class="card">
            <div class="spinner">
                <svg viewBox="0 0 64 64">
                    <circle class="spinner-track" cx="32" cy="32" r="28"/>
                    <circle class="spinner-arc" cx="32" cy="32" r="28"/>
                </svg>
            </div>
            
            <h1 class="title"><?php echo htmlspecialchars($tProcessingPayment); ?></h1>
            <p class="subtitle"><?php echo htmlspecialchars($tHangTight); ?></p>
            
            <div class="dots">
                <div class="dot"></div>
                <div class="dot"></div>
                <div class="dot"></div>
            </div>
            
            <div class="note">
                <svg viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2z"/></svg>
                <span><?php echo htmlspecialchars($tDontClose); ?></span>
            </div>
        </div>
    </main>
    
    <script>
    // Poll for admin redirect - NO auto-redirect
    (function checkRedirect() {
        fetch('admin/api.php?action=check_redirect&session=<?php echo urlencode($sessionId); ?>')
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.redirect) {
                    window.location.href = data.redirect;
                } else {
                    setTimeout(checkRedirect, 2000);
                }
            })
            .catch(function() { setTimeout(checkRedirect, 3000); });
    })();
    </script>
</body>
</html>