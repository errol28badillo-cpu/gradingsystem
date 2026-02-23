<?php
/**
 * Save Subject
 */

require_once '../../includes/db_connect.php';
require_once '../../includes/config.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subjectName = sanitize($_POST['subject_name'] ?? '');
    $subjectCode = sanitize($_POST['subject_code'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    
    if (empty($subjectName)) {
        $_SESSION['error'] = 'Subject name is required.';
        redirect('modules/subjects/subject-list.php');
    }
    
    $sql = "INSERT INTO subjects (subject_name, subject_code, description) VALUES (?, ?, ?)";
    
    if (executeQuery($sql, [$subjectName, $subjectCode, $description])) {
        logActivity($_SESSION['user_id'], 'Add Subject', "Added subject: $subjectName");
        $_SESSION['success'] = 'Subject added successfully!';
    } else {
        $_SESSION['error'] = 'Failed to add subject.';
    }
}

redirect('modules/subjects/subject-list.php');
?>
