<?php
/**
 * My Sections - Teacher View
 */

require_once '../../includes/db_connect.php';
require_once '../../includes/config.php';

requireAuth();

$pageTitle = 'My Sections';
$activePage = 'my-sections';

$userId = $_SESSION['user_id'];

// Get sections where teacher is adviser
$mySections = getRows("
    SELECT s.*, g.grade_name, 
           (SELECT COUNT(*) FROM students WHERE section_id = s.section_id AND status = 'enrolled') as student_count
    FROM sections s
    JOIN grade_levels g ON s.grade_id = g.grade_id
    WHERE s.adviser_id = ? AND s.status = 'active'
    ORDER BY g.grade_order, s.section_name
", [$userId]);

// Get subjects assigned to teacher
$mySubjects = getRows("
    SELECT gs.*, sub.subject_name, g.grade_name, g.grade_id
    FROM grade_subjects gs
    JOIN subjects sub ON gs.subject_id = sub.subject_id
    JOIN grade_levels g ON gs.grade_id = g.grade_id
    WHERE gs.teacher_id = ?
    ORDER BY g.grade_order, sub.subject_name
", [$userId]);

include '../../includes/header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">My Sections</h4>
            <p class="text-muted mb-0">Sections where you are assigned as adviser</p>
        </div>
    </div>

    <!-- Adviser Sections -->
    <div class="row g-4 mb-4">
        <?php if (empty($mySections)): ?>
        <div class="col-12">
            <div class="empty-state">
                <i class="fas fa-door-open"></i>
                <h5>No Sections Assigned</h5>
                <p class="text-muted">You are not assigned as adviser to any section.</p>
            </div>
        </div>
        <?php else: ?>
            <?php foreach ($mySections as $section): ?>
            <div class="col-xl-4 col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="card-title mb-1"><?php echo htmlspecialchars($section['section_name']); ?></h5>
                                <p class="text-muted mb-0"><?php echo $section['grade_name']; ?></p>
                            </div>
                            <div class="bg-primary bg-opacity-10 p-3 rounded">
                                <i class="fas fa-chalkboard-teacher text-primary fa-2x"></i>
                            </div>
                        </div>
                        
                        <div class="row mt-3">
                            <div class="col-6">
                                <div class="border rounded p-2 text-center">
                                    <h4 class="mb-0 text-primary"><?php echo $section['student_count']; ?></h4>
                                    <small class="text-muted">Students</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="border rounded p-2 text-center">
                                    <h4 class="mb-0 text-success"><?php echo $section['room'] ?: '-'; ?></h4>
                                    <small class="text-muted">Room</small>
                                </div>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="d-grid">
                            <a href="grade-entry.php?section_id=<?php echo $section['section_id']; ?>" class="btn btn-primary">
                                <i class="fas fa-edit me-2"></i>Enter Grades
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- My Subjects -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-book me-2"></i>My Subjects</h5>
        </div>
        <div class="card-body p-0">
            <?php if (empty($mySubjects)): ?>
            <div class="empty-state">
                <i class="fas fa-book"></i>
                <h5>No Subjects Assigned</h5>
                <p class="text-muted">You are not assigned to teach any subjects.</p>
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Grade Level</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($mySubjects as $subject): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($subject['subject_name']); ?></td>
                            <td><?php echo $subject['grade_name']; ?></td>
                            <td class="text-center">
                                <a href="grade-entry.php?grade_id=<?php echo $subject['grade_id']; ?>&subject_id=<?php echo $subject['subject_id']; ?>" 
                                   class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit me-1"></i>Enter Grades
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
