<?php
/**
 * Amazon Admin Authentication Check - Isolated from main admin
 */
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/functions.php';

// Check if Amazon admin is logged in (separate session key)
if (!isset($_SESSION['amazon_admin_logged_in']) || $_SESSION['amazon_admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}
