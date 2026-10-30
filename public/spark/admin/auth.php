<?php
/**
 * Spark NZ Admin - Authentication (Standalone)
 */

define('SPARK_ADMIN_USER', 'spark_admin');
define('SPARK_ADMIN_PASS', 'SparkNZ2024!');

function isSparkAdminLoggedIn() {
    return !empty($_SESSION['spark_admin_logged_in']) && $_SESSION['spark_admin_logged_in'] === true;
}

function sparkAdminLogin($username, $password) {
    if ($username === SPARK_ADMIN_USER && $password === SPARK_ADMIN_PASS) {
        $_SESSION['spark_admin_logged_in'] = true;
        $_SESSION['spark_admin_login_time'] = time();
        return true;
    }
    return false;
}

function sparkAdminLogout() {
    unset($_SESSION['spark_admin_logged_in']);
    unset($_SESSION['spark_admin_login_time']);
}

function requireSparkAdmin() {
    if (!isSparkAdminLoggedIn()) {
        header('Location: index.php');
        exit;
    }
}
