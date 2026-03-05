<?php
$email = isset($_GET['email']) ? $_GET['email'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Your Email - PhilStar Autoworks</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI', Arial, sans-serif; }
        body { background: linear-gradient(135deg, #2c3e50, #3498db); display:flex; align-items:center; justify-content:center; min-height:100vh; }
        .container { background:white; padding:40px; border-radius:10px; box-shadow:0 10px 30px rgba(0,0,0,0.2); width:450px; text-align:center; }
        .container i { font-size:64px; color:#27ae60; margin-bottom:20px; }
        .container h2 { color:#2c3e50; margin-bottom:15px; }
        .container p { color:#7f8c8d; margin-bottom:25px; line-height:1.6; }
        .btn { display:inline-block; padding:12px 30px; background:#3498db; color:white; text-decoration:none; border-radius:5px; font-weight:600; margin-top:10px; }
        .btn:hover { background:#2980b9; }
        .back-link { display:block; margin-top:20px; color:#7f8c8d; text-decoration:none; }
    </style>
</head>
<body>
    <div class="container">
        <i class="fas fa-envelope-open-text"></i>
        <h2>Check Your Email</h2>
        <p>We've sent a 6‑digit verification code to:</p>
        <p style="font-weight:600; color:#2c3e50;"><?= htmlspecialchars($email) ?></p>
        <p>Please enter the code on the verification page to complete your login.</p>
        <a href="verify_code.php?email=<?= urlencode($email) ?>" class="btn"><i class="fas fa-arrow-right"></i> Go to Verification</a>
        <a href="login.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Login</a>
    </div>
</body>
</html>