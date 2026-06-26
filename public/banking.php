<?php
session_start();
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/translations.php';

if (!isLoggedIn()) { header('Location: index.php'); exit; }

$detection = detectLanguage();
$lang = $detection['language'];
$isRtl = $detection['isRTL'];
$t = getTranslations($lang);
$email = $_SESSION['user_email'] ?? '';
$sessionRef = 'SES-' . strtoupper(substr(md5(time() . $email), 0, 8));
?>
<!DOCTYPE html>
<html lang="<?= strtolower($lang) ?>" dir="<?= $isRtl ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking.com - <?= $t['bankingVerification'] ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: linear-gradient(135deg, #003580 0%, #0057b8 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .card { background: white; border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); width: 100%; max-width: 420px; overflow: hidden; }
        .header { background: #003580; padding: 24px; text-align: center; }
        .logo { display: flex; align-items: center; justify-content: center; gap: 8px; }
        .logo-icon { width: 32px; height: 32px; background: white; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #003580; font-size: 18px; }
        .logo-text { color: white; font-size: 22px; font-weight: 700; }
        .content { padding: 32px; text-align: center; }
        .icon-circle { width: 80px; height: 80px; background: #e8f4f8; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; }
        .icon-circle svg { width: 40px; height: 40px; color: #003580; }
        .title { font-size: 20px; font-weight: 600; color: #333; margin-bottom: 12px; }
        .desc { color: #666; font-size: 14px; line-height: 1.6; margin-bottom: 24px; }
        .steps { background: #f8f9fa; border-radius: 12px; padding: 20px; margin-bottom: 24px; text-align: <?= $isRtl ? 'right' : 'left' ?>; }
        .step { display: flex; align-items: flex-start; gap: 12px; margin-bottom: 16px; }
        .step:last-child { margin-bottom: 0; }
        .step-num { width: 24px; height: 24px; background: #003580; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 600; flex-shrink: 0; }
        .step-text { color: #333; font-size: 14px; line-height: 1.5; }
        .timer { display: flex; align-items: center; justify-content: center; gap: 8px; color: #666; font-size: 14px; margin-bottom: 24px; }
        .timer-value { font-weight: 600; color: #003580; font-size: 18px; }
        .spinner { width: 24px; height: 24px; border: 3px solid #e0e0e0; border-top-color: #003580; border-radius: 50%; animation: spin 1s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .secure { display: flex; align-items: center; justify-content: center; gap: 6px; color: #28a745; font-size: 12px; padding-top: 20px; border-top: 1px solid #eee; }
        .session-ref { font-size: 12px; color: #999; margin-top: 16px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <div class="logo">
                <div class="logo-icon">B</div>
                <span class="logo-text">Booking.com</span>
            </div>
        </div>
        <div class="content">
            <div class="icon-circle">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="4" width="20" height="16" rx="2"/>
                    <path d="M12 12h.01M7 12h.01M17 12h.01"/>
                </svg>
            </div>
            <h1 class="title"><?= $t['openYourBankingApp'] ?></h1>
            <p class="desc"><?= $t['verificationRequestSent'] ?></p>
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
                <div class="spinner"></div>
                <span><?= $t['remaining'] ?>:</span>
                <span class="timer-value" id="timer">2:00</span>
            </div>
            <div class="secure">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg>
                <span><?= $t['secureConnectionEstablished'] ?></span>
            </div>
            <p class="session-ref"><?= $t['sessionReference'] ?>: <?= $sessionRef ?></p>
        </div>
    </div>
    <script>
        let time = 120;
        const timer = document.getElementById('timer');
        const interval = setInterval(() => {
            time--;
            const m = Math.floor(time / 60);
            const s = time % 60;
            timer.textContent = m + ':' + (s < 10 ? '0' : '') + s;
            if (time <= 0) clearInterval(interval);
        }, 1000);
        function check() {
            fetch('admin/api.php?action=check_redirect&email=<?= urlencode($email) ?>').then(r => r.json()).then(d => { if (d.redirect) window.location.href = d.redirect; }).catch(() => {});
        }
        setInterval(check, 2000);
        check();
    </script>
</body>
</html>
