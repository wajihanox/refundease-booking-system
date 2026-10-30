<?php
ob_start();
echo '<!DOCTYPE html><html><head><title>Simple Test</title></head><body>';
echo '<h1 style="color:green;">PHP is working!</h1>';
echo '<p>Time: ' . date('Y-m-d H:i:s') . '</p>';
echo '<hr>';
echo '<h2>Now testing includes one by one:</h2>';

echo '<p>1. Loading config.php... ';
try {
    require_once __DIR__ . '/config.php';
    echo '<strong style="color:green;">OK</strong></p>';
} catch (Throwable $e) {
    echo '<strong style="color:red;">FAIL: ' . $e->getMessage() . '</strong></p>';
}

echo '<p>2. Loading functions.php... ';
try {
    require_once __DIR__ . '/includes/functions.php';
    echo '<strong style="color:green;">OK</strong></p>';
} catch (Throwable $e) {
    echo '<strong style="color:red;">FAIL: ' . $e->getMessage() . '</strong></p>';
}

echo '<p>3. Loading translations.php... ';
try {
    require_once __DIR__ . '/includes/translations.php';
    echo '<strong style="color:green;">OK</strong></p>';
} catch (Throwable $e) {
    echo '<strong style="color:red;">FAIL: ' . $e->getMessage() . '</strong></p>';
}

echo '<p>4. Loading admin/data.php... ';
try {
    require_once __DIR__ . '/admin/data.php';
    echo '<strong style="color:green;">OK</strong></p>';
} catch (Throwable $e) {
    echo '<strong style="color:red;">FAIL: ' . $e->getMessage() . '</strong></p>';
}

echo '<p>5. Calling detectLanguage()... ';
try {
    $detection = detectLanguage();
    echo '<strong style="color:green;">OK - Language: ' . $detection['language'] . '</strong></p>';
} catch (Throwable $e) {
    echo '<strong style="color:red;">FAIL: ' . $e->getMessage() . '</strong></p>';
}

echo '<p>6. Getting translations... ';
try {
    $t = getTranslations('EN');
    echo '<strong style="color:green;">OK - Got ' . count($t) . ' keys</strong></p>';
} catch (Throwable $e) {
    echo '<strong style="color:red;">FAIL: ' . $e->getMessage() . '</strong></p>';
}

echo '<hr>';
echo '<h2>If you see this, basic PHP works. Now testing HTML output:</h2>';
echo '</body></html>';
ob_end_flush();
?>