<?php
require_once 'config.php';
require_once 'admin_check.php';
require_once 'log_activity.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$description = mysqli_real_escape_string($conn, $_POST['description']);
$amount = floatval($_POST['amount']);
$category = mysqli_real_escape_string($conn, $_POST['category']);
$expense_date = mysqli_real_escape_string($conn, $_POST['expense_date']);

$sql = "INSERT INTO expenses (description, amount, category, expense_date) 
        VALUES ('$description', $amount, '$category', '$expense_date')";

if (mysqli_query($conn, $sql)) {
    // ----- LOG ACTIVITY using the shared function -----
    $admin_id = $_SESSION['user_id'];
    $admin_name = $_SESSION['user_name'];
    $action = "Expense Added";
    $details = "Added expense: $description - ₱$amount";
    logActivity($admin_id, $admin_name, $action, $details);

    echo json_encode(['success' => true, 'message' => 'Expense added']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
}
exit;
?>