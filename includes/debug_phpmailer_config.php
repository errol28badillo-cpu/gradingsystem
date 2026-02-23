<?php
/**
 * Debug PHPMailer Configuration
 */

// Import PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader
require_once __DIR__ . '/../vendor/autoload.php';

function sendPasswordResetEmail($toEmail, $toName, $resetCode) {
    $mail = new PHPMailer(true);
    
    try {
        // Enable debug mode
        $mail->SMTPDebug = SMTP::DEBUG_CONNECTION; // Enable verbose debug output
        $mail->Debugoutput = function($str, $level) {
            error_log("PHPMailer Debug Level $level: $str");
        };
        
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'errol28badillo@gmail.com';
        $mail->Password   = 'ygnb wvnk utbm balw';
        
        // Try different encryption methods
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        
        // Recipients
        $mail->setFrom('errol28badillo@gmail.com', 'Elementary Grading System');
        $mail->addAddress($toEmail, $toName);
        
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
                    <h2 style='color: #333; margin-top: 0;'>Hello $toName,</h2>
                    
                    <p style='color: #666; line-height: 1.6;'>You requested to reset your password. Use the verification code below to proceed:</p>
                    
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
        
        $mail->AltBody = "Hello $toName,\n\nYou requested to reset your password. Use this verification code: $resetCode\n\nThis code will expire in 1 hour.\n\nIf you didn't request this, please ignore this email.";
        
        error_log("Attempting to send email to $toEmail with reset code: $resetCode");
        
        if (!$mail->send()) {
            error_log("PHPMailer Error: " . $mail->ErrorInfo);
            return false;
        }
        
        error_log("Email sent successfully to $toEmail with reset code: $resetCode");
        return true;
        
    } catch (Exception $e) {
        error_log("PHPMailer Exception: " . $e->getMessage());
        error_log("Exception Trace: " . $e->getTraceAsString());
        return false;
    }
}
?>
