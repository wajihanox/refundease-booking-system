<?php
/**
 * Amazon Admin Login - Isolated from main admin
 */
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/functions.php';

// Amazon Admin credentials (change these!)
define('AMAZON_ADMIN_USERNAME', 'amazon');
define('AMAZON_ADMIN_PASSWORD', 'amazon123');

// Check if already logged in
if (isset($_SESSION['amazon_admin_logged_in']) && $_SESSION['amazon_admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($username === AMAZON_ADMIN_USERNAME && $password === AMAZON_ADMIN_PASSWORD) {
        $_SESSION['amazon_admin_logged_in'] = true;
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid username or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amazon Admin - Login</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Amazon Ember', Arial, sans-serif;
            background: #fff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .logo {
            display: flex;
            align-items: center;
            margin-bottom: 24px;
        }
        .logo-text {
            color: #0F1111;
            font-size: 32px;
            font-weight: 700;
        }
        .logo-arrow {
            width: 55px;
            height: 20px;
            margin-top: 16px;
            margin-left: 2px;
        }
        .card {
            width: 100%;
            max-width: 350px;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 24px;
        }
        .title {
            font-size: 28px;
            font-weight: 400;
            color: #0F1111;
            margin-bottom: 20px;
        }
        .subtitle {
            font-size: 13px;
            color: #565959;
            margin-bottom: 20px;
        }
        .error {
            background: #FCF4F4;
            border: 1px solid #CC0C39;
            border-radius: 4px;
            padding: 12px;
            color: #CC0C39;
            font-size: 13px;
            margin-bottom: 16px;
        }
        .group {
            margin-bottom: 16px;
        }
        .group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #0F1111;
            margin-bottom: 4px;
        }
        .group input {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #888;
            border-radius: 3px;
            font-size: 13px;
            outline: none;
        }
        .group input:focus {
            border-color: #e77600;
            box-shadow: 0 0 0 3px rgba(243,186,47,0.5);
        }
        .btn {
            width: 100%;
            padding: 10px;
            background: #FFD814;
            border: 1px solid #FCD200;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            color: #0F1111;
            cursor: pointer;
        }
        .btn:hover {
            background: #F7CA00;
        }
        .secure {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            color: #067D62;
            font-size: 12px;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #e7e7e7;
        }
        .footer {
            margin-top: 30px;
            font-size: 11px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="logo">
        <span class="logo-text">amazon</span>
        <svg class="logo-arrow" viewBox="0 0 50 18" fill="#FF9900">
            <path d="M25 14c-7 0-13-3-18-8 0 0 7 10 18 10s18-10 18-10c-5 5-11 8-18 8z"/>
        </svg>
    </div>
    
    <div class="card">
        <h1 class="title">Admin Panel</h1>
        <p class="subtitle">Amazon Refund Center Administration</p>
        
        <?php if ($error): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="group">
                <label>Username</label>
                <input type="text" name="username" required autofocus>
            </div>
            <div class="group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn">Sign In</button>
        </form>
        
        <div class="secure">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg>
            <span>Secure Admin Access</span>
        </div>
    </div>
    
    <p class="footer">© Amazon Refund Center Admin</p>
</body>
</html>
