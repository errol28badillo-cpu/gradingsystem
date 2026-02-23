<?php
/**
 * Setup Teacher Access for Grade Entry
 * This script creates sample data needed for teachers to add grades
 */

require_once 'includes/config.php';
require_once 'includes/db_connect.php';

echo "<h2>Setting up Teacher Grade Access</h2>";

$setupCount = 0;

// 1. Create sample teacher if none exists
$teacherCount = getCount("SELECT COUNT(*) FROM users WHERE role = 'teacher' AND status = 'active'");
if ($teacherCount == 0) {
    // Create sample teacher
    $hashedPassword = password_hash('teacher123', PASSWORD_DEFAULT);
    $result = executeQuery(
        "INSERT INTO users (username, password, role, fullname, email, status) VALUES (?, ?, ?, ?, ?, ?)",
        ['teacher', $hashedPassword, 'teacher', 'Sample Teacher', 'teacher@school.edu', 'active']
    );
    
    if ($result) {
        $teacherId = lastInsertId();
        echo "<p style='color: green;'>✓ Created sample teacher: teacher / teacher123 (ID: $teacherId)</p>";
        $setupCount++;
    }
} else {
    echo "<p style='color: blue;'>ℹ Teachers already exist in database</p>";
}

// 2. Get existing teachers
$teachers = getRows("SELECT * FROM users WHERE role = 'teacher' AND status = 'active'");

// 3. Assign subjects to teachers for each grade level
$gradeLevels = getRows("SELECT * FROM grade_levels ORDER BY grade_order");
$subjects = getRows("SELECT * FROM subjects ORDER BY subject_name");

foreach ($gradeLevels as $grade) {
    echo "<h3>Setting up Grade {$grade['grade_name']}</h3>";
    
    foreach ($subjects as $subject) {
        // Check if assignment exists
        $exists = getRow(
            "SELECT gs_id FROM grade_subjects WHERE grade_id = ? AND subject_id = ?",
            [$grade['grade_id'], $subject['subject_id']]
        );
        
        if (!$exists) {
            // Assign to a teacher (round-robin)
            $teacherIndex = ($grade['grade_id'] + $subject['subject_id']) % count($teachers);
            $assignedTeacher = $teachers[$teacherIndex];
            
            $result = executeQuery(
                "INSERT INTO grade_subjects (grade_id, subject_id, teacher_id) VALUES (?, ?, ?)",
                [$grade['grade_id'], $subject['subject_id'], $assignedTeacher['user_id']]
            );
            
            if ($result) {
                echo "<p style='color: green;'>✓ Assigned {$subject['subject_name']} to {$assignedTeacher['fullname']}</p>";
                $setupCount++;
            }
        }
    }
}

// 4. Create sample sections if none exist
$sectionCount = getCount("SELECT COUNT(*) FROM sections WHERE status = 'active'");
if ($sectionCount == 0) {
    echo "<h3>Creating Sample Sections</h3>";
    
    foreach ($gradeLevels as $grade) {
        // Create 2 sections per grade
        for ($i = 1; $i <= 2; $i++) {
            $sectionName = chr(64 + $i); // A, B
            $teacherIndex = ($grade['grade_id'] + $i) % count($teachers);
            $adviser = $teachers[$teacherIndex];
            
            $result = executeQuery(
                "INSERT INTO sections (grade_id, section_name, adviser_id, room, capacity, status) VALUES (?, ?, ?, ?, ?, ?)",
                [$grade['grade_id'], $sectionName, $adviser['user_id'], "Room {$grade['grade_id']}{$i}", 40, 'active']
            );
            
            if ($result) {
                echo "<p style='color: green;'>✓ Created Grade {$grade['grade_name']} - Section {$sectionName} (Adviser: {$adviser['fullname']})</p>";
                $setupCount++;
            }
        }
    }
}

// 5. Create sample students if none exist
$studentCount = getCount("SELECT COUNT(*) FROM students WHERE status = 'enrolled'");
if ($studentCount == 0) {
    echo "<h3>Creating Sample Students</h3>";
    
    $sections = getRows("SELECT s.*, g.grade_name FROM sections s JOIN grade_levels g ON s.grade_id = g.grade_id WHERE s.status = 'active'");
    $activeSY = getRow("SELECT sy_id FROM school_years WHERE status = 'active' LIMIT 1");
    $syId = $activeSY['sy_id'] ?? 1;
    
    $firstNames = ['Juan', 'Maria', 'Jose', 'Ana', 'Pedro', 'Sofia', 'Carlos', 'Elena'];
    $lastNames = ['Santos', 'Reyes', 'Cruz', 'Garcia', 'Martinez', 'Rodriguez'];
    
    foreach ($sections as $section) {
        // Create 5 students per section
        for ($i = 1; $i <= 5; $i++) {
            $firstName = $firstNames[array_rand($firstNames)];
            $lastName = $lastNames[array_rand($lastNames)];
            $lrn = sprintf("%04d-%05d", $section['grade_id'], rand(10000, 99999));
            
            $result = executeQuery(
                "INSERT INTO students (lrn, first_name, last_name, gender, birthdate, grade_id, section_id, sy_id, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
                [$lrn, $firstName, $lastName, 'Male', '2015-01-01', $section['grade_id'], $section['section_id'], $syId, 'enrolled']
            );
            
            if ($result) {
                echo "<p style='color: green;'>✓ Created student: {$firstName} {$lastName} in {$section['grade_name']} - {$section['section_name']}</p>";
                $setupCount++;
            }
        }
    }
}

echo "<h2>Setup Complete!</h2>";
echo "<p style='color: green; font-size: 18px;'>✓ $setupCount items created/updated</p>";
echo "<h3>Next Steps:</h3>";
echo "<ol>";
echo "<li>Login as teacher: <strong>teacher / teacher123</strong></li>";
echo "<li>Go to Grade Entry page</li>";
echo "<li>Select a section, subject, and period</li>";
echo "<li>You should now see students and be able to add grades</li>";
echo "</ol>";

echo "<p><a href='modules/auth/login.php'>Go to Login</a></p>";
?>
