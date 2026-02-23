<?php
/**
 * Update Subject
 */

require_once '../../includes/db_connect.php';
require_once '../../includes/config.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subjectId = $_POST['subject_id'] ?? 0;
    $subjectName = sanitize($_POST['subject_name'] ?? '');
    $subjectCode = sanitize($_POST['subject_code'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    
    if (empty($subjectId) || empty($subjectName)) {
        $_SESSION['error'] = 'Subject name is required.';
        redirect('modules/subjects/subject-list.php');
    }
    
    $sql = "UPDATE subjects SET subject_name = ?, subject_code = ?, description = ? WHERE subject_id = ?";
    
    if (executeQuery($sql, [$subjectName, $subjectCode, $description, $subjectId])) {
        logActivity($_SESSION['user_id'], 'Update Subject', "Updated subject: $subjectName");
        $_SESSION['success'] = 'Subject updated successfully!';
    } else {
        $_SESSION['error'] = 'Failed to update subject.';
    }
}

redirect('modules/subjects/subject-list.php');
?>
