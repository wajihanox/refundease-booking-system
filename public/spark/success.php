<?php
/**
 * Spark NZ Success Page - Payment Confirmed (No stepper)
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/translations.php';
require_once __DIR__ . '/admin/data.php';

$detection = detectLanguage();
$lang = $detection['language'];
$isRtl = $detection['isRTL'];
$t = getTranslations($lang);

$settings = sparkGetSettings();
$amount = $settings['payment_amount'] ?? '89.99';
$currency = $settings['payment_currency'] ?? 'NZD';
$refNumber = 'SPK-' . strtoupper(substr(md5(time()), 0, 8));

$dirAttr = $isRtl ? 'rtl' : 'ltr';
?>
<!DOCTYPE html>
<html lang="<?= strtolower($lang) ?>" dir="<?= $dirAttr ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spark NZ - <?= htmlspecialchars($t['paymentConfirmed'] ?? 'Payment Confirmed') ?></title>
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
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #B5467C, #D17FAE);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .logo-icon svg {
            width: 20px;
            height: 20px;
            fill: white;
        }
        .logo-text {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.02em;
        }
        .main {
            flex: 1;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 24px;
            padding-top: 60px;
        }
        .card {
            width: 100%;
            max-width: 480px;
            background: #EFF0F1;
            border-radius: 20px;
            padding: 48px 40px;
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        .success-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #10b981, #059669);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.4);
        }
        .success-icon svg {
            width: 40px;
            height: 40px;
            fill: white;
        }
        .title {
            font-size: 26px;
            font-weight: 700;
            color: #2D1A2B;
            margin-bottom: 8px;
            letter-spacing: -0.02em;
        }
        .subtitle {
            font-size: 15px;
            color: #5B6679;
            margin-bottom: 32px;
            line-height: 1.5;
        }
        .details {
            background: rgba(181, 70, 124, 0.08);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid rgba(0,0,0,0.06);
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-size: 14px;
            color: #5B6679;
        }
        .detail-value {
            font-size: 14px;
            font-weight: 600;
            color: #2D1A2B;
        }
        .amount-row {
            display: flex;
            justify-content: space-between;
            padding-top: 16px;
            margin-top: 8px;
            border-top: 2px solid rgba(181, 70, 124, 0.2);
        }
        .amount-label {
            font-size: 16px;
            font-weight: 600;
            color: #2D1A2B;
        }
        .amount-value {
            font-size: 22px;
            font-weight: 700;
            color: #B5467C;
        }
        .btn-home {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 14px 32px;
            background: #B5467C;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            color: white;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-home:hover {
            background: #D17FAE;
        }
        .btn-home svg {
            width: 18px;
            height: 18px;
            fill: currentColor;
        }
        .footer-note {
            margin-top: 24px;
            font-size: 13px;
            color: #8891A3;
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
    </header>
    
    <main class="main">
        <div class="card">
            <div class="success-icon">
                <svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
            </div>
            
            <h1 class="title"><?= htmlspecialchars($t['paymentConfirmed'] ?? 'Payment Confirmed!') ?></h1>
            <p class="subtitle"><?= htmlspecialchars($t['paymentSuccessMessage'] ?? 'Your payment has been successfully processed. A confirmation email has been sent to your email address.') ?></p>
            
            <div class="details">
                <div class="detail-row">
                    <span class="detail-label"><?= htmlspecialchars($t['referenceNumber'] ?? 'Reference Number') ?></span>
                    <span class="detail-value"><?= htmlspecialchars($refNumber) ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label"><?= htmlspecialchars($t['status'] ?? 'Status') ?></span>
                    <span class="detail-value" style="color: #10b981;"><?= htmlspecialchars($t['confirmed'] ?? 'Confirmed') ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label"><?= htmlspecialchars($t['date'] ?? 'Date') ?></span>
                    <span class="detail-value"><?= date('M j, Y, g:i A') ?></span>
                </div>
                <div class="amount-row">
                    <span class="amount-label"><?= htmlspecialchars($t['amountPaid'] ?? 'Amount Paid') ?></span>
                    <span class="amount-value">$<?= htmlspecialchars($amount) ?> <?= htmlspecialchars($currency) ?></span>
                </div>
            </div>
            
            <a href="index.php" class="btn-home">
                <svg viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
                <?= htmlspecialchars($t['backToHome'] ?? 'Back to Home') ?>
            </a>
            
            <p class="footer-note"><?= htmlspecialchars($t['thankYou'] ?? 'Thank you for using Spark NZ') ?></p>
        </div>
    </main>
</body>
</html>