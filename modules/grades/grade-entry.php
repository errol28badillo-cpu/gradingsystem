<?php
/**
 * Grade Entry - Teacher View
 */

require_once '../../includes/db_connect.php';
require_once '../../includes/config.php';

requireAuth();

$pageTitle = 'Grade Entry';
$activePage = 'grade-entry';

$userId = $_SESSION['user_id'];

// Get filter parameters
$sectionId = $_GET['section_id'] ?? '';
$subjectId = $_GET['subject_id'] ?? '';
$periodId = $_GET['period_id'] ?? '';

// Get sections (for teachers: their advised sections + all sections for grade subjects)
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

// Get subjects assigned to teacher
if (isAdmin()) {
    $subjects = getRows("SELECT * FROM subjects ORDER BY subject_name");
} else {
    $subjects = getRows("
        SELECT DISTINCT sub.* 
        FROM subjects sub
        JOIN grade_subjects gs ON sub.subject_id = gs.subject_id
        WHERE gs.teacher_id = ?
        ORDER BY sub.subject_name
    ", [$userId]);
}

// Get grading periods
$periods = getRows("SELECT * FROM grading_periods ORDER BY period_order");

// Get students with grades
$students = [];
if ($sectionId && $subjectId && $periodId) {
    $students = getRows("
        SELECT s.*, g.grade_name, sec.section_name,
               gr.grade as current_grade, gr.grade_id as grade_entry_id
        FROM students s
        JOIN grade_levels g ON s.grade_id = g.grade_id
        JOIN sections sec ON s.section_id = sec.section_id
        LEFT JOIN grades gr ON s.student_id = gr.student_id 
            AND gr.subject_id = ? AND gr.period_id = ?
        WHERE s.section_id = ? AND s.status = 'enrolled'
        ORDER BY s.last_name, s.first_name
    ", [$subjectId, $periodId, $sectionId]);
}

include '../../includes/header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Grade Entry</h4>
            <p class="text-muted mb-0">Enter student grades</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Section <span class="text-danger">*</span></label>
                    <select class="form-select" name="section_id" required>
                        <option value="">Select Section</option>
                        <?php foreach ($sections as $section): ?>
                            <option value="<?php echo $section['section_id']; ?>" <?php echo $sectionId == $section['section_id'] ? 'selected' : ''; ?>>
                                <?php echo $section['grade_name'] . ' - ' . $section['section_name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Subject <span class="text-danger">*</span></label>
                    <select class="form-select" name="subject_id" required>
                        <option value="">Select Subject</option>
                        <?php foreach ($subjects as $subject): ?>
                            <option value="<?php echo $subject['subject_id']; ?>" <?php echo $subjectId == $subject['subject_id'] ? 'selected' : ''; ?>>
                                <?php echo $subject['subject_name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Period <span class="text-danger">*</span></label>
                    <select class="form-select" name="period_id" required>
                        <option value="">Select Period</option>
                        <?php foreach ($periods as $period): ?>
                            <option value="<?php echo $period['period_id']; ?>" <?php echo $periodId == $period['period_id'] ? 'selected' : ''; ?>>
                                <?php echo $period['period_name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-2"></i>Load
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if ($sectionId && $subjectId && $periodId): ?>
    <!-- Grade Entry Form -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Enter Grades</h5>
            <div>
                <span class="badge bg-primary"><?php echo count($students); ?> Students</span>
                <div class="btn-group btn-group-sm ms-2" role="group">
                    <button type="button" class="btn btn-outline-success" onclick="setAllGrades(90)">
                        <i class="fas fa-star"></i> 90
                    </button>
                    <button type="button" class="btn btn-outline-info" onclick="setAllGrades(85)">
                        <i class="fas fa-thumbs-up"></i> 85
                    </button>
                    <button type="button" class="btn btn-outline-warning" onclick="setAllGrades(80)">
                        <i class="fas fa-check"></i> 80
                    </button>
                    <button type="button" class="btn btn-outline-primary" onclick="setAllGrades(75)">
                        <i class="fas fa-graduation-cap"></i> 75
                    </button>
                    <button type="button" class="btn btn-outline-danger" onclick="clearAllGrades()">
                        <i class="fas fa-eraser"></i> Clear
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <form method="POST" action="grade-save.php">
                <input type="hidden" name="subject_id" value="<?php echo $subjectId; ?>">
                <input type="hidden" name="period_id" value="<?php echo $periodId; ?>">
                <input type="hidden" name="section_id" value="<?php echo $sectionId; ?>">
                
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th width="50">#</th>
                                <th>Student Name</th>
                                <th width="150" class="text-center">Grade (65-100)</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $counter = 1; foreach ($students as $student): ?>
                            <tr>
                                <td><?php echo $counter++; ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="<?php echo BASE_URL . 'uploads/profiles/' . ($student['profile_image'] ?? 'default-student.png'); ?>" 
                                             alt="" class="rounded-circle me-2" width="35" height="35">
                                        <div>
                                            <h6 class="mb-0"><?php echo htmlspecialchars($student['last_name'] . ', ' . $student['first_name']); ?></h6>
                                            <small class="text-muted">LRN: <?php echo $student['lrn'] ?: 'N/A'; ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <input type="hidden" name="student_ids[]" value="<?php echo $student['student_id']; ?>">
                                    <input type="hidden" name="grade_entry_ids[]" value="<?php echo $student['grade_entry_id'] ?? ''; ?>">
                                    <input type="number" class="form-control grade-input mx-auto" 
                                           name="grades[]" 
                                           value="<?php echo $student['current_grade'] ?? ''; ?>"
                                           min="65" max="100" step="0.01"
                                           placeholder="-"
                                           style="width: 100px; text-align: center;">
                                </td>
                                <td>
                                    <span class="grade-remark">
                                        <?php echo $student['current_grade'] ? getGradeRemark($student['current_grade']) : '-'; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="card-footer">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Grades are automatically saved when you click "Save Grades"
                        </small>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Save Grades
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <?php else: ?>
    <div class="card">
        <div class="card-body empty-state">
            <i class="fas fa-filter"></i>
            <h5>Select Filters</h5>
            <p class="text-muted">Please select section, subject, and period to view students.</p>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
// Grade input validation and remarks
document.querySelectorAll('.grade-input').forEach(function(input) {
    input.addEventListener('input', function() {
        const value = parseFloat(this.value);
        const remarkCell = this.closest('tr').querySelector('.grade-remark');
        
        if (value > 100) this.value = 100;
        if (value < 65) this.value = 65;
        
        if (value >= 90) {
            remarkCell.textContent = 'Outstanding';
            remarkCell.className = 'grade-remark text-success';
        } else if (value >= 85) {
            remarkCell.textContent = 'Very Satisfactory';
            remarkCell.className = 'grade-remark text-info';
        } else if (value >= 80) {
            remarkCell.textContent = 'Satisfactory';
            remarkCell.className = 'grade-remark text-primary';
        } else if (value >= 75) {
            remarkCell.textContent = 'Fairly Satisfactory';
            remarkCell.className = 'grade-remark text-warning';
        } else if (value >= 65) {
            remarkCell.textContent = 'Did Not Meet Expectations';
            remarkCell.className = 'grade-remark text-danger';
        } else {
            remarkCell.textContent = '-';
            remarkCell.className = 'grade-remark';
        }
    });
});

// Quick action functions
function setAllGrades(grade) {
    if (confirm('Set all grades to ' + grade + '?')) {
        document.querySelectorAll('.grade-input').forEach(function(input) {
            input.value = grade;
            input.dispatchEvent(new Event('input'));
        });
    }
}

function clearAllGrades() {
    if (confirm('Clear all grades?')) {
        document.querySelectorAll('.grade-input').forEach(function(input) {
            input.value = '';
            input.dispatchEvent(new Event('input'));
        });
    }
}
</script>

<?php include '../../includes/footer.php'; ?>
