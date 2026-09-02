<?php
/**
 * Test file to diagnose PHP issues
 */
echo "<h1>PHP Test</h1>";

// Test 1: PHP is working
echo "<p>✅ PHP is working</p>";

// Test 2: Check PHP version
echo "<p>PHP Version: " . phpversion() . "</p>";

// Test 3: Check if session can start
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}
echo "<p>Session Status: " . (session_status() === PHP_SESSION_ACTIVE ? '✅ Active' : '❌ Not active') . "</p>";

// Test 4: Check if we can include config
try {
    require_once __DIR__ . '/../config.php';
    echo "<p>✅ config.php loaded</p>";
} catch (Exception $e) {
    echo "<p>❌ config.php error: " . $e->getMessage() . "</p>";
}

// Test 5: Check if we can include functions
try {
    require_once __DIR__ . '/../includes/functions.php';
    echo "<p>✅ functions.php loaded</p>";
} catch (Exception $e) {
    echo "<p>❌ functions.php error: " . $e->getMessage() . "</p>";
}

// Test 6: Check if we can include translations
try {
    require_once __DIR__ . '/../includes/translations.php';
    echo "<p>✅ translations.php loaded</p>";
} catch (Exception $e) {
    echo "<p>❌ translations.php error: " . $e->getMessage() . "</p>";
}

// Test 7: Check if amazon data.php can be loaded
try {
    require_once __DIR__ . '/admin/data.php';
    echo "<p>✅ amazon admin/data.php loaded</p>";
} catch (Exception $e) {
    echo "<p>❌ amazon admin/data.php error: " . $e->getMessage() . "</p>";
}

// Test 8: Check detectLanguage function
if (function_exists('detectLanguage')) {
    $detection = detectLanguage();
    echo "<p>✅ detectLanguage() works - Lang: " . $detection['language'] . "</p>";
} else {
    echo "<p>❌ detectLanguage() not found</p>";
}

// Test 9: Check data directories
$dataDir = __DIR__ . '/admin/data';
if (is_dir($dataDir)) {
    echo "<p>✅ Data directory exists: $dataDir</p>";
    if (is_writable($dataDir)) {
        echo "<p>✅ Data directory is writable</p>";
    } else {
        echo "<p>❌ Data directory is NOT writable</p>";
    }
} else {
    echo "<p>❌ Data directory does NOT exist: $dataDir</p>";
}

// Test 10: Check amazon functions
if (function_exists('amazonGetSettings')) {
    echo "<p>✅ amazonGetSettings() exists</p>";
    $settings = amazonGetSettings();
    echo "<p>Settings: " . json_encode($settings) . "</p>";
} else {
    echo "<p>❌ amazonGetSettings() not found</p>";
}

echo "<h2>All tests complete</h2>";
