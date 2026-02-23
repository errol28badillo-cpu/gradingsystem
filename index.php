<?php
/**
 * Elementary Grading System - Main Entry Point
 */

require_once 'includes/config.php';

if (isLoggedIn()) {
    redirect('modules/dashboard/dashboard.php');
} else {
    redirect('modules/auth/login.php');
}
?>
