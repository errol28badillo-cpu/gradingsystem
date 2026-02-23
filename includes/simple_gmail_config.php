<?php
/**
 * Simple Gmail SSL Configuration (Port 465)
 */

function sendPasswordResetEmail($toEmail, $toName, $resetCode) {
    // Gmail credentials
    $gmailUser = 'errol28badillo@gmail.com';
    $gmailPassword = 'ygnb wvnk utbm balw'; // App password
    
    // Email content
    $subject = 'Password Reset Code - Elementary Grading System';
    $fromName = 'Elementary Grading System';
    
    // HTML email body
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
    
    // Try SSL connection first (port 465)
    return sendViaGmailSSL($toEmail, $toName, $subject, $message, $gmailUser, $gmailPassword);
}

function sendViaGmailSSL($toEmail, $toName, $subject, $message, $gmailUser, $gmailPassword) {
    $smtpHost = 'ssl://smtp.gmail.com';
    $smtpPort = 465;
    
    // Connect to Gmail SMTP via SSL
    $socket = @fsockopen($smtpHost, $smtpPort, $errno, $errstr, 10);
    if (!$socket) {
        error_log("SSL SMTP Connection failed: $errstr ($errno)");
        return false;
    }
    
    // Read greeting
    $response = fgets($socket, 512);
    
    // Send EHLO
    fwrite($socket, "EHLO " . $_SERVER['HTTP_HOST'] . "\r\n");
    fgets($socket, 512);
    
    // Authenticate
    fwrite($socket, "AUTH LOGIN\r\n");
    fgets($socket, 512);
    fwrite($socket, base64_encode($gmailUser) . "\r\n");
    fgets($socket, 512);
    fwrite($socket, base64_encode($gmailPassword) . "\r\n");
    $auth = fgets($socket, 512);
    
    if (substr($auth, 0, 3) != '235') {
        fclose($socket);
        error_log("SMTP Auth failed: " . trim($auth));
        return false;
    }
    
    // Set sender
    fwrite($socket, "MAIL FROM: <$gmailUser>\r\n");
    fgets($socket, 512);
    
    // Set recipient
    fwrite($socket, "RCPT TO: <$toEmail>\r\n");
    fgets($socket, 512);
    
    // Send data
    fwrite($socket, "DATA\r\n");
    fgets($socket, 512);
    
    // Send email headers
    fwrite($socket, "To: $toName <$toEmail>\r\n");
    fwrite($socket, "Subject: $subject\r\n");
    fwrite($socket, "From: Elementary Grading System <$gmailUser>\r\n");
    fwrite($socket, "Reply-To: $gmailUser\r\n");
    fwrite($socket, "MIME-Version: 1.0\r\n");
    fwrite($socket, "Content-Type: text/html; charset=UTF-8\r\n");
    fwrite($socket, "\r\n");
    
    // Send email body
    fwrite($socket, $message);
    fwrite($socket, "\r\n.\r\n");
    fgets($socket, 512);
    
    // Close connection
    fwrite($socket, "QUIT\r\n");
    fclose($socket);
    
    return true;
}
?>
