<?php
require_once 'config.php';
require_once 'admin_check.php';

$data = [];
for ($i = 6; $i >= 0; $i--) {
    $end = date('Y-m-d', strtotime("sunday -$i week -1 day")); // Saturday
    $start = date('Y-m-d', strtotime($end . ' -6 days')); // Monday
    $total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(amount),0) as total FROM transactions WHERE DATE(transaction_date) BETWEEN '$start' AND '$end'"))['total'];
    $data[] = [
        'week' => 'Week of ' . $start,
        'income' => $total
    ];
}
echo json_encode($data);
?>