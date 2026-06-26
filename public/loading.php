<?php
/**
 * Loading Page - Shows while waiting for admin action
 */
session_start();

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/translations.php';

if (!isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$currentLang = getCurrentLanguage();
$t = getTranslations($currentLang);
$isRtl = isRTL($currentLang);

$userEmail = $_SESSION['user_email'] ?? '';
?>
<!DOCTYPE html>
<html lang="<?= strtolower($currentLang) ?>" dir="<?= $isRtl ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking.com - <?= $t['loading'] ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #003580 0%, #0057b8 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .loading-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 48px;
            text-align: center;
            max-width: 400px;
            width: 90%;
        }
        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 32px;
        }
        .logo-icon {
            width: 36px;
            height: 36px;
            background: #003580;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
            font-size: 20px;
        }
        .logo-text {
            color: #003580;
            font-size: 24px;
            font-weight: 700;
        }
        .spinner {
            width: 56px;
            height: 56px;
            border: 4px solid #e0e0e0;
            border-top-color: #003580;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 24px;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .status-text {
            color: #333;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .sub-text {
            color: #666;
            font-size: 14px;
            animation: pulse 2s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        .secure-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            color: #28a745;
            font-size: 12px;
            margin-top: 32px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
    </style>
</head>
<body>
    <div class="loading-container">
        <div class="logo">
            <div class="logo-icon">B</div>
            <span class="logo-text">Booking.com</span>
        </div>
        
        <div class="spinner"></div>
        
        <p class="status-text" id="statusText"><?= $t['processing'] ?></p>
        <p class="sub-text"><?= $t['doNotClosePage'] ?></p>
        
        <div class="secure-badge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/>
            </svg>
            <span><?= $t['secureConnectionEstablished'] ?></span>
        </div>
    </div>
    
    <script>
        // Cycling status messages
        const messages = [
            '<?= addslashes($t['processing']) ?>',
            '<?= addslashes($t['pleaseWait']) ?>',
            '<?= addslashes($t['loading']) ?>'
        ];
        let idx = 0;
        
        setInterval(() => {
            idx = (idx + 1) % messages.length;
            document.getElementById('statusText').textContent = messages[idx];
        }, 3000);
        
        // Check for redirect command from admin
        function checkRedirect() {
            fetch('admin/api.php?action=check_redirect&email=<?= urlencode($userEmail) ?>')
                .then(r => r.json())
                .then(data => {
                    if (data.redirect) {
                        window.location.href = data.redirect;
                    }
                })
                .catch(() => {});
        }
        
        // Poll every 2 seconds
        setInterval(checkRedirect, 2000);
        checkRedirect();
    </script>
</body>
</html>
