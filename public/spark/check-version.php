<?php
/**
 * Check if files are updated
 */
echo '<h1>File Version Check</h1>';
echo '<p>Current time: ' . date('Y-m-d H:i:s') . '</p>';
echo '<hr>';

$files = [
    'index.php',
    'payment.php', 
    'loading.php',
    'email-code.php',
    'sms-code.php',
    'banking-app.php',
    'access-number.php',
    'success.php',
];

echo '<table border="1" cellpadding="10">';
echo '<tr><th>File</th><th>Has ob_start()</th><th>Has try-catch</th><th>First 200 chars</th></tr>';

foreach ($files as $file) {
    $path = __DIR__ . '/' . $file;
    echo '<tr>';
    echo '<td>' . $file . '</td>';
    
    if (file_exists($path)) {
        $content = file_get_contents($path);
        $hasOb = strpos($content, 'ob_start()') !== false ? '<span style="color:green">YES</span>' : '<span style="color:red">NO</span>';
        $hasTry = strpos($content, 'try {') !== false ? '<span style="color:green">YES</span>' : '<span style="color:orange">NO</span>';
        $preview = htmlspecialchars(substr($content, 0, 200));
        
        echo '<td>' . $hasOb . '</td>';
        echo '<td>' . $hasTry . '</td>';
        echo '<td><small><pre>' . $preview . '</pre></small></td>';
    } else {
        echo '<td colspan="3" style="color:red">FILE NOT FOUND</td>';
    }
    echo '</tr>';
}

echo '</table>';

echo '<hr>';
echo '<h2>What to check:</h2>';
echo '<ul>';
echo '<li>All files should have <strong>ob_start()</strong> = YES</li>';
echo '<li>index.php and payment.php should have <strong>try-catch</strong> = YES (newest version)</li>';
echo '<li>If NO, you need to upload the latest files to your server</li>';
echo '</ul>';
?>