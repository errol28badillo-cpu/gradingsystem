<?php
/**
 * Edit User
 */

require_once '../../includes/db_connect.php';
require_once '../../includes/config.php';

requireAdmin();

$pageTitle = 'Edit User';
$activePage = 'users';

$userId = $_GET['id'] ?? 0;
$user = getRow("SELECT * FROM users WHERE user_id = ?", [$userId]);

if (!$user) {
    $_SESSION['error'] = 'User not found.';
    redirect('modules/users/user-list.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = sanitize($_POST['fullname'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $role = $_POST['role'] ?? 'teacher';
    $status = $_POST['status'] ?? 'active';
    $password = $_POST['password'] ?? '';
    
    // Validation
    if (empty($fullname)) {
        $errors[] = 'Full name is required.';
    }
    
    if (empty($errors)) {
        // Handle profile image upload
        $profileImage = $user['profile_image'];
        if (!empty($_FILES['profile_image']['name'])) {
            $uploadDir = PROFILE_PATH;
            $fileName = time() . '_' . basename($_FILES['profile_image']['name']);
            $uploadFile = $uploadDir . $fileName;
            
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (in_array($_FILES['profile_image']['type'], $allowedTypes)) {
                if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $uploadFile)) {
                    // Delete old image if not default
                    if ($profileImage != 'default.png' && file_exists($uploadDir . $profileImage)) {
                        unlink($uploadDir . $profileImage);
                    }
                    $profileImage = $fileName;
                }
            }
        }
        
        // Build update query
        $sql = "UPDATE users SET fullname = ?, email = ?, phone = ?, role = ?, status = ?, profile_image = ?";
        $params = [$fullname, $email, $phone, $role, $status, $profileImage];
        
        // Update password if provided
        if (!empty($password)) {
            if (strlen($password) < 6) {
                $errors[] = 'Password must be at least 6 characters.';
            } else {
                $sql .= ", password = ?";
                $params[] = password_hash($password, PASSWORD_DEFAULT);
            }
        }
        
        $sql .= " WHERE user_id = ?";
        $params[] = $userId;
        
        if (empty($errors) && executeQuery($sql, $params)) {
            logActivity($_SESSION['user_id'], 'Edit User', "Updated user: $fullname");
            $_SESSION['success'] = 'User updated successfully!';
            redirect('modules/users/user-list.php');
        }
    }
}

include '../../includes/header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Edit User</h4>
            <p class="text-muted mb-0">Update user information</p>
        </div>
        <a href="user-list.php" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to List
        </a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">User Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" value="<?php echo $user['username']; ?>" disabled>
                                <small class="text-muted">Username cannot be changed</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="fullname" required 
                                       value="<?php echo htmlspecialchars($user['fullname']); ?>">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" class="form-control" name="password">
                                <small class="text-muted">Leave blank to keep current password</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email"
                                       value="<?php echo htmlspecialchars($user['email']); ?>">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" name="phone"
                                       value="<?php echo htmlspecialchars($user['phone']); ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Role <span class="text-danger">*</span></label>
                                <select class="form-select" name="role" required>
                                    <option value="teacher" <?php echo $user['role'] === 'teacher' ? 'selected' : ''; ?>>Teacher</option>
                                    <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Administrator</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" name="status" required>
                                    <option value="active" <?php echo $user['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                    <option value="inactive" <?php echo $user['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Profile Image</label>
                            <input type="file" class="form-control image-input" name="profile_image" 
                                   accept="image/*" data-preview="#profilePreview">
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update User
                            </button>
                            <a href="user-list.php" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Profile Preview</h5>
                </div>
                <div class="card-body text-center">
                    <img src="<?php echo BASE_URL . 'uploads/profiles/' . $user['profile_image']; ?>" 
                         alt="Profile Preview" id="profilePreview" class="rounded-circle mb-3"
                         width="150" height="150" style="object-fit: cover;">
                    <p class="text-muted mb-0">Current profile image</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
