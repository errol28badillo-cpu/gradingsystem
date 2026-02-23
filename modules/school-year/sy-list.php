<?php
/**
 * School Year Management
 */

require_once '../../includes/db_connect.php';
require_once '../../includes/config.php';

requireAdmin();

$pageTitle = 'School Year';
$activePage = 'school-year';

// Handle status change
if (isset($_GET['action']) && isset($_GET['id'])) {
    $syId = $_GET['id'];
    $action = $_GET['action'];
    
    if ($action === 'activate') {
        // Deactivate all first
        executeQuery("UPDATE school_years SET status = 'inactive'");
        // Activate selected
        executeQuery("UPDATE school_years SET status = 'active' WHERE sy_id = ?", [$syId]);
        $_SESSION['success'] = 'School year activated successfully!';
    } elseif ($action === 'archive') {
        executeQuery("UPDATE school_years SET status = 'archived' WHERE sy_id = ?", [$syId]);
        $_SESSION['success'] = 'School year archived successfully!';
    }
    
    redirect('modules/school-year/sy-list.php');
}

// Get all school years
$schoolYears = getRows("SELECT * FROM school_years ORDER BY school_year DESC");

include '../../includes/header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">School Year Management</h4>
            <p class="text-muted mb-0">Manage school years and batches</p>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSYModal">
            <i class="fas fa-plus me-2"></i>Add School Year
        </button>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">All School Years</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>School Year</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($schoolYears as $sy): ?>
                        <tr>
                            <td><strong><?php echo $sy['school_year']; ?></strong></td>
                            <td><?php echo $sy['start_date'] ? formatDate($sy['start_date']) : '-'; ?></td>
                            <td><?php echo $sy['end_date'] ? formatDate($sy['end_date']) : '-'; ?></td>
                            <td>
                                <?php if ($sy['status'] === 'active'): ?>
                                    <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Active</span>
                                <?php elseif ($sy['status'] === 'archived'): ?>
                                    <span class="badge bg-secondary">Archived</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo formatDate($sy['created_at']); ?></td>
                            <td class="text-center">
                                <?php if ($sy['status'] !== 'active'): ?>
                                    <a href="sy-list.php?action=activate&id=<?php echo $sy['sy_id']; ?>" 
                                       class="btn btn-sm btn-success btn-icon" data-bs-toggle="tooltip" title="Set as Active">
                                        <i class="fas fa-check"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if ($sy['status'] !== 'archived'): ?>
                                    <a href="sy-list.php?action=archive&id=<?php echo $sy['sy_id']; ?>" 
                                       class="btn btn-sm btn-warning btn-icon" data-bs-toggle="tooltip" title="Archive">
                                        <i class="fas fa-archive"></i>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add School Year Modal -->
<div class="modal fade" id="addSYModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New School Year</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="sy-save.php">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">School Year <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="school_year" placeholder="e.g., 2025-2026" required>
                        <small class="text-muted">Format: YYYY-YYYY</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Start Date</label>
                            <input type="date" class="form-control" name="start_date">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">End Date</label>
                            <input type="date" class="form-control" name="end_date">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save School Year</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
