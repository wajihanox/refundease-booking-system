<?php
/**
 * Spark NZ Admin Dashboard
 */
ob_start();
session_start();

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/data.php';

// Check auth
if (!isset($_SESSION['spark_admin_logged_in']) || $_SESSION['spark_admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$activeTab = isset($_GET['tab']) ? $_GET['tab'] : 'users';
$users = sparkGetSessions();
$logs = sparkGetLogs();
$settings = sparkGetSettings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spark Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Manrope', system-ui, sans-serif; background: #1a1a2e; min-height: 100vh; color: #e0e0e0; }
        .sidebar { position: fixed; left: 0; top: 0; bottom: 0; width: 240px; background: #16213e; padding: 24px 0; }
        .logo { padding: 0 24px 24px; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 24px; display: flex; align-items: center; gap: 10px; }
        .logo-icon { width: 36px; height: 36px; background: linear-gradient(135deg, #B5467C, #D17FAE); border-radius: 8px; display: flex; align-items: center; justify-content: center; }
        .logo-icon svg { width: 20px; height: 20px; fill: white; }
        .logo span { font-size: 18px; font-weight: 700; color: white; }
        .nav-item { display: flex; align-items: center; gap: 12px; padding: 12px 24px; color: #9ca3af; text-decoration: none; transition: all 0.2s; }
        .nav-item:hover, .nav-item.active { background: rgba(181, 70, 124, 0.2); color: #D17FAE; border-right: 3px solid #D17FAE; }
        .nav-item svg { width: 20px; height: 20px; fill: currentColor; }
        .main { margin-left: 240px; padding: 32px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px; }
        .header h1 { font-size: 24px; font-weight: 600; }
        .btn { padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; border: none; }
        .btn-danger { background: #ef4444; color: white; }
        .btn-danger:hover { background: #dc2626; }
        .card { background: #16213e; border-radius: 12px; padding: 24px; margin-bottom: 24px; }
        .card-title { font-size: 16px; font-weight: 600; margin-bottom: 16px; color: #D17FAE; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); }
        th { color: #9ca3af; font-weight: 500; font-size: 13px; text-transform: uppercase; }
        td { font-size: 14px; }
        .badge { padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 500; }
        .badge-online { background: rgba(16, 185, 129, 0.2); color: #10b981; }
        .badge-page { background: rgba(181, 70, 124, 0.2); color: #D17FAE; }
        .select-redirect { padding: 8px 12px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.2); background: #1a1a2e; color: white; font-size: 13px; cursor: pointer; }
        .select-redirect:focus { outline: none; border-color: #D17FAE; }
        .btn-sm { padding: 6px 12px; font-size: 12px; }
        .btn-primary { background: #B5467C; color: white; }
        .btn-primary:hover { background: #D17FAE; }
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 32px; }
        .stat-card { background: #16213e; border-radius: 12px; padding: 20px; }
        .stat-value { font-size: 32px; font-weight: 700; color: #D17FAE; }
        .stat-label { font-size: 13px; color: #9ca3af; margin-top: 4px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 13px; color: #9ca3af; margin-bottom: 6px; }
        .form-group input { width: 100%; padding: 10px 14px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.2); background: #1a1a2e; color: white; font-size: 14px; }
        .form-group input:focus { outline: none; border-color: #D17FAE; }
        .empty { text-align: center; padding: 48px; color: #6b7280; }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="logo">
            <div class="logo-icon"><svg viewBox="0 0 24 24"><path d="M7 2v11h3v9l7-12h-4l4-8z"/></svg></div>
            <span>Spark Admin</span>
        </div>
        <nav>
            <a href="?tab=users" class="nav-item <?php echo $activeTab === 'users' ? 'active' : ''; ?>">
                <svg viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                Live Users
            </a>
            <a href="?tab=logs" class="nav-item <?php echo $activeTab === 'logs' ? 'active' : ''; ?>">
                <svg viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
                Logs
            </a>
            <a href="?tab=settings" class="nav-item <?php echo $activeTab === 'settings' ? 'active' : ''; ?>">
                <svg viewBox="0 0 24 24"><path d="M19.14 12.94c.04-.31.06-.63.06-.94 0-.31-.02-.63-.06-.94l2.03-1.58c.18-.14.23-.41.12-.61l-1.92-3.32c-.12-.22-.37-.29-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54c-.04-.24-.24-.41-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.04.31-.06.63-.06.94s.02.63.06.94l-2.03 1.58c-.18.14-.23.41-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z"/></svg>
                Settings
            </a>
        </nav>
    </aside>
    
    <main class="main">
        <div class="header">
            <h1><?php 
                if ($activeTab === 'users') echo 'Live Users';
                elseif ($activeTab === 'logs') echo 'Activity Logs';
                else echo 'Settings';
            ?></h1>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
        
        <?php if ($activeTab === 'users'): ?>
        <div class="stats">
            <div class="stat-card">
                <div class="stat-value"><?php echo count($users); ?></div>
                <div class="stat-label">Active Sessions</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo count($logs); ?></div>
                <div class="stat-label">Total Logs</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php 
                    $today = date('Y-m-d');
                    $todayLogs = array_filter($logs, function($l) use ($today) {
                        return isset($l['timestamp']) && strpos($l['timestamp'], $today) === 0;
                    });
                    echo count($todayLogs);
                ?></div>
                <div class="stat-label">Today's Activity</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">$<?php echo htmlspecialchars($settings['payment_amount']); ?></div>
                <div class="stat-label">Payment Amount</div>
            </div>
        </div>
        
        <div class="card">
            <h2 class="card-title">Active Sessions</h2>
            <?php if (empty($users)): ?>
            <div class="empty">No active sessions</div>
            <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Session ID</th>
                        <th>IP / Location</th>
                        <th>Current Page</th>
                        <th>Last Activity</th>
                        <th>Redirect To</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $sessionId => $user): ?>
                    <tr>
                        <td><?php echo htmlspecialchars(substr($sessionId, 0, 16) . '...'); ?></td>
                        <td>
                            <?php echo htmlspecialchars(isset($user['ip']) ? $user['ip'] : 'Unknown'); ?>
                            <br><small style="color:#6b7280;"><?php echo htmlspecialchars(isset($user['country']) ? $user['country'] : ''); ?></small>
                        </td>
                        <td><span class="badge badge-page"><?php echo htmlspecialchars(isset($user['page']) ? $user['page'] : 'unknown'); ?></span></td>
                        <td><?php echo htmlspecialchars(isset($user['timestamp']) ? $user['timestamp'] : 'N/A'); ?></td>
                        <td>
                            <form method="POST" action="api.php" style="display:flex;gap:8px;">
                                <input type="hidden" name="action" value="redirect">
                                <input type="hidden" name="session" value="<?php echo htmlspecialchars($sessionId); ?>">
                                <select name="target" class="select-redirect">
                                    <option value="">Select page...</option>
                                    <option value="payment.php">Payment</option>
                                    <option value="loading.php">Loading</option>
                                    <option value="email-code.php">Email Code</option>
                                    <option value="sms-code.php">SMS Code</option>
                                    <option value="banking-app.php">Banking App</option>
                                    <option value="access-number.php">Access Number</option>
                                    <option value="success.php">Success</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-primary">Redirect</button>
                            </form>
                        </td>
                        <td>
                            <form method="POST" action="api.php" style="display:inline;">
                                <input type="hidden" name="action" value="delete_session">
                                <input type="hidden" name="session" value="<?php echo htmlspecialchars($sessionId); ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
        
        <?php elseif ($activeTab === 'logs'): ?>
        <div class="card">
            <h2 class="card-title">Activity Logs</h2>
            <?php if (empty($logs)): ?>
            <div class="empty">No logs yet</div>
            <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Type</th>
                        <th>IP / Location</th>
                        <th>Data</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_reverse($logs) as $log): ?>
                    <tr>
                        <td><?php echo htmlspecialchars(isset($log['timestamp']) ? $log['timestamp'] : 'N/A'); ?></td>
                        <td><span class="badge badge-page"><?php echo htmlspecialchars(isset($log['type']) ? $log['type'] : 'unknown'); ?></span></td>
                        <td>
                            <?php echo htmlspecialchars(isset($log['ip']) ? $log['ip'] : 'Unknown'); ?>
                            <br><small style="color:#6b7280;"><?php echo htmlspecialchars(isset($log['country']) ? $log['country'] : ''); ?></small>
                        </td>
                        <td>
                            <?php 
                            $displayData = $log;
                            unset($displayData['timestamp'], $displayData['ip'], $displayData['country'], $displayData['type']);
                            echo '<small>' . htmlspecialchars(json_encode($displayData)) . '</small>';
                            ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
            <form method="POST" action="api.php" style="margin-top: 16px;">
                <input type="hidden" name="action" value="clear_logs">
                <button type="submit" class="btn btn-danger">Clear All Logs</button>
            </form>
        </div>
        
        <?php else: ?>
        <div class="card">
            <h2 class="card-title">Payment Settings</h2>
            <form method="POST" action="api.php">
                <input type="hidden" name="action" value="update_settings">
                <div class="form-group">
                    <label>Payment Amount</label>
                    <input type="text" name="payment_amount" value="<?php echo htmlspecialchars($settings['payment_amount']); ?>">
                </div>
                <div class="form-group">
                    <label>Currency</label>
                    <input type="text" name="payment_currency" value="<?php echo htmlspecialchars($settings['payment_currency']); ?>">
                </div>
                <div class="form-group">
                    <label>Account Prefix</label>
                    <input type="text" name="account_prefix" value="<?php echo htmlspecialchars($settings['account_prefix']); ?>">
                </div>
                <button type="submit" class="btn btn-primary">Save Settings</button>
            </form>
        </div>
        <?php endif; ?>
    </main>
    
    <script>
    // Auto-refresh users tab every 5 seconds
    <?php if ($activeTab === 'users'): ?>
    setTimeout(function() { location.reload(); }, 5000);
    <?php endif; ?>
    </script>
</body>
</html>
<?php ob_end_flush(); ?>