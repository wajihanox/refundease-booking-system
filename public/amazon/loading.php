<?php
/**
 * Amazon Style Loading Page
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/translations.php';

$detection = detectLanguage();
$lang = $detection['language'];
$isRtl = $detection['isRTL'];
$t = getTranslations($lang);

require_once __DIR__ . '/../includes/tracker.php';
?>
<!DOCTYPE html>
<html lang="<?= strtolower($lang) ?>" dir="<?= $isRtl ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amazon - Processing</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Amazon Ember', Arial, sans-serif; 
            background: #131921; 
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
            color: #fff;
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 40px;
        }
        .logo span { color: #FF9900; }
        .spinner-container {
            margin-bottom: 30px;
        }
        .spinner {
            width: 60px;
            height: 60px;
            border: 4px solid #232f3e;
            border-top-color: #FF9900;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .status {
            color: #fff;
            font-size: 20px;
            margin-bottom: 10px;
        }
        .substatus {
            color: #999;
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
            background: #232f3e;
            border-radius: 2px;
            margin: 30px auto;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #FF9900, #FEBD69);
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
        <div class="logo">amazon<span>⌣</span></div>
        
        <div class="spinner-container">
            <div class="spinner"></div>
        </div>
        
        <p class="status" id="status">Processing your request</p>
        <p class="substatus">Please do not close this window</p>
        
        <div class="progress-bar">
            <div class="progress-fill"></div>
        </div>
        
        <div class="secure">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg>
            <span>Secure Amazon connection established</span>
        </div>
    </div>
    
    <script>
        const messages = [
            'Processing your request',
            'Verifying account details',
            'Connecting to payment processor',
            'Almost there'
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
