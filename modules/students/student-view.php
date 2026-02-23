<?php
/**
 * View Student Details
 */

require_once '../../includes/db_connect.php';
require_once '../../includes/config.php';

requireAuth();

$pageTitle = 'Student Details';
$activePage = 'students';

$studentId = $_GET['id'] ?? 0;
$student = getRow("
    SELECT s.*, g.grade_name, sec.section_name, sy.school_year
    FROM students s
    JOIN grade_levels g ON s.grade_id = g.grade_id
    JOIN sections sec ON s.section_id = sec.section_id
    JOIN school_years sy ON s.sy_id = sy.sy_id
    WHERE s.student_id = ?
", [$studentId]);

if (!$student) {
    $_SESSION['error'] = 'Student not found.';
    redirect('modules/students/student-list.php');
}

// Get grades
$grades = getRows("
    SELECT gr.*, sub.subject_name, p.period_name
    FROM grades gr
    JOIN subjects sub ON gr.subject_id = sub.subject_id
    JOIN grading_periods p ON gr.period_id = p.period_id
    WHERE gr.student_id = ?
    ORDER BY sub.subject_name, p.period_order
", [$studentId]);

// Calculate final grades
$finalGrades = [];
foreach ($grades as $grade) {
    $subjectId = $grade['subject_id'];
    if (!isset($finalGrades[$subjectId])) {
        $finalGrades[$subjectId] = [
            'subject_name' => $grade['subject_name'],
            'grades' => [],
            'total' => 0,
            'count' => 0
        ];
    }
    $finalGrades[$subjectId]['grades'][$grade['period_name']] = $grade['grade'];
    $finalGrades[$subjectId]['total'] += $grade['grade'];
    $finalGrades[$subjectId]['count']++;
}

include '../../includes/header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Student Details</h4>
            <p class="text-muted mb-0">View complete student information</p>
        </div>
        <div>
            <a href="../report-card/report-card.php?student_id=<?php echo $studentId; ?>" class="btn btn-success">
                <i class="fas fa-file-alt me-2"></i>View Report Card
            </a>
            <a href="student-edit.php?id=<?php echo $studentId; ?>" class="btn btn-primary">
                <i class="fas fa-edit me-2"></i>Edit
            </a>
            <a href="student-list.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Student Profile -->
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="profile-header text-center">
                    <img src="<?php echo BASE_URL . 'uploads/profiles/' . $student['profile_image']; ?>" 
                         alt="Profile" class="profile-avatar">
                    <h4 class="mb-1"><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></h4>
                    <p class="mb-0 opacity-75"><?php echo $student['grade_name'] . ' - ' . $student['section_name']; ?></p>
                </div>
                <div class="profile-body">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>LRN:</strong></td>
                            <td><?php echo $student['lrn'] ?: '-'; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Gender:</strong></td>
                            <td><?php echo $student['gender']; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Birthdate:</strong></td>
                            <td><?php echo $student['birthdate'] ? formatDate($student['birthdate']) : '-'; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Age:</strong></td>
                            <td><?php echo $student['age'] ?: '-'; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Status:</strong></td>
                            <td><span class="badge status-badge status-<?php echo $student['status']; ?>"><?php echo ucfirst($student['status']); ?></span></td>
                        </tr>
                    </table>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Contact Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Address:</strong><br><?php echo nl2br(htmlspecialchars($student['address'])) ?: '-'; ?></p>
                    <p><strong>Contact:</strong> <?php echo $student['contact_number'] ?: '-'; ?></p>
                    <hr>
                    <p><strong>Parent/Guardian:</strong><br><?php echo htmlspecialchars($student['parent_name']) ?: '-'; ?></p>
                    <p><strong>Parent Contact:</strong> <?php echo $student['parent_contact'] ?: '-'; ?></p>
                </div>
            </div>
        </div>
        
        <!-- Grades -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Academic Performance</h5>
                </div>
                <div class="card-body p-0">
                    <?php if (!empty($finalGrades)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th class="text-center">1st Qtr</th>
                                    <th class="text-center">2nd Qtr</th>
                                    <th class="text-center">3rd Qtr</th>
                                    <th class="text-center">4th Qtr</th>
                                    <th class="text-center">Final</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $totalAverage = 0;
                                $subjectCount = 0;
                                foreach ($finalGrades as $subjectId => $data): 
                                    $finalGrade = $data['count'] > 0 ? round($data['total'] / $data['count'], 2) : 0;
                                    $totalAverage += $finalGrade;
                                    $subjectCount++;
                                ?>
                                <tr>
                                    <td><?php echo $data['subject_name']; ?></td>
                                    <td class="text-center"><?php echo $data['grades']['1st Quarter'] ?? '-'; ?></td>
                                    <td class="text-center"><?php echo $data['grades']['2nd Quarter'] ?? '-'; ?></td>
                                    <td class="text-center"><?php echo $data['grades']['3rd Quarter'] ?? '-'; ?></td>
                                    <td class="text-center"><?php echo $data['grades']['4th Quarter'] ?? '-'; ?></td>
                                    <td class="text-center">
                                        <span class="grade-display grade-<?php echo $finalGrade >= 90 ? 'excellent' : ($finalGrade >= 85 ? 'good' : ($finalGrade >= 80 ? 'average' : 'poor')); ?>">
                                            <?php echo $finalGrade; ?>
                                        </span>
                                    </td>
                                    <td><?php echo getGradeRemark($finalGrade); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr class="table-primary">
                                    <td colspan="5" class="text-end"><strong>General Average:</strong></td>
                                    <td class="text-center">
                                        <strong class="fs-5">
                                            <?php echo $subjectCount > 0 ? round($totalAverage / $subjectCount, 2) : '-'; ?>
                                        </strong>
                                    </td>
                                    <td>
                                        <strong>
                                            <?php echo $subjectCount > 0 ? getPromotionStatus(round($totalAverage / $subjectCount, 2)) : '-'; ?>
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
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
