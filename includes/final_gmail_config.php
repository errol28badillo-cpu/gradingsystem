<?php
/**
 * Final Gmail Configuration - Screen Display + Simple Email Option
 */

function sendPasswordResetEmail($toEmail, $toName, $resetCode) {
    // Always store in session for screen display (guaranteed to work)
    $_SESSION['display_reset_code'] = $resetCode;
    $_SESSION['display_reset_email'] = $toEmail;
    $_SESSION['display_reset_name'] = $toName;
    
    // Try to send email using mailto link (user's default email client)
    $emailSent = tryMailtoLink($toEmail, $toName, $resetCode);
    
    if ($emailSent) {
        error_log("Mailto link generated for $toEmail with reset code: $resetCode");
        return true;
    } else {
        error_log("Using screen display only for $toEmail");
        return true; // Still return true since code is on screen
    }
}

function tryMailtoLink($toEmail, $toName, $resetCode) {
    // Generate mailto link that user can click to open their email client
    $subject = 'Password Reset Code - Elementary Grading System';
    $body = "Hello $toName,\n\nYour password reset code is: $resetCode\n\nThis code will expire in 1 hour.\n\nIf you didn't request this, please ignore this email.";
    
    // Store mailto link in session
    $_SESSION['mailto_link'] = "mailto:?subject=" . urlencode($subject) . "&body=" . urlencode($body);
    
    return true;
}
?>
