<?php
/**
 * Amazon Style Success Page
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/translations.php';

$detection = detectLanguage();
$lang = $detection['language'];
$isRtl = $detection['isRTL'];
$t = getTranslations($lang);

$refundData = $_SESSION['refund_data'] ?? [];
$refId = 'AMZ-' . strtoupper(substr(md5(time()), 0, 10));
?>
<!DOCTYPE html>
<html lang="<?= strtolower($lang) ?>" dir="<?= $isRtl ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amazon - Refund Confirmed</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Amazon Ember', Arial, sans-serif; background: #eaeded; min-height: 100vh; }
        .header { background: #131921; padding: 12px 20px; text-align: center; }
        .logo { color: #fff; font-size: 28px; font-weight: 700; }
        .logo span { color: #FF9900; }
        .container { max-width: 600px; margin: 30px auto; padding: 0 20px; }
        .card { background: #fff; border: 1px solid #ddd; border-radius: 8px; padding: 30px; text-align: center; }
        .success-icon { width: 80px; height: 80px; background: #067D62; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; }
        .success-icon svg { width: 40px; height: 40px; color: #fff; }
        .title { font-size: 28px; font-weight: 400; color: #067D62; margin-bottom: 10px; }
        .subtitle { color: #555; font-size: 15px; margin-bottom: 25px; line-height: 1.5; }
        .ref-box { background: #f7f7f7; border: 1px solid #ddd; border-radius: 8px; padding: 20px; margin-bottom: 25px; }
        .ref-label { font-size: 12px; color: #555; margin-bottom: 5px; text-transform: uppercase; }
        .ref-value { font-size: 22px; font-weight: 700; color: #111; font-family: 'Courier New', monospace; letter-spacing: 1px; }
        .info-box { background: #fffbea; border: 1px solid #f0c14b; border-radius: 8px; padding: 15px; margin-bottom: 25px; text-align: left; }
        .info-box p { font-size: 14px; color: #735005; line-height: 1.5; }
        .btn { display: inline-block; padding: 14px 40px; background: linear-gradient(to bottom, #f7dfa5, #f0c14b); border: 1px solid #a88734; border-radius: 8px; font-size: 14px; color: #111; text-decoration: none; cursor: pointer; }
        .btn:hover { background: linear-gradient(to bottom, #f5d78e, #eeb933); }
        .secure { display: flex; align-items: center; justify-content: center; gap: 8px; color: #067D62; font-size: 12px; margin-top: 25px; padding-top: 20px; border-top: 1px solid #eee; }
        .footer { text-align: center; padding: 20px; font-size: 12px; color: #555; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">amazon<span>⌣</span></div>
    </div>
    
    <div class="container">
        <div class="card">
            <div class="success-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            
            <h1 class="title">Refund Confirmed!</h1>
            <p class="subtitle">Your refund request has been successfully processed. The amount will be credited to your account within 3-5 business days.</p>
            
            <div class="ref-box">
                <p class="ref-label">Confirmation Number</p>
                <p class="ref-value"><?= $refId ?></p>
            </div>
            
            <div class="info-box">
                <p>ℹ️ A confirmation email has been sent to your registered email address. Please save your confirmation number for future reference.</p>
            </div>
            
            <a href="index.php" class="btn">Return to Amazon</a>
            
            <div class="secure">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg>
                <span>Protected by Amazon A-to-z Guarantee</span>
            </div>
        </div>
    </div>
    
    <div class="footer">
        <p>© 1996-2024, Amazon.com, Inc. or its affiliates</p>
    </div>
</body>
</html>
