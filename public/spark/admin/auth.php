<?php
/**
 * Spark NZ Admin Auth Check
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['spark_admin_logged_in']) || $_SESSION['spark_admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
?>