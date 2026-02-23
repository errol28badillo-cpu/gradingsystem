<?php
/**
 * Grade Management - Admin View
 */

require_once '../../includes/db_connect.php';
require_once '../../includes/config.php';

requireAdmin();

$pageTitle = 'Grade Management';
$activePage = 'grades';

// Get filter parameters
$gradeId = $_GET['grade_id'] ?? '';
$sectionId = $_GET['section_id'] ?? '';
$subjectId = $_GET['subject_id'] ?? '';
$periodId = $_GET['period_id'] ?? '';

// Get grade levels
$gradeLevels = getRows("SELECT * FROM grade_levels ORDER BY grade_order");

// Get sections
$sections = getRows("
    SELECT s.*, g.grade_name 
    FROM sections s 
    JOIN grade_levels g ON s.grade_id = g.grade_id 
    ORDER BY g.grade_order, s.section_name
");

// Get subjects
$subjects = getRows("SELECT * FROM subjects ORDER BY subject_name");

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
            <h4 class="mb-1">Grade Management</h4>
            <p class="text-muted mb-0">Manage student grades</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Grade Level</label>
                    <select class="form-select" name="grade_id" id="gradeSelect">
                        <option value="">All Grades</option>
                        <?php foreach ($gradeLevels as $grade): ?>
                            <option value="<?php echo $grade['grade_id']; ?>" <?php echo $gradeId == $grade['grade_id'] ? 'selected' : ''; ?>>
                                <?php echo $grade['grade_name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Section</label>
                    <select class="form-select" name="section_id" id="sectionSelect" required>
                        <option value="">Select Section</option>
                        <?php foreach ($sections as $section): ?>
                            <option value="<?php echo $section['section_id']; ?>" 
                                    data-grade="<?php echo $section['grade_id']; ?>"
                                    <?php echo $sectionId == $section['section_id'] ? 'selected' : ''; ?>>
                                <?php echo $section['grade_name'] . ' - ' . $section['section_name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Subject</label>
                    <select class="form-select" name="subject_id" required>
                        <option value="">Select Subject</option>
                        <?php foreach ($subjects as $subject): ?>
                            <option value="<?php echo $subject['subject_id']; ?>" <?php echo $subjectId == $subject['subject_id'] ? 'selected' : ''; ?>>
                                <?php echo $subject['subject_name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Period</label>
                    <select class="form-select" name="period_id" required>
                        <option value="">Select Period</option>
                        <?php foreach ($periods as $period): ?>
                            <option value="<?php echo $period['period_id']; ?>" <?php echo $periodId == $period['period_id'] ? 'selected' : ''; ?>>
                                <?php echo $period['period_name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-1">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i>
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
            <span class="badge bg-primary"><?php echo count($students); ?> Students</span>
        </div>
        <div class="card-body p-0">
            <form method="POST" action="grade-save.php">
                <input type="hidden" name="subject_id" value="<?php echo $subjectId; ?>">
                <input type="hidden" name="period_id" value="<?php echo $periodId; ?>">
                
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student Name</th>
                                <th class="text-center">Grade</th>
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
                                            <small class="text-muted"><?php echo $student['lrn']; ?></small>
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
                                           placeholder="-">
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
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Save Grades
                    </button>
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
// Filter sections by grade level
document.getElementById('gradeSelect')?.addEventListener('change', function() {
    const gradeId = this.value;
    const sectionSelect = document.getElementById('sectionSelect');
    const options = sectionSelect.querySelectorAll('option');
    
    options.forEach(function(option) {
        if (option.value === '') {
            option.style.display = '';
        } else if (!gradeId || option.dataset.grade === gradeId) {
            option.style.display = '';
        } else {
            option.style.display = 'none';
        }
    });
    
    sectionSelect.value = '';
});

// Grade input validation and remarks
document.querySelectorAll('.grade-input').forEach(function(input) {
    input.addEventListener('input', function() {
        const value = parseFloat(this.value);
        const remarkCell = this.closest('tr').querySelector('.grade-remark');
        
        if (value >= 90) {
            remarkCell.textContent = 'Outstanding';
            remarkCell.className = 'text-success';
        } else if (value >= 85) {
            remarkCell.textContent = 'Very Satisfactory';
            remarkCell.className = 'text-info';
        } else if (value >= 80) {
            remarkCell.textContent = 'Satisfactory';
            remarkCell.className = 'text-primary';
        } else if (value >= 75) {
            remarkCell.textContent = 'Fairly Satisfactory';
            remarkCell.className = 'text-warning';
        } else if (value >= 65) {
            remarkCell.textContent = 'Did Not Meet Expectations';
            remarkCell.className = 'text-danger';
        } else {
            remarkCell.textContent = '-';
            remarkCell.className = '';
        }
    });
});
</script>

<?php include '../../includes/footer.php'; ?>
