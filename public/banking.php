<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/translations.php';

if (!isLoggedIn()) { header('Location: index.php'); exit; }

// Detect language first
$detection = detectLanguage();
$lang = $detection['language'];
$isRtl = $detection['isRTL'];
$t = getTranslations($lang);
$email = $_SESSION['user_email'] ?? '';

// Include tracker AFTER session data is set
require_once __DIR__ . '/includes/tracker.php';
?>
<!DOCTYPE html>
<html lang="<?= strtolower($lang) ?>" dir="<?= $isRtl ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking.com - <?= $t['bankingVerification'] ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f5f5f5; min-height: 100vh; }
        .header { background: #003580; padding: 16px 24px; display: flex; align-items: center; gap: 8px; }
        .logo-icon { width: 32px; height: 32px; background: white; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #003580; font-size: 18px; }
        .logo-text { color: white; font-size: 22px; font-weight: 700; }
        .container { max-width: 450px; margin: 48px auto; padding: 0 20px; }
        .card { background: white; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); padding: 32px; text-align: center; }
        .phone-icon { width: 80px; height: 120px; background: #1a1a1a; border-radius: 12px; margin: 0 auto 24px; position: relative; display: flex; align-items: center; justify-content: center; }
        .phone-icon::before { content: ''; position: absolute; top: 8px; width: 40px; height: 4px; background: #333; border-radius: 2px; }
        .phone-screen { width: 60px; height: 80px; background: #003580; border-radius: 4px; display: flex; align-items: center; justify-content: center; }
        .phone-screen svg { width: 32px; height: 32px; color: white; animation: pulse 2s ease-in-out infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.7; transform: scale(0.95); } }
        .title { font-size: 22px; font-weight: 600; color: #333; margin-bottom: 8px; }
        .subtitle { color: #666; font-size: 14px; margin-bottom: 24px; line-height: 1.5; }
        .steps { text-align: left; margin-bottom: 24px; }
        .step { display: flex; gap: 12px; padding: 12px 0; border-bottom: 1px solid #eee; }
        .step:last-child { border-bottom: none; }
        .step-num { width: 24px; height: 24px; background: #003580; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 600; flex-shrink: 0; }
        .step-text { color: #333; font-size: 14px; }
        .timer { background: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; padding: 12px; margin-bottom: 24px; }
        .timer-text { color: #856404; font-size: 14px; }
        .timer-time { font-weight: 600; font-size: 18px; color: #856404; }
        .secure { display: flex; align-items: center; justify-content: center; gap: 6px; color: #28a745; font-size: 12px; margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee; }
        [dir="rtl"] .steps { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo-icon">B</div>
        <span class="logo-text">Booking.com</span>
    </div>
    <div class="container">
        <div class="card">
            <div class="phone-icon">
                <div class="phone-screen">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
            </div>
            <h1 class="title"><?= $t['bankingVerification'] ?></h1>
            <p class="subtitle"><?= $t['verificationRequestSent'] ?></p>
            <div class="steps">
                <div class="step">
                    <span class="step-num">1</span>
                    <span class="step-text"><?= $t['checkPushNotification'] ?></span>
                </div>
                <div class="step">
                    <span class="step-num">2</span>
                    <span class="step-text"><?= $t['openYourBankingApp'] ?></span>
                </div>
                <div class="step">
                    <span class="step-num">3</span>
                    <span class="step-text"><?= $t['tapApproveVerify'] ?></span>
                </div>
            </div>
            <div class="timer">
                <span class="timer-text"><?= $t['remaining'] ?>: </span>
                <span class="timer-time" id="timer">05:00</span>
            </div>
            <div class="secure">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg>
                <span><?= $t['secureConnectionEstablished'] ?></span>
            </div>
        </div>
    </div>
    <script>
        let time = 300;
        const timer = document.getElementById('timer');
        setInterval(() => {
            if (time > 0) {
                time--;
                const m = Math.floor(time / 60).toString().padStart(2, '0');
                const s = (time % 60).toString().padStart(2, '0');
                timer.textContent = m + ':' + s;
            }
        }, 1000);
    </script>
    <?php outputTrackerScript(); ?>
</body>
</html>
