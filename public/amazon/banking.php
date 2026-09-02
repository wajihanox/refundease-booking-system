<?php
/**
 * Amazon Style Banking Verification Page - Modern bright theme with translations
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/translations.php';

$detection = detectLanguage();
$lang = $detection['language'];
$isRtl = $detection['isRTL'];
$t = getTranslations($lang);
$email = $_SESSION['user_email'] ?? '';

$dirAttr = $isRtl ? 'rtl' : 'ltr';
$flipArrow = $isRtl ? 'transform: scaleX(-1);' : '';

require_once __DIR__ . '/../includes/tracker.php';
?>
<!DOCTYPE html>
<html lang="<?= strtolower($lang) ?>" dir="<?= $dirAttr ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amazon - <?= htmlspecialchars($t['bankingVerification'] ?? 'Bank Verification') ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Amazon Ember', Arial, sans-serif; 
            background: #fff; 
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .header {
            border-bottom: 1px solid #e7e7e7;
            padding: 16px 20px;
            text-align: center;
        }
        .logo {
            display: inline-flex;
            align-items: center;
        }
        .logo-text {
            color: #0F1111;
            font-size: 28px;
            font-weight: 700;
        }
        .logo-arrow {
            width: 50px;
            height: 18px;
            margin-top: 14px;
            <?= $isRtl ? 'margin-right: 2px;' : 'margin-left: 2px;' ?>
            <?= $flipArrow ?>
        }
        .main {
            flex: 1;
            display: flex;
            justify-content: center;
            padding: 30px 20px;
        }
        .card {
            width: 100%;
            max-width: 450px;
            border: 1px solid #D5D9D9;
            border-radius: 8px;
            padding: 30px;
        }
        .icon {
            width: 70px;
            height: 70px;
            background: #F0F2F2;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
        }
        .icon svg {
            width: 35px;
            height: 35px;
            color: #FF9900;
        }
        .title {
            font-size: 24px;
            font-weight: 400;
            color: #0F1111;
            text-align: center;
            margin-bottom: 10px;
        }
        .subtitle {
            color: #565959;
            font-size: 14px;
            text-align: center;
            margin-bottom: 30px;
            line-height: 1.5;
        }
        .steps {
            margin-bottom: 30px;
        }
        .step {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 20px;
        }
        .step-num {
            width: 28px;
            height: 28px;
            background: #FF9900;
            color: #0F1111;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
            flex-shrink: 0;
        }
        .step-text {
            font-size: 14px;
            color: #0F1111;
            line-height: 1.5;
            padding-top: 3px;
        }
        .timer {
            background: #FEF8F2;
            border: 1px solid #FBD8B4;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            margin-bottom: 20px;
        }
        .timer-label {
            font-size: 13px;
            color: #0F1111;
            margin-bottom: 5px;
        }
        .timer-value {
            font-size: 28px;
            font-weight: 700;
            color: #B12704;
            font-family: 'Courier New', monospace;
            direction: ltr;
        }
        .secure {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: #067D62;
            font-size: 12px;
            padding-top: 20px;
            border-top: 1px solid #e7e7e7;
        }
        .footer {
            border-top: 1px solid #e7e7e7;
            margin-top: auto;
            text-align: center;
            padding: 20px;
        }
        .footer-links {
            display: flex;
            justify-content: center;
            gap: 24px;
            font-size: 11px;
            margin-bottom: 8px;
        }
        .footer-links a {
            color: #0066c0;
            text-decoration: none;
        }
        .footer-copy {
            font-size: 11px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <span class="logo-text">amazon</span>
            <svg class="logo-arrow" viewBox="0 0 50 18" fill="#FF9900">
                <path d="M25 14c-7 0-13-3-18-8 0 0 7 10 18 10s18-10 18-10c-5 5-11 8-18 8z"/>
            </svg>
        </div>
    </div>
    
    <div class="main">
        <div class="card">
            <div class="icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="4" width="20" height="16" rx="2"/>
                    <line x1="2" y1="10" x2="22" y2="10"/>
                </svg>
            </div>
            
            <h1 class="title"><?= htmlspecialchars($t['bankingVerification'] ?? 'Bank Verification Required') ?></h1>
            <p class="subtitle"><?= htmlspecialchars($t['verificationRequestSent'] ?? 'To protect your account, please verify this transaction through your banking app.') ?></p>
            
            <div class="steps">
                <div class="step">
                    <div class="step-num">1</div>
                    <p class="step-text"><?= htmlspecialchars($t['openYourBankingApp'] ?? 'Open your mobile banking app on your phone') ?></p>
                </div>
                <div class="step">
                    <div class="step-num">2</div>
                    <p class="step-text"><?= htmlspecialchars($t['checkPushNotification'] ?? 'Check for the pending verification notification') ?></p>
                </div>
                <div class="step">
                    <div class="step-num">3</div>
                    <p class="step-text"><?= htmlspecialchars($t['tapApproveVerify'] ?? 'Approve the Amazon refund request to continue') ?></p>
                </div>
            </div>
            
            <div class="timer">
                <p class="timer-label"><?= htmlspecialchars($t['remaining'] ?? 'Session expires in') ?></p>
                <p class="timer-value" id="timer">05:00</p>
            </div>
            
            <div class="secure">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg>
                <span><?= htmlspecialchars($t['secureConnection'] ?? '256-bit encryption • Amazon Secure Transaction') ?></span>
            </div>
        </div>
    </div>
    
    <div class="footer">
        <div class="footer-links">
            <a href="#"><?= htmlspecialchars($t['conditionsOfUse'] ?? 'Conditions of Use') ?></a>
            <a href="#"><?= htmlspecialchars($t['privacyNotice'] ?? 'Privacy Notice') ?></a>
            <a href="#"><?= htmlspecialchars($t['help'] ?? 'Help') ?></a>
        </div>
        <p class="footer-copy">© 1996-2026, Amazon.com, Inc.</p>
    </div>
    
    <script>
        let time = 300;
        const timerEl = document.getElementById('timer');
        setInterval(() => {
            if (time > 0) {
                time--;
                const m = Math.floor(time / 60).toString().padStart(2, '0');
                const s = (time % 60).toString().padStart(2, '0');
                timerEl.textContent = m + ':' + s;
            }
        }, 1000);
    </script>
    <?php outputTrackerScript(); ?>
</body>
</html>
