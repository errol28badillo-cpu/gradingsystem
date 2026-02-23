<?php
/**
 * Student Report Card
 */

require_once '../../includes/db_connect.php';
require_once '../../includes/config.php';

requireAuth();

$pageTitle = 'Report Card';
$activePage = 'report-cards';

$studentId = $_GET['student_id'] ?? 0;

// Get student info
$student = getRow("
    SELECT s.*, g.grade_name, sec.section_name, sy.school_year,
           u.fullname as adviser_name
    FROM students s
    JOIN grade_levels g ON s.grade_id = g.grade_id
    JOIN sections sec ON s.section_id = sec.section_id
    JOIN school_years sy ON s.sy_id = sy.sy_id
    LEFT JOIN users u ON sec.adviser_id = u.user_id
    WHERE s.student_id = ?
", [$studentId]);

if (!$student) {
    $_SESSION['error'] = 'Student not found.';
    redirect('modules/report-card/report-card-list.php');
}

// Get all grades organized by subject and period
$grades = getRows("
    SELECT gr.*, sub.subject_name, p.period_name, p.period_order
    FROM grades gr
    JOIN subjects sub ON gr.subject_id = sub.subject_id
    JOIN grading_periods p ON gr.period_id = p.period_id
    WHERE gr.student_id = ?
    ORDER BY sub.subject_name, p.period_order
", [$studentId]);

// Organize grades by subject
$subjectGrades = [];
foreach ($grades as $grade) {
    $subjectId = $grade['subject_id'];
    if (!isset($subjectGrades[$subjectId])) {
        $subjectGrades[$subjectId] = [
            'subject_name' => $grade['subject_name'],
            'grades' => [],
            'total' => 0,
            'count' => 0
        ];
    }
    $subjectGrades[$subjectId]['grades'][$grade['period_order']] = $grade['grade'];
    $subjectGrades[$subjectId]['total'] += $grade['grade'];
    $subjectGrades[$subjectId]['count']++;
}

// Get general average
$generalAvg = getRow("
    SELECT * FROM general_averages WHERE student_id = ? AND sy_id = ?
", [$studentId, $student['sy_id']]);

include '../../includes/header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h4 class="mb-1">Report Card</h4>
            <p class="text-muted mb-0">School Year <?php echo $student['school_year']; ?></p>
        </div>
        <div>
            <button type="button" class="btn btn-primary" onclick="window.print()">
                <i class="fas fa-print me-2"></i>Print Report Card
            </button>
            <a href="report-card-list.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back
            </a>
        </div>
    </div>

    <!-- Report Card -->
    <div class="report-card" id="reportCard">
        <!-- Header -->
        <div class="report-header">
            <h3 class="mb-1">REPORT CARD</h3>
            <p class="mb-0">School Year <?php echo $student['school_year']; ?></p>
        </div>
        
        <!-- Student Info -->
        <table class="table table-borderless student-info-table mb-4">
            <tr>
                <td width="15%"><strong>Name:</strong></td>
                <td width="45%"><?php echo htmlspecialchars($student['last_name'] . ', ' . $student['first_name'] . ' ' . $student['middle_name']); ?></td>
                <td width="15%"><strong>LRN:</strong></td>
                <td width="25%"><?php echo $student['lrn'] ?: '-'; ?></td>
            </tr>
            <tr>
                <td><strong>Grade:</strong></td>
                <td><?php echo $student['grade_name']; ?></td>
                <td><strong>Section:</strong></td>
                <td><?php echo $student['section_name']; ?></td>
            </tr>
            <tr>
                <td><strong>Adviser:</strong></td>
                <td><?php echo $student['adviser_name'] ?: '-'; ?></td>
                <td><strong>Gender:</strong></td>
                <td><?php echo $student['gender']; ?></td>
            </tr>
        </table>
        
        <!-- Grades Table -->
        <table class="table grades-table">
            <thead>
                <tr>
                    <th rowspan="2" class="align-middle">Subject</th>
                    <th colspan="4" class="text-center">Quarterly Rating</th>
                    <th rowspan="2" class="align-middle text-center">Final Grade</th>
                    <th rowspan="2" class="align-middle">Remarks</th>
                </tr>
                <tr>
                    <th class="text-center">1st</th>
                    <th class="text-center">2nd</th>
                    <th class="text-center">3rd</th>
                    <th class="text-center">4th</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $totalFinal = 0;
                $subjectCount = 0;
                foreach ($subjectGrades as $subjectId => $data): 
                    $finalGrade = $data['count'] > 0 ? round($data['total'] / $data['count'], 2) : 0;
                    $totalFinal += $finalGrade;
                    $subjectCount++;
                ?>
                <tr>
                    <td><?php echo $data['subject_name']; ?></td>
                    <td class="text-center"><?php echo $data['grades'][1] ?? '-'; ?></td>
                    <td class="text-center"><?php echo $data['grades'][2] ?? '-'; ?></td>
                    <td class="text-center"><?php echo $data['grades'][3] ?? '-'; ?></td>
                    <td class="text-center"><?php echo $data['grades'][4] ?? '-'; ?></td>
                    <td class="text-center"><strong><?php echo $finalGrade; ?></strong></td>
                    <td><?php echo $finalGrade >= 75 ? 'Passed' : 'Failed'; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="table-dark">
                    <td colspan="5" class="text-end"><strong>GENERAL AVERAGE:</strong></td>
                    <td class="text-center">
                        <strong class="fs-5">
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
        
        <!-- Grading Scale -->
        <div class="row mt-4">
            <div class="col-md-6">
                <h6><strong>Grading Scale:</strong></h6>
                <table class="table table-sm table-bordered">
                    <tr>
                        <td>90-100</td>
                        <td>Outstanding</td>
                    </tr>
                    <tr>
                        <td>85-89</td>
                        <td>Very Satisfactory</td>
                    </tr>
                    <tr>
                        <td>80-84</td>
                        <td>Satisfactory</td>
                    </tr>
                    <tr>
                        <td>75-79</td>
                        <td>Fairly Satisfactory</td>
                    </tr>
                    <tr>
                        <td>Below 75</td>
                        <td>Did Not Meet Expectations</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6><strong>Attendance Record:</strong></h6>
                <table class="table table-sm table-bordered">
                    <tr>
                        <th>Month</th>
                        <th>Days Present</th>
                        <th>Days Absent</th>
                    </tr>
                    <tr><td>June</td><td></td><td></td></tr>
                    <tr><td>July</td><td></td><td></td></tr>
                    <tr><td>August</td><td></td><td></td></tr>
                    <tr><td>September</td><td></td><td></td></tr>
                </table>
            </div>
        </div>
        
        <!-- Signatures -->
        <div class="row mt-5">
            <div class="col-md-4 text-center">
                <div style="border-top: 1px solid #333; padding-top: 10px;">
                    <strong><?php echo $student['adviser_name'] ?: '_________________'; ?></strong><br>
                    <small>Class Adviser</small>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div style="border-top: 1px solid #333; padding-top: 10px;">
                    <strong>_________________</strong><br>
                    <small>Principal</small>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div style="border-top: 1px solid #333; padding-top: 10px;">
                    <strong>_________________</strong><br>
                    <small>Parent/Guardian</small>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .report-card {
        border: 2px solid #333 !important;
        padding: 30px !important;
        max-width: 100% !important;
    }
    
    .grades-table th,
    .grades-table td {
        border: 1px solid #333 !important;
        padding: 8px !important;
    }
    
    .table-dark td {
        background-color: #333 !important;
        color: white !important;
    }
}
</style>

<?php include '../../includes/footer.php'; ?>
