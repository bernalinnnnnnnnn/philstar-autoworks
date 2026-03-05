<?php
require_once 'config.php';
require_once 'admin_check.php';
require_once 'log_activity.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$expense_id = intval($_POST['expense_id']);

// Fetch expense description before deletion (for logging)
$desc_query = mysqli_query($conn, "SELECT description FROM expenses WHERE expense_id = $expense_id");
$expense_desc = 'Unknown';
if ($desc_row = mysqli_fetch_assoc($desc_query)) {
    $expense_desc = $desc_row['description'];
}

$sql = "DELETE FROM expenses WHERE expense_id = $expense_id";
if (mysqli_query($conn, $sql)) {
    if (mysqli_affected_rows($conn) > 0) {
        // ----- LOG ACTIVITY using shared function -----
        $admin_id = $_SESSION['user_id'];
        $admin_name = $_SESSION['user_name'];
        $action = "Expense Deleted";
        $details = "Deleted expense: $expense_desc (ID: $expense_id)";
        logActivity($admin_id, $admin_name, $action, $details);

        echo json_encode(['success' => true, 'message' => 'Expense deleted']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Expense not found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
}
exit;
?>