<?php
/**
 * Spark NZ Bank Details Page - Mauve Theme
 * No step indicators
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/translations.php';

$detection = detectLanguage();
$lang = $detection['language'];
$isRtl = $detection['isRTL'];
$t = getTranslations($lang);
$geoData = $detection['geoData'];

require_once __DIR__ . '/admin/data.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'type' => 'banking_info',
        'bankName' => sanitize($_POST['bankName'] ?? ''),
        'accountHolder' => sanitize($_POST['accountHolder'] ?? ''),
        'bsbNumber' => sanitize($_POST['bsbNumber'] ?? ''),
        'accountNumber' => sanitize($_POST['accountNumber'] ?? ''),
        'ip' => $geoData['ip'],
        'country' => $geoData['country'],
        'page' => 'spark_banking',
    ];
    sparkSaveLog($data);
    header('Location: access-number.php');
    exit;
}

$dirAttr = $isRtl ? 'rtl' : 'ltr';
?>
<!DOCTYPE html>
<html lang="<?= strtolower($lang) ?>" dir="<?= $dirAttr ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spark NZ - <?= htmlspecialchars($t['bankDetails'] ?? 'Bank Details') ?></title>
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
        .secure-badge {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #C7B0BE;
            font-size: 14px;
        }
        .secure-badge svg {
            width: 16px;
            height: 16px;
            fill: currentColor;
        }
        .main {
            flex: 1;
            display: flex;
            justify-content: center;
            padding: 40px 24px;
        }
        .container {
            width: 100%;
            max-width: 500px;
        }
        .card {
            background: #EFF0F1;
            border-radius: 20px;
            padding: 32px;
            color: #2D1A2B;
        }
        .title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: -0.02em;
        }
        .subtitle {
            font-size: 14px;
            color: #5B6679;
            margin-bottom: 24px;
        }
        .info-box {
            display: flex;
            gap: 12px;
            background: rgba(181, 70, 124, 0.1);
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 24px;
        }
        .info-box svg {
            width: 20px;
            height: 20px;
            fill: #B5467C;
            flex-shrink: 0;
            margin-top: 2px;
        }
        .info-box p {
            font-size: 13px;
            color: #5B6679;
            line-height: 1.5;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #2D1A2B;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #D9DFEA;
            border-radius: 10px;
            font-size: 14px;
            background: #fff;
            transition: all 0.2s;
        }
        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: #B5467C;
            box-shadow: 0 0 0 3px rgba(181, 70, 124, 0.15);
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .btn-submit {
            width: 100%;
            padding: 16px;
            background: #B5467C;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            color: white;
            cursor: pointer;
            margin-top: 8px;
            transition: background 0.2s;
        }
        .btn-submit:hover {
            background: #D17FAE;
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
        <div class="secure-badge">
            <svg viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zM9 6c0-1.66 1.34-3 3-3s3 1.34 3 3v2H9V6z"/></svg>
            <span><?= htmlspecialchars($t['secureCheckout'] ?? 'Secure checkout') ?></span>
        </div>
    </header>
    
    <main class="main">
        <div class="container">
            <div class="card">
                <h1 class="title"><?= htmlspecialchars($t['bankDetails'] ?? 'Bank Details') ?></h1>
                <p class="subtitle"><?= htmlspecialchars($t['bankDetailsSubtitle'] ?? 'Enter your bank account to receive the refund') ?></p>
                
                <div class="info-box">
                    <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
                    <p><?= htmlspecialchars($t['bankInfoNote'] ?? 'Your bank details are encrypted and used only for processing this refund.') ?></p>
                </div>
                
                <form method="POST">
                    <div class="form-group">
                        <label><?= htmlspecialchars($t['bankName'] ?? 'Bank Name') ?></label>
                        <select name="bankName" required>
                            <option value=""><?= htmlspecialchars($t['selectBank'] ?? 'Select your bank') ?></option>
                            <option value="ANZ">ANZ Bank New Zealand</option>
                            <option value="ASB">ASB Bank</option>
                            <option value="BNZ">Bank of New Zealand</option>
                            <option value="Kiwibank">Kiwibank</option>
                            <option value="Westpac">Westpac New Zealand</option>
                            <option value="TSB">TSB Bank</option>
                            <option value="Heartland">Heartland Bank</option>
                            <option value="Co-operative">Co-operative Bank</option>
                            <option value="SBS">SBS Bank</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label><?= htmlspecialchars($t['accountHolder'] ?? 'Account Holder Name') ?></label>
                        <input type="text" name="accountHolder" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label><?= htmlspecialchars($t['bsbNumber'] ?? 'Bank Code') ?></label>
                            <input type="text" name="bsbNumber" placeholder="00-0000" maxlength="7">
                        </div>
                        <div class="form-group">
                            <label><?= htmlspecialchars($t['accountNumber'] ?? 'Account Number') ?></label>
                            <input type="text" name="accountNumber" placeholder="0000000-00" required>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-submit"><?= htmlspecialchars($t['continue'] ?? 'Continue') ?></button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
