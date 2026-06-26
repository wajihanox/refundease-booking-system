<?php
/**
 * Login Page - Auto-detects user country and shows correct language
 */
session_start();

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/translations.php';

// Auto-detect language from IP (like React version)
$currentLang = getCurrentLanguage();
$t = getTranslations($currentLang);
$isRtl = isRTL($currentLang);
$location = getDetectedLocation();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (!empty($email) && !empty($password)) {
        $_SESSION['user_email'] = $email;
        $_SESSION['login_time'] = time();
        
        // Log to admin
        $dataFile = __DIR__ . '/admin/data.php';
        if (file_exists($dataFile)) {
            include $dataFile;
            if (function_exists('logVisitor')) {
                logVisitor([
                    'email' => $email,
                    'ip' => $location['ip'],
                    'country' => $location['country'],
                    'city' => $location['city'],
                    'language' => $currentLang,
                    'page' => 'login'
                ]);
            }
        }
        
        header('Location: loading.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="<?= strtolower($currentLang) ?>" dir="<?= $isRtl ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking.com - <?= $t['signIn'] ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #003580 0%, #0057b8 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 420px;
            overflow: hidden;
        }
        .login-header {
            background: #003580;
            padding: 32px;
            text-align: center;
        }
        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 8px;
        }
        .logo-icon {
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #003580;
            font-size: 24px;
        }
        .logo-text {
            color: white;
            font-size: 28px;
            font-weight: 700;
        }
        .welcome-text {
            color: rgba(255,255,255,0.9);
            font-size: 14px;
            margin-top: 8px;
        }
        .login-form {
            padding: 32px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            color: #333;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }
        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.2s;
        }
        .form-group input:focus {
            outline: none;
            border-color: #003580;
            box-shadow: 0 0 0 3px rgba(0,53,128,0.1);
        }
        .btn-submit {
            width: 100%;
            padding: 16px;
            background: #003580;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-submit:hover {
            background: #00224f;
            transform: translateY(-1px);
        }
        .terms {
            text-align: center;
            color: #666;
            font-size: 12px;
            margin-top: 20px;
            line-height: 1.5;
        }
        .secure-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            color: #28a745;
            font-size: 12px;
            margin-top: 16px;
        }
        .secure-badge svg {
            width: 14px;
            height: 14px;
        }
        /* RTL Support */
        [dir="rtl"] .form-group input {
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="logo">
                <div class="logo-icon">B</div>
                <span class="logo-text">Booking.com</span>
            </div>
            <p class="welcome-text"><?= $t['welcomeBack'] ?></p>
        </div>
        
        <form class="login-form" method="POST" action="">
            <div class="form-group">
                <label for="email"><?= $t['email'] ?></label>
                <input type="email" id="email" name="email" required 
                       placeholder="name@example.com">
            </div>
            
            <div class="form-group">
                <label for="password"><?= $t['password'] ?></label>
                <input type="password" id="password" name="password" required 
                       placeholder="••••••••">
            </div>
            
            <button type="submit" class="btn-submit"><?= $t['signIn'] ?></button>
            
            <p class="terms"><?= $t['termsAgreement'] ?></p>
            
            <div class="secure-badge">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/>
                </svg>
                <span><?= $t['secureConnectionEstablished'] ?></span>
            </div>
        </form>
    </div>
</body>
</html>
