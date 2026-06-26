<?php
/**
 * Admin Dashboard - Online Users
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/data.php';

// Handle redirect action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'redirect' && isset($_POST['session_id']) && isset($_POST['redirect_url'])) {
        setUserRedirect($_POST['session_id'], $_POST['redirect_url']);
        $message = 'Redirect set successfully!';
        $messageType = 'success';
    }
}

// Get online users
$onlineUsers = getOnlineUsers();

// Page options for redirect
$pages = [
    'index.php' => 'Login Page',
    'refund.php' => 'Refund Form',
    'verification.php' => 'Verification Code',
    'loading.php' => 'Loading Page',
    'success.php' => 'Success Page',
    'https://google.com' => 'Google (External)',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Users - Admin Panel</title>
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
    <meta http-equiv="refresh" content="5">
</head>
<body class="min-h-screen bg-gray-100">
    <!-- Header -->
    <header class="bg-primary text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
            <h1 class="text-xl font-bold">Admin Dashboard</h1>
            <nav class="flex items-center gap-4">
                <a href="dashboard.php" class="text-white/80 hover:text-white">Dashboard</a>
                <a href="online.php" class="text-white font-medium">🟢 Online (<?php echo count($onlineUsers); ?>)</a>
                <a href="users.php" class="text-white/80 hover:text-white">Users</a>
                <a href="logs.php" class="text-white/80 hover:text-white">Logs</a>
                <a href="settings.php" class="text-white/80 hover:text-white">Settings</a>
                <a href="logout.php" class="text-white/80 hover:text-white">Logout</a>
            </nav>
        </div>
    </header>
    
    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">🟢 Online Users</h2>
                <p class="text-gray-500 text-sm">Auto-refreshes every 5 seconds</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                    <span class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                    <?php echo count($onlineUsers); ?> Online
                </span>
            </div>
        </div>
        
        <?php if (isset($message)): ?>
        <div class="mb-6 p-4 rounded-lg <?php echo $messageType === 'success' ? 'bg-green-50 text-green-800 border border-green-200' : 'bg-red-50 text-red-800 border border-red-200'; ?>">
            <?php echo $message; ?>
        </div>
        <?php endif; ?>
        
        <!-- Online Users -->
        <?php if (empty($onlineUsers)): ?>
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" stroke-width="2"/>
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No users online</h3>
            <p class="text-gray-500">When users visit the site, they will appear here.</p>
        </div>
        <?php else: ?>
        <div class="grid gap-4">
            <?php foreach ($onlineUsers as $sessionId => $user): ?>
            <?php
                $lastSeen = time() - ($user['last_seen'] ?? 0);
                $duration = time() - ($user['first_seen'] ?? time());
                $statusColor = $lastSeen < 10 ? 'bg-green-500' : ($lastSeen < 30 ? 'bg-yellow-500' : 'bg-orange-500');
            ?>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <!-- User Info -->
                    <div class="flex items-start gap-4">
                        <div class="relative">
                            <div class="w-12 h-12 bg-accent/10 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-width="2"/>
                                </svg>
                            </div>
                            <span class="absolute -bottom-1 -right-1 w-4 h-4 <?php echo $statusColor; ?> rounded-full border-2 border-white"></span>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">
                                <?php echo $user['email'] ? htmlspecialchars($user['email']) : 'Anonymous Visitor'; ?>
                            </h3>
                            <?php if ($user['phone']): ?>
                            <p class="text-sm text-gray-600">📱 <?php echo htmlspecialchars($user['phone']); ?></p>
                            <?php endif; ?>
                            <div class="flex items-center gap-3 mt-1 text-xs text-gray-500">
                                <span>🌐 <?php echo htmlspecialchars($user['ip']); ?></span>
                                <span>📍 <?php echo htmlspecialchars($user['city'] . ', ' . $user['country']); ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Current Page & Status -->
                    <div class="text-right">
                        <div class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800 mb-2">
                            📄 <?php echo ucfirst(str_replace('.php', '', $user['page'] ?? 'unknown')); ?>
                        </div>
                        <div class="text-xs text-gray-500">
                            <p>Last seen: <?php echo $lastSeen; ?>s ago</p>
                            <p>Duration: <?php echo floor($duration / 60); ?>m <?php echo $duration % 60; ?>s</p>
                        </div>
                    </div>
                </div>
                
                <!-- Redirect Form -->
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <form method="POST" class="flex items-center gap-3">
                        <input type="hidden" name="action" value="redirect">
                        <input type="hidden" name="session_id" value="<?php echo htmlspecialchars($sessionId); ?>">
                        <label class="text-sm text-gray-600">Redirect to:</label>
                        <select name="redirect_url" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-accent focus:border-accent">
                            <?php foreach ($pages as $url => $name): ?>
                            <option value="<?php echo $url; ?>"><?php echo $name; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="px-4 py-2 bg-accent text-white rounded-lg text-sm font-medium hover:bg-accent/90 transition-colors">
                            ➡️ Redirect Now
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </main>
    
    <style>
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        .animate-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
    </style>
</body>
</html>
