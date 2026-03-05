<?php
// Start output buffering to catch any stray output
ob_start();

require_once 'config.php';
require_once 'admin_check.php';
require_once 'log_activity.php';

// Set JSON header early
header('Content-Type: application/json');

function respond($success, $message) {
    ob_clean(); // discard any previous output
    echo json_encode(['success' => $success, 'message' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Invalid request method');
}

$part_name   = isset($_POST['part_name']) ? trim($_POST['part_name']) : '';
$part_number = isset($_POST['part_number']) ? trim($_POST['part_number']) : '';
$quantity    = isset($_POST['quantity']) ? intval($_POST['quantity']) : 0;
$unit_price  = isset($_POST['unit_price']) ? floatval($_POST['unit_price']) : 0;
$supplier    = isset($_POST['supplier']) ? trim($_POST['supplier']) : '';

if (empty($part_name) || $quantity <= 0 || $unit_price <= 0) {
    respond(false, 'Part name, quantity, and unit price are required');
}

$part_name   = mysqli_real_escape_string($conn, $part_name);
$part_number = mysqli_real_escape_string($conn, $part_number);
$supplier    = mysqli_real_escape_string($conn, $supplier);

// Insert into inventory (no reorder_level column)
$sql = "INSERT INTO inventory (part_name, part_number, quantity, unit_price, supplier)
        VALUES ('$part_name', '$part_number', $quantity, $unit_price, '$supplier')";

if (mysqli_query($conn, $sql)) {
    // Log activity using the shared function
    $admin_id = $_SESSION['user_id'];
    $admin_name = $_SESSION['user_name'];
    $action = "Added part";
    $details = "Part: $part_name, Qty: $quantity";
    logActivity($admin_id, $admin_name, $action, $details);

    respond(true, 'Part added successfully');
} else {
    respond(false, 'Database error: ' . mysqli_error($conn));
}
?>