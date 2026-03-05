<?php
require_once 'config.php';
// session_start() removed – session already started by including script

header('Content-Type: application/json');

// Check if customer is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['list']) && $_GET['list'] == 1) {
    // Return full list of unread notifications
    $query = "SELECT notification_id, title, message, created_at 
              FROM notifications 
              WHERE user_id = $user_id AND is_read = 0 
              ORDER BY created_at DESC";
    $result = mysqli_query($conn, $query);
    if (!$result) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
        exit;
    }
    $notifications = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $notifications[] = $row;
    }
    echo json_encode(['success' => true, 'notifications' => $notifications]);
} else {
    // Return only count
    $result = mysqli_query($conn, "SELECT COUNT(*) as unread FROM notifications WHERE user_id = $user_id AND is_read = 0");
    if (!$result) {
        echo json_encode(['success' => false, 'message' => 'Database error']);
        exit;
    }
    $row = mysqli_fetch_assoc($result);
    echo json_encode(['unread_count' => $row['unread']]);
}
?>