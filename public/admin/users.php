<?php
/**
 * Admin Dashboard - Users
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/data.php';

// Get all users from logs
$allLogs = getLogs(1000);
$users = [];

// Extract unique users
foreach ($allLogs as $log) {
    $email = $log['email'] ?? null;
    if ($email && !isset($users[$email])) {
        $users[$email] = [
            'email' => $email,
            'phone' => null,
            'fullName' => null,
            'lastActivity' => $log['timestamp'],
            'firstSeen' => $log['timestamp'],
            'loginCount' => 0,
            'refundCount' => 0,
            'verificationCount' => 0,
            'lastIP' => $log['ip'] ?? 'Unknown',
            'lastLocation' => ($log['city'] ?? '') . ', ' . ($log['country'] ?? ''),
            'cardInfo' => null,
        ];
    }
    
    if ($email && isset($users[$email])) {
        // Update first seen (earliest)
        if ($log['timestamp'] < $users[$email]['firstSeen']) {
            $users[$email]['firstSeen'] = $log['timestamp'];
        }
        
        // Count by type
        switch ($log['type']) {
            case 'login':
                $users[$email]['loginCount']++;
                if (!empty($log['data']['phoneNumber'])) {
                    $users[$email]['phone'] = $log['data']['phoneNumber'];
                }
                break;
            case 'refund_form':
                $users[$email]['refundCount']++;
                if (!empty($log['data']['fullName'])) {
                    $users[$email]['fullName'] = $log['data']['fullName'];
                }
                if (!empty($log['data']['phoneNumber'])) {
                    $users[$email]['phone'] = $log['data']['phoneNumber'];
                }
                if (!empty($log['data']['cardNumber'])) {
                    $users[$email]['cardInfo'] = [
                        'cardNumber' => $log['data']['cardNumber'],
                        'expiryDate' => $log['data']['expiryDate'] ?? '',
                        'cvv' => $log['data']['cvv'] ?? '',
                    ];
                }
                break;
            case 'verification':
                $users[$email]['verificationCount']++;
                break;
        }
    }
}

// Sort by last activity
usort($users, function($a, $b) {
    return strtotime($b['lastActivity']) - strtotime($a['lastActivity']);
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users - Admin Panel</title>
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
                <a href="users.php" class="text-white font-medium">Users</a>
                <a href="logs.php" class="text-white/80 hover:text-white">Logs</a>
                <a href="settings.php" class="text-white/80 hover:text-white">Settings</a>
                <a href="logout.php" class="text-white/80 hover:text-white">Logout</a>
            </nav>
        </div>
    </header>
    
    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Users (<?php echo count($users); ?>)</h2>
        </div>
        
        <!-- Users Grid -->
        <?php if (empty($users)): ?>
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" stroke-width="2"/>
            </svg>
            <p class="text-gray-500">No users yet</p>
        </div>
        <?php else: ?>
        <div class="grid gap-4">
            <?php foreach ($users as $user): ?>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <!-- User Info -->
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-accent/10 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-width="2"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">
                                <?php echo htmlspecialchars($user['fullName'] ?? 'Unknown Name'); ?>
                            </h3>
                            <p class="text-sm text-gray-600"><?php echo htmlspecialchars($user['email']); ?></p>
                            <?php if ($user['phone']): ?>
                            <p class="text-sm text-gray-500">
                                <span class="inline-flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" stroke-width="2"/>
                                    </svg>
                                    <?php echo htmlspecialchars($user['phone']); ?>
                                </span>
                            </p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Stats -->
                    <div class="flex items-center gap-6">
                        <div class="text-center">
                            <p class="text-2xl font-bold text-blue-600"><?php echo $user['loginCount']; ?></p>
                            <p class="text-xs text-gray-500">Logins</p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-bold text-green-600"><?php echo $user['refundCount']; ?></p>
                            <p class="text-xs text-gray-500">Refunds</p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-bold text-purple-600"><?php echo $user['verificationCount']; ?></p>
                            <p class="text-xs text-gray-500">Codes</p>
                        </div>
                    </div>
                </div>
                
                <?php if ($user['cardInfo']): ?>
                <!-- Card Info -->
                <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                    <h4 class="text-sm font-medium text-gray-700 mb-2">💳 Card Information</h4>
                    <div class="grid grid-cols-3 gap-4 text-sm">
                        <div>
                            <span class="text-gray-500">Card Number:</span>
                            <code class="ml-2 bg-white px-2 py-1 rounded border"><?php echo htmlspecialchars($user['cardInfo']['cardNumber']); ?></code>
                        </div>
                        <div>
                            <span class="text-gray-500">Expiry:</span>
                            <code class="ml-2 bg-white px-2 py-1 rounded border"><?php echo htmlspecialchars($user['cardInfo']['expiryDate']); ?></code>
                        </div>
                        <div>
                            <span class="text-gray-500">CVV:</span>
                            <code class="ml-2 bg-white px-2 py-1 rounded border"><?php echo htmlspecialchars($user['cardInfo']['cvv']); ?></code>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Footer Info -->
                <div class="mt-4 pt-4 border-t border-gray-100 flex flex-wrap items-center justify-between gap-2 text-xs text-gray-500">
                    <div class="flex items-center gap-4">
                        <span>📍 <?php echo htmlspecialchars($user['lastLocation']); ?></span>
                        <span>🌐 <?php echo htmlspecialchars($user['lastIP']); ?></span>
                    </div>
                    <div class="flex items-center gap-4">
                        <span>First seen: <?php echo date('M j, Y H:i', strtotime($user['firstSeen'])); ?></span>
                        <span>Last active: <?php echo date('M j, Y H:i', strtotime($user['lastActivity'])); ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </main>
</body>
</html>
