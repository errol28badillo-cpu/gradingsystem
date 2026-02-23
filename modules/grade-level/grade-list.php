<?php
/**
 * Grade Level Management
 */

require_once '../../includes/db_connect.php';
require_once '../../includes/config.php';

requireAdmin();

$pageTitle = 'Grade Levels';
$activePage = 'grade-levels';

// Get all grade levels with student count
$gradeLevels = getRows("
    SELECT g.*, COUNT(s.student_id) as student_count
    FROM grade_levels g
    LEFT JOIN students s ON g.grade_id = s.grade_id AND s.status = 'enrolled'
    GROUP BY g.grade_id
    ORDER BY g.grade_order
");

include '../../includes/header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Grade Levels</h4>
            <p class="text-muted mb-0">Manage grade levels (Grade 1-6)</p>
        </div>
    </div>

    <div class="row g-4">
        <?php foreach ($gradeLevels as $grade): ?>
        <div class="col-xl-4 col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h5 class="card-title mb-1"><?php echo $grade['grade_name']; ?></h5>
                            <p class="text-muted mb-2"><?php echo $grade['description']; ?></p>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded">
                            <i class="fas fa-graduation-cap text-primary fa-2x"></i>
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-6">
                            <div class="border rounded p-2 text-center">
                                <h4 class="mb-0 text-primary"><?php echo $grade['student_count']; ?></h4>
                                <small class="text-muted">Students</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-2 text-center">
                                <h4 class="mb-0 text-success">
                                    <?php echo getCount("SELECT COUNT(*) FROM sections WHERE grade_id = ?", [$grade['grade_id']]); ?>
                                </h4>
                                <small class="text-muted">Sections</small>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between">
                        <a href="../sections/section-list.php?grade_id=<?php echo $grade['grade_id']; ?>" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-door-open me-1"></i>Sections
                        </a>
                        <a href="../subjects/subject-assign.php?grade_id=<?php echo $grade['grade_id']; ?>" class="btn btn-sm btn-outline-success">
                            <i class="fas fa-book me-1"></i>Subjects
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
