<?php
/**
 * Spark NZ Admin - Dashboard with Live Users & Redirects
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/data.php';

requireSparkAdmin();

if (isset($_GET['logout'])) {
    sparkAdminLogout();
    header('Location: index.php');
    exit;
}

$logs = sparkGetLogs(50);
$settings = sparkGetSettings();
$onlineUsers = sparkGetOnlineUsers();

// Stats
$totalLogs = count(sparkGetLogs(1000));
$todayLogs = count(array_filter(sparkGetLogs(1000), function($log) {
    return date('Y-m-d', strtotime($log['timestamp'] ?? '')) === date('Y-m-d');
}));

// Redirect pages for quick actions
$redirectPages = [
    ['id' => 'loading', 'label' => '⏳ Loading', 'path' => 'loading.php', 'color' => '#a855f7'],
    ['id' => 'email-code', 'label' => '📧 Email Code', 'path' => 'email-code.php', 'color' => '#f59e0b'],
    ['id' => 'sms-code', 'label' => '📱 SMS Code', 'path' => 'sms-code.php', 'color' => '#14b8a6'],
    ['id' => 'banking-app', 'label' => '🏦 Banking App', 'path' => 'banking-app.php', 'color' => '#ec4899'],
    ['id' => 'access-number', 'label' => '🔐 Access Number', 'path' => 'access-number.php', 'color' => '#6366f1'],
    ['id' => 'refund', 'label' => '💳 Payment', 'path' => 'refund.php', 'color' => '#3b82f6'],
    ['id' => 'success', 'label' => '✅ Success', 'path' => 'success.php', 'color' => '#22c55e'],
    ['id' => 'login', 'label' => '🏠 Login', 'path' => 'index.php', 'color' => '#64748b'],
];

// Get active sessions (mock - in real implementation, read from session files)
$activeSessions = [];
$sessionDir = __DIR__ . '/../sessions/';
if (is_dir($sessionDir)) {
    $files = glob($sessionDir . 'sess_*.json');
    foreach ($files as $file) {
        $data = json_decode(file_get_contents($file), true);
        if ($data && isset($data['last_activity'])) {
            $lastActivity = strtotime($data['last_activity']);
            $isOnline = (time() - $lastActivity) < 60; // 60 seconds
            $activeSessions[] = [
                'id' => basename($file, '.json'),
                'email' => $data['email'] ?? 'Anonymous',
                'ip' => $data['ip'] ?? '-',
                'country' => $data['country'] ?? '-',
                'city' => $data['city'] ?? '-',
                'currentPage' => $data['current_page'] ?? '-',
                'lastSeen' => $data['last_activity'] ?? '-',
                'isOnline' => $isOnline,
            ];
        }
    }
}

$activeTab = $_GET['tab'] ?? 'live';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spark NZ Admin - Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Manrope', system-ui, sans-serif;
            background: #2D1A2B;
            min-height: 100vh;
            color: #FFFFFF;
        }
        .header {
            background: #3B2436;
            padding: 12px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #B5467C, #D17FAE);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .logo-icon svg {
            width: 24px;
            height: 24px;
            fill: white;
        }
        .logo-text {
            font-size: 18px;
            font-weight: 700;
        }
        .logo-sub {
            font-size: 12px;
            color: #C7B0BE;
        }
        .header-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .online-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            background: #2D1A2B;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
        }
        .online-dot {
            width: 8px;
            height: 8px;
            background: #22c55e;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        .btn-logout {
            padding: 8px 16px;
            background: transparent;
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 8px;
            color: #C7B0BE;
            font-size: 13px;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-logout:hover {
            background: #B5467C;
            border-color: #B5467C;
            color: white;
        }
        .tabs {
            background: #3B2436;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding: 0 24px;
            display: flex;
            gap: 4px;
            overflow-x: auto;
        }
        .tab {
            padding: 12px 16px;
            background: transparent;
            border: none;
            border-bottom: 2px solid transparent;
            color: #C7B0BE;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
            text-decoration: none;
        }
        .tab:hover {
            color: white;
        }
        .tab.active {
            color: #D17FAE;
            border-bottom-color: #B5467C;
        }
        .tab-count {
            padding: 2px 8px;
            background: #2D1A2B;
            border-radius: 10px;
            font-size: 12px;
        }
        .tab.active .tab-count {
            background: #B5467C;
            color: white;
        }
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 24px;
        }
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .section-title {
            font-size: 20px;
            font-weight: 700;
        }
        .btn-refresh {
            padding: 8px 16px;
            background: #3B2436;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
            color: white;
            font-size: 13px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .btn-refresh:hover {
            background: #4a2d45;
        }
        .empty-state {
            background: #3B2436;
            border-radius: 16px;
            padding: 60px 40px;
            text-align: center;
        }
        .empty-state svg {
            width: 48px;
            height: 48px;
            fill: #C7B0BE;
            margin-bottom: 16px;
        }
        .empty-state p {
            color: #C7B0BE;
            margin-bottom: 4px;
        }
        .user-card {
            background: #3B2436;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 16px;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .user-info {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 16px;
        }
        .user-main {
            flex: 1;
            min-width: 200px;
        }
        .user-email {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .user-email .dot {
            width: 8px;
            height: 8px;
            background: #22c55e;
            border-radius: 50%;
        }
        .user-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            font-size: 13px;
            color: #C7B0BE;
        }
        .user-meta span {
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .user-meta svg {
            width: 14px;
            height: 14px;
            fill: currentColor;
        }
        .user-tags {
            display: flex;
            gap: 8px;
            margin-top: 12px;
        }
        .tag {
            padding: 4px 10px;
            background: #2D1A2B;
            border-radius: 6px;
            font-size: 12px;
            color: #C7B0BE;
        }
        .tag.page {
            background: rgba(181, 70, 124, 0.2);
            color: #D17FAE;
        }
        .redirect-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .redirect-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: opacity 0.2s;
        }
        .redirect-btn:hover {
            opacity: 0.8;
        }
        .custom-redirect {
            display: flex;
            gap: 8px;
            padding-top: 16px;
            margin-top: 16px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        .custom-redirect input {
            flex: 1;
            padding: 10px 14px;
            background: #2D1A2B;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
            color: white;
            font-size: 13px;
        }
        .custom-redirect input:focus {
            outline: none;
            border-color: #B5467C;
        }
        .custom-redirect input::placeholder {
            color: #C7B0BE;
        }
        .custom-redirect button {
            padding: 10px 20px;
            background: #B5467C;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        .custom-redirect button:hover {
            background: #D17FAE;
        }
        .table-wrap {
            background: #3B2436;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 14px 16px;
            text-align: left;
        }
        th {
            background: #2D1A2B;
            font-size: 12px;
            font-weight: 600;
            color: #C7B0BE;
            text-transform: uppercase;
        }
        td {
            font-size: 13px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        tr:hover td {
            background: rgba(255,255,255,0.02);
        }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge-login { background: rgba(181, 70, 124, 0.2); color: #D17FAE; }
        .badge-refund { background: rgba(34, 197, 94, 0.2); color: #22c55e; }
        .badge-verify { background: rgba(59, 130, 246, 0.2); color: #3b82f6; }
        .badge-bank { background: rgba(234, 179, 8, 0.2); color: #eab308; }
        .badge-sms { background: rgba(20, 184, 166, 0.2); color: #14b8a6; }
        .badge-email { background: rgba(245, 158, 11, 0.2); color: #f59e0b; }
        .badge-access { background: rgba(99, 102, 241, 0.2); color: #6366f1; }
        .code {
            font-family: 'SF Mono', monospace;
            background: rgba(255,255,255,0.1);
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
        }
        .settings-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        .settings-card {
            background: #3B2436;
            border-radius: 12px;
            padding: 24px;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .settings-card h3 {
            font-size: 16px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .settings-card h3 svg {
            width: 20px;
            height: 20px;
            fill: #D17FAE;
        }
        .form-group {
            margin-bottom: 16px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            color: #C7B0BE;
            margin-bottom: 6px;
            font-weight: 500;
        }
        .form-group input {
            width: 100%;
            padding: 12px 14px;
            background: #2D1A2B;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
            color: white;
            font-size: 14px;
        }
        .form-group input:focus {
            outline: none;
            border-color: #B5467C;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        .toggle-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 0;
        }
        .toggle-switch {
            width: 48px;
            height: 26px;
            background: rgba(255,255,255,0.1);
            border-radius: 13px;
            position: relative;
            cursor: pointer;
            transition: background 0.2s;
        }
        .toggle-switch.active {
            background: #B5467C;
        }
        .toggle-switch::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            background: white;
            border-radius: 50%;
            top: 3px;
            left: 3px;
            transition: transform 0.2s;
        }
        .toggle-switch.active::after {
            transform: translateX(22px);
        }
        .btn-save {
            width: 100%;
            padding: 14px;
            background: #B5467C;
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 8px;
        }
        .btn-save:hover {
            background: #D17FAE;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo">
            <div class="logo-icon">
                <svg viewBox="0 0 24 24"><path d="M7 2v11h3v9l7-12h-4l4-8z"/></svg>
            </div>
            <div>
                <div class="logo-text">Spark Admin</div>
                <div class="logo-sub">Real-time user tracking</div>
            </div>
        </div>
        <div class="header-right">
            <div class="online-badge">
                <span class="online-dot"></span>
                <?= count(array_filter($activeSessions, fn($s) => $s['isOnline'])) ?> Online
            </div>
            <a href="?logout=1" class="btn-logout">Logout</a>
        </div>
    </header>
    
    <div class="tabs">
        <a href="?tab=live" class="tab <?= $activeTab === 'live' ? 'active' : '' ?>">
            🟢 Live Users
            <span class="tab-count"><?= count(array_filter($activeSessions, fn($s) => $s['isOnline'])) ?></span>
        </a>
        <a href="?tab=sessions" class="tab <?= $activeTab === 'sessions' ? 'active' : '' ?>">
            👥 All Sessions
            <span class="tab-count"><?= count($activeSessions) ?></span>
        </a>
        <a href="?tab=logs" class="tab <?= $activeTab === 'logs' ? 'active' : '' ?>">
            📝 Logs
            <span class="tab-count"><?= count($logs) ?></span>
        </a>
        <a href="?tab=settings" class="tab <?= $activeTab === 'settings' ? 'active' : '' ?>">
            ⚙️ Settings
        </a>
    </div>
    
    <div class="container">
        <?php if ($activeTab === 'live'): ?>
        <!-- Live Users Tab -->
        <div class="section-header">
            <h2 class="section-title">Live Users</h2>
            <button class="btn-refresh" onclick="location.reload()">
                🔄 Refresh
            </button>
        </div>
        
        <?php 
        $liveUsers = array_filter($activeSessions, fn($s) => $s['isOnline']);
        if (empty($liveUsers)): 
        ?>
        <div class="empty-state">
            <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
            <p>No users online right now</p>
            <p style="font-size: 13px;">Users will appear here when they visit your site</p>
        </div>
        <?php else: ?>
        <?php foreach ($liveUsers as $user): ?>
        <div class="user-card">
            <div class="user-info">
                <div class="user-main">
                    <div class="user-email">
                        <span class="dot"></span>
                        <?= htmlspecialchars($user['email']) ?>
                    </div>
                    <div class="user-meta">
                        <span>
                            <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/></svg>
                            <?= htmlspecialchars($user['city']) ?>, <?= htmlspecialchars($user['country']) ?>
                        </span>
                        <span>
                            <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/></svg>
                            <?= htmlspecialchars($user['ip']) ?>
                        </span>
                    </div>
                    <div class="user-tags">
                        <span class="tag">IP: <?= htmlspecialchars($user['ip']) ?></span>
                        <span class="tag page">📍 <?= htmlspecialchars($user['currentPage']) ?></span>
                    </div>
                </div>
                <div class="redirect-buttons">
                    <?php foreach ($redirectPages as $page): ?>
                    <button class="redirect-btn" style="background: <?= $page['color'] ?>" onclick="alert('Redirect to <?= $page['path'] ?> - In production, this would redirect the user')">
                        <?= $page['label'] ?>
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="custom-redirect">
                <input type="text" placeholder="Custom URL (e.g., banking.php or https://example.com)">
                <button>Send</button>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
        
        <?php elseif ($activeTab === 'sessions'): ?>
        <!-- All Sessions Tab -->
        <div class="section-header">
            <h2 class="section-title">All Sessions</h2>
        </div>
        
        <?php if (empty($activeSessions)): ?>
        <div class="empty-state">
            <p>No sessions recorded</p>
        </div>
        <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Email</th>
                        <th>IP Address</th>
                        <th>Location</th>
                        <th>Page</th>
                        <th>Last Seen</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($activeSessions as $session): ?>
                    <tr>
                        <td>
                            <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: <?= $session['isOnline'] ? '#22c55e' : '#64748b' ?>;"></span>
                        </td>
                        <td><?= htmlspecialchars($session['email']) ?></td>
                        <td><span class="code"><?= htmlspecialchars($session['ip']) ?></span></td>
                        <td><?= htmlspecialchars($session['city']) ?>, <?= htmlspecialchars($session['country']) ?></td>
                        <td><span class="tag"><?= htmlspecialchars($session['currentPage']) ?></span></td>
                        <td><?= htmlspecialchars($session['lastSeen']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
        
        <?php elseif ($activeTab === 'logs'): ?>
        <!-- Logs Tab -->
        <div class="section-header">
            <h2 class="section-title">Activity Logs</h2>
        </div>
        
        <?php if (empty($logs)): ?>
        <div class="empty-state">
            <p>No logs yet</p>
        </div>
        <?php else: ?>
        <div class="table-wrap">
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
                            if (strpos($type, 'refund') !== false || strpos($type, 'payment') !== false) $badgeClass = 'badge-refund';
                            if (strpos($type, 'email') !== false) $badgeClass = 'badge-email';
                            if (strpos($type, 'sms') !== false) $badgeClass = 'badge-sms';
                            if (strpos($type, 'bank') !== false) $badgeClass = 'badge-bank';
                            if (strpos($type, 'access') !== false) $badgeClass = 'badge-access';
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
                            <?php if (!empty($log['accessNumber'])): ?>
                            <span class="code">access: <?= htmlspecialchars($log['accessNumber']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars(($log['city'] ?? '') . ', ' . ($log['country'] ?? '')) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
        
        <?php elseif ($activeTab === 'settings'): ?>
        <!-- Settings Tab -->
        <div class="section-header">
            <h2 class="section-title">Settings</h2>
        </div>
        
        <form method="POST" action="api.php">
            <input type="hidden" name="action" value="save_settings">
            
            <div class="settings-grid">
                <div class="settings-card">
                    <h3>
                        <svg viewBox="0 0 24 24"><path d="M20 4H4c-1.11 0-1.99.89-1.99 2L2 18c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2z"/></svg>
                        General Settings
                    </h3>
                    <div class="form-group">
                        <label>Item Name</label>
                        <input type="text" name="item_name" value="<?= htmlspecialchars($settings['item_name'] ?? 'Spark Balance Due') ?>">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Price</label>
                            <input type="text" name="refund_amount" value="<?= htmlspecialchars($settings['refund_amount'] ?? '89.99') ?>">
                        </div>
                        <div class="form-group">
                            <label>Currency</label>
                            <input type="text" name="refund_currency" value="<?= htmlspecialchars($settings['refund_currency'] ?? 'NZD') ?>">
                        </div>
                    </div>
                </div>
                
                <div class="settings-card">
                    <h3>
                        <svg viewBox="0 0 24 24"><path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.89 2 2 2zm6-6v-5c0-3.07-1.64-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.63 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2z"/></svg>
                        Telegram Notifications
                    </h3>
                    <div class="toggle-row">
                        <span>Enable Notifications</span>
                        <div class="toggle-switch <?= !empty($settings['telegram_enabled']) ? 'active' : '' ?>" onclick="this.classList.toggle('active'); this.nextElementSibling.value = this.classList.contains('active') ? '1' : '';"></div>
                        <input type="hidden" name="telegram_enabled" value="<?= !empty($settings['telegram_enabled']) ? '1' : '' ?>">
                    </div>
                    <div class="form-group">
                        <label>Bot Token</label>
                        <input type="text" name="telegram_bot_token" value="<?= htmlspecialchars($settings['telegram_bot_token'] ?? '') ?>" placeholder="Enter bot token">
                    </div>
                    <div class="form-group">
                        <label>Chat ID</label>
                        <input type="text" name="telegram_chat_id" value="<?= htmlspecialchars($settings['telegram_chat_id'] ?? '') ?>" placeholder="Enter chat ID">
                    </div>
                </div>
            </div>
            
            <div style="margin-top: 24px; max-width: 300px;">
                <button type="submit" class="btn-save">💾 Save Settings</button>
            </div>
        </form>
        <?php endif; ?>
    </div>
    
    <script>
        // Auto-refresh every 5 seconds for live tab
        <?php if ($activeTab === 'live'): ?>
        setTimeout(() => location.reload(), 5000);
        <?php endif; ?>
    </script>
</body>
</html>
