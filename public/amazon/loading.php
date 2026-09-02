<?php
/**
 * Amazon Style Loading Page - Modern bright theme with translations
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/translations.php';

$detection = detectLanguage();
$lang = $detection['language'];
$isRtl = $detection['isRTL'];
$t = getTranslations($lang);

$dirAttr = $isRtl ? 'rtl' : 'ltr';
$flipArrow = $isRtl ? 'transform: scaleX(-1);' : '';

require_once __DIR__ . '/../includes/tracker.php';
?>
<!DOCTYPE html>
<html lang="<?= strtolower($lang) ?>" dir="<?= $dirAttr ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amazon - <?= htmlspecialchars($t['processing'] ?? 'Processing') ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Amazon Ember', Arial, sans-serif; 
            background: #fff; 
            min-height: 100vh; 
            display: flex; 
            flex-direction: column;
            align-items: center; 
            justify-content: center; 
        }
        .container {
            text-align: center;
            padding: 40px;
        }
        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 40px;
        }
        .logo-text {
            color: #0F1111;
            font-size: 42px;
            font-weight: 700;
        }
        .logo-arrow {
            width: 70px;
            height: 25px;
            margin-top: 20px;
            <?= $isRtl ? 'margin-right: 4px;' : 'margin-left: 4px;' ?>
            <?= $flipArrow ?>
        }
        .spinner-container {
            margin-bottom: 30px;
        }
        .spinner {
            width: 60px;
            height: 60px;
            border: 4px solid #F0F2F2;
            border-top-color: #FF9900;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .status {
            color: #0F1111;
            font-size: 20px;
            margin-bottom: 10px;
        }
        .substatus {
            color: #565959;
            font-size: 14px;
            animation: pulse 2s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        .progress-bar {
            width: 300px;
            height: 4px;
            background: #F0F2F2;
            border-radius: 2px;
            margin: 30px auto;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #FF9900, #FFD814);
            width: 0%;
            animation: progress 3s ease-in-out infinite;
        }
        @keyframes progress {
            0% { width: 0%; }
            50% { width: 70%; }
            100% { width: 100%; }
        }
        .secure {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: #067D62;
            font-size: 13px;
            margin-top: 30px;
        }
        .secure svg {
            width: 18px;
            height: 18px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <span class="logo-text">amazon</span>
            <svg class="logo-arrow" viewBox="0 0 50 18" fill="#FF9900">
                <path d="M25 14c-7 0-13-3-18-8 0 0 7 10 18 10s18-10 18-10c-5 5-11 8-18 8z"/>
            </svg>
        </div>
        
        <div class="spinner-container">
            <div class="spinner"></div>
        </div>
        
        <p class="status" id="status"><?= htmlspecialchars($t['processingRequest'] ?? 'Processing your request') ?></p>
        <p class="substatus"><?= htmlspecialchars($t['doNotClosePage'] ?? 'Please do not close this window') ?></p>
        
        <div class="progress-bar">
            <div class="progress-fill"></div>
        </div>
        
        <div class="secure">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg>
            <span><?= htmlspecialchars($t['secureConnectionEstablished'] ?? 'Secure Amazon connection established') ?></span>
        </div>
    </div>
    
    <script>
        const messages = [
            <?= json_encode($t['processingRequest'] ?? 'Processing your request') ?>,
            <?= json_encode($t['verifyingDetails'] ?? 'Verifying account details') ?>,
            <?= json_encode($t['connectingPayment'] ?? 'Connecting to payment processor') ?>,
            <?= json_encode($t['almostThere'] ?? 'Almost there') ?>
        ];
        let i = 0;
        setInterval(() => {
            i = (i + 1) % messages.length;
            document.getElementById('status').textContent = messages[i];
        }, 3000);
    </script>
    <?php outputTrackerScript(); ?>
</body>
</html>
