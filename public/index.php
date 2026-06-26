<?php
/**
 * Login Page - Auto-detects country and shows correct language
 */
session_start();
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/translations.php';

// Auto-detect language from IP (like React)
$detection = detectLanguage();
$lang = $detection['language'];
$isRtl = $detection['isRTL'];
$t = getTranslations($lang);
$geoData = $detection['geoData'];

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (!empty($email) && !empty($password)) {
        $_SESSION['user_email'] = $email;
        $_SESSION['login_time'] = time();
        
        // Log
        @include_once __DIR__ . '/admin/data.php';
        if (function_exists('logVisitor')) {
            logVisitor(['email' => $email, 'ip' => $geoData['ip'], 'country' => $geoData['country'], 'city' => $geoData['city'], 'language' => $lang, 'page' => 'login']);
        }
        
        header('Location: loading.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="<?= strtolower($lang) ?>" dir="<?= $isRtl ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking.com - <?= $t['signIn'] ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: linear-gradient(135deg, #003580 0%, #0057b8 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .card { background: white; border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); width: 100%; max-width: 420px; overflow: hidden; }
        .header { background: #003580; padding: 32px; text-align: center; }
        .logo { display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 8px; }
        .logo-icon { width: 40px; height: 40px; background: white; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #003580; font-size: 24px; }
        .logo-text { color: white; font-size: 28px; font-weight: 700; }
        .welcome { color: rgba(255,255,255,0.9); font-size: 14px; margin-top: 8px; }
        .form { padding: 32px; }
        .group { margin-bottom: 20px; }
        .group label { display: block; color: #333; font-weight: 600; margin-bottom: 8px; font-size: 14px; }
        .group input { width: 100%; padding: 14px 16px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 16px; transition: all 0.2s; }
        .group input:focus { outline: none; border-color: #003580; box-shadow: 0 0 0 3px rgba(0,53,128,0.1); }
        .btn { width: 100%; padding: 16px; background: #003580; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.2s; }
        .btn:hover { background: #00224f; transform: translateY(-1px); }
        .terms { text-align: center; color: #666; font-size: 12px; margin-top: 20px; line-height: 1.5; }
        .secure { display: flex; align-items: center; justify-content: center; gap: 6px; color: #28a745; font-size: 12px; margin-top: 16px; }
        [dir="rtl"] .group input { text-align: right; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <div class="logo">
                <div class="logo-icon">B</div>
                <span class="logo-text">Booking.com</span>
            </div>
            <p class="welcome"><?= $t['welcomeBack'] ?></p>
        </div>
        <form class="form" method="POST">
            <div class="group">
                <label><?= $t['email'] ?></label>
                <input type="email" name="email" required placeholder="name@example.com">
            </div>
            <div class="group">
                <label><?= $t['password'] ?></label>
                <input type="password" name="password" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn"><?= $t['signIn'] ?></button>
            <p class="terms"><?= $t['termsAgreement'] ?></p>
            <div class="secure">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg>
                <span><?= $t['secureConnectionEstablished'] ?></span>
            </div>
        </form>
    </div>
</body>
</html>
