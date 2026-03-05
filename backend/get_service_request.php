<?php
require_once 'config.php';
require_once 'admin_check.php';

$request_id = intval($_GET['id']);

$sql = "SELECT sr.*, v.plate_number, v.brand, v.model, v.odometer, v.chassis_number,
               u.full_name, u.email, u.phone,
               sr2.record_id, sr2.diagnosis, sr2.parts_used, sr2.labor_cost, sr2.parts_cost, sr2.total_cost, sr2.completed_at,
               t.payment_method, t.transaction_id
        FROM service_requests sr
        JOIN vehicles v ON sr.vehicle_id = v.vehicle_id
        JOIN customers c ON sr.customer_id = c.customer_id
        JOIN users u ON c.user_id = u.user_id
        LEFT JOIN service_records sr2 ON sr.request_id = sr2.request_id
        LEFT JOIN transactions t ON sr.request_id = t.request_id
        WHERE sr.request_id = $request_id";
$result = mysqli_query($conn, $sql);
if ($row = mysqli_fetch_assoc($result)) {
    echo json_encode($row);
} else {
    echo json_encode(['error' => 'Not found']);
}
?>