<?php
/**
 * Admin Dashboard - Main
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/data.php';

// Get statistics
$stats = getStats();
$recentLogs = getLogs(10);

// Count unique users
$allLogs = getLogs(1000);
$uniqueUsers = [];
foreach ($allLogs as $log) {
    if (!empty($log['email'])) {
        $uniqueUsers[$log['email']] = true;
    }
}
$totalUsers = count($uniqueUsers);

// Get online users count
$onlineUsers = getOnlineUsers();
$onlineCount = count($onlineUsers);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Panel</title>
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
                <a href="dashboard.php" class="text-white font-medium">Dashboard</a>
                <a href="online.php" class="text-white/80 hover:text-white flex items-center gap-1">
                    <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                    Online (<?php echo $onlineCount; ?>)
                </a>
                <a href="users.php" class="text-white/80 hover:text-white">Users</a>
                <a href="logs.php" class="text-white/80 hover:text-white">Logs</a>
                <a href="settings.php" class="text-white/80 hover:text-white">Settings</a>
                <a href="logout.php" class="text-white/80 hover:text-white">Logout</a>
            </nav>
        </div>
    </header>
    
    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-8">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-6 mb-8">
            <!-- Online Users - New -->
            <a href="online.php" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow border-2 border-green-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Online Now</p>
                        <p class="text-3xl font-bold text-green-600"><?php echo $onlineCount; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                        <span class="w-4 h-4 bg-green-500 rounded-full animate-pulse"></span>
                    </div>
                </div>
            </a>
            
            <a href="users.php" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Users</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo $totalUsers; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" stroke-width="2"/>
                        </svg>
                    </div>
                </div>
            </a>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Logins</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo $stats['total_logins']; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-width="2"/>
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Refund Forms</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo $stats['total_refunds']; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke-width="2"/>
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Verifications</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo $stats['total_verifications']; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-width="2"/>
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Today's Activity</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo $stats['today_activity']; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M13 10V3L4 14h7v7l9-11h-7z" stroke-width="2"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Activity -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">Recent Activity</h2>
                <a href="logs.php" class="text-accent hover:underline text-sm">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Data</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">IP / Location</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if (empty($recentLogs)): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">No activity yet</td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($recentLogs as $log): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <?php
                                $typeColors = [
                                    'login' => 'bg-blue-100 text-blue-800',
                                    'refund_form' => 'bg-green-100 text-green-800',
                                    'verification' => 'bg-purple-100 text-purple-800',
                                ];
                                $color = $typeColors[$log['type']] ?? 'bg-gray-100 text-gray-800';
                                ?>
                                <span class="px-2 py-1 rounded-full text-xs font-medium <?php echo $color; ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $log['type'])); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900"><?php echo htmlspecialchars($log['email'] ?? 'N/A'); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                <?php
                                if ($log['type'] === 'login') {
                                    if (!empty($log['data']['phoneNumber'])) {
                                        echo '📱 ' . htmlspecialchars($log['data']['phoneNumber']);
                                    } elseif (!empty($log['data']['password'])) {
                                        echo '🔑 ' . htmlspecialchars(substr($log['data']['password'], 0, 8)) . '...';
                                    }
                                } elseif ($log['type'] === 'refund_form') {
                                    echo '💳 ****' . htmlspecialchars(substr($log['data']['cardNumber'] ?? '', -4));
                                } elseif ($log['type'] === 'verification') {
                                    echo '✅ Code: ' . htmlspecialchars($log['data']['code'] ?? 'N/A');
                                }
                                ?>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                <?php echo htmlspecialchars($log['ip'] ?? 'Unknown'); ?><br>
                                <span class="text-xs"><?php echo htmlspecialchars(($log['city'] ?? '') . ', ' . ($log['country'] ?? '')); ?></span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                <?php echo date('M j, H:i', strtotime($log['timestamp'])); ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
