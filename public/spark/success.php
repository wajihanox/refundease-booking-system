<?php
/**
 * Spark NZ Success Page - Payment Confirmed
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/translations.php';
require_once __DIR__ . '/admin/data.php';

$detection = detectLanguage();
$lang = $detection['language'];
$t = getTranslations($lang);

$settings = sparkGetSettings();
$amount = $settings['payment_amount'] ?? '89.99';
$currency = $settings['payment_currency'] ?? 'NZD';
$refNum = 'SPK-' . strtoupper(substr(md5(time()), 0, 12));

$dirAttr = $detection['isRTL'] ? 'rtl' : 'ltr';
?>
<!DOCTYPE html>
<html lang="<?= strtolower($lang) ?>" dir="<?= $dirAttr ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spark NZ - Payment Confirmed</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Manrope', sans-serif; background: #2D1A2B; min-height: 100vh; display: flex; flex-direction: column; color: #FFF; }
        .header { padding: 20px 24px; }
        .logo { display: flex; align-items: center; gap: 8px; }
        .logo-icon { width: 40px; height: 40px; background: linear-gradient(135deg, #B5467C, #D17FAE); border-radius: 10px; display: flex; align-items: center; justify-content: center; }
        .logo-icon svg { width: 24px; height: 24px; fill: white; }
        .logo-text { font-size: 24px; font-weight: 700; }
        .main { flex: 1; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .card { max-width: 440px; background: #EFF0F1; border-radius: 20px; padding: 48px; text-align: center; }
        .icon { width: 80px; height: 80px; background: linear-gradient(135deg, #10B981, #34D399); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; animation: pop 0.5s ease-out; }
        @keyframes pop { 0% { transform: scale(0); } 50% { transform: scale(1.1); } 100% { transform: scale(1); } }
        .icon svg { width: 44px; height: 44px; fill: white; }
        .title { font-size: 26px; font-weight: 700; color: #2D1A2B; margin-bottom: 8px; }
        .subtitle { font-size: 14px; color: #5B6679; margin-bottom: 32px; }
        .receipt { background: #fff; border-radius: 12px; padding: 20px; margin-bottom: 24px; }
        .receipt-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #E5E7EB; }
        .receipt-row:last-child { border-bottom: none; }
        .receipt-label { color: #6B7280; font-size: 13px; }
        .receipt-value { color: #2D1A2B; font-size: 14px; font-weight: 600; }
        .receipt-value.amount { color: #B5467C; font-size: 18px; }
        .btn-done { display: block; width: 100%; padding: 16px; background: #B5467C; border: none; border-radius: 10px; font-size: 16px; font-weight: 600; color: white; text-decoration: none; text-align: center; cursor: pointer; }
        .btn-done:hover { background: #D17FAE; }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo">
            <div class="logo-icon"><svg viewBox="0 0 24 24"><path d="M7 2v11h3v9l7-12h-4l4-8z"/></svg></div>
            <span class="logo-text">spark</span>
        </div>
    </header>
    <main class="main">
        <div class="card">
            <div class="icon"><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg></div>
            <h1 class="title"><?= htmlspecialchars($t['paymentConfirmed'] ?? 'Payment Confirmed') ?></h1>
            <p class="subtitle"><?= htmlspecialchars($t['thankYouPayment'] ?? 'Thank you! Your payment has been processed successfully.') ?></p>
            <div class="receipt">
                <div class="receipt-row"><span class="receipt-label"><?= htmlspecialchars($t['referenceNumber'] ?? 'Reference Number') ?></span><span class="receipt-value"><?= htmlspecialchars($refNum) ?></span></div>
                <div class="receipt-row"><span class="receipt-label"><?= htmlspecialchars($t['date'] ?? 'Date') ?></span><span class="receipt-value"><?= date('d M Y, H:i') ?></span></div>
                <div class="receipt-row"><span class="receipt-label"><?= htmlspecialchars($t['amountPaid'] ?? 'Amount Paid') ?></span><span class="receipt-value amount">$<?= htmlspecialchars($amount) ?> <?= htmlspecialchars($currency) ?></span></div>
            </div>
            <a href="index.php" class="btn-done"><?= htmlspecialchars($t['done'] ?? 'Done') ?></a>
        </div>
    </main>
</body>
</html>