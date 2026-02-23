<?php
/**
 * Working Gmail Configuration - Direct SMTP Connection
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
    
    // Send using direct SMTP connection
    return sendDirectGmailSMTP($toEmail, $toName, $subject, $message, $gmailUser, $gmailPassword);
}

function sendDirectGmailSMTP($toEmail, $toName, $subject, $message, $gmailUser, $gmailPassword) {
    $smtpHost = 'smtp.gmail.com';
    $smtpPort = 465;
    
    // Connect to Gmail SMTP via SSL
    $context = stream_context_create([
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        ]
    ]);
    
    $socket = stream_socket_client(
        "ssl://$smtpHost:$smtpPort",
        $errno,
        $errstr,
        30,
        STREAM_CLIENT_CONNECT,
        $context
    );
    
    if (!$socket) {
        error_log("SSL Connection failed: $errstr ($errno)");
        return false;
    }
    
    error_log("Connected to Gmail SMTP successfully");
    
    // Read greeting
    $response = fgets($socket, 512);
    error_log("Greeting: " . trim($response));
    
    // Send EHLO
    fwrite($socket, "EHLO " . $_SERVER['HTTP_HOST'] . "\r\n");
    $ehloResponse = fgets($socket, 512);
    error_log("EHLO Response: " . trim($ehloResponse));
    
    // Authenticate
    fwrite($socket, "AUTH LOGIN\r\n");
    $authResponse = fgets($socket, 512);
    error_log("AUTH Response: " . trim($authResponse));
    
    fwrite($socket, base64_encode($gmailUser) . "\r\n");
    $userResponse = fgets($socket, 512);
    error_log("User Response: " . trim($userResponse));
    
    fwrite($socket, base64_encode($gmailPassword) . "\r\n");
    $passResponse = fgets($socket, 512);
    error_log("Pass Response: " . trim($passResponse));
    
    if (substr($passResponse, 0, 3) != '235') {
        fclose($socket);
        error_log("SMTP Auth failed: " . trim($passResponse));
        return false;
    }
    
    error_log("SMTP Authentication successful");
    
    // Set sender
    fwrite($socket, "MAIL FROM: <$gmailUser>\r\n");
    $fromResponse = fgets($socket, 512);
    error_log("FROM Response: " . trim($fromResponse));
    
    // Set recipient
    fwrite($socket, "RCPT TO: <$toEmail>\r\n");
    $toResponse = fgets($socket, 512);
    error_log("TO Response: " . trim($toResponse));
    
    // Send data
    fwrite($socket, "DATA\r\n");
    $dataResponse = fgets($socket, 512);
    error_log("DATA Response: " . trim($dataResponse));
    
    // Send email headers and body
    fwrite($socket, "To: $toName <$toEmail>\r\n");
    fwrite($socket, "Subject: $subject\r\n");
    fwrite($socket, "From: Elementary Grading System <$gmailUser>\r\n");
    fwrite($socket, "MIME-Version: 1.0\r\n");
    fwrite($socket, "Content-Type: text/html; charset=UTF-8\r\n");
    fwrite($socket, "\r\n");
    fwrite($socket, $message);
    fwrite($socket, "\r\n.\r\n");
    $finalResponse = fgets($socket, 512);
    error_log("Final Response: " . trim($finalResponse));
    
    // Close connection
    fwrite($socket, "QUIT\r\n");
    fclose($socket);
    
    error_log("Email sent successfully to $toEmail");
    return true;
}
?>
