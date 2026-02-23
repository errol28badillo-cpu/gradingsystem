<?php
/**
 * Reset Password Page
 */

require_once '../../includes/config.php';

$error = '';
$success = '';

// Check if reset session exists
if (!isset($_SESSION['reset_email']) || !isset($_SESSION['reset_code']) || !isset($_SESSION['reset_expiry'])) {
    $_SESSION['error'] = 'Password reset session expired. Please try again.';
    redirect('modules/auth/forgot-password.php');
}

// Check if reset code has expired
if (strtotime($_SESSION['reset_expiry']) < time()) {
    unset($_SESSION['reset_code'], $_SESSION['reset_email'], $_SESSION['reset_expiry'], $_SESSION['reset_user_id']);
    $_SESSION['error'] = 'Reset code has expired. Please request a new one.';
    redirect('modules/auth/forgot-password.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once '../../includes/db_connect.php';
    
    $resetCode = strtoupper(trim($_POST['reset_code'] ?? ''));
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if (empty($resetCode)) {
        $error = 'Please enter the reset code.';
    } elseif ($resetCode !== $_SESSION['reset_code']) {
        $error = 'Invalid reset code. Please check your email and try again.';
    } elseif (empty($newPassword)) {
        $error = 'Please enter a new password.';
    } elseif (strlen($newPassword) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($newPassword !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        // Update password in database
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $result = executeQuery(
            "UPDATE users SET password = ?, updated_at = NOW() WHERE user_id = ?",
            [$hashedPassword, $_SESSION['reset_user_id']]
        );
        
        if ($result) {
            // Log the password reset
            logActivity($_SESSION['reset_user_id'], 'Password Reset', 'User reset their password via email verification');
            
            // Clear reset session
            unset($_SESSION['reset_code'], $_SESSION['reset_email'], $_SESSION['reset_expiry'], $_SESSION['reset_user_id']);
            
            $_SESSION['success'] = 'Your password has been reset successfully. Please login with your new password.';
            redirect('modules/auth/login.php');
        } else {
            $error = 'Failed to reset password. Please try again or contact administrator.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - <?php echo SITE_NAME; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    
    <style>
        .reset-password-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
        }
        
        .reset-password-card {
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
        
        .reset-password-header {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            padding: 2.5rem 2rem;
            text-align: center;
            color: white;
        }
        
        .reset-password-header i {
            font-size: 4rem;
            margin-bottom: 1rem;
            display: block;
        }
        
        .reset-password-header h3 {
            font-weight: 700;
            margin: 0;
        }
        
        .reset-password-header p {
            margin: 0.5rem 0 0;
            opacity: 0.9;
        }
        
        .reset-password-body {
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
        
        .code-input {
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            letter-spacing: 3px;
            text-transform: uppercase;
        }
        
        .password-strength {
            margin-top: 0.5rem;
            font-size: 0.875rem;
        }
        
        .strength-weak { color: #dc3545; }
        .strength-medium { color: #ffc107; }
        .strength-strong { color: #28a745; }
    </style>
</head>
<body>
    <div class="reset-password-page">
        <div class="reset-password-card">
            <div class="reset-password-header">
                <i class="fas fa-lock"></i>
                <h3>Reset Password</h3>
                <p>Enter your reset code and new password</p>
            </div>
            
            <div class="reset-password-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <p class="text-muted mb-4">
                    <i class="fas fa-info-circle me-1"></i>
                    Reset code sent to: <strong><?php echo htmlspecialchars($_SESSION['reset_email']); ?></strong>
                </p>
                
                <form method="POST" action="" class="needs-validation" novalidate>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control code-input" id="reset_code" name="reset_code" 
                               placeholder="Reset Code" required maxlength="8" pattern="[A-Z0-9]{8}">
                        <label for="reset_code"><i class="fas fa-key me-2"></i>Reset Code</label>
                        <div class="invalid-feedback">
                            Please enter the 8-character reset code.
                        </div>
                    </div>
                    
                    <div class="form-floating mb-3">
                        <input type="password" class="form-control" id="new_password" name="new_password" 
                               placeholder="New Password" required minlength="6">
                        <label for="new_password"><i class="fas fa-lock me-2"></i>New Password</label>
                        <div class="invalid-feedback">
                            Password must be at least 6 characters long.
                        </div>
                        <div class="password-strength" id="passwordStrength"></div>
                    </div>
                    
                    <div class="form-floating mb-4">
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                               placeholder="Confirm Password" required minlength="6">
                        <label for="confirm_password"><i class="fas fa-lock me-2"></i>Confirm Password</label>
                        <div class="invalid-feedback">
                            Please confirm your password.
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-reset w-100">
                        <i class="fas fa-check me-2"></i>Reset Password
                    </button>
                </form>
                
                <div class="back-to-login">
                    <a href="forgot-password.php">
                        <i class="fas fa-arrow-left me-1"></i>Request New Code
                    </a>
                    <span class="mx-2">|</span>
                    <a href="login.php">
                        <i class="fas fa-sign-in-alt me-1"></i>Back to Login
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Password strength checker
        document.getElementById('new_password').addEventListener('input', function() {
            const password = this.value;
            const strengthDiv = document.getElementById('passwordStrength');
            let strength = 0;
            
            if (password.length >= 6) strength++;
            if (password.length >= 10) strength++;
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^a-zA-Z0-9]/.test(password)) strength++;
            
            if (strength <= 2) {
                strengthDiv.textContent = 'Weak password';
                strengthDiv.className = 'password-strength strength-weak';
            } else if (strength <= 3) {
                strengthDiv.textContent = 'Medium password';
                strengthDiv.className = 'password-strength strength-medium';
            } else {
                strengthDiv.textContent = 'Strong password';
                strengthDiv.className = 'password-strength strength-strong';
            }
        });
        
        // Password confirmation check
        document.getElementById('confirm_password').addEventListener('input', function() {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = this.value;
            
            if (confirmPassword && newPassword !== confirmPassword) {
                this.setCustomValidity('Passwords do not match');
            } else {
                this.setCustomValidity('');
            }
        });
        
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
