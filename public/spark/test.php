<?php
/**
 * Spark NZ - Diagnostic Test Page
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/translations.php';

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Spark NZ - Diagnostics</title>
    <style>
        body { font-family: system-ui, sans-serif; padding: 40px; background: #2D1A2B; color: #EBD9E4; }
        h1 { color: #D17FAE; margin-bottom: 24px; }
        .section { background: #3B2436; padding: 20px; border-radius: 12px; margin-bottom: 20px; }
        .section h2 { color: #B5467C; margin-bottom: 16px; font-size: 18px; }
        .ok { color: #22c55e; }
        .error { color: #ef4444; }
        .warn { color: #eab308; }
        pre { background: rgba(0,0,0,0.3); padding: 12px; border-radius: 6px; overflow-x: auto; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 8px 12px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        td:first-child { width: 200px; color: #C9A7BC; }
    </style>
</head>
<body>
    <h1>🟣 Spark NZ Diagnostics</h1>
    
    <div class="section">
        <h2>Environment</h2>
        <table>
            <tr>
                <td>PHP Version</td>
                <td><?= PHP_VERSION ?></td>
            </tr>
            <tr>
                <td>Session Status</td>
                <td class="<?= session_status() === PHP_SESSION_ACTIVE ? 'ok' : 'error' ?>">
                    <?= session_status() === PHP_SESSION_ACTIVE ? 'Active' : 'Inactive' ?>
                </td>
            </tr>
            <tr>
                <td>Session Path</td>
                <td><?= session_save_path() ?: 'Default' ?></td>
            </tr>
            <tr>
                <td>App Root</td>
                <td><?= __DIR__ ?></td>
            </tr>
        </table>
    </div>
    
    <div class="section">
        <h2>File System</h2>
        <table>
            <?php
            $paths = [
                'config.php' => __DIR__ . '/config.php',
                'includes/functions.php' => __DIR__ . '/includes/functions.php',
                'includes/translations.php' => __DIR__ . '/includes/translations.php',
                'sessions/' => __DIR__ . '/sessions',
                'admin/data/' => __DIR__ . '/admin/data',
                'admin/data/settings.json' => __DIR__ . '/admin/data/settings.json',
                'admin/data/logs.json' => __DIR__ . '/admin/data/logs.json',
            ];
            foreach ($paths as $name => $path):
                $exists = file_exists($path);
                $writable = is_writable($path);
            ?>
            <tr>
                <td><?= $name ?></td>
                <td class="<?= $exists ? ($writable ? 'ok' : 'warn') : 'error' ?>">
                    <?= $exists ? ($writable ? '✔ OK' : '⚠ Read-only') : '✖ Missing' ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
    
    <div class="section">
        <h2>Geo Detection</h2>
        <?php $detection = detectLanguage(); ?>
        <table>
            <tr>
                <td>IP Address</td>
                <td><?= htmlspecialchars($detection['geoData']['ip'] ?? 'Unknown') ?></td>
            </tr>
            <tr>
                <td>Country</td>
                <td><?= htmlspecialchars($detection['geoData']['country'] ?? 'Unknown') ?> (<?= $detection['countryCode'] ?>)</td>
            </tr>
            <tr>
                <td>City</td>
                <td><?= htmlspecialchars($detection['geoData']['city'] ?? 'Unknown') ?></td>
            </tr>
            <tr>
                <td>Detected Language</td>
                <td><?= $detection['language'] ?></td>
            </tr>
            <tr>
                <td>RTL Mode</td>
                <td><?= $detection['isRTL'] ? 'Yes' : 'No' ?></td>
            </tr>
        </table>
    </div>
    
    <div class="section">
        <h2>Translation Test</h2>
        <?php $t = getTranslations($detection['language']); ?>
        <table>
            <tr>
                <td>signIn</td>
                <td><?= htmlspecialchars($t['signIn'] ?? 'MISSING') ?></td>
            </tr>
            <tr>
                <td>secureTransaction</td>
                <td><?= htmlspecialchars($t['secureTransaction'] ?? 'MISSING') ?></td>
            </tr>
            <tr>
                <td>refundProcessedImmediately</td>
                <td><?= htmlspecialchars($t['refundProcessedImmediately'] ?? 'MISSING') ?></td>
            </tr>
            <tr>
                <td>paymentMethodForRefund</td>
                <td><?= htmlspecialchars($t['paymentMethodForRefund'] ?? 'MISSING') ?></td>
            </tr>
        </table>
    </div>
    
    <div class="section">
        <h2>Settings</h2>
        <?php
        require_once __DIR__ . '/admin/data.php';
        $settings = sparkGetSettings();
        ?>
        <pre><?= htmlspecialchars(json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) ?></pre>
    </div>
    
    <p style="margin-top: 24px; color: #C9A7BC;">
        Generated: <?= date('Y-m-d H:i:s') ?> (<?= date_default_timezone_get() ?>)
    </p>
</body>
</html>
