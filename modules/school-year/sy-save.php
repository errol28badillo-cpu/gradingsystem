<?php
/**
 * Save School Year
 */

require_once '../../includes/db_connect.php';
require_once '../../includes/config.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $schoolYear = sanitize($_POST['school_year'] ?? '');
    $startDate = $_POST['start_date'] ?? null;
    $endDate = $_POST['end_date'] ?? null;
    
    if (empty($schoolYear)) {
        $_SESSION['error'] = 'School year is required.';
        redirect('modules/school-year/sy-list.php');
    }
    
    // Check if already exists
    $exists = getRow("SELECT sy_id FROM school_years WHERE school_year = ?", [$schoolYear]);
    if ($exists) {
        $_SESSION['error'] = 'School year already exists.';
        redirect('modules/school-year/sy-list.php');
    }
    
    $sql = "INSERT INTO school_years (school_year, start_date, end_date) VALUES (?, ?, ?)";
    if (executeQuery($sql, [$schoolYear, $startDate, $endDate])) {
        logActivity($_SESSION['user_id'], 'Add School Year', "Added school year: $schoolYear");
        $_SESSION['success'] = 'School year added successfully!';
    } else {
        $_SESSION['error'] = 'Failed to add school year.';
    }
}

redirect('modules/school-year/sy-list.php');
?>
