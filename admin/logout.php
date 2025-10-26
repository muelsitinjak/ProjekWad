<?php
/**
 * Admin Logout
 * File: admin/logout.php
 */

session_start();

// Log logout activity
if (isset($_SESSION['admin_username'])) {
    require_once '../config/environment.php';
    require_once '../includes/functions.php';
    log_activity("Admin logout: " . $_SESSION['admin_username'], 'INFO');
}

// Destroy all session data
$_SESSION = array();

// Delete session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy session
session_destroy();

// Redirect to login page
header('Location: login.php');
exit;
?>