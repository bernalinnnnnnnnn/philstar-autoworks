<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin_register.php');
    exit;
}

$reg_code      = mysqli_real_escape_string($conn, $_POST['reg_code']);
$full_name     = mysqli_real_escape_string($conn, $_POST['full_name']);
$email         = mysqli_real_escape_string($conn, $_POST['email']);
$password      = $_POST['password'];
$confirm       = $_POST['confirm_password'];

// 1. Verify registration code
$code_query = mysqli_query($conn, "SELECT setting_value FROM settings WHERE setting_key = 'admin_registration_code'");
$code_row = mysqli_fetch_assoc($code_query);
$valid_code = $code_row['setting_value'] ?? 'PHILSTAR2024';

if ($reg_code !== $valid_code) {
    header('Location: ../admin_register.php?error=code_invalid');
    exit;
}

// 2. Check password match
if ($password !== $confirm) {
    header('Location: ../admin_register.php?error=password_mismatch');
    exit;
}

// 3. Check if email already exists
$check = mysqli_query($conn, "SELECT user_id FROM users WHERE email = '$email'");
if (mysqli_num_rows($check) > 0) {
    header('Location: ../admin_register.php?error=email_exists');
    exit;
}

// 4. Hash password and insert
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$role = 'admin';

$sql = "INSERT INTO users (email, password, full_name, role) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'ssss', $email, $hashed_password, $full_name, $role);

if (mysqli_stmt_execute($stmt)) {
    header('Location: ../admin_register.php?success=1');
} else {
    header('Location: ../admin_register.php?error=db_error');
}
exit;
?>