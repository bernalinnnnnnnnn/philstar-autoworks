<?php
require_once 'config.php';
require_once 'admin_check.php';

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$part_id = isset($_GET['part_id']) ? intval($_GET['part_id']) : 0;

$sql = "SELECT * FROM inventory";
$where = [];

if ($part_id > 0) {
    $where[] = "part_id = $part_id";
}
if ($search) {
    $where[] = "(part_name LIKE '%$search%' OR part_number LIKE '%$search%' OR supplier LIKE '%$search%')";
}
if (!empty($where)) {
    $sql .= " WHERE " . implode(' AND ', $where);
}
$sql .= " ORDER BY part_name ASC";

$result = mysqli_query($conn, $sql);
$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    // Low stock if quantity < 10
    $row['low_stock'] = $row['quantity'] < 10 ? 1 : 0;
    $data[] = $row;
}

// If requesting a single part, return object not array
if ($part_id > 0) {
    echo json_encode($data[0] ?? null);
} else {
    echo json_encode($data);
}
?>