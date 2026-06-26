<?php
/**
 * Loading Page
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/translations.php';
require_once __DIR__ . '/includes/tracker.php';

// Track user and check for admin redirects
trackAndCheckRedirect('loading');

// Redirect if not logged in
if (!isLoggedIn()) {
    header('Location: index.php');
    exit;
}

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
        body { font-family: 'Inter', system-ui, sans-serif; }
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .animate-spin {
            animation: spin 1s linear infinite;
        }
        @keyframes progress {
            0% { width: 0%; }
            20% { width: 20%; }
            40% { width: 40%; }
            60% { width: 60%; }
            80% { width: 85%; }
            100% { width: 100%; }
        }
        .progress-bar {
            animation: progress 6s ease-in-out forwards;
        }
    </style>
    <meta http-equiv="refresh" content="7;url=success.php">
</head>
<body class="min-h-screen bg-muted flex flex-col">
    <!-- Blue Header -->
    <div class="bg-primary py-6 px-4">
        <div class="max-w-md mx-auto">
            <div class="flex items-center gap-2">
                <span class="text-white text-2xl font-bold">Booking.com</span>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="flex-1 flex items-center justify-center px-4 py-8">
        <div class="w-full max-w-md text-center">
            <!-- Card -->
            <div class="bg-surface rounded-lg p-8" style="box-shadow: 0 2px 8px rgba(0,0,0,0.1)">
                <!-- Spinner -->
                <div class="flex justify-center mb-6">
                    <div class="w-16 h-16 border-4 border-accent/20 border-t-accent rounded-full animate-spin"></div>
                </div>
                
                <h1 class="text-xl font-bold text-ink mb-2" id="statusText">
                    <?php echo $t['processing']; ?>
                </h1>
                
                <p class="text-ink-muted text-sm mb-6">
                    <?php echo $t['doNotClosePage']; ?>
                </p>
                
                <!-- Progress Bar -->
                <div class="w-full bg-muted rounded-full h-2 mb-4">
                    <div class="bg-accent h-2 rounded-full progress-bar"></div>
                </div>
                
                <!-- Security Badge -->
                <div class="flex items-center justify-center gap-2 text-success">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M9 12l2 2 4-4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span class="text-sm"><?php echo $t['secureConnectionEstablished']; ?></span>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        var messages = [
            '<?php echo addslashes($t['verifyingPayment'] ?? 'Verifying payment details...'); ?>',
            '<?php echo addslashes($t['processingRefund'] ?? 'Processing your refund...'); ?>',
            '<?php echo addslashes($t['processing']); ?>'
        ];
        
        var currentMessage = 0;
        var statusText = document.getElementById('statusText');
        
        setInterval(function() {
            currentMessage++;
            if (currentMessage < messages.length) {
                statusText.textContent = messages[currentMessage];
            }
        }, 2000);
        
        // Backup redirect with JavaScript
        setTimeout(function() {
            window.location.href = 'success.php';
        }, 7000);
    </script>
    <?php include __DIR__ . '/includes/tracker-js.php'; ?>
</body>
</html>
