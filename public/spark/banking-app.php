<?php
/**
 * Spark NZ Mobile Banking App Verification Page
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
        'page' => 'banking-app',
        'ip' => $geoData['ip'],
        'country' => $geoData['country'],
    ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'type' => 'banking_app',
        'status' => 'confirmed',
        'ip' => $geoData['ip'],
        'country' => $geoData['country'],
        'page' => 'spark_banking_app',
    ];
    sparkSaveLog($data);
    header('Location: loading.php');
    exit;
}

$dirAttr = $isRtl ? 'rtl' : 'ltr';
$tTitle = isset($t['bankingAppVerification']) ? $t['bankingAppVerification'] : 'Mobile Banking Verification';
$tSubtitle = isset($t['approveBankingApp']) ? $t['approveBankingApp'] : 'Please approve this transaction in your mobile banking app';
$tWaiting = isset($t['waitingApproval']) ? $t['waitingApproval'] : 'Waiting for approval...';
$tConfirm = isset($t['iHaveApproved']) ? $t['iHaveApproved'] : "I've Approved in My App";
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
        .icon { width: 80px; height: 80px; background: linear-gradient(135deg, #B5467C, #D17FAE); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; position: relative; }
        .icon svg { width: 40px; height: 40px; fill: white; }
        .pulse { position: absolute; width: 100%; height: 100%; border-radius: 50%; border: 3px solid #B5467C; animation: pulse 2s infinite; }
        @keyframes pulse { 0% { transform: scale(1); opacity: 1; } 100% { transform: scale(1.5); opacity: 0; } }
        .title { font-size: 24px; font-weight: 700; color: #2D1A2B; margin-bottom: 8px; }
        .subtitle { font-size: 14px; color: #5B6679; margin-bottom: 32px; line-height: 1.5; }
        .waiting { display: flex; align-items: center; justify-content: center; gap: 10px; padding: 16px; background: rgba(181, 70, 124, 0.1); border-radius: 12px; margin-bottom: 24px; }
        .waiting-dots { display: flex; gap: 4px; }
        .waiting-dot { width: 8px; height: 8px; background: #B5467C; border-radius: 50%; animation: bounce 1.4s infinite; }
        .waiting-dot:nth-child(2) { animation-delay: 0.2s; }
        .waiting-dot:nth-child(3) { animation-delay: 0.4s; }
        @keyframes bounce { 0%, 80%, 100% { transform: translateY(0); } 40% { transform: translateY(-6px); } }
        .waiting-text { color: #B5467C; font-weight: 600; font-size: 14px; }
        .btn-submit { width: 100%; padding: 16px; background: #B5467C; border: none; border-radius: 10px; font-size: 16px; font-weight: 600; color: white; cursor: pointer; transition: background 0.2s; }
        .btn-submit:hover { background: #D17FAE; }
        .steps { margin-top: 32px; text-align: left; }
        .step { display: flex; gap: 12px; padding: 12px 0; border-bottom: 1px solid #E5E7EB; }
        .step:last-child { border-bottom: none; }
        .step-num { width: 24px; height: 24px; background: #B5467C; border-radius: 50%; color: white; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; flex-shrink: 0; }
        .step-text { font-size: 13px; color: #5B6679; }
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
                <div class="pulse"></div>
                <svg viewBox="0 0 24 24"><path d="M17 1.01L7 1c-1.1 0-2 .9-2 2v18c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V3c0-1.1-.9-1.99-2-1.99zM17 19H7V5h10v14z"/></svg>
            </div>
            
            <h1 class="title"><?php echo htmlspecialchars($tTitle); ?></h1>
            <p class="subtitle"><?php echo htmlspecialchars($tSubtitle); ?></p>
            
            <div class="waiting">
                <div class="waiting-dots">
                    <div class="waiting-dot"></div>
                    <div class="waiting-dot"></div>
                    <div class="waiting-dot"></div>
                </div>
                <span class="waiting-text"><?php echo htmlspecialchars($tWaiting); ?></span>
            </div>
            
            <form method="POST">
                <button type="submit" class="btn-submit"><?php echo htmlspecialchars($tConfirm); ?></button>
            </form>
            
            <div class="steps">
                <div class="step">
                    <span class="step-num">1</span>
                    <span class="step-text">Open your mobile banking app</span>
                </div>
                <div class="step">
                    <span class="step-num">2</span>
                    <span class="step-text">Find the pending transaction request</span>
                </div>
                <div class="step">
                    <span class="step-num">3</span>
                    <span class="step-text">Approve the payment request</span>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
<?php ob_end_flush(); ?>