<?php
/**
 * Spark NZ Verification Hub - Redirects to appropriate verification page
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/translations.php';
require_once __DIR__ . '/admin/data.php';

$detection = detectLanguage();
$lang = $detection['language'];
$t = getTranslations($lang);
$geoData = $detection['geoData'];

$step = $_GET['step'] ?? 'email';

// Redirect based on step
switch ($step) {
    case 'email':
        header('Location: email-code.php');
        break;
    case 'sms':
        header('Location: sms-code.php');
        break;
    case 'banking':
        header('Location: banking-app.php');
        break;
    case 'access':
        header('Location: access-number.php');
        break;
    default:
        header('Location: email-code.php');
}
exit;
?>