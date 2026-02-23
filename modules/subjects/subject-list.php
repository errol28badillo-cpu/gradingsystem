<?php
/**
 * Subject Management
 */

require_once '../../includes/db_connect.php';
require_once '../../includes/config.php';

requireAdmin();

$pageTitle = 'Subjects';
$activePage = 'subjects';

// Get all subjects with grade level count
$subjects = getRows("
    SELECT s.*, COUNT(gs.gs_id) as grade_count
    FROM subjects s
    LEFT JOIN grade_subjects gs ON s.subject_id = gs.subject_id
    GROUP BY s.subject_id
    ORDER BY s.subject_name
");

include '../../includes/header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Subjects</h4>
            <p class="text-muted mb-0">Manage subjects and assign to grade levels</p>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSubjectModal">
            <i class="fas fa-plus me-2"></i>Add Subject
        </button>
    </div>

    <div class="row g-4">
        <?php foreach ($subjects as $subject): ?>
        <div class="col-xl-4 col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h5 class="card-title mb-1"><?php echo htmlspecialchars($subject['subject_name']); ?></h5>
                            <p class="text-muted mb-0"><?php echo $subject['subject_code'] ?: '-'; ?></p>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="fas fa-book text-success fa-2x"></i>
                        </div>
                    </div>
                    
                    <p class="text-muted mt-3 mb-3"><?php echo $subject['description'] ?: 'No description'; ?></p>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-info">
                            <i class="fas fa-layer-group me-1"></i>
                            <?php echo $subject['grade_count']; ?> Grade Level(s)
                        </span>
                        <div>
                            <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" 
                                    data-bs-target="#editSubjectModal<?php echo $subject['subject_id']; ?>">
                                <i class="fas fa-edit"></i>
                            </button>
                            <a href="subject-delete.php?id=<?php echo $subject['subject_id']; ?>" 
                               class="btn btn-sm btn-danger btn-delete">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Add Subject Modal -->
<div class="modal fade" id="addSubjectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Subject</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="subject-save.php">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Subject Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="subject_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject Code</label>
                        <input type="text" class="form-control" name="subject_code" placeholder="e.g., MATH">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Subject</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Subject Modals -->
<?php foreach ($subjects as $subject): ?>
<div class="modal fade" id="editSubjectModal<?php echo $subject['subject_id']; ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Subject</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="subject-update.php">
                <input type="hidden" name="subject_id" value="<?php echo $subject['subject_id']; ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Subject Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="subject_name" required 
                               value="<?php echo htmlspecialchars($subject['subject_name']); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject Code</label>
                        <input type="text" class="form-control" name="subject_code" 
                               value="<?php echo htmlspecialchars($subject['subject_code']); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"><?php echo htmlspecialchars($subject['description']); ?></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Subject</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?php include '../../includes/footer.php'; ?>
