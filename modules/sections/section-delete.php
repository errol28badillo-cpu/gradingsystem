<?php
/**
 * Delete Section
 */

require_once '../../includes/db_connect.php';
require_once '../../includes/config.php';

requireAdmin();

$sectionId = $_GET['id'] ?? 0;

$section = getRow("SELECT * FROM sections WHERE section_id = ?", [$sectionId]);

if (!$section) {
    $_SESSION['error'] = 'Section not found.';
    redirect('modules/sections/section-list.php');
}

// Check if section has students
$studentCount = getCount("SELECT COUNT(*) FROM students WHERE section_id = ?", [$sectionId]);
if ($studentCount > 0) {
    $_SESSION['error'] = "Cannot delete section. There are $studentCount student(s) enrolled.";
    redirect('modules/sections/section-list.php');
}

if (executeQuery("DELETE FROM sections WHERE section_id = ?", [$sectionId])) {
    logActivity($_SESSION['user_id'], 'Delete Section', "Deleted section: {$section['section_name']}");
    $_SESSION['success'] = 'Section deleted successfully!';
} else {
    $_SESSION['error'] = 'Failed to delete section.';
}

redirect('modules/sections/section-list.php');
?>
