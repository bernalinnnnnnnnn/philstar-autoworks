<?php require_once 'backend/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PhilStar Autoworks</title>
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

        .login-container {
            background: white;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 15px 30px rgba(24, 41, 120, 0.2);
            width: 100%;
            max-width: 450px;
            border: 1px solid #6688cc;
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header i {
            font-size: 48px;
            color: #182978;
            background: #acbfe6;
            width: 80px;
            height: 80px;
            line-height: 80px;
            border-radius: 50%;
            margin-bottom: 10px;
        }

        .login-header h2 {
            color: #182978;
            font-weight: 600;
            font-size: 24px;
        }

        /* Role Selector */
        .role-selector {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            justify-content: center;
        }

        .role-btn {
            padding: 10px 30px;
            border: 2px solid #acbfe6;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            color: #182978;
            background: white;
            flex: 1;
            text-align: center;
        }

        .role-btn.active {
            background: #182978;
            color: white;
            border-color: #182978;
        }

        .role-btn:hover:not(.active) {
            background: #acbfe6;
        }

        /* Forms */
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
        }

        .btn:hover {
            background: #182978;
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(24, 41, 120, 0.3);
        }

        .error {
            color: #e74c3c;
            margin-top: 15px;
            text-align: center;
            font-size: 14px;
            background: #fdf0f0;
            padding: 10px;
            border-radius: 8px;
            border-left: 4px solid #e74c3c;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #6688cc;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: #182978;
        }

        .admin-fields, .customer-fields {
            display: none;
        }

        .admin-fields.active, .customer-fields.active {
            display: block;
        }

        .info-text {
            font-size: 14px;
            color: #6688cc;
            margin-top: 5px;
        }

        /* New registration prompt */
        .register-prompt {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }
        .register-prompt span {
            color: #6688cc;
        }
        .register-prompt a {
            color: #182978;
            font-weight: 600;
            text-decoration: none;
            border-bottom: 1px dashed #182978;
            transition: color 0.2s, border-bottom-color 0.2s;
        }
        .register-prompt a:hover {
            color: #6688cc;
            border-bottom-color: #6688cc;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .login-container {
                padding: 30px 20px;
            }
            .role-selector {
                flex-direction: column;
                gap: 10px;
            }
            .role-btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <i class="fas fa-car"></i>
            <h2>Philstar Autoworks</h2>
        </div>

        <!-- Role Selection -->
        <div class="role-selector">
            <div id="role-customer" class="role-btn active" onclick="setRole('customer')">Customer</div>
            <div id="role-admin" class="role-btn" onclick="setRole('admin')">Admin</div>
        </div>

        <!-- CUSTOMER LOGIN – EMAIL + PLATE -->
        <div id="customer-fields" class="customer-fields active">
            <form method="POST" action="backend/login_customer.php">
                <div class="form-group">
                    <label>Email Address <span class="required">*</span></label>
                    <input type="email" name="email" class="form-control" placeholder="juan@example.com" required>
                </div>
                <div class="form-group">
                    <label>Plate Number <span class="required">*</span></label>
                    <input type="text" name="plate_number" class="form-control" placeholder="ABC 123" required>
                </div>
                <button type="submit" class="btn"><i class="fas fa-sign-in-alt"></i> Customer Login</button>
            </form>
        </div>

        <!-- ADMIN LOGIN – EMAIL + PASSWORD + REGISTER LINK -->
        <div id="admin-fields" class="admin-fields">
            <form method="POST" action="backend/login_process.php">
                <div class="form-group">
                    <label>Email <span class="required">*</span></label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Password <span class="required">*</span></label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn"><i class="fas fa-sign-in-alt"></i> Admin Login</button>
            </form>
            <!-- New registration prompt -->
            <div class="register-prompt">
                <span>No admin account yet?</span> 
                <a href="admin_register.php">Register Now</a>
            </div>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="error">
                <i class="fas fa-exclamation-circle"></i> 
                <?php 
                    if ($_GET['error'] == 'not_found') echo 'No account found with that email and plate number.';
                    else echo 'Login failed. Please try again.';
                ?>
            </div>
        <?php endif; ?>

        <a href="index.php" class="back-link"><i class="fas fa-home"></i> Back to Home</a>
    </div>

    <script>
        function setRole(role) {
            document.getElementById('role-customer').classList.remove('active');
            document.getElementById('role-admin').classList.remove('active');
            document.getElementById('role-' + role).classList.add('active');

            document.getElementById('customer-fields').classList.remove('active');
            document.getElementById('admin-fields').classList.remove('active');
            document.getElementById(role + '-fields').classList.add('active');
        }

        // Preserve role from URL parameter
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('role') === 'admin') {
            setRole('admin');
        } else {
            setRole('customer');
        }
    </script>
</body>
</html>