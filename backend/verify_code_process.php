<?php
require_once 'config.php';

$email = mysqli_real_escape_string($conn, $_POST['email']);
$code = mysqli_real_escape_string($conn, $_POST['code']);

// Get phone from email
$user_res = mysqli_query($conn, "SELECT user_id, full_name, phone FROM users WHERE email = '$email'");
if (mysqli_num_rows($user_res) == 0) {
    header('Location: ../verify_code.php?email=' . urlencode($email) . '&error=invalid');
    exit;
}
$user = mysqli_fetch_assoc($user_res);
$phone = $user['phone'];
$user_id = $user['user_id'];
$full_name = $user['full_name'];

// Find valid, unused, non-expired code for this phone
$sql = "SELECT * FROM verification_codes 
        WHERE phone = '$phone' 
        AND code = '$code' 
        AND used = 0 
        AND expires_at > NOW() 
        ORDER BY created_at DESC LIMIT 1";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    header('Location: ../verify_code.php?email=' . urlencode($email) . '&error=invalid');
    exit;
}

$code_row = mysqli_fetch_assoc($result);

// Mark code as used
mysqli_query($conn, "UPDATE verification_codes SET used = 1 WHERE code_id = " . $code_row['code_id']);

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