<?php
require_once 'config.php';
require_once 'admin_check.php';

$customer_id = intval($_GET['id']);

// Get customer basic info – note we select u.created_at
$cust_query = mysqli_query($conn, "
    SELECT c.customer_id, c.address, u.created_at,
           u.user_id, u.full_name, u.email, u.phone
    FROM customers c
    JOIN users u ON c.user_id = u.user_id
    WHERE c.customer_id = $customer_id
");
if (!$cust_query || mysqli_num_rows($cust_query) == 0) {
    echo json_encode(['error' => 'Customer not found']);
    exit;
}
$customer = mysqli_fetch_assoc($cust_query);

// Get vehicles
$veh_query = mysqli_query($conn, "
    SELECT plate_number, brand, model, chassis_number, odometer
    FROM vehicles
    WHERE customer_id = $customer_id
");
$vehicles = [];
while ($row = mysqli_fetch_assoc($veh_query)) {
    $vehicles[] = $row;
}

// Get service history
$service_query = mysqli_query($conn, "
    SELECT sr.request_id, sr.created_at, sr.concerns, sr.status,
           v.plate_number, sr2.total_cost
    FROM service_requests sr
    JOIN vehicles v ON sr.vehicle_id = v.vehicle_id
    LEFT JOIN service_records sr2 ON sr.request_id = sr2.request_id
    WHERE sr.customer_id = $customer_id
    ORDER BY sr.created_at DESC
");
$services = [];
while ($row = mysqli_fetch_assoc($service_query)) {
    $services[] = $row;
}

$customer['vehicles'] = $vehicles;
$customer['services'] = $services;
echo json_encode($customer);
?>