<?php
require_once 'config.php';
require_once 'admin_check.php';

$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

$sql = "SELECT sr.request_id, sr.created_at, sr.concerns, sr.status,
               u.full_name, v.plate_number
        FROM service_requests sr
        JOIN customers c ON sr.customer_id = c.customer_id
        JOIN users u ON c.user_id = u.user_id
        JOIN vehicles v ON sr.vehicle_id = v.vehicle_id";

$where = [];
if ($filter == 'pending') {
    $where[] = "sr.status = 'pending'";
} elseif ($filter == 'today') {
    $where[] = "DATE(sr.created_at) = CURDATE()";
}
if ($search) {
    $where[] = "(u.full_name LIKE '%$search%' OR v.plate_number LIKE '%$search%')";
}
if (!empty($where)) {
    $sql .= " WHERE " . implode(' AND ', $where);
}
$sql .= " ORDER BY sr.created_at DESC";

$result = mysqli_query($conn, $sql);
$inquiries = [];
while ($row = mysqli_fetch_assoc($result)) {
    $inquiries[] = $row;
}
echo json_encode($inquiries);
?>