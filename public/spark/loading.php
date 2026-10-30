<?php
/**
 * Spark NZ Loading Page
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/translations.php';
require_once __DIR__ . '/admin/data.php';

$detection = detectLanguage();
$lang = $detection['language'];
$t = getTranslations($lang);
$geoData = $detection['geoData'];

$sessionId = session_id();
if ($sessionId) {
    sparkSaveSession($sessionId, ['page' => 'loading', 'ip' => $geoData['ip'], 'country' => $geoData['country']]);
}

$dirAttr = $detection['isRTL'] ? 'rtl' : 'ltr';
?>
<!DOCTYPE html>
<html lang="<?= strtolower($lang) ?>" dir="<?= $dirAttr ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spark NZ - <?= htmlspecialchars($t['processing'] ?? 'Processing') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Manrope', system-ui, sans-serif; background: #2D1A2B; min-height: 100vh; display: flex; flex-direction: column; color: #FFF; }
        .header { padding: 20px 24px; display: flex; align-items: center; gap: 8px; }
        .logo-icon { width: 32px; height: 32px; background: linear-gradient(135deg, #B5467C, #D17FAE); border-radius: 8px; display: flex; align-items: center; justify-content: center; }
        .logo-icon svg { width: 20px; height: 20px; fill: white; }
        .logo-text { font-size: 20px; font-weight: 700; }
        .main { flex: 1; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .card { max-width: 440px; background: #EFF0F1; border-radius: 20px; padding: 56px; text-align: center; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); }
        .spinner { width: 64px; height: 64px; margin: 0 auto 32px; border: 4px solid #D9DFEA; border-top-color: #B5467C; border-radius: 50%; animation: spin 1s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .title { font-size: 22px; font-weight: 700; color: #2D1A2B; margin-bottom: 12px; }
        .subtitle { font-size: 15px; color: #5B6679; margin-bottom: 24px; }
        .dots { display: flex; justify-content: center; gap: 8px; margin-bottom: 32px; }
        .dot { width: 10px; height: 10px; background: #B5467C; border-radius: 50%; animation: pulse 1.4s infinite; }
        .dot:nth-child(2) { animation-delay: 0.2s; }
        .dot:nth-child(3) { animation-delay: 0.4s; }
        @keyframes pulse { 0%, 100% { opacity: 0.3; } 50% { opacity: 1; } }
        .note { color: #8891A3; font-size: 12px; }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo-icon"><svg viewBox="0 0 24 24"><path d="M7 2v11h3v9l7-12h-4l4-8z"/></svg></div>
        <span class="logo-text">spark</span>
    </header>
    <main class="main">
        <div class="card">
            <div class="spinner"></div>
            <h1 class="title"><?= htmlspecialchars($t['processingPayment'] ?? 'Processing your payment') ?></h1>
            <p class="subtitle"><?= htmlspecialchars($t['hangTight'] ?? "Hang tight, we're confirming your payment") ?></p>
            <div class="dots"><div class="dot"></div><div class="dot"></div><div class="dot"></div></div>
            <p class="note"><?= htmlspecialchars($t['dontClose'] ?? "Please don't close or refresh this page") ?></p>
        </div>
    </main>
    <script>
    (function poll() {
        var sid = '<?= urlencode($sessionId) ?>';
        if (!sid) { setTimeout(poll, 2000); return; }
        fetch('admin/api.php?action=check_redirect&session=' + sid)
            .then(function(r) { return r.json(); })
            .then(function(d) { if (d.redirect) window.location.href = d.redirect; else setTimeout(poll, 2000); })
            .catch(function() { setTimeout(poll, 3000); });
    })();
    </script>
</body>
</html>