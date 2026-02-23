<?php
require_once 'db_connect.php';
require_once 'config.php';

// Get current user info
$currentUser = null;
if (isLoggedIn()) {
    $currentUser = getRow("SELECT * FROM users WHERE user_id = ?", [$_SESSION['user_id']]);
}

// Get current school year
$currentSY = getRow("SELECT * FROM school_years WHERE status = 'active' LIMIT 1");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' . SITE_NAME : SITE_NAME; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    
    <?php if (isset($extraCSS)) echo $extraCSS; ?>
</head>
<body>
    <?php if (isLoggedIn()): ?>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <i class="fas fa-graduation-cap"></i>
                <span>EGS</span>
            </div>
            <button class="sidebar-toggle d-lg-none" id="sidebarToggle">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="sidebar-user">
            <img src="<?php echo BASE_URL . 'uploads/profiles/' . ($currentUser['profile_image'] ?? 'default.png'); ?>" alt="Profile" class="user-avatar">
            <div class="user-info">
                <h6><?php echo htmlspecialchars($currentUser['fullname'] ?? 'User'); ?></h6>
                <span class="badge bg-<?php echo $currentUser['role'] === 'admin' ? 'danger' : 'primary'; ?>">
                    <?php echo ucfirst($currentUser['role'] ?? 'User'); ?>
                </span>
            </div>
        </div>
        
        <nav class="sidebar-nav">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?php echo $activePage === 'dashboard' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>modules/dashboard/dashboard.php">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                
                <?php if (isAdmin()): ?>
                <!-- Admin Menu -->
                <li class="nav-header">Management</li>
                
                <li class="nav-item">
                    <a class="nav-link <?php echo $activePage === 'users' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>modules/users/user-list.php">
                        <i class="fas fa-users-cog"></i>
                        <span>Teachers & Users</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link <?php echo $activePage === 'school-year' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>modules/school-year/sy-list.php">
                        <i class="fas fa-calendar-alt"></i>
                        <span>School Year</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link <?php echo $activePage === 'grade-levels' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>modules/grade-level/grade-list.php">
                        <i class="fas fa-layer-group"></i>
                        <span>Grade Levels</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link <?php echo $activePage === 'sections' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>modules/sections/section-list.php">
                        <i class="fas fa-door-open"></i>
                        <span>Sections</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link <?php echo $activePage === 'subjects' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>modules/subjects/subject-list.php">
                        <i class="fas fa-book"></i>
                        <span>Subjects</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link <?php echo $activePage === 'students' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>modules/students/student-list.php">
                        <i class="fas fa-user-graduate"></i>
                        <span>Students</span>
                    </a>
                </li>
                
                <li class="nav-header">Academic</li>
                
                <li class="nav-item">
                    <a class="nav-link <?php echo $activePage === 'grades' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>modules/grades/grade-management.php">
                        <i class="fas fa-chart-line"></i>
                        <span>Grade Management</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link <?php echo $activePage === 'report-cards' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>modules/report-card/report-card-list.php">
                        <i class="fas fa-file-alt"></i>
                        <span>Report Cards</span>
                    </a>
                </li>
                
                <li class="nav-header">System</li>
                
                <li class="nav-item">
                    <a class="nav-link <?php echo $activePage === 'logs' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>modules/dashboard/activity-logs.php">
                        <i class="fas fa-history"></i>
                        <span>Activity Logs</span>
                    </a>
                </li>
                
                <?php else: ?>
                <!-- Teacher Menu -->
                <li class="nav-header">Academic</li>
                
                <li class="nav-item">
                    <a class="nav-link <?php echo $activePage === 'my-sections' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>modules/grades/my-sections.php">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <span>My Sections</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link <?php echo $activePage === 'grade-entry' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>modules/grades/grade-entry.php">
                        <i class="fas fa-edit"></i>
                        <span>Grade Entry</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link <?php echo $activePage === 'student-grades' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>modules/grades/student-grades.php">
                        <i class="fas fa-chart-bar"></i>
                        <span>View Grades</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link <?php echo $activePage === 'report-cards' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>modules/report-card/report-card-list.php">
                        <i class="fas fa-file-alt"></i>
                        <span>Report Cards</span>
                    </a>
                </li>
                <?php endif; ?>
                
                <li class="nav-header">Account</li>
                
                <li class="nav-item">
                    <a class="nav-link <?php echo $activePage === 'profile' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>modules/users/profile.php">
                        <i class="fas fa-user-circle"></i>
                        <span>My Profile</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>modules/auth/logout.php">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
            <div class="container-fluid">
                <button class="sidebar-toggle d-lg-none" id="mobileSidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                
                <span class="navbar-brand d-lg-none"><?php echo SITE_NAME; ?></span>
                
                <div class="d-flex align-items-center ms-auto">
                    <div class="school-year-badge me-3">
                        <i class="fas fa-calendar text-primary"></i>
                        <span>SY: <?php echo $currentSY['school_year'] ?? 'Not Set'; ?></span>
                    </div>
                    
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <img src="<?php echo BASE_URL . 'uploads/profiles/' . ($currentUser['profile_image'] ?? 'default.png'); ?>" alt="Profile" class="rounded-circle" width="35" height="35">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>modules/users/profile.php"><i class="fas fa-user me-2"></i>Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?php echo BASE_URL; ?>modules/auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
        
        <!-- Page Content -->
        <div class="content-wrapper">
            <?php if (isset($_SESSION['success'])): ?>
                <?php echo showAlert($_SESSION['success'], 'success'); unset($_SESSION['success']); ?>
            <?php endif; ?>
            <?php if (isset($_SESSION['error'])): ?>
                <?php echo showAlert($_SESSION['error'], 'error'); unset($_SESSION['error']); ?>
            <?php endif; ?>
            <?php if (isset($_SESSION['warning'])): ?>
                <?php echo showAlert($_SESSION['warning'], 'warning'); unset($_SESSION['warning']); ?>
            <?php endif; ?>
    <?php endif; ?>
