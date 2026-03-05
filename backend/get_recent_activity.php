<?php
require_once 'config.php';
require_once 'admin_check.php';

$sql = "SELECT user_name, action, details, created_at 
        FROM activity_log 
        ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
$activities = [];

while ($row = mysqli_fetch_assoc($result)) {
    $activities[] = [
        'type' => 'activity',
        'icon' => 'fa-history',
        'title' => $row['action'],
        'description' => $row['details'] ? $row['details'] : '',
        'time' => time_elapsed($row['created_at']),
        'user' => $row['user_name']
    ];
}

echo json_encode($activities);

function time_elapsed($datetime) {
    $time = strtotime($datetime);
    $diff = time() - $time;
    if ($diff < 60) return 'just now';
    if ($diff < 3600) return floor($diff/60) . ' mins ago';
    if ($diff < 86400) return floor($diff/3600) . ' hours ago';
    return date('M d, H:i', $time);
}
?>