<?php
require_once 'config.php';
require_once 'pusher_config.php';

function sendNotification($userId, $userRole, $title, $message, $link = null) {
    global $conn, $pusher;

    // Insert into database
    $userId = intval($userId);
    $title = mysqli_real_escape_string($conn, $title);
    $message = mysqli_real_escape_string($conn, $message);
    $link = $link ? "'" . mysqli_real_escape_string($conn, $link) . "'" : "NULL";

    $sql = "INSERT INTO notifications (user_id, user_role, title, message, link) 
            VALUES ($userId, '$userRole', '$title', '$message', $link)";
    mysqli_query($conn, $sql);
    $notificationId = mysqli_insert_id($conn);

    // Trigger Pusher event
    $channel = $userRole === 'admin' ? 'admin-notifications' : 'customer-notifications-' . $userId;
    $pusher->trigger($channel, 'new-notification', [
        'id' => $notificationId,
        'title' => $title,
        'message' => $message,
        'link' => $link,
        'time' => date('Y-m-d H:i:s')
    ]);

    return $notificationId;
}
?>