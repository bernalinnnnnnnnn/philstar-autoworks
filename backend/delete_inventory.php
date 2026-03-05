<?php
require_once 'config.php';
require_once 'admin_check.php';
require_once 'log_activity.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$part_id = intval($_POST['part_id']);

// Fetch part name before deletion (for logging)
$name_query = mysqli_query($conn, "SELECT part_name FROM inventory WHERE part_id = $part_id");
$part_name = 'Unknown';
if ($name_row = mysqli_fetch_assoc($name_query)) {
    $part_name = $name_row['part_name'];
}

$sql = "DELETE FROM inventory WHERE part_id = $part_id";
if (mysqli_query($conn, $sql)) {
    if (mysqli_affected_rows($conn) > 0) {
        // ----- LOG ACTIVITY using shared function -----
        $admin_id = $_SESSION['user_id'];
        $admin_name = $_SESSION['user_name'];
        $action = "Part Deleted";
        $details = "Deleted part: $part_name (ID: $part_id)";
        logActivity($admin_id, $admin_name, $action, $details);

        echo json_encode(['success' => true, 'message' => 'Part deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Part not found or already deleted']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
}
?>