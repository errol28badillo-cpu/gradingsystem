<?php
/**
 * Gmail Setup Guide for Password Reset
 */

require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gmail Setup Guide - <?php echo SITE_NAME; ?></title>
    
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
        
        .step-number {
            background: #4e73df;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 15px;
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
            Gmail Setup Guide for Password Reset
        </h1>
        
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            This guide will help you configure Gmail to send password reset emails from your Elementary Grading System.
        </div>
        
        <h3 class="mb-3">Step-by-Step Setup</h3>
        
        <!-- Step 1 -->
        <div class="step-card">
            <div class="d-flex align-items-start">
                <div class="step-number">1</div>
                <div>
                    <h5>Enable 2-Factor Authentication</h5>
                    <p>Go to your Google Account settings and enable 2-Factor Authentication:</p>
                    <ol>
                        <li>Visit <a href="https://myaccount.google.com/security" target="_blank">Google Account Security</a></li>
                        <li>Scroll down to "Signing in to Google"</li>
                        <li>Click on "2-Step Verification"</li>
                        <li>Follow the setup process</li>
                    </ol>
                </div>
            </div>
        </div>
        
        <!-- Step 2 -->
        <div class="step-card">
            <div class="d-flex align-items-start">
                <div class="step-number">2</div>
                <div>
                    <h5>Create App Password</h5>
                    <p>Generate an App Password for your application:</p>
                    <ol>
                        <li>Go to <a href="https://myaccount.google.com/apppasswords" target="_blank">App Passwords</a></li>
                        <li>Select "Mail" for the app</li>
                        <li>Select "Other (Custom name)" and enter "Elementary Grading System"</li>
                        <li>Click "Generate"</li>
                        <li><strong>Copy the 16-character password</strong> (you won't see it again)</li>
                    </ol>
                    
                    <div class="warning-box">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Important:</strong> This is NOT your regular Gmail password. It's a special 16-character app password.
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Step 3 -->
        <div class="step-card">
            <div class="d-flex align-items-start">
                <div class="step-number">3</div>
                <div>
                    <h5>Install PHPMailer</h5>
                    <p>Download PHPMailer using Composer:</p>
                    
                    <div class="code-block">
                        composer require phpmailer/phpmailer
                    </div>
                    
                    <p>Or download manually from <a href="https://github.com/PHPMailer/PHPMailer" target="_blank">GitHub</a></p>
                </div>
            </div>
        </div>
        
        <!-- Step 4 -->
        <div class="step-card">
            <div class="d-flex align-items-start">
                <div class="step-number">4</div>
                <div>
                    <h5>Configure Email Settings</h5>
                    <p>Edit the <code>includes/phpmailer_config.php</code> file:</p>
                    
                    <div class="code-block">
// Replace these lines in phpmailer_config.php:
$mail->Username   = 'your-gmail-address@gmail.com';  // Your Gmail
$mail->Password   = 'your-app-password';             // 16-char App Password
$mail->setFrom('your-gmail-address@gmail.com', 'Elementary Grading System');
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Step 5 -->
        <div class="step-card">
            <div class="d-flex align-items-start">
                <div class="step-number">5</div>
                <div>
                    <h5>Update Forgot Password Script</h5>
                    <p>Modify <code>modules/auth/forgot-password.php</code> to use PHPMailer:</p>
                    
                    <div class="code-block">
// Replace the mail() function call with:
require_once '../../includes/phpmailer_config.php';

if (sendPasswordResetEmail($email, $user['fullname'], $resetCode)) {
    $success = 'Password reset code has been sent to your email.';
} else {
    $error = 'Failed to send email. Please check your Gmail configuration.';
}
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Alternative Option -->
        <div class="step-card">
            <div class="d-flex align-items-start">
                <div class="step-number">6</div>
                <div>
                    <h5>Alternative: Use Built-in PHP Mail</h5>
                    <p>If you can't use PHPMailer, you can use the built-in PHP mail() function:</p>
                    
                    <div class="warning-box">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Note:</strong> This requires proper SMTP configuration in your php.ini file and may not work on all systems.
                    </div>
                    
                    <div class="code-block">
// Configure in php.ini:
SMTP=smtp.gmail.com
smtp_port=587
sendmail_from = your-gmail-address@gmail.com
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Test Section -->
        <div class="success-box">
            <h5><i class="fas fa-check-circle me-2"></i>Test Your Configuration</h5>
            <p>After setup, test the forgot password feature:</p>
            <ol>
                <li>Go to the login page</li>
                <li>Click "Forgot Password?"</li>
                <li>Enter an email address that exists in your database</li>
                <li>Check if you receive the reset code email</li>
                <li>Verify the code works in the reset page</li>
            </ol>
        </div>
        
        <!-- Troubleshooting -->
        <div class="step-card">
            <h5><i class="fas fa-tools me-2"></i>Troubleshooting</h5>
            
            <div class="mb-3">
                <strong>Common Issues:</strong>
                <ul>
                    <li><strong>"SMTP Error":</strong> Check Gmail credentials and app password</li>
                    <li><strong>"Connection timed out":</strong> Check firewall and internet connection</li>
                    <li><strong>"Email not received":</strong> Check spam/junk folder</li>
                    <li><strong>"App password not working":</strong> Generate a new app password</li>
                </ul>
            </div>
            
            <div class="mb-3">
                <strong>Debug Mode:</strong>
                <p>Add this to your PHP script for debugging:</p>
                <div class="code-block">
$mail->SMTPDebug = SMTP::DEBUG_SERVER;
$mail->Debugoutput = function($str, $level) {
    error_log("SMTP Debug $level: $str");
};
                </div>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <a href="modules/auth/login.php" class="btn btn-primary">
                <i class="fas fa-arrow-left me-2"></i>Back to Login
            </a>
        </div>
    </div>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
