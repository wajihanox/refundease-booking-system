<?php
/**
 * Diagnostic Test
 */
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h1>Spark PHP Diagnostic</h1>";

echo "<h2>1. PHP Version</h2>";
echo "PHP " . phpversion() . "<br>";

echo "<h2>2. Testing Config</h2>";
try {
    require_once __DIR__ . '/config.php';
    echo "Config loaded OK<br>";
} catch (Throwable $e) {
    echo "Config Error: " . $e->getMessage() . "<br>";
}

echo "<h2>3. Testing Functions</h2>";
try {
    require_once __DIR__ . '/includes/functions.php';
    echo "Functions loaded OK<br>";
} catch (Throwable $e) {
    echo "Functions Error: " . $e->getMessage() . "<br>";
}

echo "<h2>4. Testing Translations</h2>";
try {
    require_once __DIR__ . '/includes/translations.php';
    echo "Translations loaded OK<br>";
    $t = getTranslations('EN');
    echo "Got " . count($t) . " translation keys<br>";
} catch (Throwable $e) {
    echo "Translations Error: " . $e->getMessage() . "<br>";
}

echo "<h2>5. Testing Admin Data</h2>";
try {
    require_once __DIR__ . '/admin/data.php';
    echo "Admin Data loaded OK<br>";
} catch (Throwable $e) {
    echo "Admin Data Error: " . $e->getMessage() . "<br>";
}

echo "<h2>6. Testing detectLanguage</h2>";
try {
    $detection = detectLanguage();
    echo "Language: " . $detection['language'] . "<br>";
    echo "Country: " . $detection['countryCode'] . "<br>";
} catch (Throwable $e) {
    echo "detectLanguage Error: " . $e->getMessage() . "<br>";
}

echo "<h2>7. Session Status</h2>";
echo "Session ID: " . session_id() . "<br>";
echo "Session Status: " . session_status() . "<br>";

echo "<h2>8. Directory Check</h2>";
echo "Sessions dir exists: " . (is_dir(__DIR__ . '/sessions') ? 'Yes' : 'No') . "<br>";
echo "Admin data dir exists: " . (is_dir(__DIR__ . '/admin/data') ? 'Yes' : 'No') . "<br>";

echo "<p><strong>All tests complete!</strong></p>";
echo "<p><a href='index.php'>Go to Index</a> | <a href='payment.php'>Go to Payment</a></p>";
