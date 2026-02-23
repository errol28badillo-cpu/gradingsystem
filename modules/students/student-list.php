<?php
/**
 * Student List - Manage Students
 */

require_once '../../includes/db_connect.php';
require_once '../../includes/config.php';

requireAuth();

$pageTitle = 'Students';
$activePage = 'students';

// Get filter parameters
$gradeId = $_GET['grade_id'] ?? '';
$sectionId = $_GET['section_id'] ?? '';
$search = $_GET['search'] ?? '';

// Get current school year
$currentSY = getRow("SELECT * FROM school_years WHERE status = 'active' LIMIT 1");
$syId = $currentSY['sy_id'] ?? 0;

// Get grade levels for filter
$gradeLevels = getRows("SELECT * FROM grade_levels ORDER BY grade_order");

// Get sections for filter
$sections = getRows("SELECT s.*, g.grade_name FROM sections s JOIN grade_levels g ON s.grade_id = g.grade_id WHERE s.status = 'active' ORDER BY g.grade_order, s.section_name");

// Build query
$sql = "
    SELECT s.*, g.grade_name, sec.section_name, sy.school_year
    FROM students s
    JOIN grade_levels g ON s.grade_id = g.grade_id
    JOIN sections sec ON s.section_id = sec.section_id
    JOIN school_years sy ON s.sy_id = sy.sy_id
    WHERE 1=1
";
$params = [];

if ($gradeId) {
    $sql .= " AND s.grade_id = ?";
    $params[] = $gradeId;
}

if ($sectionId) {
    $sql .= " AND s.section_id = ?";
    $params[] = $sectionId;
}

if ($search) {
    $sql .= " AND (s.first_name LIKE ? OR s.last_name LIKE ? OR s.lrn LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$sql .= " ORDER BY s.last_name, s.first_name";

$students = getRows($sql, $params);

include '../../includes/header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Students</h4>
            <p class="text-muted mb-0">Manage student records</p>
        </div>
        <a href="student-add.php" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add New Student
        </a>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Grade Level</label>
                    <select class="form-select" name="grade_id" onchange="this.form.submit()">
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
                    <select class="form-select" name="section_id" onchange="this.form.submit()">
                        <option value="">All Sections</option>
                        <?php foreach ($sections as $section): ?>
                            <option value="<?php echo $section['section_id']; ?>" <?php echo $sectionId == $section['section_id'] ? 'selected' : ''; ?>>
                                <?php echo $section['grade_name'] . ' - ' . $section['section_name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Search</label>
                    <div class="input-group">
                        <input type="text" class="form-control" name="search" placeholder="Name or LRN..." value="<?php echo htmlspecialchars($search); ?>">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <a href="student-list.php" class="btn btn-outline-secondary w-100">Clear</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Students Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Student List</h5>
            <span class="badge bg-primary"><?php echo count($students); ?> Students</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="studentsTable">
                    <thead>
                        <tr>
                            <th>LRN</th>
                            <th>Name</th>
                            <th>Gender</th>
                            <th>Grade & Section</th>
                            <th>School Year</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo $student['lrn'] ?: '-'; ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="<?php echo BASE_URL . 'uploads/profiles/' . ($student['profile_image'] ?? 'default-student.png'); ?>" 
                                         alt="" class="rounded-circle me-2" width="40" height="40">
                                    <div>
                                        <h6 class="mb-0"><?php echo htmlspecialchars($student['last_name'] . ', ' . $student['first_name']); ?></h6>
                                        <small class="text-muted"><?php echo $student['middle_name']; ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo $student['gender']; ?></td>
                            <td><?php echo $student['grade_name'] . ' - ' . $student['section_name']; ?></td>
                            <td><?php echo $student['school_year']; ?></td>
                            <td>
                                <span class="badge status-badge status-<?php echo $student['status']; ?>">
                                    <?php echo ucfirst($student['status']); ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="student-view.php?id=<?php echo $student['student_id']; ?>" class="btn btn-sm btn-info btn-icon" data-bs-toggle="tooltip" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="student-edit.php?id=<?php echo $student['student_id']; ?>" class="btn btn-sm btn-primary btn-icon" data-bs-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="../report-card/report-card.php?student_id=<?php echo $student['student_id']; ?>" class="btn btn-sm btn-success btn-icon" data-bs-toggle="tooltip" title="Report Card">
                                    <i class="fas fa-file-alt"></i>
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

<?php include '../../includes/footer.php'; ?>
