<?php
require_once 'config.php';
require_once 'mail_helper.php'; // <-- NEW

$phone = mysqli_real_escape_string($conn, $_POST['phone']);
$plate = mysqli_real_escape_string($conn, $_POST['plate_number']);

// Verify customer exists with this phone and plate
$sql = "SELECT u.user_id, u.full_name, u.email, u.phone
        FROM users u
        JOIN customers c ON u.user_id = c.user_id
        JOIN vehicles v ON c.customer_id = v.customer_id
        WHERE u.phone = '$phone' AND v.plate_number = '$plate'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    header('Location: ../login.php?error=not_found&role=customer');
    exit;
}

$user = mysqli_fetch_assoc($result);
$user_id = $user['user_id'];
$full_name = $user['full_name'];
$email = $user['email'];
$phone = $user['phone'];

// Generate 6-digit numeric code
$code = sprintf("%06d", mt_rand(0, 999999));

// Set expiration (10 minutes)
$expires = date('Y-m-d H:i:s', strtotime('+10 minutes'));

// Delete any previous unused codes for this phone
mysqli_query($conn, "DELETE FROM verification_codes WHERE phone = '$phone' AND used = 0");

// Insert new code
$stmt = mysqli_prepare($conn, "INSERT INTO verification_codes (phone, code, expires_at) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, 'sss', $phone, $code, $expires);
mysqli_stmt_execute($stmt);

// ----- SEND CODE VIA EMAIL -----
$subject = "Philstar Autoworks – Your Verification Code";
$body = "
    <h2>Hello $full_name,</h2>
    <p>Your one-time verification code is:</p>
    <h1 style='font-size: 32px; letter-spacing: 5px; background: #f0f0f0; padding: 10px; text-align: center;'>$code</h1>
    <p>This code will expire in 10 minutes.</p>
    <p>If you did not request this, please ignore this email.</p>
    <br>
    <p>– Philstar Autoworks Team</p>
";

$email_result = sendEmail($email, $subject, $body);

// For debugging – log success/failure
error_log("Verification email to $email: " . ($email_result['success'] ? 'Sent' : 'Failed - ' . $email_result['message']));

// Always redirect to a "check your email" page – no code displayed
header('Location: ../check_email.php?email=' . urlencode($email));
exit;
?>