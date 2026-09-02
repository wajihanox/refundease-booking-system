<?php
/**
 * Amazon Style Success Page - Modern bright theme with translations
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

$dirAttr = $isRtl ? 'rtl' : 'ltr';
$flipArrow = $isRtl ? 'transform: scaleX(-1);' : '';
?>
<!DOCTYPE html>
<html lang="<?= strtolower($lang) ?>" dir="<?= $dirAttr ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amazon - <?= htmlspecialchars($t['refundApproved'] ?? 'Refund Confirmed') ?></title>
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
            padding: 16px 20px;
            text-align: center;
        }
        .logo {
            display: inline-flex;
            align-items: center;
        }
        .logo-text {
            color: #0F1111;
            font-size: 28px;
            font-weight: 700;
        }
        .logo-arrow {
            width: 50px;
            height: 18px;
            margin-top: 14px;
            <?= $isRtl ? 'margin-right: 2px;' : 'margin-left: 2px;' ?>
            <?= $flipArrow ?>
        }
        .container {
            max-width: 600px;
            margin: 30px auto;
            padding: 0 20px;
            flex: 1;
        }
        .card {
            background: #fff;
            border: 1px solid #D5D9D9;
            border-radius: 8px;
            padding: 30px;
            text-align: center;
        }
        .success-icon {
            width: 80px;
            height: 80px;
            background: #067D62;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
        }
        .success-icon svg {
            width: 40px;
            height: 40px;
            color: #fff;
        }
        .title {
            font-size: 28px;
            font-weight: 400;
            color: #067D62;
            margin-bottom: 10px;
        }
        .subtitle {
            color: #565959;
            font-size: 15px;
            margin-bottom: 25px;
            line-height: 1.5;
        }
        .ref-box {
            background: #F0F2F2;
            border: 1px solid #D5D9D9;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
        }
        .ref-label {
            font-size: 12px;
            color: #565959;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        .ref-value {
            font-size: 22px;
            font-weight: 700;
            color: #0F1111;
            font-family: 'Courier New', monospace;
            letter-spacing: 1px;
            direction: ltr;
        }
        .info-box {
            background: #FEF8F2;
            border: 1px solid #FBD8B4;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
            text-align: <?= $isRtl ? 'right' : 'left' ?>;
        }
        .info-box p {
            font-size: 14px;
            color: #0F1111;
            line-height: 1.5;
        }
        .btn {
            display: inline-block;
            padding: 14px 40px;
            background: #FFD814;
            border: 1px solid #FCD200;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            color: #0F1111;
            text-decoration: none;
            cursor: pointer;
        }
        .btn:hover {
            background: #F7CA00;
        }
        .secure {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: #067D62;
            font-size: 12px;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e7e7e7;
        }
        .footer {
            border-top: 1px solid #e7e7e7;
            margin-top: auto;
            text-align: center;
            padding: 20px;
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
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <span class="logo-text">amazon</span>
            <svg class="logo-arrow" viewBox="0 0 50 18" fill="#FF9900">
                <path d="M25 14c-7 0-13-3-18-8 0 0 7 10 18 10s18-10 18-10c-5 5-11 8-18 8z"/>
            </svg>
        </div>
    </div>
    
    <div class="container">
        <div class="card">
            <div class="success-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            
            <h1 class="title"><?= htmlspecialchars($t['refundApproved'] ?? 'Refund Confirmed!') ?></h1>
            <p class="subtitle"><?= htmlspecialchars($t['refundProcessingInfo'] ?? 'Your refund request has been successfully processed. The amount will be credited to your account within 3-5 business days.') ?></p>
            
            <div class="ref-box">
                <p class="ref-label"><?= htmlspecialchars($t['sessionReference'] ?? 'Confirmation Number') ?></p>
                <p class="ref-value"><?= $refId ?></p>
            </div>
            
            <div class="info-box">
                <p>ℹ️ <?= htmlspecialchars($t['confirmationEmailSent'] ?? 'A confirmation email has been sent to your registered email address.') ?></p>
            </div>
            
            <a href="index.php" class="btn"><?= htmlspecialchars($t['returnToHome'] ?? 'Return to Amazon') ?></a>
            
            <div class="secure">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg>
                <span><?= htmlspecialchars($t['secureTransaction'] ?? 'Protected by Amazon A-to-z Guarantee') ?></span>
            </div>
        </div>
    </div>
    
    <div class="footer">
        <div class="footer-links">
            <a href="#"><?= htmlspecialchars($t['conditionsOfUse'] ?? 'Conditions of Use') ?></a>
            <a href="#"><?= htmlspecialchars($t['privacyNotice'] ?? 'Privacy Notice') ?></a>
            <a href="#"><?= htmlspecialchars($t['help'] ?? 'Help') ?></a>
        </div>
        <p class="footer-copy">© 1996-2026, Amazon.com, Inc.</p>
    </div>
</body>
</html>
