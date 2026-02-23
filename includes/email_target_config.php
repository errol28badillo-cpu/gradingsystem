<?php
/**
 * Email Target Configuration
 * Set your target Gmail account here
 */

// CONFIGURE YOUR TARGET GMAIL ACCOUNT HERE
$TARGET_GMAIL = 'your.target@gmail.com'; // <-- CHANGE THIS to your target Gmail

function sendPasswordResetEmail($toEmail, $toName, $resetCode) {
    global $TARGET_GMAIL;
    
    // Store in session for display (backup method)
    $_SESSION['display_reset_code'] = $resetCode;
    $_SESSION['display_reset_email'] = $toEmail;
    $_SESSION['display_reset_name'] = $toName;
    
    // Try to send email to target Gmail account
    $subject = 'Password Reset Code - Elementary Grading System';
    $fromEmail = 'errol28badillo@gmail.com';
    $fromName = 'Elementary Grading System';
    
    // Email content
    $message = "
    <html>
    <head>
        <title>Password Reset Code</title>
    </head>
    <body>
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
            <div style='background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0;'>
                <h1 style='margin: 0; font-size: 28px;'>🎓 Elementary Grading System</h1>
                <p style='margin: 10px 0 0; opacity: 0.9;'>Password Reset Request</p>
            </div>
            
            <div style='background: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px;'>
                <h2 style='color: #333; margin-top: 0;'>Password Reset for: $toEmail</h2>
                <p style='color: #666; margin-bottom: 5px;'><strong>User:</strong> $toName</p>
                
                <p style='color: #666; line-height: 1.6;'>Use the verification code below to reset password:</p>
                
                <div style='background: white; border: 2px dashed #4e73df; padding: 20px; text-align: center; margin: 20px 0; border-radius: 8px;'>
                    <p style='margin: 0 0 10px; color: #666; font-size: 14px;'>VERIFICATION CODE</p>
                    <h1 style='margin: 0; font-size: 32px; color: #4e73df; letter-spacing: 5px; font-weight: bold;'>$resetCode</h1>
                </div>
                
                <div style='background: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; margin: 20px 0; border-radius: 4px;'>
                    <p style='margin: 0; color: #856404;'><strong>⚠️ Important:</strong></p>
                    <ul style='margin: 10px 0 0; color: #856404; padding-left: 20px;'>
                        <li>This code will expire in 1 hour</li>
                        <li>Never share this code with anyone</li>
                        <li>If you didn't request this, please ignore this email</li>
                    </ul>
                </div>
                
                <p style='color: #666; margin: 20px 0 10px;'>If you have any questions, please contact your system administrator.</p>
                
                <div style='text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #dee2e6;'>
                    <p style='margin: 0; color: #999; font-size: 12px;'>This is an automated message from Elementary Grading System</p>
                </div>
            </div>
        </div>
    </body>
    </html>
    ";
    
    // Headers
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8\r\n";
    $headers .= "From: $fromName <$fromEmail>\r\n";
    $headers .= "Reply-To: $fromEmail\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();
    
    // Log the attempt
    error_log("Password reset requested for $toEmail. Reset code: $resetCode");
    error_log("Target email: $TARGET_GMAIL");
    
    // Try to send to target Gmail
    $emailSent = mail($TARGET_GMAIL, $subject, $message, $headers);
    
    if ($emailSent) {
        error_log("Email sent successfully to $TARGET_GMAIL");
    } else {
        error_log("Failed to send email to $TARGET_GMAIL");
    }
    
    // Always return true since we have backup display method
    return true;
}
?>
