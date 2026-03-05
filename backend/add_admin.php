<?php
require_once 'config.php';
require_once 'admin_check.php';
require_once 'log_activity.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = $_POST['password'];

// (Optional) you can add password strength checks here

$check = mysqli_query($conn, "SELECT user_id FROM users WHERE email = '$email'");
if (mysqli_num_rows($check) > 0) {
    echo json_encode(['success' => false, 'message' => 'Email already exists']);
    exit;
}

$hashed = password_hash($password, PASSWORD_DEFAULT);
$sql = "INSERT INTO users (email, password, full_name, role) VALUES (?, ?, ?, 'admin')";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'sss', $email, $hashed, $full_name);

if (mysqli_stmt_execute($stmt)) {
    // ----- LOG ACTIVITY using shared function -----
    $admin_id = $_SESSION['user_id'];
    $admin_name = $_SESSION['user_name'];
    $action = "Admin Added";
    $details = "Added new admin: $full_name";
    logActivity($admin_id, $admin_name, $action, $details);

    echo json_encode(['success' => true, 'message' => 'Admin created successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>