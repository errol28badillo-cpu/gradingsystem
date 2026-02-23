<?php
/**
 * Update Section
 */

require_once '../../includes/db_connect.php';
require_once '../../includes/config.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sectionId = $_POST['section_id'] ?? 0;
    $gradeId = $_POST['grade_id'] ?? 0;
    $sectionName = sanitize($_POST['section_name'] ?? '');
    $adviserId = $_POST['adviser_id'] ?: null;
    $room = sanitize($_POST['room'] ?? '');
    $capacity = $_POST['capacity'] ?? 40;
    $status = $_POST['status'] ?? 'active';
    
    if (empty($sectionId) || empty($gradeId) || empty($sectionName)) {
        $_SESSION['error'] = 'All required fields must be filled.';
        redirect('modules/sections/section-list.php');
    }
    
    $sql = "UPDATE sections SET grade_id = ?, section_name = ?, adviser_id = ?, room = ?, capacity = ?, status = ? WHERE section_id = ?";
    
    if (executeQuery($sql, [$gradeId, $sectionName, $adviserId, $room, $capacity, $status, $sectionId])) {
        logActivity($_SESSION['user_id'], 'Update Section', "Updated section: $sectionName");
        $_SESSION['success'] = 'Section updated successfully!';
    } else {
        $_SESSION['error'] = 'Failed to update section.';
    }
}

redirect('modules/sections/section-list.php');
?>
