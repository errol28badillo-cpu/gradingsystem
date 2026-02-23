<?php
/**
 * Screen Only Configuration - No Email Sending
 */

function sendPasswordResetEmail($toEmail, $toName, $resetCode) {
    // Store in session for display only
    $_SESSION['display_reset_code'] = $resetCode;
    $_SESSION['display_reset_email'] = $toEmail;
    $_SESSION['display_reset_name'] = $toName;
    
    // Log the attempt
    error_log("Password reset requested for $toEmail. Reset code: $resetCode");
    
    // Always return true - no email sending
    return true;
}
?>
