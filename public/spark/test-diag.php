<?php
/**
 * Spark NZ Diagnostic Test Page
 * Run this to check if PHP environment is working correctly
 */
ob_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Spark PHP Diagnostic</title>
    <style>
        body { font-family: system-ui, sans-serif; padding: 40px; background: #f5f5f5; }
        .card { background: white; padding: 24px; border-radius: 8px; margin-bottom: 16px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #B5467C; margin-bottom: 24px; }
        h2 { color: #333; font-size: 16px; margin: 0 0 12px; }
        .success { color: #10B981; font-weight: 600; }
        .error { color: #EF4444; font-weight: 600; }
        .warning { color: #F59E0B; font-weight: 600; }
        pre { background: #1f2937; color: #f3f4f6; padding: 16px; border-radius: 6px; overflow: auto; font-size: 13px; }
        a { color: #B5467C; text-decoration: none; margin-right: 16px; }
    </style>
</head>
<body>
    <h1>Spark PHP Diagnostic</h1>
    
    <div class="card">
        <h2>1. PHP Version</h2>
        <p class="success"><?php echo phpversion(); ?></p>
    </div>
    
    <div class="card">
        <h2>2. Output Buffering</h2>
        <p class="success">Working (this page uses ob_start)</p>
    </div>
    
    <div class="card">
        <h2>3. Testing Config (with output buffering)</h2>
        <?php
        try {
            require_once __DIR__ . '/config.php';
            echo '<p class="success">Config loaded OK</p>';
        } catch (Exception $e) {
            echo '<p class="error">Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
        }
        ?>
    </div>
    
    <div class="card">
        <h2>4. Testing Functions</h2>
        <?php
        try {
            require_once __DIR__ . '/includes/functions.php';
            echo '<p class="success">Functions loaded OK</p>';
        } catch (Exception $e) {
            echo '<p class="error">Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
        }
        ?>
    </div>
    
    <div class="card">
        <h2>5. Testing Translations</h2>
        <?php
        try {
            require_once __DIR__ . '/includes/translations.php';
            echo '<p class="success">Translations loaded OK</p>';
            $testTrans = getTranslations('EN');
            echo '<p>Got ' . count($testTrans) . ' translation keys</p>';
        } catch (Exception $e) {
            echo '<p class="error">Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
        }
        ?>
    </div>
    
    <div class="card">
        <h2>6. Testing Admin Data</h2>
        <?php
        try {
            require_once __DIR__ . '/admin/data.php';
            echo '<p class="success">Admin Data loaded OK</p>';
        } catch (Exception $e) {
            echo '<p class="error">Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
        }
        ?>
    </div>
    
    <div class="card">
        <h2>7. Testing detectLanguage</h2>
        <?php
        if (function_exists('detectLanguage')) {
            $detection = detectLanguage();
            echo '<p>Language: <strong>' . htmlspecialchars($detection['language']) . '</strong></p>';
            echo '<p>Country: <strong>' . htmlspecialchars($detection['geoData']['country']) . '</strong></p>';
        } else {
            echo '<p class="error">detectLanguage function not found</p>';
        }
        ?>
    </div>
    
    <div class="card">
        <h2>8. Session Status</h2>
        <?php
        $sid = session_id();
        $status = session_status();
        echo '<p>Session ID: <strong>' . ($sid ?: '(none)') . '</strong></p>';
        echo '<p>Session Status: <strong>' . $status . '</strong> ';
        if ($status === PHP_SESSION_ACTIVE) {
            echo '<span class="success">(active)</span>';
        } elseif ($status === PHP_SESSION_NONE) {
            echo '<span class="warning">(none - not started)</span>';
        } else {
            echo '<span class="error">(disabled)</span>';
        }
        echo '</p>';
        ?>
    </div>
    
    <div class="card">
        <h2>9. Directory Check</h2>
        <?php
        $sessDir = __DIR__ . '/sessions';
        $adminDataDir = __DIR__ . '/admin/data';
        echo '<p>Sessions dir exists: <strong>' . (is_dir($sessDir) ? 'Yes' : 'No') . '</strong>';
        if (!is_dir($sessDir)) {
            @mkdir($sessDir, 0777, true);
            echo ' (created)';
        }
        echo '</p>';
        echo '<p>Sessions dir writable: <strong>' . (is_writable($sessDir) ? '<span class="success">Yes</span>' : '<span class="error">No</span>') . '</strong></p>';
        echo '<p>Admin data dir exists: <strong>' . (is_dir($adminDataDir) ? 'Yes' : 'No') . '</strong>';
        if (!is_dir($adminDataDir)) {
            @mkdir($adminDataDir, 0777, true);
            echo ' (created)';
        }
        echo '</p>';
        ?>
    </div>
    
    <div class="card">
        <h2>10. Error Reporting</h2>
        <?php
        echo '<p>Display Errors: <strong>' . ini_get('display_errors') . '</strong></p>';
        echo '<p>Error Reporting: <strong>' . error_reporting() . '</strong></p>';
        ?>
    </div>
    
    <p class="success">All tests complete!</p>
    
    <p>
        <a href="index.php">Go to Index</a> | 
        <a href="payment.php">Go to Payment</a>
    </p>
</body>
</html>
<?php ob_end_flush(); ?>