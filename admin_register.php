<?php
require_once 'backend/config.php';

// If already logged in as admin, redirect to dashboard
if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {
    header('Location: admin_dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration - PhilStar Autoworks</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #faf0dc 0%, #acbfe6 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        .register-container {
            background: white;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 15px 30px rgba(24, 41, 120, 0.2);
            width: 100%;
            max-width: 450px;
            border: 1px solid #6688cc;
        }

        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .register-header i {
            font-size: 48px;
            color: #182978;
            background: #acbfe6;
            width: 80px;
            height: 80px;
            line-height: 80px;
            border-radius: 50%;
            margin-bottom: 10px;
        }

        .register-header h2 {
            color: #182978;
            font-weight: 600;
            font-size: 24px;
        }

        .subtitle {
            text-align: center;
            color: #6688cc;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #182978;
        }

        .form-group .required {
            color: #e74c3c;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #acbfe6;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: #182978;
            box-shadow: 0 0 0 3px rgba(24, 41, 120, 0.1);
        }

        .btn {
            display: block;
            width: 100%;
            padding: 12px;
            background: #6688cc;
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 16px rgba(102, 136, 204, 0.3);
            margin-top: 10px;
        }

        .btn:hover {
            background: #182978;
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(24, 41, 120, 0.3);
        }

        .btn i {
            margin-right: 8px;
        }

        .error, .success {
            margin-top: 20px;
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .error {
            background: #fdf0f0;
            color: #c0392b;
            border-left: 4px solid #e74c3c;
        }

        .success {
            background: #f0f9f0;
            color: #27ae60;
            border-left: 4px solid #2ecc71;
        }

        .success a {
            color: #182978;
            font-weight: 600;
            text-decoration: none;
            border-bottom: 1px dashed #182978;
            transition: color 0.2s, border-bottom-color 0.2s;
        }

        .success a:hover {
            color: #6688cc;
            border-bottom-color: #6688cc;
        }

        .back-links {
            margin-top: 25px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            text-align: center;
        }

        .back-link {
            color: #6688cc;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .back-link:hover {
            color: #182978;
        }

        .back-link i {
            font-size: 12px;
        }

        /* Login prompt (mirror of register prompt on login page) */
        .login-prompt {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }
        .login-prompt span {
            color: #6688cc;
        }
        .login-prompt a {
            color: #182978;
            font-weight: 600;
            text-decoration: none;
            border-bottom: 1px dashed #182978;
            transition: color 0.2s, border-bottom-color 0.2s;
        }
        .login-prompt a:hover {
            color: #6688cc;
            border-bottom-color: #6688cc;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .register-container {
                padding: 30px 20px;
            }
            .register-header i {
                width: 70px;
                height: 70px;
                line-height: 70px;
                font-size: 42px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <i class="fas fa-user-shield"></i>
            <h2>Admin Registration</h2>
        </div>
        <p class="subtitle">Enter the secret admin code to register</p>

        <!-- admin code PHILSTAR2026 -->
        <form method="POST" action="backend/process_admin_register.php">
            <div class="form-group">
            <label>Admin Registration Code <span class="required">*</span></label>
            <input type="password" name="reg_code" class="form-control" placeholder="Enter secret code" required>
            </div>
            <div class="form-group">
                <label>Full Name <span class="required">*</span></label>
                <input type="text" name="full_name" class="form-control" placeholder="e.g., John Doe" required>
            </div>
            <div class="form-group">
                <label>Email Address <span class="required">*</span></label>
                <input type="email" name="email" class="form-control" placeholder="admin@example.com" required>
            </div>
            <div class="form-group">
                <label>Password <span class="required">*</span></label>
                <input type="password" name="password" class="form-control" placeholder="Min. 8 characters" required minlength="8">
            </div>
            <div class="form-group">
                <label>Confirm Password <span class="required">*</span></label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Re-enter password" required minlength="8">
            </div>
            <button type="submit" class="btn"><i class="fas fa-user-plus"></i> Register as Admin</button>
        </form>

        <?php if (isset($_GET['error'])): ?>
            <div class="error">
                <i class="fas fa-exclamation-circle"></i>
                <?php 
                    $error = $_GET['error'];
                    if ($error == 'code_invalid') echo 'Invalid admin registration code.';
                    elseif ($error == 'email_exists') echo 'Email already registered.';
                    elseif ($error == 'password_mismatch') echo 'Passwords do not match.';
                    elseif ($error == 'db_error') echo 'Database error. Please try again.';
                    else echo 'Registration failed.';
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['success'])): ?>
            <div class="success">
                <i class="fas fa-check-circle"></i> Registration successful! <!-- You can now <a href="login.php?role=admin">login as admin --></a>.
            </div>
        <?php endif; ?>

        <!-- Prompt for existing admins -->
        <div class="login-prompt">
            <span>Already have an admin account?</span> 
            <a href="login.php?role=admin">Login Now</a>
        </div>

        <div class="back-links">
            <a href="index.php" class="back-link"><i class="fas fa-home"></i> Back to Home</a>
        </div>
    </div>
</body>
</html>