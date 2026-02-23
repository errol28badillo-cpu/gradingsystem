<?php
/**
 * Delete User
 */

require_once '../../includes/db_connect.php';
require_once '../../includes/config.php';

requireAdmin();

$userId = $_GET['id'] ?? 0;

// Prevent deleting self
if ($userId == $_SESSION['user_id']) {
    $_SESSION['error'] = 'You cannot delete your own account.';
    redirect('modules/users/user-list.php');
}

$user = getRow("SELECT * FROM users WHERE user_id = ?", [$userId]);

if (!$user) {
    $_SESSION['error'] = 'User not found.';
    redirect('modules/users/user-list.php');
}

// Check if user is assigned as adviser
$sectionsCount = getCount("SELECT COUNT(*) FROM sections WHERE adviser_id = ?", [$userId]);
if ($sectionsCount > 0) {
    $_SESSION['error'] = 'Cannot delete user. They are assigned as adviser to ' . $sectionsCount . ' section(s). Please reassign sections first.';
    redirect('modules/users/user-list.php');
}

// Delete profile image if not default
if ($user['profile_image'] != 'default.png') {
    $imagePath = PROFILE_PATH . $user['profile_image'];
    if (file_exists($imagePath)) {
        unlink($imagePath);
    }
}

// Delete user
if (executeQuery("DELETE FROM users WHERE user_id = ?", [$userId])) {
    logActivity($_SESSION['user_id'], 'Delete User', "Deleted user: {$user['fullname']} ({$user['username']})");
    $_SESSION['success'] = 'User deleted successfully!';
} else {
    $_SESSION['error'] = 'Failed to delete user.';
}

redirect('modules/users/user-list.php');
?>
