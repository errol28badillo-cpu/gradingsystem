<?php
/**
 * Test Gmail Credentials
 */

// Import PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader
require_once __DIR__ . '/vendor/autoload.php';

echo "<h1>Gmail Credentials Test</h1>";

// Test with current credentials
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'errol28badillo@gmail.com';
    $mail->Password = 'ygnb wvnk utbm balw';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->setFrom('errol28badillo@gmail.com', 'Test');
    $mail->addAddress('errol28badillo@gmail.com', 'Test User');
    $mail->isHTML(true);
    $mail->Subject = 'Gmail SMTP Test';
    $mail->Body = "This is a test email to verify Gmail credentials.";
    
    echo "<h3>Testing current credentials...</h3>";
    
    if ($mail->send()) {
        echo "<p style='color: green;'>✅ SUCCESS: Gmail credentials are working!</p>";
    } else {
        echo "<p style='color: red;'>❌ FAILED: " . $mail->ErrorInfo . "</p>";
        echo "<h3>Troubleshooting:</h3>";
        echo "<ol>";
        echo "<li>Make sure you have 2-Factor authentication enabled on your Gmail account</li>";
        echo "<li>Generate a new App Password at: <a href='https://myaccount.google.com/apppasswords' target='_blank'>https://myaccount.google.com/apppasswords</a></li>";
        echo "<li>Select 'Mail' app and 'Other (Custom name)'</li>";
        echo "<li>Use the generated 16-character password (not your regular Gmail password)</li>";
        echo "<li>Make sure 'Less secure app access' is enabled in Gmail settings</li>";
        echo "</ol>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ EXCEPTION: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h3>Current Configuration:</h3>";
echo "<p><strong>Username:</strong> errol28badillo@gmail.com</p>";
echo "<p><strong>Password:</strong> ygnb wvnk utbm balw</p>";
echo "<p><strong>Host:</strong> smtp.gmail.com:587</p>";
echo "<p><strong>Encryption:</strong> STARTTLS</p>";

echo "<p><a href='forgot-password.php'>← Back to Forgot Password</a></p>";
?>
