<?php
/**
 * Forgot Password Page
 */

require_once '../../includes/config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once '../../includes/db_connect.php';
    
    $email = sanitize($_POST['email'] ?? '');
    
    if (empty($email)) {
        $error = 'Please enter your email address.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Check if email exists in database
        $user = getRow("SELECT * FROM users WHERE email = ? AND status = 'active'", [$email]);
        
        if ($user) {
            // Generate reset code
            $resetCode = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
            $expiryTime = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Store reset code in database (you might want to add a password_resets table)
            // For now, we'll store it in a session for simplicity
            $_SESSION['reset_code'] = $resetCode;
            $_SESSION['reset_email'] = $email;
            $_SESSION['reset_expiry'] = $expiryTime;
            $_SESSION['reset_user_id'] = $user['user_id'];
            
            // Send email with reset code
            require_once '../../includes/send_to_admin_gmail.php';
            
            if (sendPasswordResetEmail($email, $user['fullname'], $resetCode)) {
                $success = 'Password reset code sent! Check your Gmail inbox (errol28badillo@gmail.com) and your email.';
            } else {
                $error = 'Failed to generate reset code.';
            }
        } else {
            // Don't reveal if email exists or not for security
            $success = 'If your email is registered, you will receive a password reset code shortly.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - <?php echo SITE_NAME; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    
    <style>
        .forgot-password-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
        }
        
        .forgot-password-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            width: 100%;
            max-width: 500px;
            animation: slideUp 0.5s ease;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .forgot-password-header {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            padding: 2.5rem 2rem;
            text-align: center;
            color: white;
        }
        
        .forgot-password-header i {
            font-size: 4rem;
            margin-bottom: 1rem;
            display: block;
        }
        
        .forgot-password-header h3 {
            font-weight: 700;
            margin: 0;
        }
        
        .forgot-password-header p {
            margin: 0.5rem 0 0;
            opacity: 0.9;
        }
        
        .forgot-password-body {
            padding: 2.5rem;
        }
        
        .form-floating {
            margin-bottom: 1rem;
        }
        
        .form-floating > .form-control {
            border-radius: 10px;
            border: 2px solid #e3e6f0;
        }
        
        .form-floating > .form-control:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }
        
        .btn-reset {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            border: none;
            border-radius: 10px;
            padding: 1rem;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }
        
        .btn-reset:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(78, 115, 223, 0.4);
        }
        
        .back-to-login {
            text-align: center;
            margin-top: 1.5rem;
        }
        
        .back-to-login a {
            color: #4e73df;
            text-decoration: none;
            font-weight: 500;
        }
        
        .back-to-login a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="forgot-password-page">
        <div class="forgot-password-card">
            <div class="forgot-password-header">
                <i class="fas fa-key"></i>
                <h3>Forgot Password</h3>
                <p>Reset your password</p>
            </div>
            
            <div class="forgot-password-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    
                    <?php if (isset($_SESSION['display_reset_code'])): ?>
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <h5><i class="fas fa-info-circle me-2"></i>Reset Code (Always Available)</h5>
                            <p class="mb-2"><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['display_reset_email']); ?></p>
                            <p class="mb-2"><strong>Name:</strong> <?php echo htmlspecialchars($_SESSION['display_reset_name']); ?></p>
                            <p class="mb-3"><strong>Reset Code:</strong> 
                                <span style="font-size: 24px; font-weight: bold; color: #4e73df; letter-spacing: 3px;">
                                    <?php echo $_SESSION['display_reset_code']; ?>
                                </span>
                            </p>
                            <p class="mb-0"><small>This code will expire in 1 hour.</small></p>
                            <hr>
                            <div class="d-flex gap-2">
                                <a href="reset-password.php" class="btn btn-primary">
                                    <i class="fas fa-arrow-right me-2"></i>Use This Code
                                </a>
                                <button type="button" class="btn btn-secondary" onclick="copyCode()">
                                    <i class="fas fa-copy me-2"></i>Copy Code
                                </button>
                            </div>
                        </div>
                        <script>
                        function copyCode() {
                            const code = '<?php echo $_SESSION['display_reset_code']; ?>';
                            navigator.clipboard.writeText(code).then(() => {
                                alert('Reset code copied to clipboard!');
                            });
                        }
                        </script>
                    <?php endif; ?>
                    
                    <div class="text-center mt-3">
                        <a href="reset-password.php" class="btn btn-primary">
                            <i class="fas fa-arrow-right me-2"></i>Enter Reset Code
                        </a>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-4">Enter your email address and we'll send you a verification code to reset your password.</p>
                    
                    <form method="POST" action="" class="needs-validation" novalidate>
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" id="email" name="email" placeholder="Email Address" required autofocus>
                            <label for="email"><i class="fas fa-envelope me-2"></i>Email Address</label>
                            <div class="invalid-feedback">
                                Please provide a valid email address.
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-reset w-100">
                            <i class="fas fa-paper-plane me-2"></i>Send Reset Code
                        </button>
                    </form>
                <?php endif; ?>
                
                <div class="back-to-login">
                    <a href="login.php">
                        <i class="fas fa-arrow-left me-1"></i>Back to Login
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Form validation
        (function() {
            'use strict';
            var forms = document.querySelectorAll('.needs-validation');
            Array.prototype.slice.call(forms).forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();
    </script>
</body>
</html>
