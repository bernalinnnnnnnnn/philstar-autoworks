<?php
require_once 'config.php';
require_once 'admin_check.php';

$admin_id = $_SESSION['user_id'];

if (isset($_GET['list']) && $_GET['list'] == 1) {
    // Return full list of unread notifications
    $query = "SELECT notification_id, title, message, created_at 
              FROM notifications 
              WHERE user_id = $admin_id AND is_read = 0 
              ORDER BY created_at DESC";
    $result = mysqli_query($conn, $query);
    $notifications = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $notifications[] = $row;
    }
    echo json_encode(['success' => true, 'notifications' => $notifications]);
} else {
    // Return only count (existing functionality)
    $result = mysqli_query($conn, "SELECT COUNT(*) as unread FROM notifications WHERE user_id = $admin_id AND is_read = 0");
    $row = mysqli_fetch_assoc($result);
    echo json_encode(['unread_count' => $row['unread']]);
}
?>