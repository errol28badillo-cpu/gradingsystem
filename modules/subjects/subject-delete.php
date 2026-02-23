<?php
/**
 * Delete Subject
 */

require_once '../../includes/db_connect.php';
require_once '../../includes/config.php';

requireAdmin();

$subjectId = $_GET['id'] ?? 0;

$subject = getRow("SELECT * FROM subjects WHERE subject_id = ?", [$subjectId]);

if (!$subject) {
    $_SESSION['error'] = 'Subject not found.';
    redirect('modules/subjects/subject-list.php');
}

// Check if subject has grades
$gradeCount = getCount("SELECT COUNT(*) FROM grades WHERE subject_id = ?", [$subjectId]);
if ($gradeCount > 0) {
    $_SESSION['error'] = "Cannot delete subject. There are grades recorded for this subject.";
    redirect('modules/subjects/subject-list.php');
}

// Delete grade_subject assignments first
executeQuery("DELETE FROM grade_subjects WHERE subject_id = ?", [$subjectId]);

if (executeQuery("DELETE FROM subjects WHERE subject_id = ?", [$subjectId])) {
    logActivity($_SESSION['user_id'], 'Delete Subject', "Deleted subject: {$subject['subject_name']}");
    $_SESSION['success'] = 'Subject deleted successfully!';
} else {
    $_SESSION['error'] = 'Failed to delete subject.';
}

redirect('modules/subjects/subject-list.php');
?>
