<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/translations.php';

// Detect language first
$detection = detectLanguage();
$lang = $detection['language'];
$isRtl = $detection['isRTL'];
$t = getTranslations($lang);

// Include tracker AFTER session data is set
require_once __DIR__ . '/includes/tracker.php';

$sessionRef = 'REF' . strtoupper(substr(md5(time()), 0, 8));
?>
<!DOCTYPE html>
<html lang="<?= strtolower($lang) ?>" dir="<?= $isRtl ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking.com - <?= $t['success'] ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f5f5f5; min-height: 100vh; }
        .header { background: #003580; padding: 16px 24px; display: flex; align-items: center; gap: 8px; }
        .logo-icon { width: 32px; height: 32px; background: white; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #003580; font-size: 18px; }
        .logo-text { color: white; font-size: 22px; font-weight: 700; }
        .container { max-width: 450px; margin: 48px auto; padding: 0 20px; }
        .card { background: white; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); padding: 32px; text-align: center; }
        .icon { width: 80px; height: 80px; background: #d4edda; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; }
        .icon svg { width: 40px; height: 40px; color: #28a745; }
        .title { font-size: 24px; font-weight: 600; color: #28a745; margin-bottom: 8px; }
        .subtitle { color: #666; font-size: 14px; margin-bottom: 24px; }
        .ref-box { background: #f8f9fa; border-radius: 8px; padding: 16px; margin-bottom: 24px; }
        .ref-label { font-size: 12px; color: #666; margin-bottom: 4px; }
        .ref-value { font-size: 18px; font-weight: 600; color: #333; font-family: monospace; }
        .info { background: #e8f4f8; border-radius: 8px; padding: 16px; margin-bottom: 24px; }
        .info-text { color: #0c5460; font-size: 14px; }
        .btn { width: 100%; padding: 14px; background: #003580; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; text-decoration: none; display: block; }
        .btn:hover { background: #00224f; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo-icon">B</div>
        <span class="logo-text">Booking.com</span>
    </div>
    <div class="container">
        <div class="card">
            <div class="icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <h1 class="title"><?= $t['identityVerified'] ?></h1>
            <p class="subtitle"><?= $t['identityConfirmed'] ?></p>
            <div class="ref-box">
                <p class="ref-label"><?= $t['sessionReference'] ?></p>
                <p class="ref-value"><?= $sessionRef ?></p>
            </div>
            <div class="info">
                <p class="info-text"><?= $t['estimatedTime'] ?></p>
            </div>
            <a href="index.php" class="btn"><?= $t['continueToDashboard'] ?></a>
        </div>
    </div>
    <?php outputTrackerScript(); ?>
</body>
</html>
