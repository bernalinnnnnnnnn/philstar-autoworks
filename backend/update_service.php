<?php
require_once 'config.php';
require_once 'admin_check.php';
require_once 'log_activity.php';

header('Content-Type: application/json');

$request_id = (int)$_POST['request_id'];
$diagnosis = mysqli_real_escape_string($conn, $_POST['diagnosis']);
$parts_used = mysqli_real_escape_string($conn, $_POST['parts_used']);
$labor_cost = (float)$_POST['labor_cost'];
$parts_cost = (float)$_POST['parts_cost'];
$status = mysqli_real_escape_string($conn, $_POST['status']);
$payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);

mysqli_begin_transaction($conn);

try {
    // Update service request
    $update = "UPDATE service_requests SET 
                diagnosis = '$diagnosis',
                parts_used = '$parts_used',
                labor_cost = $labor_cost,
                parts_cost = $parts_cost,
                status = '$status'
               WHERE request_id = $request_id";
    mysqli_query($conn, $update);

    // Check if update affected any row
    if (mysqli_affected_rows($conn) === 0) {
        throw new Exception("Service request #$request_id not found or no changes made.");
    }

    // If status is completed, handle service record and transaction
    if ($status === 'completed') {
        $total = $labor_cost + $parts_cost;
        $completed_at = date('Y-m-d H:i:s');

        // Insert or update service record (optional, for history)
        $record_check = mysqli_query($conn, "SELECT record_id FROM service_records WHERE request_id = $request_id");
        if (mysqli_num_rows($record_check) > 0) {
            $record_row = mysqli_fetch_assoc($record_check);
            $record_id = $record_row['record_id'];
            $update_record = "UPDATE service_records SET 
                              diagnosis = '$diagnosis',
                              parts_used = '$parts_used',
                              labor_cost = $labor_cost,
                              parts_cost = $parts_cost,
                              completed_at = '$completed_at'
                              WHERE record_id = $record_id";
            mysqli_query($conn, $update_record);
        } else {
            $insert_record = "INSERT INTO service_records (request_id, diagnosis, parts_used, labor_cost, parts_cost, completed_at) 
                              VALUES ($request_id, '$diagnosis', '$parts_used', $labor_cost, $parts_cost, '$completed_at')";
            mysqli_query($conn, $insert_record);
            $record_id = mysqli_insert_id($conn);
        }

        // Check if a transaction already exists for this request
        $trans_check = mysqli_query($conn, "SELECT transaction_id FROM transactions WHERE request_id = $request_id");
        if (mysqli_num_rows($trans_check) == 0) {
            // Insert transaction using request_id (matches foreign key)
            $insert_trans = "INSERT INTO transactions (request_id, amount, payment_method, transaction_date) 
                             VALUES ($request_id, $total, '$payment_method', NOW())";
            mysqli_query($conn, $insert_trans);
        }
    }

    // ----- INSERT NOTIFICATION FOR THE CUSTOMER -----
    $customer_query = mysqli_query($conn, "
        SELECT u.user_id, u.full_name 
        FROM service_requests sr
        JOIN customers c ON sr.customer_id = c.customer_id
        JOIN users u ON c.user_id = u.user_id
        WHERE sr.request_id = $request_id
    ");
    if ($row = mysqli_fetch_assoc($customer_query)) {
        $customer_user_id = $row['user_id'];
        $status_display = ucfirst(str_replace('-', ' ', $status));
        $title = "Service Request Update";
        $message = "Your service request #$request_id has been updated to: $status_display.";

        $title_esc = mysqli_real_escape_string($conn, $title);
        $message_esc = mysqli_real_escape_string($conn, $message);
        mysqli_query($conn, "INSERT INTO notifications (user_id, title, message) 
                              VALUES ($customer_user_id, '$title_esc', '$message_esc')");
    }

    // ----- LOG ACTIVITY -----
    $admin_id = $_SESSION['user_id'];
    $admin_name = $_SESSION['user_name'];
    $action = "Service Updated";
    $details = "Service request #$request_id updated to status: $status";
    logActivity($admin_id, $admin_name, $action, $details);

    mysqli_commit($conn);
    echo json_encode(['success' => true, 'message' => 'Service updated and customer notified.']);
} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode(['success' => false, 'message' => 'Update failed: ' . $e->getMessage()]);
}
?>