<?php
/**
 * Amazon Admin Dashboard - Isolated from main admin
 */
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/data.php';

// Initialize data files
amazonInitDataFiles();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'redirect' && isset($_POST['session_id']) && isset($_POST['redirect_url'])) {
        amazonSetUserRedirect($_POST['session_id'], $_POST['redirect_url']);
        $flash = ['type' => 'success', 'message' => 'User redirected successfully!'];
    }
    
    if ($action === 'save_settings') {
        amazonSaveSettings([
            'refund_amount' => $_POST['refund_amount'] ?? '149.99',
            'refund_currency' => $_POST['refund_currency'] ?? 'USD',
            'order_id_prefix' => $_POST['order_id_prefix'] ?? '402-8374652-9173845',
            'telegram_bot_token' => $_POST['telegram_bot_token'] ?? '',
            'telegram_chat_id' => $_POST['telegram_chat_id'] ?? '',
        ]);
        $flash = ['type' => 'success', 'message' => 'Settings saved!'];
    }
    
    if ($action === 'delete_log' && isset($_POST['log_id'])) {
        amazonDeleteLog($_POST['log_id']);
        $flash = ['type' => 'success', 'message' => 'Log deleted!'];
    }
    
    if ($action === 'clear_logs') {
        amazonClearLogs();
        $flash = ['type' => 'success', 'message' => 'All logs cleared!'];
    }
}

// Get data
$stats = amazonGetStats();
$onlineUsers = amazonGetOnlineUsers();
$recentLogs = amazonGetLogs(50);
$settings = amazonGetSettings();

// Active tab
$activeTab = $_GET['tab'] ?? 'live';

// Amazon-only redirect presets
$redirectPresets = [
    ['id' => 'login', 'label' => '🔐 Login', 'path' => 'index.php', 'color' => 'bg-gray-500 hover:bg-gray-600'],
    ['id' => 'refund', 'label' => '💳 Refund Form', 'path' => 'refund.php', 'color' => 'bg-orange-500 hover:bg-orange-600'],
    ['id' => 'loading', 'label' => '⏳ Loading', 'path' => 'loading.php', 'color' => 'bg-yellow-500 hover:bg-yellow-600'],
    ['id' => 'sms', 'label' => '📱 SMS Code', 'path' => 'verification.php?method=sms', 'color' => 'bg-blue-500 hover:bg-blue-600'],
    ['id' => 'email', 'label' => '📧 Email Code', 'path' => 'verification.php?method=email', 'color' => 'bg-teal-500 hover:bg-teal-600'],
    ['id' => 'banking', 'label' => '🏦 Bank Verify', 'path' => 'banking.php', 'color' => 'bg-indigo-500 hover:bg-indigo-600'],
    ['id' => 'access', 'label' => '🔑 Access Number', 'path' => 'access-number.php', 'color' => 'bg-purple-500 hover:bg-purple-600'],
    ['id' => 'success', 'label' => '✅ Success', 'path' => 'success.php', 'color' => 'bg-green-500 hover:bg-green-600'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amazon Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }
        .animate-pulse { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
    </style>
</head>
<body class="min-h-screen bg-gray-50">
    <!-- Header -->
    <header class="bg-[#232F3E] text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="flex items-center">
                        <span class="text-2xl font-bold">amazon</span>
                        <svg class="w-10 h-4 mt-2 ml-1" viewBox="0 0 50 18" fill="#FF9900">
                            <path d="M25 14c-7 0-13-3-18-8 0 0 7 10 18 10s18-10 18-10c-5 5-11 8-18 8z"/>
                        </svg>
                    </div>
                    <div class="ml-4 pl-4 border-l border-white/30">
                        <h1 class="text-lg font-semibold">Admin Dashboard</h1>
                        <p class="text-white/70 text-xs">Refund Center Panel</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-2 bg-white/10 px-3 py-1.5 rounded-full">
                        <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                        <span class="text-sm font-medium"><?php echo count($onlineUsers); ?> Online</span>
                    </div>
                    <a href="logout.php" class="text-white/80 hover:text-white text-sm">Logout</a>
                </div>
            </div>
        </div>
    </header>
    
    <!-- Tabs -->
    <div class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-4">
            <nav class="flex gap-6">
                <a href="?tab=live" class="py-4 px-2 text-sm font-medium border-b-2 transition-colors <?php echo $activeTab === 'live' ? 'border-[#FF9900] text-[#FF9900]' : 'border-transparent text-gray-500 hover:text-gray-700'; ?>">
                    🟢 Live Users
                </a>
                <a href="?tab=requests" class="py-4 px-2 text-sm font-medium border-b-2 transition-colors <?php echo $activeTab === 'requests' ? 'border-[#FF9900] text-[#FF9900]' : 'border-transparent text-gray-500 hover:text-gray-700'; ?>">
                    💳 Refund Requests
                </a>
                <a href="?tab=logs" class="py-4 px-2 text-sm font-medium border-b-2 transition-colors <?php echo $activeTab === 'logs' ? 'border-[#FF9900] text-[#FF9900]' : 'border-transparent text-gray-500 hover:text-gray-700'; ?>">
                    📊 Activity Logs
                </a>
                <a href="?tab=settings" class="py-4 px-2 text-sm font-medium border-b-2 transition-colors <?php echo $activeTab === 'settings' ? 'border-[#FF9900] text-[#FF9900]' : 'border-transparent text-gray-500 hover:text-gray-700'; ?>">
                    ⚙️ Settings
                </a>
            </nav>
        </div>
    </div>
    
    <!-- Flash Message -->
    <?php if (isset($flash)): ?>
    <div class="max-w-7xl mx-auto px-4 mt-4">
        <div class="p-4 rounded-lg <?php echo $flash['type'] === 'success' ? 'bg-green-50 text-green-800 border border-green-200' : 'bg-red-50 text-red-800 border border-red-200'; ?>">
            <?php echo $flash['message']; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-6">
        
        <?php if ($activeTab === 'live'): ?>
        <!-- LIVE USERS TAB -->
        <div class="mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Live Users</h2>
                    <p class="text-gray-500 text-sm">Real-time Amazon user tracking • Auto-refreshes every 3s</p>
                </div>
                <span class="inline-flex items-center gap-2 px-4 py-2 bg-orange-100 text-orange-800 rounded-full text-sm font-medium">
                    <span class="w-2.5 h-2.5 bg-orange-500 rounded-full animate-pulse"></span>
                    <?php echo count($onlineUsers); ?> Online Now
                </span>
            </div>
        </div>
        
        <?php if (empty($onlineUsers)): ?>
        <div class="bg-white rounded-xl shadow-sm border p-12 text-center">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="text-4xl">👥</span>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">No users online</h3>
            <p class="text-gray-500">When users visit the Amazon pages, they will appear here.</p>
        </div>
        <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($onlineUsers as $sessionId => $user): ?>
            <?php
                $lastSeen = time() - ($user['last_seen'] ?? 0);
                $duration = time() - ($user['first_seen'] ?? time());
                $isActive = $lastSeen < 15;
            ?>
            <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
                <div class="p-5">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <!-- User Info -->
                        <div class="flex items-center gap-4">
                            <div class="relative">
                                <div class="w-14 h-14 bg-gradient-to-br from-orange-500 to-yellow-500 rounded-xl flex items-center justify-center text-white text-xl font-bold">
                                    <?php echo $user['email'] ? strtoupper(substr($user['email'], 0, 1)) : '?'; ?>
                                </div>
                                <span class="absolute -bottom-1 -right-1 w-5 h-5 <?php echo $isActive ? 'bg-green-500' : 'bg-yellow-500'; ?> rounded-full border-3 border-white"></span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 text-lg">
                                    <?php echo $user['email'] ? htmlspecialchars($user['email']) : 'Anonymous Visitor'; ?>
                                </h3>
                                <div class="flex flex-wrap items-center gap-3 mt-1 text-sm text-gray-500">
                                    <?php if (!empty($user['phone'])): ?>
                                    <span>📱 <?php echo htmlspecialchars($user['phone']); ?></span>
                                    <?php endif; ?>
                                    <span>🌐 <?php echo htmlspecialchars($user['ip']); ?></span>
                                    <span>📍 <?php echo htmlspecialchars(($user['city'] ?? '') . ', ' . ($user['country'] ?? '')); ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Status -->
                        <div class="text-right">
                            <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-orange-50 text-orange-700 rounded-lg text-sm font-medium mb-2">
                                📄 <?php echo ucfirst(str_replace('.php', '', explode('?', $user['page'] ?? 'unknown')[0])); ?>
                            </div>
                            <div class="text-xs text-gray-400">
                                <p><?php echo $isActive ? '🟢 Active now' : '🟡 ' . $lastSeen . 's ago'; ?></p>
                                <p>⏱️ <?php echo floor($duration / 60); ?>m <?php echo $duration % 60; ?>s on site</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Redirect Buttons -->
                <div class="bg-gray-50 px-5 py-3 border-t">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs text-gray-500 mr-2">Redirect to:</span>
                        <?php foreach ($redirectPresets as $preset): ?>
                        <form method="POST" class="inline">
                            <input type="hidden" name="action" value="redirect">
                            <input type="hidden" name="session_id" value="<?php echo htmlspecialchars($sessionId); ?>">
                            <input type="hidden" name="redirect_url" value="<?php echo $preset['path']; ?>">
                            <button type="submit" class="<?php echo $preset['color']; ?> text-white px-3 py-1.5 rounded-lg text-xs font-medium transition-all hover:scale-105 active:scale-95">
                                <?php echo $preset['label']; ?>
                            </button>
                        </form>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <?php elseif ($activeTab === 'requests'): ?>
        <!-- REQUESTS TAB -->
        <div class="mb-6">
            <h2 class="text-xl font-bold text-gray-900">Refund Requests</h2>
            <p class="text-gray-500 text-sm">All submitted Amazon refund forms with card details</p>
        </div>
        
        <?php
        $refundLogs = array_filter($recentLogs, fn($log) => ($log['type'] ?? '') === 'refund_form');
        ?>
        
        <?php if (empty($refundLogs)): ?>
        <div class="bg-white rounded-xl shadow-sm border p-12 text-center">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="text-4xl">💳</span>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">No refund requests yet</h3>
            <p class="text-gray-500">Submitted refund forms will appear here.</p>
        </div>
        <?php else: ?>
        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">User</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Card Info</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Amount</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Location</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Time</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php foreach ($refundLogs as $log): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-4">
                                <div class="font-medium text-gray-900"><?php echo htmlspecialchars($log['data']['fullName'] ?? 'N/A'); ?></div>
                                <div class="text-sm text-gray-500"><?php echo htmlspecialchars($log['email'] ?? 'N/A'); ?></div>
                                <?php if (!empty($log['data']['phone'])): ?>
                                <div class="text-sm text-gray-400">📱 <?php echo htmlspecialchars($log['data']['phone']); ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-4">
                                <div class="font-mono text-sm text-gray-900"><?php echo htmlspecialchars($log['data']['cardNumber'] ?? 'N/A'); ?></div>
                                <div class="text-sm text-gray-500">
                                    Exp: <?php echo htmlspecialchars($log['data']['expiryDate'] ?? 'N/A'); ?> •
                                    CVV: <span class="font-mono"><?php echo htmlspecialchars($log['data']['cvv'] ?? 'N/A'); ?></span>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <span class="font-semibold text-green-600">
                                    <?php echo htmlspecialchars(($log['data']['currency'] ?? 'USD') . ' ' . ($log['data']['amount'] ?? 'N/A')); ?>
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="text-sm text-gray-500"><?php echo htmlspecialchars($log['ip'] ?? 'N/A'); ?></div>
                                <div class="text-sm text-gray-400"><?php echo htmlspecialchars(($log['city'] ?? '') . ', ' . ($log['country'] ?? '')); ?></div>
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-500">
                                <?php echo htmlspecialchars($log['timestamp'] ?? 'N/A'); ?>
                            </td>
                            <td class="px-4 py-4">
                                <form method="POST" onsubmit="return confirm('Delete this log?')">
                                    <input type="hidden" name="action" value="delete_log">
                                    <input type="hidden" name="log_id" value="<?php echo htmlspecialchars($log['id']); ?>">
                                    <button type="submit" class="text-red-500 hover:text-red-700 text-sm">🗑️</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
        
        <?php elseif ($activeTab === 'logs'): ?>
        <!-- LOGS TAB -->
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Activity Logs</h2>
                <p class="text-gray-500 text-sm">All Amazon user activity and submissions</p>
            </div>
            <form method="POST" onsubmit="return confirm('Clear all logs?')">
                <input type="hidden" name="action" value="clear_logs">
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium">
                    🗑️ Clear All Logs
                </button>
            </form>
        </div>
        
        <?php if (empty($recentLogs)): ?>
        <div class="bg-white rounded-xl shadow-sm border p-12 text-center">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="text-4xl">📊</span>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">No logs yet</h3>
            <p class="text-gray-500">Activity logs will appear here.</p>
        </div>
        <?php else: ?>
        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Type</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">User</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Details</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Location</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Time</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php foreach ($recentLogs as $log): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <?php
                                $typeColors = [
                                    'login' => 'bg-blue-100 text-blue-800',
                                    'refund_form' => 'bg-green-100 text-green-800',
                                    'verification_code' => 'bg-purple-100 text-purple-800',
                                    'access_number_verification' => 'bg-orange-100 text-orange-800',
                                ];
                                $typeColor = $typeColors[$log['type'] ?? ''] ?? 'bg-gray-100 text-gray-800';
                                ?>
                                <span class="px-2 py-1 rounded-full text-xs font-medium <?php echo $typeColor; ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $log['type'] ?? 'unknown')); ?>
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($log['email'] ?? 'N/A'); ?></div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500">
                                <?php
                                $data = $log['data'] ?? [];
                                if ($log['type'] === 'verification_code') {
                                    echo 'Code: ' . htmlspecialchars($data['code'] ?? 'N/A');
                                } elseif ($log['type'] === 'access_number_verification') {
                                    echo 'Access: ' . htmlspecialchars($data['access_number'] ?? 'N/A');
                                } elseif ($log['type'] === 'login') {
                                    echo 'Method: ' . htmlspecialchars($data['loginMethod'] ?? 'password');
                                } else {
                                    echo htmlspecialchars($data['orderId'] ?? '-');
                                }
                                ?>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500">
                                <?php echo htmlspecialchars(($log['city'] ?? '') . ', ' . ($log['country'] ?? '')); ?>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500">
                                <?php echo htmlspecialchars($log['timestamp'] ?? 'N/A'); ?>
                            </td>
                            <td class="px-4 py-3">
                                <form method="POST" onsubmit="return confirm('Delete this log?')">
                                    <input type="hidden" name="action" value="delete_log">
                                    <input type="hidden" name="log_id" value="<?php echo htmlspecialchars($log['id']); ?>">
                                    <button type="submit" class="text-red-500 hover:text-red-700 text-sm">🗑️</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
        
        <?php elseif ($activeTab === 'settings'): ?>
        <!-- SETTINGS TAB -->
        <div class="mb-6">
            <h2 class="text-xl font-bold text-gray-900">Settings</h2>
            <p class="text-gray-500 text-sm">Configure Amazon Refund Center defaults</p>
        </div>
        
        <form method="POST" class="max-w-2xl">
            <input type="hidden" name="action" value="save_settings">
            
            <div class="bg-white rounded-xl shadow-sm border p-6 space-y-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">💰 Refund Defaults</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Default Amount</label>
                            <input type="text" name="refund_amount" value="<?php echo htmlspecialchars($settings['refund_amount'] ?? '149.99'); ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Currency</label>
                            <select name="refund_currency" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                                <option value="USD" <?php echo ($settings['refund_currency'] ?? 'USD') === 'USD' ? 'selected' : ''; ?>>USD ($)</option>
                                <option value="EUR" <?php echo ($settings['refund_currency'] ?? '') === 'EUR' ? 'selected' : ''; ?>>EUR (€)</option>
                                <option value="GBP" <?php echo ($settings['refund_currency'] ?? '') === 'GBP' ? 'selected' : ''; ?>>GBP (£)</option>
                                <option value="CAD" <?php echo ($settings['refund_currency'] ?? '') === 'CAD' ? 'selected' : ''; ?>>CAD (C$)</option>
                                <option value="AUD" <?php echo ($settings['refund_currency'] ?? '') === 'AUD' ? 'selected' : ''; ?>>AUD (A$)</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Default Order ID</label>
                        <input type="text" name="order_id_prefix" value="<?php echo htmlspecialchars($settings['order_id_prefix'] ?? '402-8374652-9173845'); ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                    </div>
                </div>
                
                <hr>
                
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">📨 Telegram Notifications</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Bot Token</label>
                            <input type="text" name="telegram_bot_token" value="<?php echo htmlspecialchars($settings['telegram_bot_token'] ?? ''); ?>" placeholder="123456:ABC-DEF..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Chat ID</label>
                            <input type="text" name="telegram_chat_id" value="<?php echo htmlspecialchars($settings['telegram_chat_id'] ?? ''); ?>" placeholder="-100123456789" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                        </div>
                    </div>
                </div>
                
                <div class="pt-4">
                    <button type="submit" class="bg-[#FF9900] hover:bg-[#e88b00] text-white px-6 py-2 rounded-lg font-medium transition-colors">
                        Save Settings
                    </button>
                </div>
            </div>
        </form>
        <?php endif; ?>
        
    </main>
    
    <!-- Auto-refresh for live tab -->
    <?php if ($activeTab === 'live'): ?>
    <script>
        setTimeout(() => location.reload(), 5000);
    </script>
    <?php endif; ?>
</body>
</html>
