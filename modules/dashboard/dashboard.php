<?php
/**
 * Dashboard - Main Dashboard Page
 */

require_once '../../includes/db_connect.php';
require_once '../../includes/config.php';

requireAuth();

$pageTitle = 'Dashboard';
$activePage = 'dashboard';

$userId = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Get current school year
$currentSY = getRow("SELECT * FROM school_years WHERE status = 'active' LIMIT 1");
$syId = $currentSY['sy_id'] ?? 0;

// Get statistics based on role
if (isAdmin()) {
    // Admin Statistics
    $totalStudents = getCount("SELECT COUNT(*) FROM students WHERE status = 'enrolled'");
    $totalTeachers = getCount("SELECT COUNT(*) FROM users WHERE role = 'teacher' AND status = 'active'");
    $totalSections = getCount("SELECT COUNT(*) FROM sections WHERE status = 'active'");
    $totalSubjects = getCount("SELECT COUNT(*) FROM subjects");
    
    // Grade level distribution
    $gradeDistribution = getRows("
        SELECT g.grade_name, COUNT(s.student_id) as count 
        FROM grade_levels g
        LEFT JOIN students s ON g.grade_id = s.grade_id AND s.status = 'enrolled'
        GROUP BY g.grade_id, g.grade_name
        ORDER BY g.grade_order
    ");
    
    // Recent students
    $recentStudents = getRows("
        SELECT s.*, g.grade_name, sec.section_name
        FROM students s
        JOIN grade_levels g ON s.grade_id = g.grade_id
        JOIN sections sec ON s.section_id = sec.section_id
        ORDER BY s.created_at DESC
        LIMIT 5
    ");
    
    // Activity logs
    $activityLogs = getRows("
        SELECT l.*, u.fullname, u.role
        FROM activity_logs l
        LEFT JOIN users u ON l.user_id = u.user_id
        ORDER BY l.created_at DESC
        LIMIT 10
    ");
    
} else {
    // Teacher Statistics
    // Get sections assigned to teacher
    $mySections = getRows("
        SELECT s.*, g.grade_name, 
               (SELECT COUNT(*) FROM students WHERE section_id = s.section_id AND status = 'enrolled') as student_count
        FROM sections s
        JOIN grade_levels g ON s.grade_id = g.grade_id
        WHERE s.adviser_id = ?
    ", [$userId]);
    
    // Get subjects assigned to teacher
    $mySubjects = getRows("
        SELECT gs.*, sub.subject_name, g.grade_name
        FROM grade_subjects gs
        JOIN subjects sub ON gs.subject_id = sub.subject_id
        JOIN grade_levels g ON gs.grade_id = g.grade_id
        WHERE gs.teacher_id = ?
    ", [$userId]);
    
    // Total students in my sections
    $totalMyStudents = 0;
    foreach ($mySections as $section) {
        $totalMyStudents += $section['student_count'];
    }
    
    // Recent grade entries
    $recentGrades = getRows("
        SELECT gr.*, s.first_name, s.last_name, sub.subject_name, p.period_name
        FROM grades gr
        JOIN students s ON gr.student_id = s.student_id
        JOIN subjects sub ON gr.subject_id = sub.subject_id
        JOIN grading_periods p ON gr.period_id = p.period_id
        WHERE gr.encoded_by = ?
        ORDER BY gr.encoded_at DESC
        LIMIT 10
    ", [$userId]);
}

// Get grade statistics for charts
$gradeStats = getRows("
    SELECT g.grade_name, COUNT(s.student_id) as student_count
    FROM grade_levels g
    LEFT JOIN students s ON g.grade_id = s.grade_id AND s.status = 'enrolled'
    GROUP BY g.grade_id, g.grade_name
    ORDER BY g.grade_order
");

include '../../includes/header.php';
?>

<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?>!</h4>
            <p class="text-muted mb-0">Here's what's happening in your school today.</p>
        </div>
        <div>
            <span class="badge bg-primary fs-6">
                <i class="fas fa-calendar-alt me-2"></i>
                SY <?php echo $currentSY['school_year'] ?? 'Not Set'; ?>
            </span>
        </div>
    </div>

    <?php if (isAdmin()): ?>
    <!-- Admin Dashboard -->
    
    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card primary h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="stat-title mb-1">Total Students</p>
                            <h3 class="stat-value"><?php echo number_format($totalStudents); ?></h3>
                            <p class="stat-label mb-0">Enrolled this year</p>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card success h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="stat-title mb-1">Total Teachers</p>
                            <h3 class="stat-value"><?php echo number_format($totalTeachers); ?></h3>
                            <p class="stat-label mb-0">Active teachers</p>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card info h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="stat-title mb-1">Total Sections</p>
                            <h3 class="stat-value"><?php echo number_format($totalSections); ?></h3>
                            <p class="stat-label mb-0">Active sections</p>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-door-open"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card warning h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="stat-title mb-1">Total Subjects</p>
                            <h3 class="stat-value"><?php echo number_format($totalSubjects); ?></h3>
                            <p class="stat-label mb-0">Available subjects</p>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-book"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Grade Distribution Chart -->
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Student Distribution by Grade Level</h5>
                </div>
                <div class="card-body">
                    <canvas id="gradeDistributionChart" height="300"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="<?php echo BASE_URL; ?>modules/students/student-add.php" class="btn btn-primary">
                            <i class="fas fa-user-plus me-2"></i>Add New Student
                        </a>
                        <a href="<?php echo BASE_URL; ?>modules/users/user-add.php" class="btn btn-success">
                            <i class="fas fa-user-tie me-2"></i>Add New Teacher
                        </a>
                        <a href="<?php echo BASE_URL; ?>modules/grades/grade-management.php" class="btn btn-info">
                            <i class="fas fa-chart-line me-2"></i>Manage Grades
                        </a>
                        <a href="<?php echo BASE_URL; ?>modules/report-card/report-card-list.php" class="btn btn-warning">
                            <i class="fas fa-file-alt me-2"></i>Generate Report Cards
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-2">
        <!-- Recent Students -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-user-graduate me-2"></i>Recently Added Students</h5>
                    <a href="<?php echo BASE_URL; ?>modules/students/student-list.php" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Grade & Section</th>
                                    <th>Date Added</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentStudents as $student): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="<?php echo BASE_URL . 'uploads/profiles/' . ($student['profile_image'] ?? 'default-student.png'); ?>" 
                                                 alt="" class="rounded-circle me-2" width="35" height="35">
                                            <span><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></span>
                                        </div>
                                    </td>
                                    <td><?php echo $student['grade_name'] . ' - ' . $student['section_name']; ?></td>
                                    <td><?php echo formatDate($student['created_at']); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Activity Logs -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-history me-2"></i>Recent Activity</h5>
                    <a href="<?php echo BASE_URL; ?>modules/dashboard/activity-logs.php" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php foreach ($activityLogs as $log): ?>
                    <div class="activity-item">
                        <div class="activity-icon bg-<?php echo $log['role'] === 'admin' ? 'danger' : 'primary'; ?>">
                            <i class="fas fa-<?php echo strpos($log['action'], 'Login') !== false ? 'sign-in-alt' : 'edit'; ?>"></i>
                        </div>
                        <div class="activity-content">
                            <p class="mb-1">
                                <strong><?php echo htmlspecialchars($log['fullname'] ?? 'System'); ?></strong>
                                <?php echo htmlspecialchars($log['action']); ?>
                            </p>
                            <small class="activity-time">
                                <i class="far fa-clock me-1"></i><?php echo formatDate($log['created_at'], 'M d, Y h:i A'); ?>
                            </small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <?php else: ?>
    <!-- Teacher Dashboard -->
    
    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card stat-card primary h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="stat-title mb-1">My Sections</p>
                            <h3 class="stat-value"><?php echo count($mySections); ?></h3>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-door-open"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card stat-card success h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="stat-title mb-1">My Subjects</p>
                            <h3 class="stat-value"><?php echo count($mySubjects); ?></h3>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-book"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card stat-card info h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="stat-title mb-1">Total Students</p>
                            <h3 class="stat-value"><?php echo number_format($totalMyStudents); ?></h3>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- My Sections -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-door-open me-2"></i>My Sections</h5>
                    <a href="<?php echo BASE_URL; ?>modules/grades/my-sections.php" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Section</th>
                                    <th>Grade Level</th>
                                    <th>Students</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($mySections as $section): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($section['section_name']); ?></td>
                                    <td><?php echo $section['grade_name']; ?></td>
                                    <td><?php echo $section['student_count']; ?></td>
                                    <td>
                                        <a href="<?php echo BASE_URL; ?>modules/grades/grade-entry.php?section_id=<?php echo $section['section_id']; ?>" 
                                           class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i> Enter Grades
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
        
        <!-- My Subjects -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-book me-2"></i>My Subjects</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th>Grade Level</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($mySubjects as $subject): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($subject['subject_name']); ?></td>
                                    <td><?php echo $subject['grade_name']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-2">
        <!-- Recent Grade Entries -->
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Recent Grade Entries</h5>
                    <a href="<?php echo BASE_URL; ?>modules/grades/grade-entry.php" class="btn btn-sm btn-primary">Enter Grades</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Subject</th>
                                    <th>Period</th>
                                    <th>Grade</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentGrades as $grade): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($grade['first_name'] . ' ' . $grade['last_name']); ?></td>
                                    <td><?php echo $grade['subject_name']; ?></td>
                                    <td><?php echo $grade['period_name']; ?></td>
                                    <td>
                                        <span class="grade-display grade-<?php echo $grade['grade'] >= 90 ? 'excellent' : ($grade['grade'] >= 85 ? 'good' : ($grade['grade'] >= 80 ? 'average' : 'poor')); ?>">
                                            <?php echo $grade['grade']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo formatDate($grade['encoded_at']); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php 
$extraJS = '
<script>
    // Grade Distribution Chart
    const ctx = document.getElementById("gradeDistributionChart").getContext("2d");
    new Chart(ctx, {
        type: "bar",
        data: {
            labels: ' . json_encode(array_column($gradeStats, 'grade_name')) . ',
            datasets: [{
                label: "Number of Students",
                data: ' . json_encode(array_column($gradeStats, 'student_count')) . ',
                backgroundColor: "rgba(78, 115, 223, 0.8)",
                borderColor: "rgba(78, 115, 223, 1)",
                borderWidth: 1,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
</script>
';
?>

<?php include '../../includes/footer.php'; ?>
