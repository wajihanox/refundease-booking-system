<?php
/**
 * Spark NZ Admin Logout
 */
session_start();
$_SESSION['spark_admin_logged_in'] = false;
unset($_SESSION['spark_admin_logged_in']);
session_destroy();
header('Location: login.php');
exit;
?>