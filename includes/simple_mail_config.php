<?php
/**
 * Simple Mail Configuration for Gmail (without Composer)
 */

function sendPasswordResetEmail($toEmail, $toName, $resetCode) {
    // Gmail SMTP configuration
    $smtpHost = 'smtp.gmail.com';
    $smtpPort = 587;
    $smtpUsername = 'your-gmail-address@gmail.com';  // Replace with your Gmail
    $smtpPassword = 'your-app-password';             // Replace with your App Password
    
    // Email content
    $subject = 'Password Reset Code - Elementary Grading System';
    $fromEmail = 'your-gmail-address@gmail.com';
    $fromName = 'Elementary Grading System';
    
    // Create email headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: $fromName <$fromEmail>" . "\r\n";
    $headers .= "Reply-To: $fromEmail" . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();
    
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
    
    // Try using PHP's built-in mail function first
    if (mail($toEmail, $subject, $message, $headers)) {
        return true;
    }
    
    // If built-in mail fails, try with SMTP (requires sockets extension)
    if (function_exists('fsockopen')) {
        return sendWithSMTP($toEmail, $toName, $subject, $message, $headers, $smtpHost, $smtpPort, $smtpUsername, $smtpPassword, $fromEmail, $fromName);
    }
    
    // Last resort: try without SSL/TLS
    if (function_exists('fsockopen')) {
        return sendWithSMTPNoSSL($toEmail, $toName, $subject, $message, $headers, $smtpHost, $smtpPort, $smtpUsername, $smtpPassword, $fromEmail, $fromName);
    }
    
    return false;
}

function sendWithSMTP($toEmail, $toName, $subject, $message, $headers, $smtpHost, $smtpPort, $smtpUsername, $smtpPassword, $fromEmail, $fromName) {
    // Simple SMTP implementation
    $errno = 0;
    $errstr = '';
    
    // Connect to SMTP server
    $socket = fsockopen($smtpHost, $smtpPort, $errno, $errstr, 30);
    if (!$socket) {
        error_log("SMTP connection failed: $errstr ($errno)");
        return false;
    }
    
    // Read greeting
    fgets($socket, 512);
    
    // Send EHLO
    fwrite($socket, "EHLO " . $_SERVER['HTTP_HOST'] . "\r\n");
    fgets($socket, 512);
    
    // Start TLS
    fwrite($socket, "STARTTLS\r\n");
    fgets($socket, 512);
    
    // Enable crypto
    if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
        fclose($socket);
        return false;
    }
    
    // Send EHLO again
    fwrite($socket, "EHLO " . $_SERVER['HTTP_HOST'] . "\r\n");
    fgets($socket, 512);
    
    // Authenticate
    fwrite($socket, "AUTH LOGIN\r\n");
    fgets($socket, 512);
    fwrite($socket, base64_encode($smtpUsername) . "\r\n");
    fgets($socket, 512);
    fwrite($socket, base64_encode($smtpPassword) . "\r\n");
    $auth = fgets($socket, 512);
    
    if (substr($auth, 0, 3) != '235') {
        fclose($socket);
        return false;
    }
    
    // Set sender
    fwrite($socket, "MAIL FROM: <$fromEmail>\r\n");
    fgets($socket, 512);
    
    // Set recipient
    fwrite($socket, "RCPT TO: <$toEmail>\r\n");
    fgets($socket, 512);
    
    // Send data
    fwrite($socket, "DATA\r\n");
    fgets($socket, 512);
    
    // Send email headers and body
    fwrite($socket, "To: $toName <$toEmail>\r\n");
    fwrite($socket, "Subject: $subject\r\n");
    fwrite($socket, $headers . "\r\n");
    fwrite($socket, "\r\n");
    fwrite($socket, $message);
    fwrite($socket, "\r\n.\r\n");
    fgets($socket, 512);
    
    // Close connection
    fwrite($socket, "QUIT\r\n");
    fclose($socket);
    
    return true;
}

function sendWithSMTPNoSSL($toEmail, $toName, $subject, $message, $headers, $smtpHost, $smtpPort, $smtpUsername, $smtpPassword, $fromEmail, $fromName) {
    // Simple SMTP implementation without SSL/TLS for XAMPP
    $errno = 0;
    $errstr = '';
    
    // Connect to SMTP server on port 587 without SSL
    $socket = fsockopen($smtpHost, $smtpPort, $errno, $errstr, 30);
    if (!$socket) {
        error_log("SMTP connection failed: $errstr ($errno)");
        return false;
    }
    
    // Read greeting
    fgets($socket, 512);
    
    // Send EHLO
    fwrite($socket, "EHLO " . $_SERVER['HTTP_HOST'] . "\r\n");
    fgets($socket, 512);
    
    // Authenticate without STARTTLS
    fwrite($socket, "AUTH LOGIN\r\n");
    fgets($socket, 512);
    fwrite($socket, base64_encode($smtpUsername) . "\r\n");
    fgets($socket, 512);
    fwrite($socket, base64_encode($smtpPassword) . "\r\n");
    $auth = fgets($socket, 512);
    
    if (substr($auth, 0, 3) != '235') {
        fclose($socket);
        return false;
    }
    
    // Set sender
    fwrite($socket, "MAIL FROM: <$fromEmail>\r\n");
    fgets($socket, 512);
    
    // Set recipient
    fwrite($socket, "RCPT TO: <$toEmail>\r\n");
    fgets($socket, 512);
    
    // Send data
    fwrite($socket, "DATA\r\n");
    fgets($socket, 512);
    
    // Send email headers and body
    fwrite($socket, "To: $toName <$toEmail>\r\n");
    fwrite($socket, "Subject: $subject\r\n");
    fwrite($socket, $headers . "\r\n");
    fwrite($socket, "\r\n");
    fwrite($socket, $message);
    fwrite($socket, "\r\n.\r\n");
    fgets($socket, 512);
    
    // Close connection
    fwrite($socket, "QUIT\r\n");
    fclose($socket);
    
    return true;
}
?>
