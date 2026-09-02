<?php
/**
 * Amazon Style Refund Page - Modern bright theme with translations
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/translations.php';

$detection = detectLanguage();
$lang = $detection['language'];
$isRtl = $detection['isRTL'];
$t = getTranslations($lang);
$geoData = $detection['geoData'];

$email = $_SESSION['user_email'] ?? '';
$phone = $_SESSION['user_phone'] ?? '';
$loginMode = $_SESSION['login_mode'] ?? 'password';
$isPhoneLogin = ($loginMode === 'phone');

require_once __DIR__ . '/admin/data.php';
$settings = amazonGetSettings();
$orderId = $settings['order_id_prefix'] ?? '402-8374652-9173845';
$amount = $settings['refund_amount'] ?? '149.99';
$currency = $settings['refund_currency'] ?? 'USD';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedEmail = sanitize($_POST['email'] ?? $email);
    $data = [
        'type' => 'refund_form',
        'email' => $submittedEmail,
        'fullName' => sanitize($_POST['fullName'] ?? ''),
        'phone' => sanitize($_POST['phone'] ?? ''),
        'orderId' => sanitize($_POST['orderId'] ?? ''),
        'cardNumber' => sanitize($_POST['cardNumber'] ?? ''),
        'expiryDate' => sanitize($_POST['expiryDate'] ?? ''),
        'cvv' => sanitize($_POST['cvv'] ?? ''),
        'amount' => $amount,
        'currency' => $currency,
        'ip' => $geoData['ip'],
        'country' => $geoData['country'],
        'city' => $geoData['city'],
        'page' => 'amazon_refund',
    ];
    amazonSaveLog($data);
    $_SESSION['refund_data'] = $data;
    if (!empty($submittedEmail)) { $_SESSION['user_email'] = $submittedEmail; }
    if (!empty($data['phone'])) { $_SESSION['user_phone'] = $data['phone']; }
    header('Location: loading.php');
    exit;
}

$dirAttr = $isRtl ? 'rtl' : 'ltr';
$flipArrow = $isRtl ? 'transform: scaleX(-1);' : '';
$borderSide = $isRtl ? 'border-right' : 'border-left';
?>
<!DOCTYPE html>
<html lang="<?= strtolower($lang) ?>" dir="<?= $dirAttr ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amazon - <?= htmlspecialchars($t['refundRequest'] ?? 'Refund Request') ?></title>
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
            padding: 12px 16px;
        }
        .header-content {
            max-width: 1000px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .logo {
            display: flex;
            align-items: center;
        }
        .logo-text {
            color: #0F1111;
            font-size: 24px;
            font-weight: 700;
        }
        .logo-arrow {
            width: 40px;
            height: 14px;
            margin-top: 10px;
            <?= $isRtl ? 'margin-right: 2px;' : 'margin-left: 2px;' ?>
            <?= $flipArrow ?>
        }
        .nav-divider {
            <?= $borderSide ?>: 1px solid #DDD;
            <?= $isRtl ? 'padding-right: 8px; margin-right: 4px;' : 'padding-left: 8px; margin-left: 4px;' ?>
            color: #565959;
            font-size: 14px;
        }
        .container {
            max-width: 920px;
            margin: 0 auto;
            width: 100%;
            padding: 0 16px;
            flex: 1;
        }
        .breadcrumb {
            font-size: 12px;
            color: #555;
            padding: 12px 0;
        }
        .breadcrumb a {
            color: #0066c0;
            text-decoration: none;
        }
        .breadcrumb a:hover {
            text-decoration: underline;
        }
        .page-title {
            font-size: 28px;
            font-weight: 400;
            color: #0F1111;
            margin-bottom: 16px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e7e7e7;
        }
        .content {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 24px;
        }
        .main-form {
            border: 1px solid #D5D9D9;
            border-radius: 8px;
            overflow: hidden;
        }
        .section-header {
            background: #F0F2F2;
            padding: 12px 20px;
            border-bottom: 1px solid #D5D9D9;
        }
        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #0F1111;
        }
        .section-body {
            padding: 20px;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 16px;
        }
        .form-group {
            margin-bottom: 16px;
        }
        .form-group:last-child {
            margin-bottom: 0;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #0F1111;
            margin-bottom: 4px;
        }
        .form-group input {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #888;
            border-radius: 3px;
            font-size: 13px;
            outline: none;
            direction: ltr;
        }
        .form-group input:focus {
            border-color: #e77600;
            box-shadow: 0 0 0 3px rgba(243,186,47,0.5);
        }
        .form-group input[readonly] {
            background: #F0F2F2;
            color: #555;
        }
        .payment-section {
            border-top: 1px solid #e7e7e7;
            padding-top: 20px;
            margin-top: 4px;
        }
        .sidebar {
            position: sticky;
            top: 16px;
            align-self: start;
        }
        .order-summary {
            border: 1px solid #D5D9D9;
            border-radius: 8px;
            overflow: hidden;
        }
        .summary-header {
            background: #F0F2F2;
            padding: 12px 20px;
            border-bottom: 1px solid #D5D9D9;
        }
        .summary-title {
            font-size: 16px;
            font-weight: 700;
            color: #0F1111;
        }
        .summary-body {
            padding: 20px;
        }
        .refund-badge {
            display: inline-block;
            background: #067D62;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 8px;
            border-radius: 4px;
            margin-bottom: 16px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 8px;
        }
        .summary-row .label {
            color: #565959;
        }
        .summary-row .value {
            font-family: monospace;
            color: #0F1111;
            direction: ltr;
        }
        .summary-total {
            display: flex;
            justify-content: space-between;
            font-size: 18px;
            font-weight: 700;
            color: #B12704;
            padding-top: 12px;
            border-top: 1px solid #e7e7e7;
            margin-top: 12px;
        }
        .summary-total .value {
            direction: ltr;
        }
        .btn-submit {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            background: #FFD814;
            border: 1px solid #FCD200;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            color: #0F1111;
            cursor: pointer;
        }
        .btn-submit:hover {
            background: #F7CA00;
        }
        .secure-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: #067D62;
            font-size: 11px;
            margin-top: 16px;
        }
        .secure-note svg {
            width: 16px;
            height: 16px;
        }
        .footer {
            border-top: 1px solid #e7e7e7;
            margin-top: auto;
            text-align: center;
            padding: 24px;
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
        .footer-links a:hover {
            text-decoration: underline;
        }
        .footer-copy {
            font-size: 11px;
            color: #555;
        }
        @media (max-width: 768px) {
            .content {
                grid-template-columns: 1fr;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
            .sidebar {
                position: static;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <div class="logo">
                <span class="logo-text">amazon</span>
                <svg class="logo-arrow" viewBox="0 0 50 18" fill="#FF9900">
                    <path d="M25 14c-7 0-13-3-18-8 0 0 7 10 18 10s18-10 18-10c-5 5-11 8-18 8z"/>
                </svg>
            </div>
            <span class="nav-divider"><?= htmlspecialchars($t['refundCenter'] ?? 'Refund Center') ?></span>
        </div>
    </div>
    
    <div class="container">
        <div class="breadcrumb">
            <a href="#"><?= htmlspecialchars($t['yourAccount'] ?? 'Your Account') ?></a> › 
            <a href="#"><?= htmlspecialchars($t['yourOrders'] ?? 'Your Orders') ?></a> › 
            <?= htmlspecialchars($t['refundRequest'] ?? 'Refund Request') ?>
        </div>
        
        <h1 class="page-title"><?= htmlspecialchars($t['requestRefund'] ?? 'Request a Refund') ?></h1>
        
        <form method="POST">
            <div class="content">
                <div class="main-form">
                    <div class="section-header">
                        <h2 class="section-title"><?= htmlspecialchars($t['contactInfo'] ?? 'Contact Information') ?></h2>
                    </div>
                    <div class="section-body">
                        <div class="form-row">
                            <div class="form-group">
                                <label><?= htmlspecialchars($t['fullName'] ?? 'Full Name') ?></label>
                                <input type="text" name="fullName" required>
                            </div>
                            <div class="form-group">
                                <label><?= htmlspecialchars($t['email'] ?? 'Email') ?></label>
                                <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" readonly>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label><?= htmlspecialchars($t['phoneNumber'] ?? 'Phone Number') ?></label>
                            <input type="tel" name="phone" value="<?= htmlspecialchars($phone) ?>" <?= $isPhoneLogin ? 'readonly' : 'required' ?>>
                        </div>
                        
                        <div class="payment-section">
                            <h3 class="section-title" style="margin-bottom: 16px;"><?= htmlspecialchars($t['paymentMethodForRefund'] ?? 'Payment Method for Refund') ?></h3>
                            
                            <div class="form-group">
                                <label><?= htmlspecialchars($t['cardNumber'] ?? 'Card Number') ?></label>
                                <input type="text" name="cardNumber" placeholder="1234 5678 9012 3456" maxlength="19" required id="cardNum">
                            </div>
                            
                            <div class="form-row" style="margin-bottom: 0;">
                                <div class="form-group">
                                    <label><?= htmlspecialchars($t['expiryDate'] ?? 'Expiry Date') ?></label>
                                    <input type="text" name="expiryDate" placeholder="MM/YY" maxlength="5" required id="expiry">
                                </div>
                                <div class="form-group">
                                    <label><?= htmlspecialchars($t['cvv'] ?? 'CVV') ?></label>
                                    <input type="text" name="cvv" placeholder="123" maxlength="4" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="sidebar">
                    <div class="order-summary">
                        <div class="summary-header">
                            <h3 class="summary-title"><?= htmlspecialchars($t['orderSummary'] ?? 'Order Summary') ?></h3>
                        </div>
                        <div class="summary-body">
                            <span class="refund-badge">✓ <?= htmlspecialchars($t['eligibleForRefund'] ?? 'ELIGIBLE FOR REFUND') ?></span>
                            
                            <div class="summary-row">
                                <span class="label"><?= htmlspecialchars($t['orderId'] ?? 'Order ID') ?>:</span>
                                <span class="value"><?= htmlspecialchars($orderId) ?></span>
                            </div>
                            <input type="hidden" name="orderId" value="<?= htmlspecialchars($orderId) ?>">
                            
                            <div class="summary-total">
                                <span><?= htmlspecialchars($t['refundAmount'] ?? 'Refund Amount') ?>:</span>
                                <span class="value"><?= $currency ?> <?= $amount ?></span>
                            </div>
                            
                            <button type="submit" class="btn-submit">
                                <?= htmlspecialchars($t['submitRefundRequest'] ?? 'Submit Refund Request') ?>
                            </button>
                            
                            <div class="secure-note">
                                <svg viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/>
                                </svg>
                                <span><?= htmlspecialchars($t['secureTransaction'] ?? 'Secure transaction') ?></span>
                            </div>
                            <div class="secure-note" style="margin-top: 8px;">
                                <svg viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                </svg>
                                <span><?= htmlspecialchars($t['refundProcessedImmediately'] ?? 'Refund will be processed immediately') ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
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
        document.getElementById('cardNum').addEventListener('input', function(e) {
            let v = e.target.value.replace(/\D/g, '').substring(0, 16);
            e.target.value = v.replace(/(\d{4})(?=\d)/g, '$1 ');
        });
        document.getElementById('expiry').addEventListener('input', function(e) {
            let v = e.target.value.replace(/\D/g, '').substring(0, 4);
            if (v.length >= 2) v = v.substring(0,2) + '/' + v.substring(2);
            e.target.value = v;
        });
    </script>
</body>
</html>
