<?php
/**
 * XAMPP Mail Configuration Guide
 */

require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XAMPP Mail Setup - <?php echo SITE_NAME; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .setup-guide {
            max-width: 800px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .step-card {
            border: 1px solid #e3e6f0;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            background: #f8f9fa;
        }
        
        .code-block {
            background: #2d3748;
            color: #e2e8f0;
            padding: 15px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            margin: 10px 0;
        }
        
        .warning-box {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
        }
        
        .success-box {
            background: #d1f2eb;
            border: 1px solid #00b894;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="setup-guide">
        <h1 class="text-center mb-4">
            <i class="fas fa-envelope text-primary"></i>
            XAMPP Mail Configuration Guide
        </h1>
        
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            This guide will help you configure XAMPP to send emails for password reset functionality.
        </div>
        
        <h3 class="mb-3">Step-by-Step Setup</h3>
        
        <!-- Step 1 -->
        <div class="step-card">
            <h5><i class="fas fa-cog me-2"></i>Step 1: Locate php.ini File</h5>
            <p>Find your XAMPP php.ini file:</p>
            <ul>
                <li><strong>Windows:</strong> <code>C:\xampp\php\php.ini</code></li>
                <li>Or use XAMPP Control Panel → Apache → Config → php.ini</li>
            </ul>
        </div>
        
        <!-- Step 2 -->
        <div class="step-card">
            <h5><i class="fas fa-edit me-2"></i>Step 2: Configure SMTP Settings</h5>
            <p>Find and modify these lines in php.ini (use Ctrl+F to search):</p>
            
            <div class="code-block">
[mail function]
; For Win32 only.
SMTP = smtp.gmail.com
smtp_port = 587
sendmail_from = errol28badillo@gmail.com

; For Unix only.  You may supply arguments as well (default: "sendmail -t -i").
;sendmail_path = "\"C:\xampp\sendmail\sendmail.exe\" -t"
            </div>
            
            <div class="warning-box">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Important:</strong> Remove the semicolon (;) at the beginning of each line to uncomment them.
            </div>
        </div>
        
        <!-- Step 3 -->
        <div class="step-card">
            <h5><i class="fas fa-save me-2"></i>Step 3: Save and Restart Apache</h5>
            <ol>
                <li>Save the php.ini file</li>
                <li>Go to XAMPP Control Panel</li>
                <li>Stop Apache service</li>
                <li>Start Apache service again</li>
            </ol>
        </div>
        
        <!-- Step 4 -->
        <div class="step-card">
            <h5><i class="fas fa-vial me-2"></i>Step 4: Test Email Function</h5>
            <p>Create a test file to check if email is working:</p>
            
            <div class="code-block">
&lt;?php
$to = "your-email@gmail.com";
$subject = "Test Email from XAMPP";
$message = "This is a test email from XAMPP.";
$headers = "From: errol28badillo@gmail.com";

if (mail($to, $subject, $message, $headers)) {
    echo "Email sent successfully!";
} else {
    echo "Failed to send email.";
}
?&gt;
            </div>
            
            <p>Save this as <code>test-mail.php</code> in your htdocs folder and access it via browser.</p>
        </div>
        
        <!-- Alternative Solutions -->
        <div class="step-card">
            <h5><i class="fas fa-tools me-2"></i>Alternative Solutions</h5>
            
            <h6>Option 1: Use MailHog (Recommended for Development)</h6>
            <p>MailHog captures all outgoing emails for testing:</p>
            <ul>
                <li>Download MailHog from <a href="https://github.com/mailhog/MailHog/releases" target="_blank">GitHub</a></li>
                <li>Extract and run MailHog.exe</li>
                <li>Update php.ini: <code>SMTP = localhost</code> and <code>smtp_port = 1025</code></li>
                <li>Access emails at <code>http://localhost:8025</code></li>
            </ul>
            
            <h6>Option 2: Use Sendmail</h6>
            <p>Configure XAMPP's built-in sendmail:</p>
            <ul>
                <li>Edit <code>C:\xampp\sendmail\sendmail.ini</code></li>
                <li>Configure SMTP settings there</li>
                <li>Uncomment sendmail_path in php.ini</li>
            </ul>
        </div>
        
        <!-- Troubleshooting -->
        <div class="step-card">
            <h5><i class="fas fa-exclamation-triangle me-2"></i>Troubleshooting</h5>
            
            <div class="mb-3">
                <strong>Common Issues:</strong>
                <ul>
                    <li><strong>"Connection refused":</strong> Check if Apache is restarted</li>
                    <li><strong>"Authentication failed":</strong> Use Gmail App Password (not regular password)</li>
                    <li><strong>"SSL/TLS error":</strong> Try using port 25 instead of 587</li>
                    <li><strong>"Email not received":</strong> Check spam/junk folder</li>
                </ul>
            </div>
            
            <div class="mb-3">
                <strong>Gmail App Password Setup:</strong>
                <ol>
                    <li>Enable 2-Factor Authentication on Gmail</li>
                    <li>Go to <a href="https://myaccount.google.com/apppasswords" target="_blank">App Passwords</a></li>
                    <li>Select "Mail" → "Other (Custom name)"</li>
                    <li>Enter "Elementary Grading System"</li>
                    <li>Copy the 16-character password</li>
                </ol>
            </div>
        </div>
        
        <!-- Test Section -->
        <div class="success-box">
            <h5><i class="fas fa-check-circle me-2"></i>Quick Test</h5>
            <p>After configuration, test the forgot password feature:</p>
            <ol>
                <li>Go to the login page</li>
                <li>Click "Forgot Password?"</li>
                <li>Enter a valid email address from your database</li>
                <li>Check if you receive the reset code email</li>
                <li>Verify the code works in the reset page</li>
            </ol>
        </div>
        
        <div class="text-center mt-4">
            <a href="modules/auth/login.php" class="btn btn-primary">
                <i class="fas fa-arrow-left me-2"></i>Back to Login
            </a>
            <a href="modules/auth/forgot-password.php" class="btn btn-success ms-2">
                <i class="fas fa-key me-2"></i>Test Forgot Password
            </a>
        </div>
    </div>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
