<?php
/**
 * View Student Grades - Teacher View
 */

require_once '../../includes/db_connect.php';
require_once '../../includes/config.php';

requireAuth();

$pageTitle = 'View Grades';
$activePage = 'student-grades';

$userId = $_SESSION['user_id'];

// Get filter parameters
$sectionId = $_GET['section_id'] ?? '';
$studentId = $_GET['student_id'] ?? '';

// Get sections for teacher
if (isAdmin()) {
    $sections = getRows("
        SELECT s.*, g.grade_name 
        FROM sections s 
        JOIN grade_levels g ON s.grade_id = g.grade_id 
        WHERE s.status = 'active'
        ORDER BY g.grade_order, s.section_name
    ");
} else {
    $sections = getRows("
        SELECT s.*, g.grade_name 
        FROM sections s 
        JOIN grade_levels g ON s.grade_id = g.grade_id 
        WHERE s.adviser_id = ? AND s.status = 'active'
        ORDER BY g.grade_order, s.section_name
    ", [$userId]);
}

// Get students
$students = [];
if ($sectionId) {
    $students = getRows("
        SELECT s.* FROM students s
        WHERE s.section_id = ? AND s.status = 'enrolled'
        ORDER BY s.last_name, s.first_name
    ", [$sectionId]);
}

// Get student grades
$studentGrades = [];
$studentInfo = null;
if ($studentId) {
    $studentInfo = getRow("
        SELECT s.*, g.grade_name, sec.section_name
        FROM students s
        JOIN grade_levels g ON s.grade_id = g.grade_id
        JOIN sections sec ON s.section_id = sec.section_id
        WHERE s.student_id = ?
    ", [$studentId]);
    
    // Get all grades
    $grades = getRows("
        SELECT gr.*, sub.subject_name, p.period_name, p.period_order
        FROM grades gr
        JOIN subjects sub ON gr.subject_id = sub.subject_id
        JOIN grading_periods p ON gr.period_id = p.period_id
        WHERE gr.student_id = ?
        ORDER BY sub.subject_name, p.period_order
    ", [$studentId]);
    
    // Organize by subject
    foreach ($grades as $grade) {
        $subjectId = $grade['subject_id'];
        if (!isset($studentGrades[$subjectId])) {
            $studentGrades[$subjectId] = [
                'subject_name' => $grade['subject_name'],
                'grades' => [],
                'total' => 0,
                'count' => 0
            ];
        }
        $studentGrades[$subjectId]['grades'][$grade['period_order']] = $grade['grade'];
        $studentGrades[$subjectId]['total'] += $grade['grade'];
        $studentGrades[$subjectId]['count']++;
    }
}

include '../../includes/header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">View Student Grades</h4>
            <p class="text-muted mb-0">View grades of students in your sections</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-5">
                    <label class="form-label">Section</label>
                    <select class="form-select" name="section_id" onchange="this.form.submit()">
                        <option value="">Select Section</option>
                        <?php foreach ($sections as $section): ?>
                            <option value="<?php echo $section['section_id']; ?>" <?php echo $sectionId == $section['section_id'] ? 'selected' : ''; ?>>
                                <?php echo $section['grade_name'] . ' - ' . $section['section_name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Student</label>
                    <select class="form-select" name="student_id" onchange="this.form.submit()" <?php echo empty($students) ? 'disabled' : ''; ?>>
                        <option value="">Select Student</option>
                        <?php foreach ($students as $student): ?>
                            <option value="<?php echo $student['student_id']; ?>" <?php echo $studentId == $student['student_id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($student['last_name'] . ', ' . $student['first_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <a href="student-grades.php" class="btn btn-outline-secondary w-100">Clear</a>
                </div>
            </form>
        </div>
    </div>

    <?php if ($studentId && $studentInfo): ?>
    <!-- Student Info -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <img src="<?php echo BASE_URL . 'uploads/profiles/' . ($studentInfo['profile_image'] ?? 'default-student.png'); ?>" 
                     alt="" class="rounded-circle me-3" width="80" height="80">
                <div>
                    <h4 class="mb-1"><?php echo htmlspecialchars($studentInfo['first_name'] . ' ' . $studentInfo['last_name']); ?></h4>
                    <p class="mb-0 text-muted">
                        <?php echo $studentInfo['grade_name'] . ' - ' . $studentInfo['section_name']; ?> | 
                        LRN: <?php echo $studentInfo['lrn'] ?: 'N/A'; ?>
                    </p>
                </div>
                <div class="ms-auto">
                    <a href="../report-card/report-card.php?student_id=<?php echo $studentId; ?>" class="btn btn-success">
                        <i class="fas fa-file-alt me-2"></i>View Report Card
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Grades Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Academic Performance</h5>
        </div>
        <div class="card-body p-0">
            <?php if (!empty($studentGrades)): ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th class="text-center">1st Quarter</th>
                            <th class="text-center">2nd Quarter</th>
                            <th class="text-center">3rd Quarter</th>
                            <th class="text-center">4th Quarter</th>
                            <th class="text-center">Final Grade</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $totalFinal = 0;
                        $subjectCount = 0;
                        foreach ($studentGrades as $subjectId => $data): 
                            $finalGrade = $data['count'] > 0 ? round($data['total'] / $data['count'], 2) : 0;
                            $totalFinal += $finalGrade;
                            $subjectCount++;
                        ?>
                        <tr>
                            <td><?php echo $data['subject_name']; ?></td>
                            <td class="text-center">
                                <?php if (isset($data['grades'][1])): ?>
                                    <span class="badge bg-<?php echo $data['grades'][1] >= 75 ? 'success' : 'danger'; ?>">
                                        <?php echo $data['grades'][1]; ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if (isset($data['grades'][2])): ?>
                                    <span class="badge bg-<?php echo $data['grades'][2] >= 75 ? 'success' : 'danger'; ?>">
                                        <?php echo $data['grades'][2]; ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if (isset($data['grades'][3])): ?>
                                    <span class="badge bg-<?php echo $data['grades'][3] >= 75 ? 'success' : 'danger'; ?>">
                                        <?php echo $data['grades'][3]; ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if (isset($data['grades'][4])): ?>
                                    <span class="badge bg-<?php echo $data['grades'][4] >= 75 ? 'success' : 'danger'; ?>">
                                        <?php echo $data['grades'][4]; ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <strong class="fs-5 text-<?php echo $finalGrade >= 75 ? 'success' : 'danger'; ?>">
                                    <?php echo $finalGrade; ?>
                                </strong>
                            </td>
                            <td><?php echo getGradeRemark($finalGrade); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-dark">
                        <tr>
                            <td colspan="5" class="text-end"><strong>GENERAL AVERAGE:</strong></td>
                            <td class="text-center">
                                <strong class="fs-4">
                                    <?php echo $subjectCount > 0 ? round($totalFinal / $subjectCount, 2) : '-'; ?>
                                </strong>
                            </td>
                            <td>
                                <strong>
                                    <?php 
                                    if ($subjectCount > 0) {
                                        $avg = round($totalFinal / $subjectCount, 2);
                                        echo $avg >= 90 ? 'With Honors' : ($avg >= 75 ? 'Passed' : 'Failed');
                                    }
                                    ?>
                                </strong>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-chart-line"></i>
                <h5>No Grades Available</h5>
                <p class="text-muted">Grades will appear here once they are entered.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php elseif ($sectionId): ?>
    <div class="card">
        <div class="card-body empty-state">
            <i class="fas fa-user-graduate"></i>
            <h5>Select a Student</h5>
            <p class="text-muted">Please select a student to view their grades.</p>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include '../../includes/footer.php'; ?>
