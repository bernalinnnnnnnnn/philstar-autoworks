<?php
require_once 'config.php';
require_once 'admin_check.php';

$sql = "SELECT * FROM expenses ORDER BY expense_date DESC";
$result = mysqli_query($conn, $sql);
$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}
echo json_encode($data);
?>