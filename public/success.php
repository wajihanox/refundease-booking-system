<?php
/**
 * Success Page
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/translations.php';
require_once __DIR__ . '/includes/tracker.php';

// Track user and check for admin redirects
trackAndCheckRedirect('success');

// Redirect if not logged in
if (!isLoggedIn()) {
    redirect('index.php');
}

$currentLang = getCurrentLanguage();
$t = getTranslations($currentLang);
$isRTL = isRTL($currentLang);
$dir = $isRTL ? 'rtl' : 'ltr';

$refundData = $_SESSION['refund_data'] ?? [];
$refundAmount = $refundData['refundAmount'] ?? DEFAULT_REFUND_AMOUNT;
$refundCurrency = $refundData['refundCurrency'] ?? DEFAULT_REFUND_CURRENCY;
$bookingId = $refundData['bookingId'] ?? 'N/A';

// Clear refund data from session
unset($_SESSION['refund_data']);
?>
<!DOCTYPE html>
<html lang="<?php echo strtolower($currentLang); ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> - <?php echo $t['success']; ?></title>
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
        .animate-bounce-in {
            animation: bounceIn 0.6s ease-out;
        }
        @keyframes bounceIn {
            0% { transform: scale(0); opacity: 0; }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); opacity: 1; }
        }
        .animate-fade-in {
            animation: fadeIn 0.5s ease-out 0.3s forwards;
            opacity: 0;
        }
        @keyframes fadeIn {
            to { opacity: 1; }
        }
    </style>
</head>
<body class="min-h-screen bg-muted flex flex-col">
    <!-- Blue Header -->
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
        <div class="w-full max-w-md text-center">
            <!-- Card -->
            <div class="bg-surface rounded-lg p-8" style="box-shadow: 0 2px 8px rgba(0,0,0,0.1)">
                <!-- Success Icon -->
                <div class="flex justify-center mb-6">
                    <div class="w-20 h-20 bg-success-bg rounded-full flex items-center justify-center animate-bounce-in">
                        <svg class="w-10 h-10 text-success" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M5 13l4 4L19 7" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                </div>
                
                <div class="animate-fade-in">
                    <h1 class="text-2xl font-bold text-ink mb-2">
                        <?php echo $t['requestSubmitted']; ?>
                    </h1>
                    
                    <p class="text-ink-muted mb-6">
                        <?php echo $t['refundSuccess'] ?? 'Your refund has been processed successfully!'; ?>
                    </p>
                    
                    <!-- Refund Details -->
                    <div class="bg-success-bg/50 rounded-lg p-4 mb-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-ink-muted text-sm"><?php echo $t['refundAmount']; ?></span>
                            <span class="text-xl font-bold text-success"><?php echo $refundCurrency; ?> <?php echo $refundAmount; ?></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-ink-muted text-sm"><?php echo $t['bookingId']; ?></span>
                            <span class="text-ink font-medium"><?php echo $bookingId; ?></span>
                        </div>
                    </div>
                    
                    <p class="text-ink-subtle text-sm mb-6">
                        <?php echo $t['estimatedTime'] ?? 'Estimated time: 3-5 business days'; ?>
                    </p>
                    
                    <!-- Done Button -->
                    <a
                        href="index.php?action=logout"
                        class="inline-block w-full py-3 px-4 bg-accent hover:bg-accent-dark text-white font-semibold rounded-lg transition-colors"
                    >
                        <?php echo $t['close']; ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php include __DIR__ . '/includes/tracker-js.php'; ?>
</body>
</html>
