<?php
/**
 * Elementary Grading System - Configuration File
 * Database and System Configuration
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'elementary_grading_system');

// System Configuration
define('SITE_NAME', 'Elementary Grading System');
define('SITE_VERSION', '1.0.0');
define('BASE_URL', 'http://localhost/elementary-grading-system/');

// Paths
define('ROOT_PATH', dirname(__DIR__) . '/');
define('INCLUDES_PATH', ROOT_PATH . 'includes/');
define('UPLOADS_PATH', ROOT_PATH . 'uploads/');
define('PROFILE_PATH', UPLOADS_PATH . 'profiles/');
define('COVER_PATH', UPLOADS_PATH . 'covers/');

// Grading Configuration
define('PASSING_GRADE', 75);
define('HONORS_GRADE', 90);
define('MAX_GRADE', 100);
define('MIN_GRADE', 65);

// Session Configuration
session_start();

// Error Reporting (Set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('Asia/Manila');

// Helper Functions
function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

function redirect($url) {
    header("Location: " . BASE_URL . $url);
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isTeacher() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'teacher';
}

function requireAuth() {
    if (!isLoggedIn()) {
        $_SESSION['error'] = 'Please login to access this page.';
        redirect('modules/auth/login.php');
    }
}

function requireAdmin() {
    requireAuth();
    if (!isAdmin()) {
        $_SESSION['error'] = 'You do not have permission to access this page.';
        redirect('modules/dashboard/dashboard.php');
    }
}

function getGradeRemark($grade) {
    if ($grade >= 90) return 'Outstanding';
    if ($grade >= 85) return 'Very Satisfactory';
    if ($grade >= 80) return 'Satisfactory';
    if ($grade >= 75) return 'Fairly Satisfactory';
    return 'Did Not Meet Expectations';
}

function getPromotionStatus($generalAverage) {
    if ($generalAverage >= 95) return 'Top of Class';
    if ($generalAverage >= 90) return 'With Honors';
    if ($generalAverage >= 75) return 'Passed';
    return 'Failed';
}

function formatDate($date, $format = 'M d, Y') {
    if (empty($date)) return 'N/A';
    return date($format, strtotime($date));
}

function showAlert($message, $type = 'success') {
    $alertClass = [
        'success' => 'alert-success',
        'error' => 'alert-danger',
        'warning' => 'alert-warning',
        'info' => 'alert-info'
    ];
    $icon = [
        'success' => 'check-circle',
        'error' => 'exclamation-circle',
        'warning' => 'exclamation-triangle',
        'info' => 'info-circle'
    ];
    
    return '<div class="alert ' . $alertClass[$type] . ' alert-dismissible fade show" role="alert">
                <i class="fas fa-' . $icon[$type] . ' me-2"></i>' . $message . '
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>';
}

function logActivity($userId, $action, $details = '') {
    global $conn;
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $stmt = $conn->prepare("INSERT INTO activity_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $userId, $action, $details, $ip);
    $stmt->execute();
}
?>
