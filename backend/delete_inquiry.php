<?php
require_once 'config.php';
require_once 'admin_check.php';
require_once 'log_activity.php'; // Include logging function

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['request_id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$request_id = intval($_POST['request_id']);

mysqli_begin_transaction($conn);
try {
    // 1. Delete any service records linked to this request
    $sql = "DELETE FROM service_records WHERE request_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $request_id);
    mysqli_stmt_execute($stmt);

    // 2. Delete the service request itself
    $sql = "DELETE FROM service_requests WHERE request_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $request_id);
    mysqli_stmt_execute($stmt);

    if (mysqli_affected_rows($conn) === 0) {
        throw new Exception('Inquiry not found');
    }

    mysqli_commit($conn);

    // ----- LOG ACTIVITY using shared function -----
    $admin_id = $_SESSION['user_id'];
    $admin_name = $_SESSION['user_name'];
    $action = "Inquiry Deleted";
    $details = "Deleted service inquiry #$request_id";
    logActivity($admin_id, $admin_name, $action, $details);

    echo json_encode(['success' => true, 'message' => 'Inquiry deleted successfully']);
} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode(['success' => false, 'message' => 'Deletion failed: ' . $e->getMessage()]);
}
?>