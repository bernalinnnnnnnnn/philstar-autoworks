<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'philstar_autoworks';

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8');

// ----- EMAIL CONFIGURATION (GMAIL SMTP) -----
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'philstar.autoworks@gmail.com'); // Replace with your Gmail
define('SMTP_PASSWORD', 'your-16-digit-app-password');   // Replace with App Password
define('SMTP_FROM', 'philstar.autoworks@gmail.com');     // Same as username
define('SMTP_FROM_NAME', 'Philstar Autoworks');

session_start();
?>

