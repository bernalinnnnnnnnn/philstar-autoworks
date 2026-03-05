<?php
require_once 'config.php';
require_once 'admin_check.php';
require_once 'log_activity.php'; // Include the logging function

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

// Sanitize inputs
$full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$phone = mysqli_real_escape_string($conn, $_POST['phone']);
$address = mysqli_real_escape_string($conn, $_POST['address']);

// Optional vehicle fields
$plate_number = mysqli_real_escape_string($conn, $_POST['plate_number'] ?? '');
$brand = mysqli_real_escape_string($conn, $_POST['brand'] ?? '');
$model = mysqli_real_escape_string($conn, $_POST['model'] ?? '');
$year = intval($_POST['year'] ?? 0);
$chassis_number = mysqli_real_escape_string($conn, $_POST['chassis_number'] ?? '');
$odometer = intval($_POST['odometer'] ?? 0);

mysqli_begin_transaction($conn);

try {
    // Check if email already exists
    $check = mysqli_query($conn, "SELECT user_id FROM users WHERE email = '$email'");
    if (mysqli_num_rows($check) > 0) {
        throw new Exception('Email already registered');
    }

    // Create user
    $password = password_hash('customer123', PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($conn, "INSERT INTO users (email, password, full_name, phone, role) VALUES (?, ?, ?, ?, 'customer')");
    mysqli_stmt_bind_param($stmt, 'ssss', $email, $password, $full_name, $phone);
    mysqli_stmt_execute($stmt);
    $user_id = mysqli_insert_id($conn);

    // Create customer
    mysqli_query($conn, "INSERT INTO customers (user_id, address) VALUES ($user_id, '$address')");
    $customer_id = mysqli_insert_id($conn);

    // Add vehicle if plate number provided
    if (!empty($plate_number)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO vehicles (customer_id, plate_number, brand, model, year, chassis_number, odometer) VALUES (?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'isssisi', $customer_id, $plate_number, $brand, $model, $year, $chassis_number, $odometer);
        mysqli_stmt_execute($stmt);
    }

    mysqli_commit($conn);

    // ----- LOG ACTIVITY using the function from log_activity.php -----
    $admin_id = $_SESSION['user_id'];
    $admin_name = $_SESSION['user_name'];
    $action = "Added customer";
    $details = "Customer: $full_name, Email: $email";
    logActivity($admin_id, $admin_name, $action, $details);

    echo json_encode(['success' => true, 'message' => 'Customer added successfully']);
} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>