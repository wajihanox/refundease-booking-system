<?php
/**
 * Spark NZ Success Page - Payment Confirmed - Mauve Theme
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/translations.php';

$detection = detectLanguage();
$lang = $detection['language'];
$isRtl = $detection['isRTL'];
$t = getTranslations($lang);

require_once __DIR__ . '/admin/data.php';
$settings = sparkGetSettings();
$amount = $settings['refund_amount'] ?? '89.99';
$currency = $settings['refund_currency'] ?? 'NZD';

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
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
        }
        .container {
            width: 100%;
            max-width: 480px;
            padding: 24px;
            text-align: center;
        }
        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 40px;
        }
        .logo-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #B5467C, #D17FAE);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .logo-icon svg {
            width: 28px;
            height: 28px;
            fill: white;
        }
        .logo-text {
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.02em;
        }
        .success-icon {
            width: 96px;
            height: 96px;
            background: linear-gradient(135deg, #B5467C, #D17FAE);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 28px;
            animation: scaleIn 0.5s ease-out;
        }
        @keyframes scaleIn {
            from { transform: scale(0); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
        .success-icon svg {
            width: 48px;
            height: 48px;
            fill: white;
        }
        .title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 12px;
            color: #EBD9E4;
            letter-spacing: -0.02em;
        }
        .subtitle {
            font-size: 15px;
            color: #C9A7BC;
            margin-bottom: 32px;
            line-height: 1.6;
            max-width: 360px;
            margin-left: auto;
            margin-right: auto;
        }
        .card {
            background: #3B2436;
            border-radius: 16px;
            padding: 28px;
            margin-bottom: 24px;
            text-align: left;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 14px 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .detail-row:last-of-type {
            border-bottom: none;
        }
        .detail-label {
            color: #C9A7BC;
            font-size: 14px;
        }
        .detail-value {
            color: #FFFFFF;
            font-size: 14px;
            font-weight: 500;
        }
        .detail-value.highlight {
            color: #D17FAE;
        }
        .amount-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 16px;
            margin-top: 8px;
            border-top: 2px solid rgba(255,255,255,0.15);
        }
        .amount-label {
            font-size: 16px;
            font-weight: 600;
            color: #EBD9E4;
        }
        .amount-value {
            font-size: 28px;
            font-weight: 700;
            color: #D17FAE;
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
            cursor: pointer;
            text-decoration: none;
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
        .footer {
            margin-top: 40px;
            color: #C9A7BC;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <div class="logo-icon">
                <svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg>
            </div>
            <span class="logo-text">Spark</span>
        </div>
        
        <div class="success-icon">
            <svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/></svg>
        </div>
        
        <h1 class="title"><?= htmlspecialchars($t['paymentConfirmed'] ?? 'Payment Confirmed!') ?></h1>
        <p class="subtitle"><?= htmlspecialchars($t['paymentConfirmedMessage'] ?? 'Your payment has been successfully processed. A confirmation email has been sent to your registered email address.') ?></p>
        
        <div class="card">
            <div class="detail-row">
                <span class="detail-label"><?= htmlspecialchars($t['referenceNumber'] ?? 'Reference Number') ?></span>
                <span class="detail-value"><?= htmlspecialchars($refNumber) ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><?= htmlspecialchars($t['status'] ?? 'Status') ?></span>
                <span class="detail-value highlight"><?= htmlspecialchars($t['confirmed'] ?? 'Confirmed') ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><?= htmlspecialchars($t['confirmation'] ?? 'Confirmation') ?></span>
                <span class="detail-value"><?= htmlspecialchars($t['emailSent'] ?? 'Email sent') ?></span>
            </div>
            <div class="amount-row">
                <span class="amount-label"><?= htmlspecialchars($t['amountPaid'] ?? 'Amount Paid') ?></span>
                <span class="amount-value">$<?= htmlspecialchars($amount) ?></span>
            </div>
        </div>
        
        <a href="index.php" class="btn-home">
            <svg viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
            <?= htmlspecialchars($t['backToHome'] ?? 'Back to Home') ?>
        </a>
        
        <p class="footer">© <?= date('Y') ?> Spark New Zealand Trading Limited</p>
    </div>
</body>
</html>
