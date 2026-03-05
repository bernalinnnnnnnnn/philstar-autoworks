<?php
require_once 'config.php';

$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = $_POST['password'];

// Only admin login here
$sql = "SELECT * FROM users WHERE email = ? AND role = 'admin'";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['user_name'] = $user['full_name'];
    $_SESSION['role'] = 'admin';
    header('Location: ../admin_dashboard.php');
} else {
    header('Location: ../login.php?error=invalid&role=admin');
}
exit;
?>