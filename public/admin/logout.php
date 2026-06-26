<?php
/**
 * Admin Logout
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

// Destroy admin session
unset($_SESSION['admin_logged_in']);

// Redirect to admin login
redirect('index.php');
