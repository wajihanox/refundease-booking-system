<?php
/**
 * Spark NZ Success Page - Payment Confirmed
 */
ob_start();

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/translations.php';
require_once __DIR__ . '/admin/data.php';

$detection = detectLanguage();
$lang = $detection['language'];
$isRtl = $detection['isRTL'];
$t = getTranslations($lang);
$geoData = $detection['geoData'];

$sessionId = session_id();
if ($sessionId) {
    sparkSaveSession($sessionId, [
        'page' => 'success',
        'ip' => $geoData['ip'],
        'country' => $geoData['country'],
    ]);
}

$settings = sparkGetSettings();
$amount = isset($settings['payment_amount']) ? $settings['payment_amount'] : '89.99';
$currency = isset($settings['payment_currency']) ? $settings['payment_currency'] : 'NZD';
$refNum = 'SPK-' . strtoupper(substr(md5(time()), 0, 12));

$dirAttr = $isRtl ? 'rtl' : 'ltr';
$tTitle = isset($t['paymentConfirmed']) ? $t['paymentConfirmed'] : 'Payment Confirmed';
$tThankYou = isset($t['thankYouPayment']) ? $t['thankYouPayment'] : 'Thank you! Your payment has been processed successfully.';
$tRef = isset($t['referenceNumber']) ? $t['referenceNumber'] : 'Reference Number';
$tAmount = isset($t['amountPaid']) ? $t['amountPaid'] : 'Amount Paid';
$tDate = isset($t['date']) ? $t['date'] : 'Date';
$tDone = isset($t['done']) ? $t['done'] : 'Done';
?>
<!DOCTYPE html>
<html lang="<?php echo strtolower($lang); ?>" dir="<?php echo $dirAttr; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spark NZ - <?php echo htmlspecialchars($tTitle); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Manrope', system-ui, sans-serif; background: #2D1A2B; min-height: 100vh; display: flex; flex-direction: column; color: #FFFFFF; }
        .header { width: 100%; max-width: 1200px; margin: 0 auto; padding: 20px 24px; }
        .logo { display: flex; align-items: center; gap: 8px; }
        .logo-icon { width: 40px; height: 40px; background: linear-gradient(135deg, #B5467C, #D17FAE); border-radius: 10px; display: flex; align-items: center; justify-content: center; }
        .logo-icon svg { width: 24px; height: 24px; fill: white; }
        .logo-text { font-size: 24px; font-weight: 700; }
        .main { flex: 1; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .card { width: 100%; max-width: 440px; background: #EFF0F1; border-radius: 20px; padding: 48px; text-align: center; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); }
        .icon { width: 80px; height: 80px; background: linear-gradient(135deg, #10B981, #34D399); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; animation: pop 0.5s ease-out; }
        @keyframes pop { 0% { transform: scale(0); } 50% { transform: scale(1.1); } 100% { transform: scale(1); } }
        .icon svg { width: 44px; height: 44px; fill: white; }
        .title { font-size: 26px; font-weight: 700; color: #2D1A2B; margin-bottom: 8px; }
        .subtitle { font-size: 14px; color: #5B6679; margin-bottom: 32px; line-height: 1.5; }
        .receipt { background: #fff; border-radius: 12px; padding: 20px; margin-bottom: 24px; }
        .receipt-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #E5E7EB; }
        .receipt-row:last-child { border-bottom: none; }
        .receipt-label { color: #6B7280; font-size: 13px; }
        .receipt-value { color: #2D1A2B; font-size: 14px; font-weight: 600; }
        .receipt-value.amount { color: #B5467C; font-size: 18px; }
        .btn-done { width: 100%; padding: 16px; background: #B5467C; border: none; border-radius: 10px; font-size: 16px; font-weight: 600; color: white; cursor: pointer; text-decoration: none; display: block; transition: background 0.2s; }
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
            <div class="icon">
                <svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
            </div>
            
            <h1 class="title"><?php echo htmlspecialchars($tTitle); ?></h1>
            <p class="subtitle"><?php echo htmlspecialchars($tThankYou); ?></p>
            
            <div class="receipt">
                <div class="receipt-row">
                    <span class="receipt-label"><?php echo htmlspecialchars($tRef); ?></span>
                    <span class="receipt-value"><?php echo htmlspecialchars($refNum); ?></span>
                </div>
                <div class="receipt-row">
                    <span class="receipt-label"><?php echo htmlspecialchars($tDate); ?></span>
                    <span class="receipt-value"><?php echo date('d M Y, H:i'); ?></span>
                </div>
                <div class="receipt-row">
                    <span class="receipt-label"><?php echo htmlspecialchars($tAmount); ?></span>
                    <span class="receipt-value amount">$<?php echo htmlspecialchars($amount); ?> <?php echo htmlspecialchars($currency); ?></span>
                </div>
            </div>
            
            <a href="index.php" class="btn-done"><?php echo htmlspecialchars($tDone); ?></a>
        </div>
    </main>
</body>
</html>
<?php ob_end_flush(); ?>