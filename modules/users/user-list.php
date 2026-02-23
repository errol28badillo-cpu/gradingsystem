<?php
/**
 * User List - Manage Teachers and Users
 */

require_once '../../includes/db_connect.php';
require_once '../../includes/config.php';

requireAdmin();

$pageTitle = 'Users & Teachers';
$activePage = 'users';

// Get all users
$users = getRows("
    SELECT u.*, 
           (SELECT COUNT(*) FROM sections WHERE adviser_id = u.user_id) as sections_count
    FROM users u
    ORDER BY u.role DESC, u.fullname
");

include '../../includes/header.php';
?>

<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Teachers & Users</h4>
            <p class="text-muted mb-0">Manage system users and teachers</p>
        </div>
        <a href="user-add.php" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add New User
        </a>
    </div>

    <!-- Users Table -->
    <div class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0">All Users</h5>
                </div>
                <div class="col-md-6">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" class="form-control table-search" data-table="usersTable" placeholder="Search users...">
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="usersTable">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Role</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Last Login</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="<?php echo BASE_URL . 'uploads/profiles/' . ($user['profile_image'] ?? 'default.png'); ?>" 
                                         alt="" class="rounded-circle me-3" width="45" height="45">
                                    <div>
                                        <h6 class="mb-0"><?php echo htmlspecialchars($user['fullname']); ?></h6>
                                        <small class="text-muted">@<?php echo $user['username']; ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo $user['role'] === 'admin' ? 'danger' : 'primary'; ?>">
                                    <?php echo ucfirst($user['role']); ?>
                                </span>
                            </td>
                            <td><?php echo $user['email'] ?: '-'; ?></td>
                            <td><?php echo $user['phone'] ?: '-'; ?></td>
                            <td>
                                <span class="badge bg-<?php echo $user['status'] === 'active' ? 'success' : 'secondary'; ?>">
                                    <?php echo ucfirst($user['status']); ?>
                                </span>
                            </td>
                            <td><?php echo $user['last_login'] ? formatDate($user['last_login'], 'M d, Y h:i A') : 'Never'; ?></td>
                            <td class="text-center">
                                <a href="user-edit.php?id=<?php echo $user['user_id']; ?>" class="btn btn-sm btn-info btn-icon" data-bs-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <?php if ($user['user_id'] != $_SESSION['user_id']): ?>
                                <a href="user-delete.php?id=<?php echo $user['user_id']; ?>" class="btn btn-sm btn-danger btn-icon btn-delete" data-bs-toggle="tooltip" title="Delete">
                                    <i class="fas fa-trash"></i>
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

<?php include '../../includes/footer.php'; ?>
