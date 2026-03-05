<?php
require_once 'backend/config.php';

$email = isset($_GET['email']) ? $_GET['email'] : '';
if (!$email) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Code - PhilStar Autoworks</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI', Arial, sans-serif; }
        body { background: linear-gradient(135deg, #2c3e50, #3498db); display:flex; align-items:center; justify-content:center; min-height:100vh; }
        .verify-container { background:white; padding:40px; border-radius:10px; box-shadow:0 10px 30px rgba(0,0,0,0.2); width:400px; text-align:center; }
        .verify-container h2 { color:#2c3e50; margin-bottom:20px; }
        .verify-container p { color:#7f8c8d; margin-bottom:30px; }
        .code-input { font-size:24px; letter-spacing:8px; text-align:center; font-weight:600; }
        .btn { display:block; width:100%; padding:12px; background:#3498db; color:white; border:none; border-radius:5px; font-size:16px; font-weight:600; cursor:pointer; transition:all 0.3s; margin-top:20px; }
        .btn:hover { background:#2980b9; }
        .btn-secondary { background:#95a5a6; margin-top:10px; }
        .btn-secondary:hover { background:#7f8c8d; }
        .error { color:#e74c3c; margin-top:15px; }
    </style>
</head>
<body>
    <div class="verify-container">
        <i class="fas fa-lock" style="font-size:48px; color:#3498db; margin-bottom:20px;"></i>
        <h2>Enter Verification Code</h2>
        <p>A 6‑digit code has been sent to <strong><?= htmlspecialchars($email) ?></strong></p>

        <form method="POST" action="backend/verify_code_process.php">
            <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">
            <div class="form-group">
                <input type="text" name="code" class="form-control code-input" placeholder="------" maxlength="6" autocomplete="off" required>
            </div>
            <button type="submit" class="btn"><i class="fas fa-check-circle"></i> Verify & Login</button>
        </form>

        <form method="POST" action="backend/send_verification_code.php" style="margin-top:10px;">
            <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">
            <input type="hidden" name="plate_number" value="<?= htmlspecialchars($_GET['plate'] ?? '') ?>">
            <button type="submit" class="btn btn-secondary"><i class="fas fa-redo"></i> Resend Code</button>
        </form>

        <a href="login.php" class="back-link" style="display:block; margin-top:20px; color:#7f8c8d; text-decoration:none;">
            <i class="fas fa-arrow-left"></i> Back to Login
        </a>

        <?php if (isset($_GET['error'])): ?>
            <div class="error">
                <i class="fas fa-exclamation-circle"></i> 
                <?php 
                    if ($_GET['error'] == 'invalid') echo 'Invalid code.';
                    elseif ($_GET['error'] == 'expired') echo 'Code expired. Request a new one.';
                    elseif ($_GET['error'] == 'used') echo 'Code already used.';
                    else echo 'Verification failed.';
                ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>