<?php
require_once 'config.php';
// Session should already be started by including script, but we'll ensure it is
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

$user_id = (int)$_SESSION['user_id'];

if (isset($_POST['notification_id'])) {
    $notif_id = (int)$_POST['notification_id'];
    $query = "UPDATE notifications SET is_read = 1 WHERE notification_id = $notif_id AND user_id = $user_id";
    $result = mysqli_query($conn, $query);
    if ($result) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
} elseif (isset($_POST['mark_all'])) {
    $query = "UPDATE notifications SET is_read = 1 WHERE user_id = $user_id AND is_read = 0";
    $result = mysqli_query($conn, $query);
    if ($result) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>