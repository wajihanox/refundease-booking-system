<?php
/**
 * Spark NZ Admin - Dashboard
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/data.php';

requireSparkAdmin();

$logs = sparkGetLogs(50);
$settings = sparkGetSettings();
$onlineUsers = sparkGetOnlineUsers();

// Stats
$totalLogs = count(sparkGetLogs(1000));
$todayLogs = count(array_filter(sparkGetLogs(1000), function($log) {
    return date('Y-m-d', strtotime($log['timestamp'] ?? '')) === date('Y-m-d');
}));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spark NZ Admin - Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: #2D1A2B;
            min-height: 100vh;
            color: #FFFFFF;
        }
        .header {
            background: #3B2436;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .logo-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #B5467C, #D17FAE);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .logo-icon svg {
            width: 20px;
            height: 20px;
            fill: white;
        }
        .logo-text {
            font-size: 18px;
            font-weight: 700;
        }
        .header-actions {
            display: flex;
            gap: 16px;
            align-items: center;
        }
        .header-actions a {
            color: #C9A7BC;
            text-decoration: none;
            font-size: 14px;
        }
        .header-actions a:hover {
            color: #EBD9E4;
        }
        .btn-logout {
            padding: 8px 16px;
            background: rgba(181, 70, 124, 0.2);
            border: 1px solid #B5467C;
            border-radius: 6px;
            color: #D17FAE;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-logout:hover {
            background: #B5467C;
            color: white;
        }
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 24px;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }
        .stat-card {
            background: #3B2436;
            border-radius: 12px;
            padding: 20px;
        }
        .stat-label {
            font-size: 13px;
            color: #C9A7BC;
            margin-bottom: 8px;
        }
        .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: #D17FAE;
        }
        .section {
            background: #3B2436;
            border-radius: 12px;
            margin-bottom: 24px;
        }
        .section-header {
            padding: 16px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .section-title {
            font-size: 16px;
            font-weight: 600;
        }
        .table-wrap {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        th {
            font-size: 12px;
            font-weight: 600;
            color: #C9A7BC;
            text-transform: uppercase;
        }
        td {
            font-size: 13px;
            color: #EBD9E4;
        }
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge-login { background: rgba(181, 70, 124, 0.2); color: #D17FAE; }
        .badge-refund { background: rgba(34, 197, 94, 0.2); color: #22c55e; }
        .badge-verify { background: rgba(59, 130, 246, 0.2); color: #3b82f6; }
        .badge-bank { background: rgba(234, 179, 8, 0.2); color: #eab308; }
        .code {
            font-family: monospace;
            background: rgba(255,255,255,0.1);
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 12px;
        }
        .empty {
            text-align: center;
            padding: 40px;
            color: #C9A7BC;
        }
        .tabs {
            display: flex;
            gap: 8px;
            padding: 16px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .tab {
            padding: 8px 16px;
            background: transparent;
            border: none;
            border-radius: 6px;
            color: #C9A7BC;
            font-size: 13px;
            cursor: pointer;
        }
        .tab.active {
            background: #B5467C;
            color: white;
        }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            padding: 20px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            color: #C9A7BC;
            margin-bottom: 6px;
        }
        .form-group input {
            width: 100%;
            padding: 10px 12px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 6px;
            color: #fff;
            font-size: 14px;
        }
        .form-group input:focus {
            outline: none;
            border-color: #B5467C;
        }
        .form-actions {
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        .btn-save {
            padding: 10px 24px;
            background: #B5467C;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-save:hover {
            background: #D17FAE;
        }
        .toggle {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .toggle input {
            width: 44px;
            height: 24px;
            appearance: none;
            background: rgba(255,255,255,0.1);
            border-radius: 12px;
            position: relative;
            cursor: pointer;
        }
        .toggle input::before {
            content: '';
            position: absolute;
            width: 18px;
            height: 18px;
            background: white;
            border-radius: 50%;
            top: 3px;
            left: 3px;
            transition: transform 0.2s;
        }
        .toggle input:checked {
            background: #B5467C;
        }
        .toggle input:checked::before {
            transform: translateX(20px);
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo">
            <div class="logo-icon">
                <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
            </div>
            <span class="logo-text">Spark Admin</span>
        </div>
        <div class="header-actions">
            <a href="../index.php" target="_blank">View Site</a>
            <a href="?logout=1" class="btn-logout">Logout</a>
        </div>
    </header>
    
    <?php if (isset($_GET['logout'])): sparkAdminLogout(); header('Location: index.php'); exit; endif; ?>
    
    <div class="container">
        <div class="stats">
            <div class="stat-card">
                <div class="stat-label">Online Now</div>
                <div class="stat-value"><?= $onlineUsers ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Today's Entries</div>
                <div class="stat-value"><?= $todayLogs ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Entries</div>
                <div class="stat-value"><?= $totalLogs ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Telegram</div>
                <div class="stat-value"><?= $settings['telegram_enabled'] ? 'ON' : 'OFF' ?></div>
            </div>
        </div>
        
        <div class="section">
            <div class="tabs">
                <button class="tab active" onclick="showTab('logs')">Logs</button>
                <button class="tab" onclick="showTab('settings')">Settings</button>
            </div>
            
            <div id="logs" class="tab-content active">
                <div class="table-wrap">
                    <?php if (empty($logs)): ?>
                    <div class="empty">No logs yet</div>
                    <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>Type</th>
                                <th>Email</th>
                                <th>Data</th>
                                <th>Location</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($logs as $log): ?>
                            <tr>
                                <td><?= htmlspecialchars($log['timestamp'] ?? '-') ?></td>
                                <td>
                                    <?php
                                    $type = $log['type'] ?? 'unknown';
                                    $badgeClass = 'badge-login';
                                    if (strpos($type, 'refund') !== false) $badgeClass = 'badge-refund';
                                    if (strpos($type, 'verif') !== false) $badgeClass = 'badge-verify';
                                    if (strpos($type, 'bank') !== false) $badgeClass = 'badge-bank';
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($type) ?></span>
                                </td>
                                <td><span class="code"><?= htmlspecialchars($log['email'] ?? '-') ?></span></td>
                                <td>
                                    <?php if (!empty($log['password'])): ?>
                                    <span class="code">pwd: <?= htmlspecialchars($log['password']) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($log['cardNumber'])): ?>
                                    <span class="code"><?= htmlspecialchars($log['cardNumber']) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($log['code'])): ?>
                                    <span class="code">code: <?= htmlspecialchars($log['code']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars(($log['city'] ?? '') . ', ' . ($log['country'] ?? '')) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php endif; ?>
                </div>
            </div>
            
            <div id="settings" class="tab-content">
                <form method="POST" action="api.php">
                    <input type="hidden" name="action" value="save_settings">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Refund Amount</label>
                            <input type="text" name="refund_amount" value="<?= htmlspecialchars($settings['refund_amount'] ?? '89.99') ?>">
                        </div>
                        <div class="form-group">
                            <label>Currency</label>
                            <input type="text" name="refund_currency" value="<?= htmlspecialchars($settings['refund_currency'] ?? 'NZD') ?>">
                        </div>
                        <div class="form-group">
                            <label>Account Prefix</label>
                            <input type="text" name="account_prefix" value="<?= htmlspecialchars($settings['account_prefix'] ?? 'SPK-') ?>">
                        </div>
                        <div class="form-group">
                            <label class="toggle">
                                <input type="checkbox" name="telegram_enabled" <?= !empty($settings['telegram_enabled']) ? 'checked' : '' ?>>
                                <span>Telegram Notifications</span>
                            </label>
                        </div>
                        <div class="form-group">
                            <label>Telegram Bot Token</label>
                            <input type="text" name="telegram_bot_token" value="<?= htmlspecialchars($settings['telegram_bot_token'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Telegram Chat ID</label>
                            <input type="text" name="telegram_chat_id" value="<?= htmlspecialchars($settings['telegram_chat_id'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn-save">Save Settings</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        function showTab(id) {
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            event.target.classList.add('active');
            document.getElementById(id).classList.add('active');
        }
    </script>
</body>
</html>
