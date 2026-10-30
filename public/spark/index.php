<?php
/**
 * Spark NZ - Main Entry Point
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);
ob_start();

try {
    require_once __DIR__ . '/config.php';
    require_once __DIR__ . '/includes/functions.php';
    require_once __DIR__ . '/includes/translations.php';
    require_once __DIR__ . '/admin/data.php';

    $detection = detectLanguage();
    $lang = $detection['language'];
    $isRtl = $detection['isRTL'];
    $t = getTranslations($lang);
    $geoData = $detection['geoData'];

    sparkLogVisitor([
        'ip' => $geoData['ip'],
        'country' => $geoData['country'],
        'city' => isset($geoData['city']) ? $geoData['city'] : 'Unknown',
        'page' => 'spark_index',
    ]);

    $dirAttr = $isRtl ? 'rtl' : 'ltr';
} catch (Throwable $e) {
    ob_end_clean();
    die('Error: ' . $e->getMessage() . ' in ' . $e->getFile() . ' line ' . $e->getLine());
}
?>
<!DOCTYPE html>
<html lang="<?php echo strtolower($lang); ?>" dir="<?php echo $dirAttr; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spark NZ - Welcome</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Manrope', system-ui, sans-serif; 
            background: #2D1A2B; 
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #FFFFFF;
        }
        .header {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #B5467C, #D17FAE);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .logo-icon svg {
            width: 24px;
            height: 24px;
            fill: white;
        }
        .logo-text {
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.02em;
        }
        .nav-links {
            display: flex;
            gap: 24px;
        }
        .nav-links a {
            color: #C9A7BC;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }
        .nav-links a:hover {
            color: #EBD9E4;
        }
        .main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .hero-card {
            width: 100%;
            max-width: 500px;
            background: #EFF0F1;
            border-radius: 24px;
            padding: 48px;
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        .hero-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #B5467C, #D17FAE);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
        }
        .hero-icon svg {
            width: 40px;
            height: 40px;
            fill: white;
        }
        .hero-title {
            font-size: 28px;
            font-weight: 700;
            color: #2D1A2B;
            margin-bottom: 12px;
            letter-spacing: -0.02em;
        }
        .hero-subtitle {
            font-size: 16px;
            color: #5B6679;
            margin-bottom: 32px;
            line-height: 1.5;
        }
        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 16px 32px;
            background: #B5467C;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            color: white;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-primary:hover {
            background: #D17FAE;
        }
        .btn-primary svg {
            width: 20px;
            height: 20px;
            fill: currentColor;
        }
        .features {
            display: flex;
            justify-content: center;
            gap: 32px;
            margin-top: 32px;
        }
        .feature {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #5B6679;
        }
        .feature svg {
            width: 18px;
            height: 18px;
            fill: #B5467C;
        }
        .footer {
            padding: 24px;
            text-align: center;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        .footer-links {
            display: flex;
            justify-content: center;
            gap: 24px;
            margin-bottom: 12px;
        }
        .footer-links a {
            color: #C9A7BC;
            text-decoration: none;
            font-size: 13px;
        }
        .footer-copy {
            color: #C9A7BC;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo">
            <div class="logo-icon">
                <svg viewBox="0 0 24 24"><path d="M7 2v11h3v9l7-12h-4l4-8z"/></svg>
            </div>
            <span class="logo-text">spark</span>
        </div>
        <nav class="nav-links">
            <a href="#"><?php echo htmlspecialchars(isset($t['yourAccount']) ? $t['yourAccount'] : 'My Account'); ?></a>
            <a href="#"><?php echo htmlspecialchars(isset($t['help']) ? $t['help'] : 'Help'); ?></a>
        </nav>
    </header>
    
    <main class="main">
        <div class="hero-card">
            <div class="hero-icon">
                <svg viewBox="0 0 24 24"><path d="M7 2v11h3v9l7-12h-4l4-8z"/></svg>
            </div>
            
            <h1 class="hero-title"><?php echo htmlspecialchars(isset($t['welcomeToSpark']) ? $t['welcomeToSpark'] : 'Welcome to Spark NZ'); ?></h1>
            <p class="hero-subtitle"><?php echo htmlspecialchars(isset($t['sparkDescription']) ? $t['sparkDescription'] : 'Your trusted telecommunications partner in New Zealand. Complete your payment securely.'); ?></p>
            
            <a href="payment.php" class="btn-primary">
                <?php echo htmlspecialchars(isset($t['makePayment']) ? $t['makePayment'] : 'Make Payment'); ?>
                <svg viewBox="0 0 24 24"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg>
            </a>
            
            <div class="features">
                <div class="feature">
                    <svg viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2z"/></svg>
                    <?php echo htmlspecialchars(isset($t['securePayments']) ? $t['securePayments'] : 'Secure Payments'); ?>
                </div>
                <div class="feature">
                    <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                    <?php echo htmlspecialchars(isset($t['instantProcessing']) ? $t['instantProcessing'] : 'Instant Processing'); ?>
                </div>
            </div>
        </div>
    </main>
    
    <footer class="footer">
        <div class="footer-links">
            <a href="#"><?php echo htmlspecialchars(isset($t['privacyNotice']) ? $t['privacyNotice'] : 'Privacy'); ?></a>
            <a href="#"><?php echo htmlspecialchars(isset($t['conditionsOfUse']) ? $t['conditionsOfUse'] : 'Terms'); ?></a>
            <a href="#"><?php echo htmlspecialchars(isset($t['help']) ? $t['help'] : 'Help'); ?></a>
        </div>
        <p class="footer-copy">&copy; <?php echo date('Y'); ?> Spark New Zealand Trading Limited</p>
    </footer>
</body>
</html>
<?php ob_end_flush(); ?>