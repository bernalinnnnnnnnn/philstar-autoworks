<?php
require_once 'config.php';
require_once 'admin_check.php';

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

$sql = "SELECT 
            sr.request_id,
            sr.status,
            sr.created_at,
            sr2.record_id,
            sr2.diagnosis,
            sr2.parts_used,
            sr2.labor_cost,
            sr2.parts_cost,
            sr2.total_cost,
            sr2.completed_at,
            u.full_name AS customer_name,
            v.plate_number,
            v.brand,
            v.model
        FROM service_requests sr
        LEFT JOIN service_records sr2 ON sr.request_id = sr2.request_id
        JOIN customers c ON sr.customer_id = c.customer_id
        JOIN users u ON c.user_id = u.user_id
        JOIN vehicles v ON sr.vehicle_id = v.vehicle_id
        WHERE sr2.record_id IS NOT NULL";

if ($search) {
    $sql .= " AND (u.full_name LIKE '%$search%' OR v.plate_number LIKE '%$search%')";
}

$sql .= " ORDER BY sr2.completed_at DESC, sr.created_at DESC";

$result = mysqli_query($conn, $sql);
$records = [];
while ($row = mysqli_fetch_assoc($result)) {
    $records[] = $row;
}
echo json_encode($records);
?>