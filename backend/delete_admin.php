<?php
require_once 'config.php';
require_once 'admin_check.php';
require_once 'log_activity.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$user_id = intval($_POST['user_id']);

// Prevent deleting the default admin (user_id = 1)
if ($user_id == 1) {
    echo json_encode(['success' => false, 'message' => 'Cannot delete default admin']);
    exit;
}

// Fetch admin name before deletion (for logging)
$name_query = mysqli_query($conn, "SELECT full_name FROM users WHERE user_id = $user_id AND role = 'admin'");
$deleted_admin_name = 'Unknown';
if ($name_row = mysqli_fetch_assoc($name_query)) {
    $deleted_admin_name = $name_row['full_name'];
}

$sql = "DELETE FROM users WHERE user_id = $user_id AND role = 'admin'";
if (mysqli_query($conn, $sql)) {
    if (mysqli_affected_rows($conn) > 0) {
        // ----- LOG ACTIVITY using shared function -----
        $admin_id = $_SESSION['user_id'];
        $admin_name = $_SESSION['user_name'];
        $action = "Admin Deleted";
        $details = "Deleted admin: $deleted_admin_name (ID: $user_id)";
        logActivity($admin_id, $admin_name, $action, $details);

        echo json_encode(['success' => true, 'message' => 'Admin deleted']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Admin not found or already deleted']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
}
?>