<?php
/**
 * Spark NZ Admin Dashboard
 */
session_start();

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/data.php';

// Check auth
if (empty($_SESSION['spark_admin'])) {
    header('Location: index.php');
    exit;
}

$tab = $_GET['tab'] ?? 'live';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spark NZ - Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', system-ui, sans-serif; 
            background: #0f0f0f; 
            color: #e5e5e5;
            min-height: 100vh;
        }
        .header {
            background: #1a1a1a;
            border-bottom: 1px solid #333;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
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
            font-size: 20px;
            font-weight: 700;
            color: white;
        }
        .logo-badge {
            background: #B5467C;
            color: white;
            font-size: 10px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 4px;
            text-transform: uppercase;
        }
        .header-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .btn-logout {
            background: #333;
            border: none;
            color: #e5e5e5;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-logout:hover {
            background: #444;
        }
        .layout {
            display: flex;
            min-height: calc(100vh - 69px);
        }
        .sidebar {
            width: 220px;
            background: #1a1a1a;
            border-right: 1px solid #333;
            padding: 20px 0;
        }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: #888;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.2s;
        }
        .nav-item:hover {
            background: #252525;
            color: #e5e5e5;
        }
        .nav-item.active {
            background: linear-gradient(90deg, rgba(181, 70, 124, 0.2), transparent);
            color: #D17FAE;
            border-left: 3px solid #B5467C;
        }
        .nav-item svg {
            width: 18px;
            height: 18px;
            fill: currentColor;
        }
        .main {
            flex: 1;
            padding: 24px;
            overflow-x: auto;
        }
        .page-title {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 24px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: #1a1a1a;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 20px;
        }
        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #D17FAE;
        }
        .stat-label {
            font-size: 13px;
            color: #888;
            margin-top: 4px;
        }
        .card {
            background: #1a1a1a;
            border: 1px solid #333;
            border-radius: 12px;
            overflow: hidden;
        }
        .card-header {
            padding: 16px 20px;
            border-bottom: 1px solid #333;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .card-title {
            font-size: 16px;
            font-weight: 600;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid #333;
        }
        th {
            background: #252525;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            color: #888;
        }
        td {
            font-size: 13px;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        .status-online {
            background: rgba(16, 185, 129, 0.2);
            color: #10b981;
        }
        .status-loading {
            background: rgba(245, 158, 11, 0.2);
            color: #f59e0b;
        }
        .btn {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
        }
        .btn-primary {
            background: #B5467C;
            color: white;
        }
        .btn-primary:hover {
            background: #D17FAE;
        }
        .btn-outline {
            background: transparent;
            border: 1px solid #444;
            color: #e5e5e5;
        }
        .btn-outline:hover {
            background: #333;
        }
        .action-btns {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }
        .form-group {
            margin-bottom: 16px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 6px;
            color: #888;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px 14px;
            background: #252525;
            border: 1px solid #444;
            border-radius: 8px;
            color: #e5e5e5;
            font-size: 14px;
        }
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #B5467C;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .checkbox-group input {
            width: auto;
        }
        .empty-state {
            text-align: center;
            padding: 48px;
            color: #666;
        }
        .page-select {
            padding: 4px 8px;
            background: #252525;
            border: 1px solid #444;
            border-radius: 4px;
            color: #e5e5e5;
            font-size: 12px;
        }
        .refresh-info {
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo">
            <div class="logo-icon">
                <svg viewBox="0 0 24 24"><path d="M7 2v11h3v9l7-12h-4l4-8z"/></svg>
            </div>
            <span class="logo-text">spark</span>
            <span class="logo-badge">Admin</span>
        </div>
        <div class="header-right">
            <span class="refresh-info" id="lastUpdate">Auto-refresh: 5s</span>
            <a href="index.php?logout=1" class="btn-logout">Logout</a>
        </div>
    </header>
    
    <div class="layout">
        <aside class="sidebar">
            <a href="?tab=live" class="nav-item <?= $tab === 'live' ? 'active' : '' ?>">
                <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                Live Users
            </a>
            <a href="?tab=sessions" class="nav-item <?= $tab === 'sessions' ? 'active' : '' ?>">
                <svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3z"/></svg>
                Sessions
            </a>
            <a href="?tab=logs" class="nav-item <?= $tab === 'logs' ? 'active' : '' ?>">
                <svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                Activity Logs
            </a>
            <a href="?tab=settings" class="nav-item <?= $tab === 'settings' ? 'active' : '' ?>">
                <svg viewBox="0 0 24 24"><path d="M19.14 12.94c.04-.31.06-.63.06-.94 0-.31-.02-.63-.06-.94l2.03-1.58c.18-.14.23-.41.12-.61l-1.92-3.32c-.12-.22-.37-.29-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54c-.04-.24-.24-.41-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.04.31-.06.63-.06.94s.02.63.06.94l-2.03 1.58c-.18.14-.23.41-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z"/></svg>
                Settings
            </a>
        </aside>
        
        <main class="main">
            <?php if ($tab === 'live'): ?>
            <h1 class="page-title">Live Users</h1>
            
            <div class="stats-grid" id="statsGrid">
                <div class="stat-card">
                    <div class="stat-value" id="statOnline">0</div>
                    <div class="stat-label">Online Now</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="statToday">0</div>
                    <div class="stat-label">Today's Activity</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="statPayments">0</div>
                    <div class="stat-label">Payments</div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <span class="card-title">Active Sessions</span>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Session</th>
                            <th>Page</th>
                            <th>IP</th>
                            <th>Country</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="sessionsTable">
                        <tr><td colspan="6" class="empty-state">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
            
            <?php elseif ($tab === 'sessions'): ?>
            <h1 class="page-title">All Sessions</h1>
            
            <div class="card">
                <table>
                    <thead>
                        <tr>
                            <th>Session ID</th>
                            <th>Page</th>
                            <th>IP</th>
                            <th>Country</th>
                            <th>Last Activity</th>
                        </tr>
                    </thead>
                    <tbody id="allSessionsTable">
                        <tr><td colspan="5" class="empty-state">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
            
            <?php elseif ($tab === 'logs'): ?>
            <h1 class="page-title">Activity Logs</h1>
            
            <div class="card">
                <table>
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Type</th>
                            <th>Data</th>
                            <th>IP</th>
                            <th>Country</th>
                        </tr>
                    </thead>
                    <tbody id="logsTable">
                        <tr><td colspan="5" class="empty-state">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
            
            <?php elseif ($tab === 'settings'): ?>
            <h1 class="page-title">Settings</h1>
            
            <div class="card" style="max-width: 600px;">
                <form id="settingsForm" style="padding: 24px;">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Payment Amount</label>
                            <input type="text" name="payment_amount" id="paymentAmount" value="89.99">
                        </div>
                        <div class="form-group">
                            <label>Currency</label>
                            <select name="payment_currency" id="paymentCurrency">
                                <option value="NZD">NZD</option>
                                <option value="USD">USD</option>
                                <option value="AUD">AUD</option>
                                <option value="EUR">EUR</option>
                                <option value="GBP">GBP</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Account Prefix</label>
                        <input type="text" name="account_prefix" id="accountPrefix" value="SPK-">
                    </div>
                    
                    <hr style="border: none; border-top: 1px solid #333; margin: 24px 0;">
                    
                    <div class="form-group">
                        <div class="checkbox-group">
                            <input type="checkbox" name="telegram_enabled" id="telegramEnabled">
                            <label for="telegramEnabled" style="margin: 0;">Enable Telegram Notifications</label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Telegram Bot Token</label>
                        <input type="text" name="telegram_bot_token" id="telegramBotToken" placeholder="123456789:ABCdefGHIjklMNOpqrsTUVwxyz">
                    </div>
                    
                    <div class="form-group">
                        <label>Telegram Chat ID</label>
                        <input type="text" name="telegram_chat_id" id="telegramChatId" placeholder="-1001234567890">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Save Settings</button>
                </form>
            </div>
            <?php endif; ?>
        </main>
    </div>
    
    <script>
    const pages = {
        'loading.php': 'Loading',
        'payment.php': 'Payment',
        'email-code.php': 'Email Code',
        'sms-code.php': 'SMS Code',
        'banking-app.php': 'Banking App',
        'banking.php': 'Banking',
        'access-number.php': 'Access Number',
        'success.php': 'Success'
    };
    
    function redirectUser(sessionId, page) {
        fetch('api.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=set_redirect&key=${sessionId}&page=${page}`
        }).then(() => {
            alert('Redirect set for ' + sessionId);
            loadSessions();
        });
    }
    
    function loadStats() {
        fetch('api.php?action=get_stats')
            .then(r => r.json())
            .then(data => {
                if (document.getElementById('statOnline')) {
                    document.getElementById('statOnline').textContent = data.online || 0;
                    document.getElementById('statToday').textContent = data.today_logs || 0;
                    document.getElementById('statPayments').textContent = data.payments || 0;
                }
            });
    }
    
    function loadSessions() {
        fetch('api.php?action=get_sessions')
            .then(r => r.json())
            .then(sessions => {
                const tbody = document.getElementById('sessionsTable');
                if (!tbody) return;
                
                if (!sessions.length) {
                    tbody.innerHTML = '<tr><td colspan="6" class="empty-state">No active sessions</td></tr>';
                    return;
                }
                
                tbody.innerHTML = sessions.map(s => `
                    <tr>
                        <td><code>${(s.session_id || '').substring(0, 12)}...</code></td>
                        <td><span class="status-badge status-loading">${s.page || 'unknown'}</span></td>
                        <td>${s.ip || '-'}</td>
                        <td>${s.country || '-'}</td>
                        <td><span class="status-badge status-online">Active</span></td>
                        <td>
                            <div class="action-btns">
                                <select class="page-select" onchange="redirectUser('${s.session_id}', this.value)">
                                    <option value="">Redirect to...</option>
                                    ${Object.entries(pages).map(([k, v]) => `<option value="${k}">${v}</option>`).join('')}
                                </select>
                            </div>
                        </td>
                    </tr>
                `).join('');
            });
    }
    
    function loadAllSessions() {
        fetch('api.php?action=get_sessions')
            .then(r => r.json())
            .then(sessions => {
                const tbody = document.getElementById('allSessionsTable');
                if (!tbody) return;
                
                if (!sessions.length) {
                    tbody.innerHTML = '<tr><td colspan="5" class="empty-state">No sessions</td></tr>';
                    return;
                }
                
                tbody.innerHTML = sessions.map(s => `
                    <tr>
                        <td><code>${s.session_id || '-'}</code></td>
                        <td>${s.page || '-'}</td>
                        <td>${s.ip || '-'}</td>
                        <td>${s.country || '-'}</td>
                        <td>${new Date(s.updated * 1000).toLocaleString()}</td>
                    </tr>
                `).join('');
            });
    }
    
    function loadLogs() {
        fetch('api.php?action=get_logs&limit=100')
            .then(r => r.json())
            .then(logs => {
                const tbody = document.getElementById('logsTable');
                if (!tbody) return;
                
                if (!logs.length) {
                    tbody.innerHTML = '<tr><td colspan="5" class="empty-state">No logs</td></tr>';
                    return;
                }
                
                tbody.innerHTML = logs.map(l => {
                    const data = Object.entries(l)
                        .filter(([k]) => !['id', 'timestamp', 'type', 'ip', 'country', 'page'].includes(k))
                        .map(([k, v]) => `<strong>${k}:</strong> ${v}`)
                        .join(', ');
                    
                    return `
                        <tr>
                            <td>${l.timestamp || '-'}</td>
                            <td><span class="status-badge status-loading">${l.type || '-'}</span></td>
                            <td style="max-width: 300px; overflow: hidden; text-overflow: ellipsis;">${data || '-'}</td>
                            <td>${l.ip || '-'}</td>
                            <td>${l.country || '-'}</td>
                        </tr>
                    `;
                }).join('');
            });
    }
    
    function loadSettings() {
        fetch('api.php?action=get_settings')
            .then(r => r.json())
            .then(s => {
                if (document.getElementById('paymentAmount')) {
                    document.getElementById('paymentAmount').value = s.payment_amount || '89.99';
                    document.getElementById('paymentCurrency').value = s.payment_currency || 'NZD';
                    document.getElementById('accountPrefix').value = s.account_prefix || 'SPK-';
                    document.getElementById('telegramEnabled').checked = s.telegram_enabled || false;
                    document.getElementById('telegramBotToken').value = s.telegram_bot_token || '';
                    document.getElementById('telegramChatId').value = s.telegram_chat_id || '';
                }
            });
    }
    
    // Handle settings form
    const settingsForm = document.getElementById('settingsForm');
    if (settingsForm) {
        settingsForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            formData.append('action', 'save_settings');
            
            fetch('api.php', {
                method: 'POST',
                body: formData
            }).then(r => r.json()).then(data => {
                if (data.success) {
                    alert('Settings saved!');
                }
            });
        });
    }
    
    // Initial load based on tab
    const tab = '<?= $tab ?>';
    
    if (tab === 'live') {
        loadStats();
        loadSessions();
        setInterval(() => { loadStats(); loadSessions(); }, 5000);
    } else if (tab === 'sessions') {
        loadAllSessions();
        setInterval(loadAllSessions, 5000);
    } else if (tab === 'logs') {
        loadLogs();
        setInterval(loadLogs, 10000);
    } else if (tab === 'settings') {
        loadSettings();
    }
    </script>
</body>
</html>