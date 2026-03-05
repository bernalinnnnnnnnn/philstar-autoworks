<?php
require_once 'config.php';
require_once 'admin_check.php';
require_once 'log_activity.php'; // Include the logging function

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['customer_id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$customer_id = intval($_POST['customer_id']);

// Begin transaction
mysqli_begin_transaction($conn);
try {
    // 1. Delete transactions linked to service requests of this customer
    $sql = "DELETE t FROM transactions t 
            INNER JOIN service_requests sr ON t.request_id = sr.request_id 
            WHERE sr.customer_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $customer_id);
    mysqli_stmt_execute($stmt);

    // 2. Delete service records (child of service_requests)
    $sql = "DELETE sr FROM service_records sr 
            INNER JOIN service_requests sreq ON sr.request_id = sreq.request_id 
            WHERE sreq.customer_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $customer_id);
    mysqli_stmt_execute($stmt);

    // 3. Delete service requests
    $sql = "DELETE FROM service_requests WHERE customer_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $customer_id);
    mysqli_stmt_execute($stmt);

    // 4. Delete vehicles
    $sql = "DELETE FROM vehicles WHERE customer_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $customer_id);
    mysqli_stmt_execute($stmt);

    // 5. Delete customer
    $sql = "DELETE FROM customers WHERE customer_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $customer_id);
    mysqli_stmt_execute($stmt);

    if (mysqli_affected_rows($conn) === 0) {
        throw new Exception('Customer not found');
    }

    mysqli_commit($conn);

    // ----- LOG ACTIVITY using the shared function -----
    $admin_id = $_SESSION['user_id'];
    $admin_name = $_SESSION['user_name'];
    $action = "Customer Deleted";
    $details = "Deleted customer ID: $customer_id";
    logActivity($admin_id, $admin_name, $action, $details);

    echo json_encode(['success' => true, 'message' => 'Customer deleted successfully']);
} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode(['success' => false, 'message' => 'Deletion failed: ' . $e->getMessage()]);
}
?>