<?php
require_once 'config.php';
require_once 'admin_check.php';

$sql = "SELECT user_id, full_name, email, created_at FROM users WHERE role = 'admin' ORDER BY user_id ASC";
$result = mysqli_query($conn, $sql);
$admins = [];
while ($row = mysqli_fetch_assoc($result)) {
    $admins[] = $row;
}
echo json_encode($admins);
?>