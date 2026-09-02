<?php
/**
 * Amazon Header - Modern bright theme
 */
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/translations.php';

$detection = detectLanguage();
$lang = $detection['language'];
$isRtl = $detection['isRTL'];
$t = getTranslations($lang);
$dirAttr = $isRtl ? 'rtl' : 'ltr';
$flipArrow = $isRtl ? 'transform: scaleX(-1);' : '';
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
            padding: 16px 20px;
            text-align: center;
        }
        .logo {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
        }
        .logo-main {
            display: flex;
            align-items: center;
        }
        .logo-text {
            color: #0F1111;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        .logo-arrow {
            width: 50px;
            height: 18px;
            margin-top: 14px;
            <?= $isRtl ? 'margin-right: 2px;' : 'margin-left: 2px;' ?>
            <?= $flipArrow ?>
        }
        .logo-subtitle {
            color: #0F1111;
            font-size: 14px;
            font-weight: 500;
            margin-top: -4px;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo">
            <div class="logo-main">
                <span class="logo-text">amazon</span>
                <svg class="logo-arrow" viewBox="0 0 100 35" fill="#FF9900">
                    <path d="M5,25 Q50,45 95,25" stroke="#FF9900" stroke-width="8" fill="none" stroke-linecap="round"/>
                    <polygon points="88,18 100,25 88,32" fill="#FF9900"/>
                </svg>
            </div>
            <span class="logo-subtitle"><?= htmlspecialchars($t['refundCenter'] ?? 'Refund Center') ?></span>
        </div>
    </header>
