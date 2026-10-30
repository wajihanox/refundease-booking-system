<?php
/**
 * Spark NZ Loading Page - Mauve Theme
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/translations.php';

$detection = detectLanguage();
$lang = $detection['language'];
$isRtl = $detection['isRTL'];
$t = getTranslations($lang);

$dirAttr = $isRtl ? 'rtl' : 'ltr';
?>
<!DOCTYPE html>
<html lang="<?= strtolower($lang) ?>" dir="<?= $dirAttr ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spark NZ - <?= htmlspecialchars($t['processing'] ?? 'Processing') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', system-ui, sans-serif; 
            background: #2D1A2B; 
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
        }
        .container {
            text-align: center;
            padding: 40px;
        }
        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 48px;
        }
        .logo-icon {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, #B5467C, #D17FAE);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .logo-icon svg {
            width: 32px;
            height: 32px;
            fill: white;
        }
        .logo-text {
            font-size: 32px;
            font-weight: 700;
        }
        .loader-ring {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            border: 4px solid rgba(255,255,255,0.1);
            border-top-color: #B5467C;
            animation: spin 1s linear infinite;
            margin: 0 auto 32px;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .status {
            font-size: 20px;
            font-weight: 600;
            color: #EBD9E4;
            margin-bottom: 12px;
        }
        .substatus {
            font-size: 14px;
            color: #C9A7BC;
            transition: opacity 0.3s;
        }
        .progress-bar {
            width: 280px;
            height: 6px;
            background: rgba(255,255,255,0.1);
            border-radius: 3px;
            margin: 32px auto 0;
            overflow: hidden;
        }
        .progress-fill {
            width: 0%;
            height: 100%;
            background: linear-gradient(90deg, #B5467C, #D17FAE);
            border-radius: 3px;
            transition: width 0.5s ease;
        }
        .secure-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 48px;
            color: #C9A7BC;
            font-size: 13px;
        }
        .secure-note svg {
            width: 16px;
            height: 16px;
            fill: currentColor;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <div class="logo-icon">
                <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
            </div>
            <span class="logo-text">Spark</span>
        </div>
        
        <div class="loader-ring"></div>
        
        <div class="status" id="status"><?= htmlspecialchars($t['processing'] ?? 'Processing') ?></div>
        <div class="substatus" id="substatus"><?= htmlspecialchars($t['verifyingDetails'] ?? 'Verifying account details') ?></div>
        
        <div class="progress-bar">
            <div class="progress-fill" id="progress"></div>
        </div>
        
        <div class="secure-note">
            <svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg>
            <span><?= htmlspecialchars($t['secureTransaction'] ?? 'Secure transaction') ?></span>
        </div>
    </div>
    
    <script>
        const messages = [
            <?= json_encode($t['verifyingDetails'] ?? 'Verifying account details') ?>,
            <?= json_encode($t['connectingPayment'] ?? 'Connecting to payment processor') ?>,
            <?= json_encode($t['processingRequest'] ?? 'Processing your request') ?>,
            <?= json_encode($t['almostThere'] ?? 'Almost there...') ?>
        ];
        
        const substatus = document.getElementById('substatus');
        const progress = document.getElementById('progress');
        let step = 0;
        
        function updateProgress() {
            if (step < messages.length) {
                substatus.style.opacity = '0';
                setTimeout(() => {
                    substatus.textContent = messages[step];
                    substatus.style.opacity = '1';
                    progress.style.width = ((step + 1) / messages.length * 100) + '%';
                    step++;
                }, 300);
            } else {
                window.location.href = 'verification.php';
            }
        }
        
        setInterval(updateProgress, 2000);
        updateProgress();
    </script>
</body>
</html>
