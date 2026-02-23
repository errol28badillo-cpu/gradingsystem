<?php
/**
 * Save Section
 */

require_once '../../includes/db_connect.php';
require_once '../../includes/config.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gradeId = $_POST['grade_id'] ?? 0;
    $sectionName = sanitize($_POST['section_name'] ?? '');
    $adviserId = $_POST['adviser_id'] ?: null;
    $room = sanitize($_POST['room'] ?? '');
    $capacity = $_POST['capacity'] ?? 40;
    
    if (empty($gradeId) || empty($sectionName)) {
        $_SESSION['error'] = 'Grade level and section name are required.';
        redirect('modules/sections/section-list.php');
    }
    
    // Check if section already exists in this grade
    $exists = getRow("SELECT section_id FROM sections WHERE grade_id = ? AND section_name = ?", [$gradeId, $sectionName]);
    if ($exists) {
        $_SESSION['error'] = 'Section name already exists in this grade level.';
        redirect('modules/sections/section-list.php');
    }
    
    $sql = "INSERT INTO sections (grade_id, section_name, adviser_id, room, capacity) VALUES (?, ?, ?, ?, ?)";
    if (executeQuery($sql, [$gradeId, $sectionName, $adviserId, $room, $capacity])) {
        logActivity($_SESSION['user_id'], 'Add Section', "Added section: $sectionName");
        $_SESSION['success'] = 'Section added successfully!';
    } else {
        $_SESSION['error'] = 'Failed to add section.';
    }
}

redirect('modules/sections/section-list.php');
?>
