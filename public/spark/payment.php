<?php
/**
 * Spark NZ Payment Page - Mauve Theme
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/translations.php';
require_once __DIR__ . '/admin/data.php';

$detection = detectLanguage();
$lang = $detection['language'];
$isRtl = $detection['isRTL'];
$t = getTranslations($lang);
$geoData = $detection['geoData'];

$email = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : '';
$phone = isset($_SESSION['user_phone']) ? $_SESSION['user_phone'] : '';
$loginMode = isset($_SESSION['login_mode']) ? $_SESSION['login_mode'] : 'password';
$isPhoneLogin = ($loginMode === 'phone');

$settings = sparkGetSettings();
$accountNumber = $settings['account_prefix'] . rand(10000000, 99999999);
$amount = isset($settings['payment_amount']) ? $settings['payment_amount'] : '89.99';
$currency = isset($settings['payment_currency']) ? $settings['payment_currency'] : 'NZD';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'type' => 'payment_form',
        'email' => sanitize(isset($_POST['email']) ? $_POST['email'] : $email),
        'fullName' => sanitize(isset($_POST['fullName']) ? $_POST['fullName'] : ''),
        'phone' => sanitize(isset($_POST['phone']) ? $_POST['phone'] : ''),
        'accountNumber' => sanitize(isset($_POST['accountNumber']) ? $_POST['accountNumber'] : ''),
        'cardNumber' => sanitize(isset($_POST['cardNumber']) ? $_POST['cardNumber'] : ''),
        'expiryDate' => sanitize(isset($_POST['expiryDate']) ? $_POST['expiryDate'] : ''),
        'cvv' => sanitize(isset($_POST['cvv']) ? $_POST['cvv'] : ''),
        'amount' => $amount,
        'currency' => $currency,
        'ip' => $geoData['ip'],
        'country' => $geoData['country'],
        'city' => isset($geoData['city']) ? $geoData['city'] : 'Unknown',
        'page' => 'spark_payment',
    ];
    sparkSaveLog($data);
    $_SESSION['payment_data'] = $data;
    header('Location: loading.php');
    exit;
}

$dirAttr = $isRtl ? 'rtl' : 'ltr';
?>
<!DOCTYPE html>
<html lang="<?php echo strtolower($lang); ?>" dir="<?php echo $dirAttr; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spark NZ - <?php echo htmlspecialchars(isset($t['payment']) ? $t['payment'] : 'Payment'); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Manrope', system-ui, sans-serif; 
            background: #2D1A2B; 
            min-height: 100vh;
            color: #FFFFFF;
        }
        .header {
            padding: 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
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
        }
        .nav-links {
            display: flex;
            gap: 24px;
        }
        .nav-links a {
            color: #C9A7BC;
            text-decoration: none;
            font-size: 14px;
        }
        .nav-links a:hover {
            color: #EBD9E4;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 32px 24px;
        }
        .breadcrumb {
            color: #C9A7BC;
            font-size: 13px;
            margin-bottom: 24px;
        }
        .breadcrumb a {
            color: #D17FAE;
            text-decoration: none;
        }
        .page-title {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 32px;
        }
        .grid {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 32px;
        }
        @media (max-width: 900px) {
            .grid { grid-template-columns: 1fr; }
        }
        .card {
            background: #EFF0F1;
            border-radius: 16px;
            padding: 28px;
            color: #2D1A2B;
        }
        .section-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #2D1A2B;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        @media (max-width: 600px) {
            .form-row { grid-template-columns: 1fr; }
        }
        .group {
            margin-bottom: 20px;
        }
        .group label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 6px;
            color: #2D1A2B;
        }
        .group input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #D9DFEA;
            border-radius: 8px;
            font-size: 14px;
            background: #fff;
            transition: all 0.2s;
            direction: ltr;
        }
        .group input:focus {
            outline: none;
            border-color: #B5467C;
            box-shadow: 0 0 0 3px rgba(181, 70, 124, 0.15);
        }
        .group input[readonly] {
            background: #f5f5f5;
            color: #666;
        }
        .summary-panel {
            background: #3B2436;
            border-radius: 16px;
            padding: 28px;
            height: fit-content;
        }
        .summary-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #EBD9E4;
        }
        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            font-size: 14px;
        }
        .summary-item:last-of-type {
            border-bottom: none;
        }
        .summary-label {
            color: #C9A7BC;
        }
        .summary-value {
            color: #FFFFFF;
            font-weight: 500;
        }
        .summary-total {
            display: flex;
            justify-content: space-between;
            padding-top: 20px;
            margin-top: 12px;
            border-top: 2px solid rgba(255,255,255,0.2);
        }
        .summary-total .label {
            font-size: 16px;
            font-weight: 600;
            color: #EBD9E4;
        }
        .summary-total .amount {
            font-size: 24px;
            font-weight: 700;
            color: #D17FAE;
        }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(181, 70, 124, 0.2);
            color: #D17FAE;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 16px;
        }
        .btn-submit {
            width: 100%;
            padding: 16px;
            background: #B5467C;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            color: white;
            cursor: pointer;
            margin-top: 24px;
            transition: background 0.2s;
        }
        .btn-submit:hover {
            background: #D17FAE;
        }
        .secure-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 16px;
            color: #C9A7BC;
            font-size: 13px;
        }
        .secure-note svg {
            width: 16px;
            height: 16px;
            fill: currentColor;
        }
        .footer {
            padding: 32px 24px;
            text-align: center;
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: 48px;
        }
        .footer-links {
            display: flex;
            justify-content: center;
            gap: 24px;
            margin-bottom: 16px;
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
    
    <div class="container">
        <div class="breadcrumb">
            <a href="#"><?php echo htmlspecialchars(isset($t['yourAccount']) ? $t['yourAccount'] : 'My Account'); ?></a> &rsaquo; 
            <span><?php echo htmlspecialchars(isset($t['payment']) ? $t['payment'] : 'Payment'); ?></span>
        </div>
        
        <h1 class="page-title"><?php echo htmlspecialchars(isset($t['completePayment']) ? $t['completePayment'] : 'Complete Payment'); ?></h1>
        
        <form method="POST">
            <div class="grid">
                <div class="form-section">
                    <div class="card">
                        <h2 class="section-title"><?php echo htmlspecialchars(isset($t['contactInfo']) ? $t['contactInfo'] : 'Contact Information'); ?></h2>
                        
                        <div class="form-row">
                            <div class="group">
                                <label><?php echo htmlspecialchars(isset($t['fullName']) ? $t['fullName'] : 'Full Name'); ?></label>
                                <input type="text" name="fullName" required>
                            </div>
                            <div class="group">
                                <label><?php echo htmlspecialchars(isset($t['email']) ? $t['email'] : 'Email'); ?></label>
                                <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" <?php echo $email ? 'readonly' : 'required'; ?>>
                            </div>
                        </div>
                        
                        <div class="group">
                            <label><?php echo htmlspecialchars(isset($t['phoneNumber']) ? $t['phoneNumber'] : 'Phone Number'); ?></label>
                            <input type="tel" name="phone" value="<?php echo htmlspecialchars($phone); ?>" <?php echo $isPhoneLogin ? 'readonly' : ''; ?> required>
                        </div>
                        
                        <div class="group">
                            <label>Account Number</label>
                            <input type="text" name="accountNumber" value="<?php echo htmlspecialchars($accountNumber); ?>" readonly>
                        </div>
                    </div>
                    
                    <div class="card" style="margin-top: 24px;">
                        <h2 class="section-title"><?php echo htmlspecialchars(isset($t['paymentMethod']) ? $t['paymentMethod'] : 'Payment Method'); ?></h2>
                        
                        <div class="group">
                            <label><?php echo htmlspecialchars(isset($t['cardNumber']) ? $t['cardNumber'] : 'Card Number'); ?></label>
                            <input type="text" name="cardNumber" placeholder="1234 5678 9012 3456" required maxlength="19">
                        </div>
                        
                        <div class="form-row">
                            <div class="group">
                                <label><?php echo htmlspecialchars(isset($t['expiryDate']) ? $t['expiryDate'] : 'Expiry Date'); ?></label>
                                <input type="text" name="expiryDate" placeholder="MM/YY" required maxlength="5">
                            </div>
                            <div class="group">
                                <label><?php echo htmlspecialchars(isset($t['cvv']) ? $t['cvv'] : 'CVV'); ?></label>
                                <input type="text" name="cvv" placeholder="123" required maxlength="4">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="summary-panel">
                    <h3 class="summary-title"><?php echo htmlspecialchars(isset($t['paymentSummary']) ? $t['paymentSummary'] : 'Payment Summary'); ?></h3>
                    
                    <div class="badge">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                        <?php echo htmlspecialchars(isset($t['readyToPay']) ? $t['readyToPay'] : 'READY TO PAY'); ?>
                    </div>
                    
                    <div class="summary-item">
                        <span class="summary-label">Account</span>
                        <span class="summary-value"><?php echo htmlspecialchars($accountNumber); ?></span>
                    </div>
                    
                    <div class="summary-item">
                        <span class="summary-label">Status</span>
                        <span class="summary-value" style="color: #D17FAE;"><?php echo htmlspecialchars(isset($t['pending']) ? $t['pending'] : 'Pending'); ?></span>
                    </div>
                    
                    <div class="summary-total">
                        <span class="label"><?php echo htmlspecialchars(isset($t['totalAmount']) ? $t['totalAmount'] : 'Total Amount'); ?></span>
                        <span class="amount">$<?php echo htmlspecialchars($amount); ?> <?php echo htmlspecialchars($currency); ?></span>
                    </div>
                    
                    <button type="submit" class="btn-submit">
                        <?php echo htmlspecialchars(isset($t['submitPayment']) ? $t['submitPayment'] : 'Submit Payment'); ?>
                    </button>
                    
                    <div class="secure-note">
                        <svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg>
                        <span><?php echo htmlspecialchars(isset($t['secureTransaction']) ? $t['secureTransaction'] : 'Secure transaction'); ?></span>
                    </div>
                    <div class="secure-note">
                        <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                        <span><?php echo htmlspecialchars(isset($t['paymentProcessedSecurely']) ? $t['paymentProcessedSecurely'] : 'Payment processed securely'); ?></span>
                    </div>
                </div>
            </div>
        </form>
    </div>
    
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