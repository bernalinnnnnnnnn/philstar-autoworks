<?php
require_once 'config.php';

$email = mysqli_real_escape_string($conn, $_POST['email']);
$plate = mysqli_real_escape_string($conn, $_POST['plate_number']);

// Verify that a customer exists with this email and plate
$sql = "SELECT u.user_id, u.full_name 
        FROM users u
        JOIN customers c ON u.user_id = c.user_id
        JOIN vehicles v ON c.customer_id = v.customer_id
        WHERE u.email = '$email' AND v.plate_number = '$plate' AND u.role = 'customer'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    header('Location: ../login.php?error=not_found&role=customer');
    exit;
}

$user = mysqli_fetch_assoc($result);
$user_id = $user['user_id'];
$full_name = $user['full_name'];

// Get customer_id
$cust_res = mysqli_query($conn, "SELECT customer_id FROM customers WHERE user_id = $user_id");
$cust = mysqli_fetch_assoc($cust_res);
$customer_id = $cust['customer_id'];

// Set session
$_SESSION['user_id'] = $user_id;
$_SESSION['user_name'] = $full_name;
$_SESSION['role'] = 'customer';
$_SESSION['customer_id'] = $customer_id;

// Redirect to customer dashboard
header('Location: ../customer_dashboard.php');
exit;
?>