<?php
/**
 * Fix Admin Password Hash
 * Run this script once to update the admin password to proper hash format
 */

require_once 'includes/config.php';
require_once 'includes/db_connect.php';

// Plain text password
$plainPassword = 'admin123';

// Generate proper hash
$hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);

echo "Generated hash: " . $hashedPassword . "\n";

// Update admin password in database
$updateQuery = "UPDATE users SET password = ? WHERE username = 'admin'";
$result = executeQuery($updateQuery, [$hashedPassword]);

if ($result) {
    echo "Admin password updated successfully!\n";
    echo "You can now login with: admin / admin123\n";
} else {
    echo "Error updating admin password!\n";
}

// Verify the hash works
$admin = getRow("SELECT * FROM users WHERE username = 'admin' AND status = 'active'");
if ($admin && password_verify($plainPassword, $admin['password'])) {
    echo "Password verification test: PASSED\n";
} else {
    echo "Password verification test: FAILED\n";
}
?>
