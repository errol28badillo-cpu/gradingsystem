<?php
/**
 * Assign Subjects to Grade Level
 */

require_once '../../includes/db_connect.php';
require_once '../../includes/config.php';

requireAdmin();

$pageTitle = 'Assign Subjects';
$activePage = 'subjects';

$gradeId = $_GET['grade_id'] ?? 0;

if (!$gradeId) {
    $_SESSION['error'] = 'Please select a grade level.';
    redirect('modules/grade-level/grade-list.php');
}

$grade = getRow("SELECT * FROM grade_levels WHERE grade_id = ?", [$gradeId]);

if (!$grade) {
    $_SESSION['error'] = 'Grade level not found.';
    redirect('modules/grade-level/grade-list.php');
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subjectIds = $_POST['subject_ids'] ?? [];
    $teacherIds = $_POST['teacher_ids'] ?? [];
    
    // Clear existing assignments
    executeQuery("DELETE FROM grade_subjects WHERE grade_id = ?", [$gradeId]);
    
    // Add new assignments
    $successCount = 0;
    foreach ($subjectIds as $index => $subjectId) {
        $teacherId = $teacherIds[$index] ?: null;
        if (executeQuery("INSERT INTO grade_subjects (grade_id, subject_id, teacher_id) VALUES (?, ?, ?)", 
                        [$gradeId, $subjectId, $teacherId])) {
            $successCount++;
        }
    }
    
    logActivity($_SESSION['user_id'], 'Assign Subjects', "Assigned subjects to {$grade['grade_name']}");
    $_SESSION['success'] = "Subjects assigned successfully!";
    redirect('modules/subjects/subject-assign.php?grade_id=' . $gradeId);
}

// Get all subjects
$allSubjects = getRows("SELECT * FROM subjects ORDER BY subject_name");

// Get teachers
$teachers = getRows("SELECT * FROM users WHERE role = 'teacher' AND status = 'active' ORDER BY fullname");

// Get currently assigned subjects
$assignedSubjects = getRows("
    SELECT gs.*, sub.subject_name, u.fullname as teacher_name
    FROM grade_subjects gs
    JOIN subjects sub ON gs.subject_id = sub.subject_id
    LEFT JOIN users u ON gs.teacher_id = u.user_id
    WHERE gs.grade_id = ?
    ORDER BY sub.subject_name
", [$gradeId]);

$assignedSubjectIds = array_column($assignedSubjects, 'subject_id');

include '../../includes/header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Assign Subjects</h4>
            <p class="text-muted mb-0"><?php echo $grade['grade_name']; ?></p>
        </div>
        <a href="../grade-level/grade-list.php" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Grade Levels
        </a>
    </div>

    <div class="row">
        <!-- Available Subjects -->
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Available Subjects</h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush" id="availableSubjects">
                        <?php foreach ($allSubjects as $subject): 
                            if (!in_array($subject['subject_id'], $assignedSubjectIds)):
                        ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center subject-item" 
                             data-subject-id="<?php echo $subject['subject_id']; ?>"
                             data-subject-name="<?php echo htmlspecialchars($subject['subject_name']); ?>">
                            <div>
                                <h6 class="mb-0"><?php echo htmlspecialchars($subject['subject_name']); ?></h6>
                                <small class="text-muted"><?php echo $subject['subject_code'] ?: '-'; ?></small>
                            </div>
                            <button type="button" class="btn btn-sm btn-success add-subject">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <?php endif; endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Assigned Subjects -->
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Assigned Subjects for <?php echo $grade['grade_name']; ?></h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="" id="assignForm">
                        <div id="assignedSubjectsList">
                            <?php foreach ($assignedSubjects as $assigned): ?>
                            <div class="assigned-subject-row mb-3 p-3 border rounded">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="mb-0"><?php echo htmlspecialchars($assigned['subject_name']); ?></h6>
                                    <button type="button" class="btn btn-sm btn-danger remove-subject">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <input type="hidden" name="subject_ids[]" value="<?php echo $assigned['subject_id']; ?>">
                                <div class="mb-2">
                                    <label class="form-label">Assign Teacher</label>
                                    <select class="form-select" name="teacher_ids[]">
                                        <option value="">Select Teacher</option>
                                        <?php foreach ($teachers as $teacher): ?>
                                            <option value="<?php echo $teacher['user_id']; ?>" 
                                                <?php echo $assigned['teacher_id'] == $teacher['user_id'] ? 'selected' : ''; ?>>
                                                <?php echo $teacher['fullname']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary" id="saveBtn" 
                                    <?php echo empty($assignedSubjects) ? 'disabled' : ''; ?>>
                                <i class="fas fa-save me-2"></i>Save Assignments
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Add subject to assigned list
document.querySelectorAll('.add-subject').forEach(function(btn) {
    btn.addEventListener('click', function() {
        const item = this.closest('.subject-item');
        const subjectId = item.dataset.subjectId;
        const subjectName = item.dataset.subjectName;
        
        // Create assigned subject HTML
        const html = `
            <div class="assigned-subject-row mb-3 p-3 border rounded">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="mb-0">${subjectName}</h6>
                    <button type="button" class="btn btn-sm btn-danger remove-subject">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <input type="hidden" name="subject_ids[]" value="${subjectId}">
                <div class="mb-2">
                    <label class="form-label">Assign Teacher</label>
                    <select class="form-select" name="teacher_ids[]">
                        <option value="">Select Teacher</option>
                        <?php foreach ($teachers as $teacher): ?>
                            <option value="<?php echo $teacher['user_id']; ?>"><?php echo $teacher['fullname']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        `;
        
        // Add to list
        document.getElementById('assignedSubjectsList').insertAdjacentHTML('beforeend', html);
        
        // Remove from available
        item.remove();
        
        // Enable save button
        document.getElementById('saveBtn').disabled = false;
        
        // Re-bind remove events
        bindRemoveEvents();
    });
});

// Remove subject from assigned list
function bindRemoveEvents() {
    document.querySelectorAll('.remove-subject').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const row = this.closest('.assigned-subject-row');
            const subjectId = row.querySelector('input[name="subject_ids[]"]').value;
            const subjectName = row.querySelector('h6').textContent;
            
            // Add back to available
            const html = `
                <div class="list-group-item d-flex justify-content-between align-items-center subject-item" 
                     data-subject-id="${subjectId}"
                     data-subject-name="${subjectName}">
                    <div>
                        <h6 class="mb-0">${subjectName}</h6>
                        <small class="text-muted">-</small>
                    </div>
                    <button type="button" class="btn btn-sm btn-success add-subject">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            `;
            
            document.getElementById('availableSubjects').insertAdjacentHTML('beforeend', html);
            
            // Remove from assigned
            row.remove();
            
            // Check if any subjects remain
            const remaining = document.querySelectorAll('.assigned-subject-row');
            if (remaining.length === 0) {
                document.getElementById('saveBtn').disabled = true;
            }
            
            // Re-bind add events
            bindAddEvents();
        });
    });
}

function bindAddEvents() {
    document.querySelectorAll('.add-subject').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const item = this.closest('.subject-item');
            const subjectId = item.dataset.subjectId;
            const subjectName = item.dataset.subjectName;
            
            const html = `
                <div class="assigned-subject-row mb-3 p-3 border rounded">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0">${subjectName}</h6>
                        <button type="button" class="btn btn-sm btn-danger remove-subject">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <input type="hidden" name="subject_ids[]" value="${subjectId}">
                    <div class="mb-2">
                        <label class="form-label">Assign Teacher</label>
                        <select class="form-select" name="teacher_ids[]">
                            <option value="">Select Teacher</option>
                            <?php foreach ($teachers as $teacher): ?>
                                <option value="<?php echo $teacher['user_id']; ?>"><?php echo $teacher['fullname']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            `;
            
            document.getElementById('assignedSubjectsList').insertAdjacentHTML('beforeend', html);
            item.remove();
            document.getElementById('saveBtn').disabled = false;
            bindRemoveEvents();
        });
    });
}

// Initial bind
bindRemoveEvents();
</script>

<?php include '../../includes/footer.php'; ?>
