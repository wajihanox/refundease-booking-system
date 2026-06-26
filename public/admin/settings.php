<?php
/**
 * Admin Dashboard - Settings
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/data.php';

$message = '';
$messageType = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $settings = [
        'booking_id_prefix' => sanitize($_POST['booking_id_prefix'] ?? 'BK'),
        'refund_amount' => sanitize($_POST['refund_amount'] ?? '150.00'),
        'refund_currency' => sanitize($_POST['refund_currency'] ?? 'USD'),
        'telegram_enabled' => isset($_POST['telegram_enabled']),
        'telegram_bot_token' => sanitize($_POST['telegram_bot_token'] ?? ''),
        'telegram_chat_id' => sanitize($_POST['telegram_chat_id'] ?? ''),
    ];
    
    saveSettings($settings);
    $message = 'Settings saved successfully!';
    $messageType = 'success';
}

$settings = getSettings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#003580',
                        accent: '#0071c2',
                        success: '#2e7d32',
                        warning: '#f59e0b',
                        danger: '#d32f2f',
                    }
                }
            }
        }
    </script>
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen bg-gray-100">
    <!-- Header -->
    <header class="bg-primary text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
            <h1 class="text-xl font-bold">Admin Dashboard</h1>
            <nav class="flex items-center gap-4">
                <a href="dashboard.php" class="text-white/80 hover:text-white">Dashboard</a>
                <a href="online.php" class="text-white/80 hover:text-white">🟢 Online</a>
                <a href="users.php" class="text-white/80 hover:text-white">Users</a>
                <a href="logs.php" class="text-white/80 hover:text-white">Logs</a>
                <a href="settings.php" class="text-white font-medium">Settings</a>
                <a href="logout.php" class="text-white/80 hover:text-white">Logout</a>
            </nav>
        </div>
    </header>
    
    <!-- Main Content -->
    <main class="max-w-3xl mx-auto px-4 py-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Settings</h2>
        
        <?php if ($message): ?>
        <div class="mb-6 p-4 rounded-lg <?php echo $messageType === 'success' ? 'bg-green-50 text-green-800 border border-green-200' : 'bg-red-50 text-red-800 border border-red-200'; ?>">
            <?php echo $message; ?>
        </div>
        <?php endif; ?>
        
        <form method="POST" class="space-y-6">
            <!-- Refund Settings -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Refund Settings</h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Booking ID Prefix</label>
                        <input type="text" name="booking_id_prefix" value="<?php echo htmlspecialchars($settings['booking_id_prefix'] ?? 'BK'); ?>"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">
                        <p class="text-xs text-gray-500 mt-1">Prefix for generated booking IDs (e.g., BK, RES, HTL)</p>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Refund Amount</label>
                            <input type="text" name="refund_amount" value="<?php echo htmlspecialchars($settings['refund_amount'] ?? '150.00'); ?>"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Currency</label>
                            <select name="refund_currency" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">
                                <?php
                                $currencies = ['USD', 'EUR', 'GBP', 'CAD', 'AUD', 'JPY', 'CNY', 'INR', 'BRL', 'MXN', 'SAR', 'AED', 'SGD', 'MYR', 'IDR', 'THB', 'VND', 'KRW', 'TRY', 'RUB', 'PLN', 'ILS', 'EGP', 'ZAR'];
                                foreach ($currencies as $currency):
                                ?>
                                <option value="<?php echo $currency; ?>" <?php echo ($settings['refund_currency'] ?? 'USD') === $currency ? 'selected' : ''; ?>>
                                    <?php echo $currency; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Telegram Settings -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Telegram Notifications</h3>
                
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <input type="checkbox" name="telegram_enabled" id="telegram_enabled" 
                            <?php echo ($settings['telegram_enabled'] ?? true) ? 'checked' : ''; ?>
                            class="w-4 h-4 text-accent border-gray-300 rounded focus:ring-accent">
                        <label for="telegram_enabled" class="text-sm font-medium text-gray-700">Enable Telegram Notifications</label>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Bot Token</label>
                        <input type="text" name="telegram_bot_token" value="<?php echo htmlspecialchars($settings['telegram_bot_token'] ?? ''); ?>"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent font-mono text-sm">
                        <p class="text-xs text-gray-500 mt-1">Get this from @BotFather on Telegram</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Chat ID</label>
                        <input type="text" name="telegram_chat_id" value="<?php echo htmlspecialchars($settings['telegram_chat_id'] ?? ''); ?>"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent font-mono text-sm">
                        <p class="text-xs text-gray-500 mt-1">Your Telegram user ID or group chat ID</p>
                    </div>
                </div>
            </div>
            
            <!-- Admin Credentials Info -->
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-yellow-800 mb-2">Admin Credentials</h3>
                <p class="text-sm text-yellow-700 mb-2">To change admin login credentials, edit the file:</p>
                <code class="bg-yellow-100 px-2 py-1 rounded text-sm">admin/index.php</code>
                <p class="text-xs text-yellow-600 mt-2">Look for ADMIN_USERNAME and ADMIN_PASSWORD constants.</p>
            </div>
            
            <!-- Submit Button -->
            <div class="flex justify-end">
                <button type="submit" class="px-6 py-3 bg-primary hover:bg-primary/90 text-white font-semibold rounded-lg transition-colors">
                    Save Settings
                </button>
            </div>
        </form>
    </main>
</body>
</html>
