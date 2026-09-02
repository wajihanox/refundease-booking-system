<?php
/**
 * Amazon Admin Logout - Isolated from main admin
 */
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/functions.php';

// Destroy Amazon admin session only
unset($_SESSION['amazon_admin_logged_in']);

// Redirect to Amazon admin login
header('Location: index.php');
exit;
