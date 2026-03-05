<?php
require_once 'config.php';
require_once 'admin_check.php';

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

$sql = "SELECT c.customer_id, u.full_name, u.email, u.phone, c.address, u.created_at,
               (SELECT COUNT(*) FROM service_requests WHERE customer_id = c.customer_id) as total_services,
               (SELECT COALESCE(SUM(sr2.total_cost),0) 
                FROM service_records sr2 
                JOIN service_requests sr ON sr2.request_id = sr.request_id 
                WHERE sr.customer_id = c.customer_id) as total_spent,
               (SELECT MAX(created_at) FROM service_requests WHERE customer_id = c.customer_id) as last_service
        FROM customers c
        JOIN users u ON c.user_id = u.user_id";

if ($search) {
    $sql .= " WHERE u.full_name LIKE '%$search%' OR u.email LIKE '%$search%' OR u.phone LIKE '%$search%'";
}
$sql .= " ORDER BY c.customer_id DESC";

$result = mysqli_query($conn, $sql);
$customers = [];
while ($row = mysqli_fetch_assoc($result)) {
    $customers[] = $row;
}
echo json_encode($customers);
?>