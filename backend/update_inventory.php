<?php
require_once 'config.php';
require_once 'admin_check.php';
require_once 'log_activity.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$part_id     = intval($_POST['part_id']);
$part_name   = mysqli_real_escape_string($conn, $_POST['part_name']);
$part_number = mysqli_real_escape_string($conn, $_POST['part_number']);
$quantity    = intval($_POST['quantity']);
$unit_price  = floatval($_POST['unit_price']);
$supplier    = mysqli_real_escape_string($conn, $_POST['supplier']);

$sql = "UPDATE inventory SET 
        part_name = '$part_name',
        part_number = '$part_number',
        quantity = $quantity,
        unit_price = $unit_price,
        supplier = '$supplier'
        WHERE part_id = $part_id";

if (mysqli_query($conn, $sql)) {
    // ----- LOG ACTIVITY using shared function -----
    $admin_id = $_SESSION['user_id'];
    $admin_name = $_SESSION['user_name'];
    $action = "Part Updated";
    $details = "Updated part ID: $part_id (Name: $part_name)";
    logActivity($admin_id, $admin_name, $action, $details);

    echo json_encode(['success' => true, 'message' => 'Part updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
}
?>