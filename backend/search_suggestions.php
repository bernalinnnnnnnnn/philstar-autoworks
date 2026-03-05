<?php
require_once 'config.php';
require_once 'admin_check.php';

$type = isset($_GET['type']) ? $_GET['type'] : '';
$query = isset($_GET['query']) ? mysqli_real_escape_string($conn, $_GET['query']) : '';

if (strlen($query) < 2) {
    echo json_encode([]);
    exit;
}

$suggestions = [];

switch ($type) {
    case 'customers':
        $sql = "SELECT u.full_name, u.email, u.phone 
                FROM users u
                JOIN customers c ON u.user_id = c.user_id
                WHERE u.full_name LIKE '%$query%' OR u.email LIKE '%$query%' OR u.phone LIKE '%$query%'
                LIMIT 10";
        $result = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
            $suggestions[] = [
                'value' => $row['full_name'],
                'label' => $row['full_name'] . ' (' . $row['email'] . ')'
            ];
        }
        break;

    case 'inventory':
        $sql = "SELECT part_name, part_number 
                FROM inventory 
                WHERE part_name LIKE '%$query%' OR part_number LIKE '%$query%'
                LIMIT 10";
        $result = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
            $suggestions[] = [
                'value' => $row['part_name'],
                'label' => $row['part_name'] . ($row['part_number'] ? ' (' . $row['part_number'] . ')' : '')
            ];
        }
        break;

    case 'service_records':
        $sql = "SELECT u.full_name, v.plate_number
                FROM service_requests sr
                JOIN customers c ON sr.customer_id = c.customer_id
                JOIN users u ON c.user_id = u.user_id
                JOIN vehicles v ON sr.vehicle_id = v.vehicle_id
                WHERE u.full_name LIKE '%$query%' OR v.plate_number LIKE '%$query%'
                GROUP BY u.full_name, v.plate_number
                LIMIT 10";
        $result = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
            $suggestions[] = [
                'value' => $row['full_name'],
                'label' => $row['full_name'] . ' (' . $row['plate_number'] . ')'
            ];
        }
        case 'inquiries':
    $sql = "SELECT u.full_name, v.plate_number
            FROM service_requests sr
            JOIN customers c ON sr.customer_id = c.customer_id
            JOIN users u ON c.user_id = u.user_id
            JOIN vehicles v ON sr.vehicle_id = v.vehicle_id
            WHERE u.full_name LIKE '%$query%' OR v.plate_number LIKE '%$query%'
            GROUP BY u.full_name, v.plate_number
            LIMIT 10";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $suggestions[] = [
            'value' => $row['full_name'],
            'label' => $row['full_name'] . ' (' . $row['plate_number'] . ')'
        ];
    }
    break;

    default:
        echo json_encode([]);
        exit;
}

echo json_encode($suggestions);
?>