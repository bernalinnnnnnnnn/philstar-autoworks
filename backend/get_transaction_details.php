<?php
require_once 'config.php';
require_once 'admin_check.php';

$transaction_id = intval($_GET['id']);

$sql = "SELECT t.transaction_id, t.amount, t.payment_method, t.transaction_date,
               sr.request_id, sr.concerns,
               u.full_name, u.email, u.phone,
               v.plate_number, v.brand, v.model,
               sr2.diagnosis, sr2.parts_used, sr2.labor_cost, sr2.parts_cost, sr2.total_cost
        FROM transactions t
        JOIN service_requests sr ON t.request_id = sr.request_id
        JOIN customers c ON sr.customer_id = c.customer_id
        JOIN users u ON c.user_id = u.user_id
        JOIN vehicles v ON sr.vehicle_id = v.vehicle_id
        LEFT JOIN service_records sr2 ON sr.request_id = sr2.request_id
        WHERE t.transaction_id = $transaction_id";

$result = mysqli_query($conn, $sql);
if ($row = mysqli_fetch_assoc($result)) {
    echo json_encode($row);
} else {
    echo json_encode(['error' => 'Transaction not found']);
}
?>