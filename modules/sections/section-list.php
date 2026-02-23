<?php
/**
 * Section Management
 */

require_once '../../includes/db_connect.php';
require_once '../../includes/config.php';

requireAdmin();

$pageTitle = 'Sections';
$activePage = 'sections';

$gradeId = $_GET['grade_id'] ?? 0;

// Get grade levels for filter
$gradeLevels = getRows("SELECT * FROM grade_levels ORDER BY grade_order");

// Build query
$sql = "
    SELECT s.*, g.grade_name, u.fullname as adviser_name,
           (SELECT COUNT(*) FROM students WHERE section_id = s.section_id AND status = 'enrolled') as student_count
    FROM sections s
    JOIN grade_levels g ON s.grade_id = g.grade_id
    LEFT JOIN users u ON s.adviser_id = u.user_id
    WHERE 1=1
";
$params = [];

if ($gradeId) {
    $sql .= " AND s.grade_id = ?";
    $params[] = $gradeId;
}

$sql .= " ORDER BY g.grade_order, s.section_name";

$sections = getRows($sql, $params);

// Get teachers for adviser selection
$teachers = getRows("SELECT * FROM users WHERE role = 'teacher' AND status = 'active' ORDER BY fullname");

include '../../includes/header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Sections</h4>
            <p class="text-muted mb-0">Manage class sections</p>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSectionModal">
            <i class="fas fa-plus me-2"></i>Add Section
        </button>
    </div>

    <!-- Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Filter by Grade Level</label>
                    <select class="form-select" name="grade_id" onchange="this.form.submit()">
                        <option value="">All Grade Levels</option>
                        <?php foreach ($gradeLevels as $grade): ?>
                            <option value="<?php echo $grade['grade_id']; ?>" <?php echo $gradeId == $grade['grade_id'] ? 'selected' : ''; ?>>
                                <?php echo $grade['grade_name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </form>
        </div>
    </div>

    <!-- Sections Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">All Sections</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Section Name</th>
                            <th>Grade Level</th>
                            <th>Adviser</th>
                            <th>Room</th>
                            <th>Students</th>
                            <th>Capacity</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sections as $section): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($section['section_name']); ?></strong></td>
                            <td><?php echo $section['grade_name']; ?></td>
                            <td><?php echo $section['adviser_name'] ?: '<span class="text-muted">Not Assigned</span>'; ?></td>
                            <td><?php echo $section['room'] ?: '-'; ?></td>
                            <td>
                                <span class="badge bg-info"><?php echo $section['student_count']; ?></span>
                            </td>
                            <td><?php echo $section['capacity']; ?></td>
                            <td>
                                <span class="badge bg-<?php echo $section['status'] === 'active' ? 'success' : 'secondary'; ?>">
                                    <?php echo ucfirst($section['status']); ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-info btn-icon" data-bs-toggle="modal" 
                                        data-bs-target="#editSectionModal<?php echo $section['section_id']; ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="section-delete.php?id=<?php echo $section['section_id']; ?>" 
                                   class="btn btn-sm btn-danger btn-icon btn-delete">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Section Modal -->
<div class="modal fade" id="addSectionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Section</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="section-save.php">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Grade Level <span class="text-danger">*</span></label>
                        <select class="form-select" name="grade_id" required>
                            <option value="">Select Grade Level</option>
                            <?php foreach ($gradeLevels as $grade): ?>
                                <option value="<?php echo $grade['grade_id']; ?>"><?php echo $grade['grade_name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Section Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="section_name" required placeholder="e.g., Mabini">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Adviser</label>
                        <select class="form-select" name="adviser_id">
                            <option value="">Select Adviser</option>
                            <?php foreach ($teachers as $teacher): ?>
                                <option value="<?php echo $teacher['user_id']; ?>"><?php echo $teacher['fullname']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Room</label>
                        <input type="text" class="form-control" name="room" placeholder="e.g., Room 101">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Capacity</label>
                        <input type="number" class="form-control" name="capacity" value="40" min="1" max="100">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Section</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Section Modals -->
<?php foreach ($sections as $section): ?>
<div class="modal fade" id="editSectionModal<?php echo $section['section_id']; ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Section</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="section-update.php">
                <input type="hidden" name="section_id" value="<?php echo $section['section_id']; ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Grade Level <span class="text-danger">*</span></label>
                        <select class="form-select" name="grade_id" required>
                            <?php foreach ($gradeLevels as $grade): ?>
                                <option value="<?php echo $grade['grade_id']; ?>" <?php echo $section['grade_id'] == $grade['grade_id'] ? 'selected' : ''; ?>>
                                    <?php echo $grade['grade_name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Section Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="section_name" required 
                               value="<?php echo htmlspecialchars($section['section_name']); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Adviser</label>
                        <select class="form-select" name="adviser_id">
                            <option value="">Select Adviser</option>
                            <?php foreach ($teachers as $teacher): ?>
                                <option value="<?php echo $teacher['user_id']; ?>" <?php echo $section['adviser_id'] == $teacher['user_id'] ? 'selected' : ''; ?>>
                                    <?php echo $teacher['fullname']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Room</label>
                        <input type="text" class="form-control" name="room" value="<?php echo htmlspecialchars($section['room']); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Capacity</label>
                        <input type="number" class="form-control" name="capacity" value="<?php echo $section['capacity']; ?>" min="1" max="100">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="active" <?php echo $section['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $section['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Section</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?php include '../../includes/footer.php'; ?>
