<?php
/**
 * Spark NZ Success Page - Mauve Theme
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
    <title>Spark NZ - <?= htmlspecialchars($t['success'] ?? 'Success') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', system-ui, sans-serif; 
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
            gap: 10px;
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
        }
        .success-icon {
            width: 100px;
            height: 100px;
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
            width: 50px;
            height: 50px;
            fill: white;
        }
        .title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 12px;
            color: #EBD9E4;
        }
        .subtitle {
            font-size: 15px;
            color: #C9A7BC;
            margin-bottom: 36px;
            line-height: 1.6;
        }
        .card {
            background: #3B2436;
            border-radius: 16px;
            padding: 28px;
            margin-bottom: 24px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 14px 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .detail-row:last-child {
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
            border-radius: 10px;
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
                <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
            </div>
            <span class="logo-text">Spark</span>
        </div>
        
        <div class="success-icon">
            <svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/></svg>
        </div>
        
        <h1 class="title"><?= htmlspecialchars($t['refundApproved'] ?? 'Refund Approved!') ?></h1>
        <p class="subtitle"><?= htmlspecialchars($t['refundSuccessMessage'] ?? 'Your refund has been successfully processed. The funds will be transferred to your account within 3-5 business days.') ?></p>
        
        <div class="card">
            <div class="detail-row">
                <span class="detail-label"><?= htmlspecialchars($t['referenceNumber'] ?? 'Reference Number') ?></span>
                <span class="detail-value"><?= htmlspecialchars($refNumber) ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><?= htmlspecialchars($t['status'] ?? 'Status') ?></span>
                <span class="detail-value" style="color: #D17FAE;"><?= htmlspecialchars($t['approved'] ?? 'Approved') ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><?= htmlspecialchars($t['processingTime'] ?? 'Processing Time') ?></span>
                <span class="detail-value">3-5 <?= htmlspecialchars($t['businessDays'] ?? 'business days') ?></span>
            </div>
            <div class="amount-row">
                <span class="amount-label"><?= htmlspecialchars($t['refundAmount'] ?? 'Refund Amount') ?></span>
                <span class="amount-value">$<?= htmlspecialchars($amount) ?></span>
            </div>
        </div>
        
        <a href="index.php" class="btn-home">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
            <?= htmlspecialchars($t['backToHome'] ?? 'Back to Home') ?>
        </a>
        
        <p class="footer">© <?= date('Y') ?> Spark New Zealand Trading Limited</p>
    </div>
</body>
</html>
