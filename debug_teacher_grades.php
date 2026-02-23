<?php
/**
 * Debug Teacher Grade Access Issues
 */

require_once 'includes/config.php';
require_once 'includes/db_connect.php';

echo "<h2>Teacher Grade Access Debug</h2>";

// Check users
echo "<h3>1. Users in Database</h3>";
$users = getRows("SELECT user_id, username, fullname, role, status FROM users ORDER BY role, fullname");
echo "<table border='1'><tr><th>ID</th><th>Username</th><th>Name</th><th>Role</th><th>Status</th></tr>";
foreach ($users as $user) {
    echo "<tr><td>{$user['user_id']}</td><td>{$user['username']}</td><td>{$user['fullname']}</td><td>{$user['role']}</td><td>{$user['status']}</td></tr>";
}
echo "</table>";

// Check grade_subjects assignments
echo "<h3>2. Subject Assignments</h3>";
$assignments = getRows("
    SELECT gs.gs_id, g.grade_name, sub.subject_name, u.fullname as teacher_name
    FROM grade_subjects gs
    JOIN grade_levels g ON gs.grade_id = g.grade_id
    JOIN subjects sub ON gs.subject_id = sub.subject_id
    LEFT JOIN users u ON gs.teacher_id = u.user_id
    ORDER BY g.grade_order, sub.subject_name
");
echo "<table border='1'><tr><th>Assignment ID</th><th>Grade</th><th>Subject</th><th>Teacher</th></tr>";
foreach ($assignments as $assign) {
    echo "<tr><td>{$assign['gs_id']}</td><td>{$assign['grade_name']}</td><td>{$assign['subject_name']}</td><td>{$assign['teacher_name'] ?: 'Not Assigned'}</td></tr>";
}
echo "</table>";

// Check sections
echo "<h3>3. Sections</h3>";
$sections = getRows("
    SELECT s.section_id, s.section_name, g.grade_name, u.fullname as adviser_name
    FROM sections s
    JOIN grade_levels g ON s.grade_id = g.grade_id
    LEFT JOIN users u ON s.adviser_id = u.user_id
    WHERE s.status = 'active'
    ORDER BY g.grade_order, s.section_name
");
echo "<table border='1'><tr><th>Section ID</th><th>Section</th><th>Grade</th><th>Adviser</th></tr>";
foreach ($sections as $section) {
    echo "<tr><td>{$section['section_id']}</td><td>{$section['section_name']}</td><td>{$section['grade_name']}</td><td>{$section['adviser_name'] ?: 'No Adviser'}</td></tr>";
}
echo "</table>";

// Check students
echo "<h3>4. Students</h3>";
$students = getRows("
    SELECT COUNT(*) as total_students, 
           COUNT(CASE WHEN status = 'enrolled' THEN 1 END) as enrolled,
           COUNT(DISTINCT grade_id) as grade_levels,
           COUNT(DISTINCT section_id) as sections
    FROM students
");
echo "<table border='1'><tr><th>Total Students</th><th>Enrolled</th><th>Grade Levels</th><th>Sections</th></tr>";
echo "<tr><td>{$students['total_students']}</td><td>{$students['enrolled']}</td><td>{$students['grade_levels']}</td><td>{$students['sections']}</td></tr>";
echo "</table>";

// Test teacher access simulation
echo "<h3>5. Teacher Access Simulation</h3>";
$teachers = getRows("SELECT * FROM users WHERE role = 'teacher' AND status = 'active' LIMIT 3");

foreach ($teachers as $teacher) {
    echo "<h4>Testing for: {$teacher['fullname']}</h4>";
    
    // Sections they can access
    $teacherSections = getRows("
        SELECT s.*, g.grade_name 
        FROM sections s 
        JOIN grade_levels g ON s.grade_id = g.grade_id 
        WHERE s.adviser_id = ? AND s.status = 'active'
        ORDER BY g.grade_order, s.section_name
    ", [$teacher['user_id']]);
    
    echo "<p><strong>Sections as adviser:</strong> " . count($teacherSections) . "</p>";
    
    // Subjects they can teach
    $teacherSubjects = getRows("
        SELECT DISTINCT sub.* 
        FROM subjects sub
        JOIN grade_subjects gs ON sub.subject_id = gs.subject_id
        WHERE gs.teacher_id = ?
        ORDER BY sub.subject_name
    ", [$teacher['user_id']]);
    
    echo "<p><strong>Subjects assigned:</strong> " . count($teacherSubjects) . "</p>";
    
    if (count($teacherSections) == 0 && count($teacherSubjects) == 0) {
        echo "<p style='color: red;'><strong>ISSUE: This teacher has no assigned sections or subjects!</strong></p>";
    }
}

echo "<h3>6. Solutions</h3>";
echo "<ol>";
echo "<li>Create teacher accounts if none exist</li>";
echo "<li>Assign teachers to subjects via Subject Assignment page</li>";
echo "<li>Assign teachers as section advisers</li>";
echo "<li>Create sample students and sections</li>";
echo "</ol>";
?>
