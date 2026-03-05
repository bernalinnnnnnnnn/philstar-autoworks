<?php
require_once 'config.php';
require_once 'admin_check.php';

$sql = "SELECT t.transaction_id, t.amount, t.payment_method, t.transaction_date,
               sr.request_id, sr.concerns,
               u.full_name as customer_name,
               v.plate_number
        FROM transactions t
        JOIN service_records sr2 ON t.record_id = sr2.record_id
        JOIN service_requests sr ON t.request_id = sr.request_id
        JOIN customers c ON sr.customer_id = c.customer_id
        JOIN users u ON c.user_id = u.user_id
        JOIN vehicles v ON sr.vehicle_id = v.vehicle_id
        ORDER BY t.transaction_date DESC
        LIMIT 15";
$result = mysqli_query($conn, $sql);
$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}
echo json_encode($data);
?>