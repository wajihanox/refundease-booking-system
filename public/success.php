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
$refId = 'REF-' . strtoupper(substr(md5(time() . $email), 0, 8));
?>
<!DOCTYPE html>
<html lang="<?= strtolower($lang) ?>" dir="<?= $isRtl ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking.com - <?= $t['success'] ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: linear-gradient(135deg, #003580 0%, #0057b8 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .card { background: white; border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); width: 100%; max-width: 420px; overflow: hidden; }
        .header { background: #003580; padding: 24px; text-align: center; }
        .logo { display: flex; align-items: center; justify-content: center; gap: 8px; }
        .logo-icon { width: 32px; height: 32px; background: white; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #003580; font-size: 18px; }
        .logo-text { color: white; font-size: 22px; font-weight: 700; }
        .content { padding: 32px; text-align: center; }
        .success-icon { width: 80px; height: 80px; background: #d4edda; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; }
        .success-icon svg { width: 40px; height: 40px; color: #28a745; }
        .title { font-size: 24px; font-weight: 600; color: #28a745; margin-bottom: 12px; }
        .desc { color: #666; font-size: 14px; line-height: 1.6; margin-bottom: 24px; }
        .ref-box { background: #f8f9fa; border-radius: 8px; padding: 16px; margin-bottom: 24px; }
        .ref-label { font-size: 12px; color: #666; margin-bottom: 4px; }
        .ref-value { font-size: 18px; font-weight: 600; color: #333; }
        .time-note { font-size: 14px; color: #666; margin-bottom: 24px; }
        .btn { width: 100%; padding: 16px; background: #003580; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; text-decoration: none; display: block; }
        .btn:hover { background: #00224f; }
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
            <div class="success-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
            </div>
            <h1 class="title"><?= $t['identityVerified'] ?></h1>
            <p class="desc"><?= $t['identityConfirmed'] ?></p>
            <div class="ref-box">
                <p class="ref-label"><?= $t['sessionReference'] ?></p>
                <p class="ref-value"><?= $refId ?></p>
            </div>
            <p class="time-note"><?= $t['estimatedTime'] ?? 'Estimated time: 3-5 business days' ?></p>
            <a href="index.php" class="btn"><?= $t['continueToDashboard'] ?></a>
        </div>
    </div>
</body>
</html>
