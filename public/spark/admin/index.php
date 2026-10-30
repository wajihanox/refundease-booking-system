<?php
/**
 * Spark NZ Admin Dashboard
 */
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/auth.php';

$tab = $_GET['tab'] ?? 'dashboard';
$sessions = sparkGetSessions();
$logs = sparkGetLogs();
$settings = sparkGetSettings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spark Admin - Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Manrope', sans-serif; background: #0f172a; color: #e2e8f0; min-height: 100vh; }
        .sidebar { position: fixed; top: 0; left: 0; width: 260px; height: 100%; background: #1e293b; padding: 24px; }
        .logo { display: flex; align-items: center; gap: 10px; margin-bottom: 40px; }
        .logo-icon { width: 40px; height: 40px; background: linear-gradient(135deg, #B5467C, #D17FAE); border-radius: 10px; display: flex; align-items: center; justify-content: center; }
        .logo-icon svg { width: 24px; height: 24px; fill: white; }
        .logo span { font-size: 20px; font-weight: 700; color: white; }
        .nav a { display: flex; align-items: center; gap: 12px; padding: 14px 16px; border-radius: 10px; color: #94a3b8; text-decoration: none; font-size: 14px; font-weight: 500; margin-bottom: 4px; }
        .nav a:hover, .nav a.active { background: #334155; color: white; }
        .nav svg { width: 20px; height: 20px; fill: currentColor; }
        .logout { position: absolute; bottom: 24px; left: 24px; right: 24px; display: flex; align-items: center; gap: 10px; padding: 12px 16px; border-radius: 8px; background: rgba(239, 68, 68, 0.2); color: #ef4444; text-decoration: none; font-size: 13px; }
        .main { margin-left: 260px; padding: 32px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px; }
        .header h1 { font-size: 24px; font-weight: 600; }
        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 32px; }
        .card { background: #1e293b; border-radius: 12px; padding: 24px; }
        .card-label { color: #94a3b8; font-size: 13px; margin-bottom: 8px; }
        .card-value { font-size: 32px; font-weight: 700; color: white; }
        .card-icon { float: right; width: 48px; height: 48px; background: rgba(181, 70, 124, 0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center; }
        .card-icon svg { width: 24px; height: 24px; fill: #D17FAE; }
        table { width: 100%; background: #1e293b; border-radius: 12px; overflow: hidden; }
        th, td { padding: 14px 16px; text-align: left; border-bottom: 1px solid #334155; }
        th { background: #334155; font-size: 12px; text-transform: uppercase; color: #94a3b8; font-weight: 600; }
        td { font-size: 13px; }
        tr:last-child td { border-bottom: none; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-green { background: rgba(16, 185, 129, 0.2); color: #10b981; }
        .badge-yellow { background: rgba(245, 158, 11, 0.2); color: #f59e0b; }
        .badge-red { background: rgba(239, 68, 68, 0.2); color: #ef4444; }
        .btn { display: inline-block; padding: 8px 14px; border-radius: 6px; font-size: 12px; font-weight: 500; text-decoration: none; border: none; cursor: pointer; }
        .btn-primary { background: #B5467C; color: white; }
        .btn-secondary { background: #334155; color: #e2e8f0; }
        .btn-danger { background: rgba(239, 68, 68, 0.2); color: #ef4444; }
        .actions { display: flex; gap: 8px; }
        select, input { padding: 10px 14px; border-radius: 8px; border: 1px solid #334155; background: #0f172a; color: white; font-size: 14px; }
        .form-row { display: flex; gap: 16px; margin-bottom: 16px; }
        .form-row > div { flex: 1; }
        .form-row label { display: block; font-size: 13px; color: #94a3b8; margin-bottom: 6px; }
        .empty { text-align: center; padding: 48px; color: #64748b; }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="logo">
            <div class="logo-icon"><svg viewBox="0 0 24 24"><path d="M7 2v11h3v9l7-12h-4l4-8z"/></svg></div>
            <span>Spark Admin</span>
        </div>
        <nav class="nav">
            <a href="?tab=dashboard" class="<?= $tab==='dashboard'?'active':'' ?>"><svg viewBox="0 0 24 24"><path d="M4 13h6c.55 0 1-.45 1-1V4c0-.55-.45-1-1-1H4c-.55 0-1 .45-1 1v8c0 .55.45 1 1 1zm0 8h6c.55 0 1-.45 1-1v-4c0-.55-.45-1-1-1H4c-.55 0-1 .45-1 1v4c0 .55.45 1 1 1zm10 0h6c.55 0 1-.45 1-1v-8c0-.55-.45-1-1-1h-6c-.55 0-1 .45-1 1v8c0 .55.45 1 1 1zM13 4v4c0 .55.45 1 1 1h6c.55 0 1-.45 1-1V4c0-.55-.45-1-1-1h-6c-.55 0-1 .45-1 1z"/></svg> Dashboard</a>
            <a href="?tab=users" class="<?= $tab==='users'?'active':'' ?>"><svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg> Live Users</a>
            <a href="?tab=logs" class="<?= $tab==='logs'?'active':'' ?>"><svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14zM7 10h2v7H7zm4-3h2v10h-2zm4 6h2v4h-2z"/></svg> Logs</a>
            <a href="?tab=settings" class="<?= $tab==='settings'?'active':'' ?>"><svg viewBox="0 0 24 24"><path d="M19.14,12.94c0.04-0.31,0.06-0.63,0.06-0.94c0-0.32-0.02-0.64-0.07-0.94l2.03-1.58c0.18-0.14,0.23-0.41,0.12-0.61 l-1.92-3.32c-0.12-0.22-0.37-0.29-0.59-0.22l-2.39,0.96c-0.5-0.38-1.03-0.7-1.62-0.94L14.4,2.81c-0.04-0.24-0.24-0.41-0.48-0.41 h-3.84c-0.24,0-0.43,0.17-0.47,0.41L9.25,5.35C8.66,5.59,8.12,5.92,7.63,6.29L5.24,5.33c-0.22-0.08-0.47,0-0.59,0.22L2.74,8.87 C2.62,9.08,2.66,9.34,2.86,9.48l2.03,1.58C4.84,11.36,4.8,11.69,4.8,12s0.02,0.64,0.07,0.94l-2.03,1.58 c-0.18,0.14-0.23,0.41-0.12,0.61l1.92,3.32c0.12,0.22,0.37,0.29,0.59,0.22l2.39-0.96c0.5,0.38,1.03,0.7,1.62,0.94l0.36,2.54 c0.05,0.24,0.24,0.41,0.48,0.41h3.84c0.24,0,0.44-0.17,0.47-0.41l0.36-2.54c0.59-0.24,1.13-0.56,1.62-0.94l2.39,0.96 c0.22,0.08,0.47,0,0.59-0.22l1.92-3.32c0.12-0.22,0.07-0.47-0.12-0.61L19.14,12.94z M12,15.6c-1.98,0-3.6-1.62-3.6-3.6 s1.62-3.6,3.6-3.6s3.6,1.62,3.6,3.6S13.98,15.6,12,15.6z"/></svg> Settings</a>
        </nav>
        <a href="logout.php" class="logout"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg> Logout</a>
    </aside>
    <main class="main">
        <?php if ($tab === 'dashboard'): ?>
        <div class="header"><h1>Dashboard</h1></div>
        <div class="cards">
            <div class="card"><div class="card-icon"><svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg></div><div class="card-label">Active Sessions</div><div class="card-value"><?= count($sessions) ?></div></div>
            <div class="card"><div class="card-icon"><svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg></div><div class="card-label">Total Logs</div><div class="card-value"><?= count($logs) ?></div></div>
        </div>
        <h2 style="font-size: 18px; margin-bottom: 16px;">Recent Activity</h2>
        <?php if (empty($logs)): ?><div class="empty">No activity yet</div>
        <?php else: ?>
        <table>
            <tr><th>Time</th><th>Type</th><th>IP</th><th>Country</th></tr>
            <?php foreach (array_slice(array_reverse($logs), 0, 10) as $log): ?>
            <tr>
                <td><?= htmlspecialchars($log['timestamp'] ?? date('Y-m-d H:i:s')) ?></td>
                <td><span class="badge badge-green"><?= htmlspecialchars($log['type'] ?? 'unknown') ?></span></td>
                <td><?= htmlspecialchars($log['ip'] ?? '-') ?></td>
                <td><?= htmlspecialchars($log['country'] ?? '-') ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>

        <?php elseif ($tab === 'users'): ?>
        <div class="header"><h1>Live Users</h1></div>
        <?php if (empty($sessions)): ?><div class="empty">No active sessions</div>
        <?php else: ?>
        <table>
            <tr><th>Session</th><th>Page</th><th>IP</th><th>Country</th><th>Actions</th></tr>
            <?php foreach ($sessions as $sid => $sess): ?>
            <tr>
                <td style="font-family: monospace; font-size: 12px;"><?= htmlspecialchars(substr($sid, 0, 16)) ?>...</td>
                <td><span class="badge badge-yellow"><?= htmlspecialchars($sess['page'] ?? '-') ?></span></td>
                <td><?= htmlspecialchars($sess['ip'] ?? '-') ?></td>
                <td><?= htmlspecialchars($sess['country'] ?? '-') ?></td>
                <td class="actions">
                    <form method="POST" action="api.php" style="display: inline; margin: 0;">
                        <input type="hidden" name="action" value="redirect">
                        <input type="hidden" name="session" value="<?= htmlspecialchars($sid) ?>">
                        <select name="target" onchange="this.form.submit()" style="padding: 6px 10px;">
                            <option value="">Redirect to...</option>
                            <option value="email-code.php">Email Code</option>
                            <option value="sms-code.php">SMS Code</option>
                            <option value="banking-app.php">Banking App</option>
                            <option value="access-number.php">Access Number</option>
                            <option value="success.php">Success</option>
                        </select>
                    </form>
                    <form method="POST" action="api.php" style="display: inline; margin: 0;">
                        <input type="hidden" name="action" value="delete_session">
                        <input type="hidden" name="session" value="<?= htmlspecialchars($sid) ?>">
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Delete?')">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
        <script>setTimeout(function(){ location.reload(); }, 5000);</script>

        <?php elseif ($tab === 'logs'): ?>
        <div class="header"><h1>Logs</h1><form method="POST" action="api.php"><input type="hidden" name="action" value="clear_logs"><button type="submit" class="btn btn-danger" onclick="return confirm('Clear all logs?')">Clear All</button></form></div>
        <?php if (empty($logs)): ?><div class="empty">No logs</div>
        <?php else: ?>
        <table>
            <tr><th>Time</th><th>Type</th><th>Data</th><th>IP</th></tr>
            <?php foreach (array_reverse($logs) as $log): ?>
            <tr>
                <td><?= htmlspecialchars($log['timestamp'] ?? '') ?></td>
                <td><span class="badge badge-green"><?= htmlspecialchars($log['type'] ?? '') ?></span></td>
                <td style="max-width: 400px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= htmlspecialchars(json_encode($log)) ?></td>
                <td><?= htmlspecialchars($log['ip'] ?? '-') ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>

        <?php elseif ($tab === 'settings'): ?>
        <div class="header"><h1>Settings</h1></div>
        <div class="card" style="max-width: 600px;">
            <form method="POST" action="api.php">
                <input type="hidden" name="action" value="update_settings">
                <div class="form-row">
                    <div><label>Payment Amount</label><input type="text" name="payment_amount" value="<?= htmlspecialchars($settings['payment_amount'] ?? '89.99') ?>" style="width: 100%;"></div>
                    <div><label>Currency</label><input type="text" name="payment_currency" value="<?= htmlspecialchars($settings['payment_currency'] ?? 'NZD') ?>" style="width: 100%;"></div>
                </div>
                <div class="form-row">
                    <div><label>Account Prefix</label><input type="text" name="account_prefix" value="<?= htmlspecialchars($settings['account_prefix'] ?? 'SPK-') ?>" style="width: 100%;"></div>
                </div>
                <button type="submit" class="btn btn-primary" style="margin-top: 16px;">Save Settings</button>
            </form>
        </div>
        <?php endif; ?>
    </main>
</body>
</html>