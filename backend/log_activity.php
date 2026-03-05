<?php
require_once 'config.php';

function logActivity($user_id, $user_name, $action, $details = '') {
    global $conn;
    $user_id = intval($user_id);
    $user_name = mysqli_real_escape_string($conn, $user_name);
    $action = mysqli_real_escape_string($conn, $action);
    $details = mysqli_real_escape_string($conn, $details);
    
    $sql = "INSERT INTO activity_log (user_id, user_name, action, details) 
            VALUES ($user_id, '$user_name', '$action', '$details')";
    return mysqli_query($conn, $sql);
}
?>