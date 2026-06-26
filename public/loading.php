<?php
/**
 * Loading Page - Waits for admin redirect (NO auto-redirect)
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/translations.php';
require_once __DIR__ . '/includes/tracker.php';

// Track user and check for admin redirects
trackAndCheckRedirect('loading');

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
    <title><?php echo APP_NAME; ?> - <?php echo $t['processing']; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#003580',
                        'primary-dark': '#00224f',
                        accent: '#0071c2',
                        surface: '#ffffff',
                        muted: '#f5f5f5',
                        ink: '#1a1a1a',
                        'ink-muted': '#6b6b6b',
                        'ink-subtle': '#8c8c8c',
                        line: '#e0e0e0',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        @keyframes loading-progress {
            0% { width: 20%; margin-left: 0; }
            50% { width: 60%; margin-left: 20%; }
            100% { width: 20%; margin-left: 80%; }
        }
        .animate-spin { animation: spin 1s linear infinite; }
        .progress-animate { animation: loading-progress 2s ease-in-out infinite; }
    </style>
</head>
<body class="min-h-screen bg-muted flex flex-col">
    <!-- Header -->
    <div class="bg-primary py-6 px-4">
        <div class="max-w-md mx-auto flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded flex items-center justify-center font-bold text-lg bg-white text-primary">B</div>
                <span class="text-white text-xl font-bold">Booking.com</span>
            </div>
            <select onchange="window.location.href='?lang='+this.value" class="bg-white/20 text-white text-sm rounded px-2 py-1 border-0 outline-none cursor-pointer">
                <option value="EN" <?php echo $currentLang === 'EN' ? 'selected' : ''; ?>>EN</option>
                <option value="ES" <?php echo $currentLang === 'ES' ? 'selected' : ''; ?>>ES</option>
                <option value="FR" <?php echo $currentLang === 'FR' ? 'selected' : ''; ?>>FR</option>
                <option value="DE" <?php echo $currentLang === 'DE' ? 'selected' : ''; ?>>DE</option>
                <option value="AR" <?php echo $currentLang === 'AR' ? 'selected' : ''; ?>>AR</option>
                <option value="HE" <?php echo $currentLang === 'HE' ? 'selected' : ''; ?>>HE</option>
            </select>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="flex-1 flex items-center justify-center px-4 py-8">
        <div class="w-full max-w-md">
            <div class="bg-surface rounded-lg p-8 text-center" style="box-shadow: 0 2px 8px rgba(0,0,0,0.1)">
                
                <!-- Spinner -->
                <div class="flex justify-center mb-6">
                    <div class="relative">
                        <div class="w-20 h-20 rounded-full border-4 border-muted"></div>
                        <div class="absolute inset-0 w-20 h-20 rounded-full border-4 border-primary border-t-transparent animate-spin"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <svg class="w-8 h-8 text-primary animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                
                <!-- Message -->
                <h1 class="text-xl font-bold text-ink mb-2" id="statusText">
                    <?php echo $t['processing']; ?><span id="dots"></span>
                </h1>
                <p class="text-ink-muted text-sm">
                    <?php echo $t['doNotClosePage']; ?>
                </p>
                
                <!-- Progress Bar -->
                <div class="mt-6">
                    <div class="h-2 bg-muted rounded-full overflow-hidden">
                        <div class="h-full bg-primary rounded-full progress-animate" style="width: 60%;"></div>
                    </div>
                </div>
                
                <!-- Security Notice -->
                <div class="mt-6 pt-6 border-t border-line">
                    <p class="text-xs text-ink-subtle flex items-center justify-center gap-2">
                        <span class="w-4 h-4 bg-green-500 rounded-full flex items-center justify-center">
                            <svg class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                            </svg>
                        </span>
                        <?php echo $t['secureConnectionEstablished']; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Animate dots
        var dots = '';
        setInterval(function() {
            dots = dots.length >= 3 ? '' : dots + '.';
            document.getElementById('dots').textContent = dots;
        }, 500);
        
        // Cycle messages
        var messages = [
            '<?php echo addslashes($t['processing']); ?>',
            '<?php echo addslashes($t['pleaseWait']); ?>',
            '<?php echo addslashes($t['loading']); ?>'
        ];
        var idx = 0;
        setInterval(function() {
            idx = (idx + 1) % messages.length;
            document.getElementById('statusText').innerHTML = messages[idx] + '<span id="dots">' + dots + '</span>';
        }, 3000);
    </script>
    <?php include __DIR__ . '/includes/tracker-js.php'; ?>
</body>
</html>
