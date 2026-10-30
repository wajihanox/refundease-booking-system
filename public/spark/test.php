<?php
/**
 * Spark NZ - Quick Test
 * If you see this page, PHP is working!
 */
echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Spark Test</title>';
echo '<style>*{margin:0;padding:0;box-sizing:border-box}body{font-family:system-ui,sans-serif;background:#2D1A2B;min-height:100vh;display:flex;align-items:center;justify-content:center;color:#fff}.card{background:#EFF0F1;border-radius:16px;padding:48px;text-align:center;max-width:400px;color:#2D1A2B}.ok{width:80px;height:80px;background:linear-gradient(135deg,#10B981,#34D399);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 24px}.ok svg{width:44px;height:44px;fill:#fff}h1{font-size:24px;margin-bottom:12px}p{color:#5B6679;font-size:14px;margin-bottom:8px}.btn{display:inline-block;margin-top:20px;padding:14px 28px;background:#B5467C;color:#fff;text-decoration:none;border-radius:10px;font-weight:600}</style></head>';
echo '<body><div class="card"><div class="ok"><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg></div>';
echo '<h1>PHP is Working!</h1>';
echo '<p>Server: ' . htmlspecialchars($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') . '</p>';
echo '<p>PHP Version: ' . phpversion() . '</p>';
echo '<p>Time: ' . date('Y-m-d H:i:s') . '</p>';
echo '<a href="index.php" class="btn">Go to Spark</a>';
echo '</div></body></html>';
?>