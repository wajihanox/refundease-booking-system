<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/translations.php';

$currentLang = getCurrentLanguage();
$t = getTranslations($currentLang);
$isRTL = isRTL($currentLang);
$dir = $isRTL ? 'rtl' : 'ltr';
?>
<!DOCTYPE html>
<html lang="<?php echo strtolower($currentLang); ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> - <?php echo $t['refundRequest']; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#003580',
                        'primary-dark': '#00224f',
                        accent: '#0071c2',
                        'accent-dark': '#005999',
                        surface: '#ffffff',
                        muted: '#f5f5f5',
                        ink: '#1a1a1a',
                        'ink-muted': '#6b6b6b',
                        'ink-subtle': '#8c8c8c',
                        line: '#e0e0e0',
                        danger: '#d32f2f',
                        'danger-bg': '#ffebee',
                        success: '#2e7d32',
                        'success-bg': '#e8f5e9',
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', system-ui, sans-serif;
        }
        .animate-spin {
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .animate-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: .5; }
        }
    </style>
</head>
<body class="bg-muted min-h-screen">
