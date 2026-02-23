<?php
/**
 * Logout Script
 */

require_once '../../includes/config.php';
require_once '../../includes/db_connect.php';

// Log the logout activity
if (isset($_SESSION['user_id'])) {
    logActivity($_SESSION['user_id'], 'Logout', 'User logged out');
}

// Clear all session data
$_SESSION = array();

// Destroy session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Destroy session
session_destroy();

// Set success message
session_start();
$_SESSION['success'] = 'You have been successfully logged out.';

// Redirect to login page
redirect('modules/auth/login.php');
?>
