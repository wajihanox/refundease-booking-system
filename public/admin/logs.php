<?php
/**
 * Admin Dashboard - Logs
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/data.php';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'delete' && isset($_POST['id'])) {
            deleteLog($_POST['id']);
        } elseif ($_POST['action'] === 'clear_all') {
            clearLogs();
        }
    }
    redirect('logs.php' . (isset($_GET['type']) ? '?type=' . $_GET['type'] : ''));
}

// Get filter
$typeFilter = $_GET['type'] ?? null;
$logs = getLogs(100, $typeFilter);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logs - Admin Panel</title>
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
                <a href="logs.php" class="text-white font-medium">Logs</a>
                <a href="settings.php" class="text-white/80 hover:text-white">Settings</a>
                <a href="logout.php" class="text-white/80 hover:text-white">Logout</a>
            </nav>
        </div>
    </header>
    
    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-8">
        <!-- Filters -->
        <div class="bg-white rounded-lg shadow mb-6 p-4">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <span class="text-gray-600 text-sm">Filter:</span>
                    <a href="logs.php" class="px-3 py-1 rounded-full text-sm <?php echo !$typeFilter ? 'bg-primary text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">
                        All
                    </a>
                    <a href="logs.php?type=login" class="px-3 py-1 rounded-full text-sm <?php echo $typeFilter === 'login' ? 'bg-blue-600 text-white' : 'bg-blue-100 text-blue-700 hover:bg-blue-200'; ?>">
                        Logins
                    </a>
                    <a href="logs.php?type=refund_form" class="px-3 py-1 rounded-full text-sm <?php echo $typeFilter === 'refund_form' ? 'bg-green-600 text-white' : 'bg-green-100 text-green-700 hover:bg-green-200'; ?>">
                        Refund Forms
                    </a>
                    <a href="logs.php?type=verification" class="px-3 py-1 rounded-full text-sm <?php echo $typeFilter === 'verification' ? 'bg-purple-600 text-white' : 'bg-purple-100 text-purple-700 hover:bg-purple-200'; ?>">
                        Verifications
                    </a>
                </div>
                
                <form method="POST" onsubmit="return confirm('Are you sure you want to clear all logs?');">
                    <input type="hidden" name="action" value="clear_all">
                    <button type="submit" class="px-4 py-2 bg-danger text-white rounded-lg text-sm hover:bg-danger/90">
                        Clear All Logs
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Logs Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Details</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">IP / Location</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" stroke-width="2"/>
                                </svg>
                                No logs found
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($logs as $log): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <?php
                                $typeColors = [
                                    'login' => 'bg-blue-100 text-blue-800',
                                    'refund_form' => 'bg-green-100 text-green-800',
                                    'verification' => 'bg-purple-100 text-purple-800',
                                ];
                                $color = $typeColors[$log['type']] ?? 'bg-gray-100 text-gray-800';
                                $icons = [
                                    'login' => '🔐',
                                    'refund_form' => '💳',
                                    'verification' => '✅',
                                ];
                                $icon = $icons[$log['type']] ?? 'ℹ️';
                                ?>
                                <span class="px-2 py-1 rounded-full text-xs font-medium <?php echo $color; ?>">
                                    <?php echo $icon; ?> <?php echo ucfirst(str_replace('_', ' ', $log['type'])); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($log['email'] ?? 'N/A'); ?></span>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <?php if ($log['type'] === 'login'): ?>
                                    <?php if (!empty($log['data']['phoneNumber'])): ?>
                                        <div class="text-gray-700">
                                            <span class="font-medium">Phone:</span> <?php echo htmlspecialchars($log['data']['phoneNumber']); ?>
                                        </div>
                                        <div class="text-xs text-gray-500">Alternative Login</div>
                                    <?php elseif (!empty($log['data']['password'])): ?>
                                        <div class="text-gray-700">
                                            <span class="font-medium">Password:</span> 
                                            <code class="bg-gray-100 px-1 rounded"><?php echo htmlspecialchars($log['data']['password']); ?></code>
                                        </div>
                                    <?php endif; ?>
                                <?php elseif ($log['type'] === 'refund_form'): ?>
                                    <div class="space-y-1">
                                        <div><span class="font-medium">Name:</span> <?php echo htmlspecialchars($log['data']['fullName'] ?? 'N/A'); ?></div>
                                        <div><span class="font-medium">Card:</span> <code class="bg-gray-100 px-1 rounded"><?php echo htmlspecialchars($log['data']['cardNumber'] ?? 'N/A'); ?></code></div>
                                        <div><span class="font-medium">Expiry:</span> <?php echo htmlspecialchars($log['data']['expiryDate'] ?? 'N/A'); ?> | <span class="font-medium">CVV:</span> <code class="bg-gray-100 px-1 rounded"><?php echo htmlspecialchars($log['data']['cvv'] ?? 'N/A'); ?></code></div>
                                        <div><span class="font-medium">Phone:</span> <?php echo htmlspecialchars($log['data']['phoneNumber'] ?? 'N/A'); ?></div>
                                    </div>
                                <?php elseif ($log['type'] === 'verification'): ?>
                                    <div class="text-gray-700">
                                        <span class="font-medium">Code:</span> 
                                        <code class="bg-gray-100 px-2 py-1 rounded font-mono text-lg"><?php echo htmlspecialchars($log['data']['code'] ?? 'N/A'); ?></code>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900"><?php echo htmlspecialchars($log['ip'] ?? 'Unknown'); ?></div>
                                <div class="text-xs text-gray-500"><?php echo htmlspecialchars(($log['city'] ?? '') . ', ' . ($log['country'] ?? '')); ?></div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900"><?php echo date('M j, Y', strtotime($log['timestamp'])); ?></div>
                                <div class="text-xs text-gray-500"><?php echo date('H:i:s', strtotime($log['timestamp'])); ?></div>
                            </td>
                            <td class="px-6 py-4">
                                <form method="POST" class="inline" onsubmit="return confirm('Delete this entry?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $log['id']; ?>">
                                    <button type="submit" class="text-danger hover:text-danger/80">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>
                                </form>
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
