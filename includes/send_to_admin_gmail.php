<?php
/**
 * Send Reset Code to Admin Gmail
 */

function sendPasswordResetEmail($toEmail, $toName, $resetCode) {
    // Admin Gmail configuration
    $adminGmail = 'errol28badillo@gmail.com'; // Your Gmail where you want to receive codes
    
    // Store in session for screen display (backup)
    $_SESSION['display_reset_code'] = $resetCode;
    $_SESSION['display_reset_email'] = $toEmail;
    $_SESSION['display_reset_name'] = $toName;
    
    try {
        // Import PHPMailer classes
        require_once __DIR__ . '/../vendor/autoload.php';
        
        $mail = new PHPMailer(true);
        
        // Server settings - use SSL port 465
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'errol28badillo@gmail.com';
        $mail->Password   = 'ygnb wvnk utbm balw';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;
        
        // Recipients
        $mail->setFrom('errol28badillo@gmail.com', 'Elementary Grading System');
        $mail->addAddress($adminGmail, 'Admin'); // Send to your Gmail
        $mail->addAddress($toEmail, $toName); // Also send to user
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Password Reset Code - Elementary Grading System';
        
        $mail->Body = "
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
                    <h2 style='color: #333; margin-top: 0;'>Hello Admin,</h2>
                    <h2 style='color: #333; margin-top: 0;'>Hello $toName,</h2>
                    
                    <p style='color: #666; line-height: 1.6;'>Password reset requested for user:</p>
                    <p style='color: #666; font-weight: bold;'>Email: $toEmail</p>
                    <p style='color: #666; line-height: 1.6;'>User: $toName</p>
                    
                    <p style='color: #666; line-height: 1.6;'>Use verification code below to proceed:</p>
                    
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
        
        $mail->AltBody = "Password reset requested for user:\nEmail: $toEmail\nUser: $toName\nReset Code: $resetCode\n\nThis code will expire in 1 hour.\n\nIf you didn't request this, please ignore this email.";
        
        error_log("Sending reset code to admin Gmail and user: $toEmail");
        
        // Send to admin Gmail first
        if (!$mail->send()) {
            error_log("Failed to send to admin Gmail: " . $mail->ErrorInfo);
        } else {
            error_log("Sent to admin Gmail successfully");
        }
        
        // Then send to user
        $mail->clearAddresses();
        $mail->addAddress($toEmail, $toName);
        $mail->Subject = 'Password Reset Code - Elementary Grading System';
        
        if (!$mail->send()) {
            error_log("Failed to send to user: " . $mail->ErrorInfo);
            return false;
        }
        
        error_log("Email sent successfully to both admin Gmail and user: $toEmail");
        return true;
        
    } catch (Exception $e) {
        error_log("PHPMailer Exception: " . $e->getMessage());
        return false;
    }
}
?>
