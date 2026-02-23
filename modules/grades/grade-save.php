<?php
/**
 * Save Grades
 */

require_once '../../includes/db_connect.php';
require_once '../../includes/config.php';

requireAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subjectId = $_POST['subject_id'] ?? 0;
    $periodId = $_POST['period_id'] ?? 0;
    $studentIds = $_POST['student_ids'] ?? [];
    $grades = $_POST['grades'] ?? [];
    $gradeEntryIds = $_POST['grade_entry_ids'] ?? [];
    
    $successCount = 0;
    $errorCount = 0;
    
    foreach ($studentIds as $index => $studentId) {
        $grade = $grades[$index] ?? null;
        $gradeEntryId = $gradeEntryIds[$index] ?? null;
        
        if ($grade !== null && $grade !== '') {
            // Validate grade range
            $grade = floatval($grade);
            if ($grade < 65 || $grade > 100) {
                $errorCount++;
                continue;
            }
            
            if ($gradeEntryId) {
                // Update existing grade
                $sql = "UPDATE grades SET grade = ?, encoded_by = ? WHERE grade_id = ?";
                if (executeQuery($sql, [$grade, $_SESSION['user_id'], $gradeEntryId])) {
                    $successCount++;
                } else {
                    $errorCount++;
                }
            } else {
                // Insert new grade
                $sql = "INSERT INTO grades (student_id, subject_id, period_id, grade, encoded_by) VALUES (?, ?, ?, ?, ?)";
                if (executeQuery($sql, [$studentId, $subjectId, $periodId, $grade, $_SESSION['user_id']])) {
                    $successCount++;
                } else {
                    $errorCount++;
                }
            }
        }
    }
    
    // Update final grades
    updateFinalGrades($subjectId);
    
    if ($successCount > 0) {
        $_SESSION['success'] = "$successCount grade(s) saved successfully!";
    }
    if ($errorCount > 0) {
        $_SESSION['warning'] = "$errorCount grade(s) could not be saved.";
    }
}

function updateFinalGrades($subjectId) {
    global $conn;
    
    // Get all students with grades for this subject
    $students = getRows("
        SELECT DISTINCT student_id FROM grades WHERE subject_id = ?
    ", [$subjectId]);
    
    foreach ($students as $student) {
        $studentId = $student['student_id'];
        
        // Calculate average
        $avgResult = getRow("
            SELECT AVG(grade) as average FROM grades 
            WHERE student_id = ? AND subject_id = ?
        ", [$studentId, $subjectId]);
        
        $average = $avgResult['average'] ?? 0;
        $remarks = $average >= 75 ? 'Passed' : 'Failed';
        
        // Get current school year
        $sy = getRow("SELECT sy_id FROM school_years WHERE status = 'active' LIMIT 1");
        $syId = $sy['sy_id'] ?? 1;
        
        // Check if final grade exists
        $exists = getRow("
            SELECT final_grade_id FROM final_grades 
            WHERE student_id = ? AND subject_id = ? AND sy_id = ?
        ", [$studentId, $subjectId, $syId]);
        
        if ($exists) {
            executeQuery("
                UPDATE final_grades SET final_grade = ?, remarks = ? 
                WHERE student_id = ? AND subject_id = ? AND sy_id = ?
            ", [$average, $remarks, $studentId, $subjectId, $syId]);
        } else {
            executeQuery("
                INSERT INTO final_grades (student_id, subject_id, final_grade, remarks, sy_id) 
                VALUES (?, ?, ?, ?, ?)
            ", [$studentId, $subjectId, $average, $remarks, $syId]);
        }
        
        // Update general average
        updateGeneralAverage($studentId, $syId);
    }
}

function updateGeneralAverage($studentId, $syId) {
    // Get all final grades for student
    $finalGrades = getRows("
        SELECT final_grade FROM final_grades WHERE student_id = ? AND sy_id = ?
    ", [$studentId, $syId]);
    
    if (count($finalGrades) > 0) {
        $total = 0;
        foreach ($finalGrades as $fg) {
            $total += $fg['final_grade'];
        }
        $generalAverage = $total / count($finalGrades);
        $promotionStatus = getPromotionStatus($generalAverage);
        
        // Check if general average exists
        $exists = getRow("
            SELECT avg_id FROM general_averages WHERE student_id = ? AND sy_id = ?
        ", [$studentId, $syId]);
        
        if ($exists) {
            executeQuery("
                UPDATE general_averages SET general_average = ?, promotion_status = ? 
                WHERE student_id = ? AND sy_id = ?
            ", [$generalAverage, $promotionStatus, $studentId, $syId]);
        } else {
            executeQuery("
                INSERT INTO general_averages (student_id, general_average, promotion_status, sy_id) 
                VALUES (?, ?, ?, ?)
            ", [$studentId, $generalAverage, $promotionStatus, $syId]);
        }
    }
}

redirect('modules/grades/grade-entry.php?section_id=' . $_POST['section_id'] . '&subject_id=' . $subjectId . '&period_id=' . $periodId);
?>
