<?php
require_once 'config.php';
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    echo json_encode(['success' => false, 'message' => 'No data received']);
    exit;
}

// Sanitize
$full_name      = mysqli_real_escape_string($conn, $input['full_name']);
$email          = mysqli_real_escape_string($conn, $input['email']);
$phone          = mysqli_real_escape_string($conn, $input['phone']);
$address        = mysqli_real_escape_string($conn, $input['address']);
$plate_number   = mysqli_real_escape_string($conn, $input['plate_number']);
$brand          = mysqli_real_escape_string($conn, $input['brand']);
$model          = ($brand === 'Other') ? 'Other' : mysqli_real_escape_string($conn, $input['model']);
$custom_brand   = mysqli_real_escape_string($conn, $input['custom_brand'] ?? '');
$odometer       = intval($input['odometer']);
$chassis_number = mysqli_real_escape_string($conn, $input['chassis_number']);
$concerns       = mysqli_real_escape_string($conn, $input['concerns']);
$preferred_date = mysqli_real_escape_string($conn, $input['preferred_date']);
$preferred_time = mysqli_real_escape_string($conn, $input['preferred_time'] ?? '');
$additional_notes = mysqli_real_escape_string($conn, $input['additional_notes'] ?? '');

mysqli_begin_transaction($conn);

try {
    // ----- 1. CHECK IF USER EXISTS BY EMAIL (PRIMARY) -----
    $user_by_email = mysqli_query($conn, "SELECT user_id FROM users WHERE email = '$email'");
    if (mysqli_num_rows($user_by_email) > 0) {
        // Email exists – use that user
        $user = mysqli_fetch_assoc($user_by_email);
        $user_id = $user['user_id'];
        
        // Update user info (name, phone – keep email unchanged)
        mysqli_query($conn, "UPDATE users SET full_name = '$full_name', phone = '$phone' WHERE user_id = $user_id");
        
        // Get or create customer record
        $cust_check = mysqli_query($conn, "SELECT customer_id FROM customers WHERE user_id = $user_id");
        if (mysqli_num_rows($cust_check) > 0) {
            $cust = mysqli_fetch_assoc($cust_check);
            $customer_id = $cust['customer_id'];
            // Update address
            mysqli_query($conn, "UPDATE customers SET address = '$address' WHERE customer_id = $customer_id");
        } else {
            // Should not happen, but create if missing
            mysqli_query($conn, "INSERT INTO customers (user_id, address) VALUES ($user_id, '$address')");
            $customer_id = mysqli_insert_id($conn);
        }
    } else {
        // ----- 2. EMAIL NOT FOUND – CHECK BY PHONE (fallback) -----
        $user_by_phone = mysqli_query($conn, "SELECT user_id FROM users WHERE phone = '$phone'");
        if (mysqli_num_rows($user_by_phone) > 0) {
            // Phone exists – use that user
            $user = mysqli_fetch_assoc($user_by_phone);
            $user_id = $user['user_id'];
            
            // Update user info (name, email)
            mysqli_query($conn, "UPDATE users SET full_name = '$full_name', email = '$email' WHERE user_id = $user_id");
            
            $cust_check = mysqli_query($conn, "SELECT customer_id FROM customers WHERE user_id = $user_id");
            if (mysqli_num_rows($cust_check) > 0) {
                $cust = mysqli_fetch_assoc($cust_check);
                $customer_id = $cust['customer_id'];
                mysqli_query($conn, "UPDATE customers SET address = '$address' WHERE customer_id = $customer_id");
            } else {
                mysqli_query($conn, "INSERT INTO customers (user_id, address) VALUES ($user_id, '$address')");
                $customer_id = mysqli_insert_id($conn);
            }
        } else {
            // ----- 3. NEITHER EMAIL NOR PHONE EXISTS – CREATE NEW USER -----
            $password = password_hash('guest', PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "INSERT INTO users (email, password, full_name, phone, role) VALUES (?, ?, ?, ?, 'customer')");
            mysqli_stmt_bind_param($stmt, 'ssss', $email, $password, $full_name, $phone);
            mysqli_stmt_execute($stmt);
            $user_id = mysqli_insert_id($conn);
            
            // Create customer record with address
            mysqli_query($conn, "INSERT INTO customers (user_id, address) VALUES ($user_id, '$address')");
            $customer_id = mysqli_insert_id($conn);
        }
    }

    // ----- VEHICLE HANDLING -----
    $vehicle_brand = ($brand === 'Other') ? $custom_brand : $brand;
    $vehicle_check = mysqli_query($conn, "SELECT vehicle_id FROM vehicles WHERE plate_number = '$plate_number' AND customer_id = $customer_id");
    if (mysqli_num_rows($vehicle_check) > 0) {
        // Update existing vehicle
        $veh = mysqli_fetch_assoc($vehicle_check);
        $vehicle_id = $veh['vehicle_id'];
        mysqli_query($conn, "UPDATE vehicles SET brand = '$vehicle_brand', model = '$model', chassis_number = '$chassis_number', odometer = $odometer WHERE vehicle_id = $vehicle_id");
    } else {
        // Insert new vehicle
        $stmt = mysqli_prepare($conn, "INSERT INTO vehicles (customer_id, plate_number, brand, model, chassis_number, odometer) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'issssi', $customer_id, $plate_number, $vehicle_brand, $model, $chassis_number, $odometer);
        mysqli_stmt_execute($stmt);
        $vehicle_id = mysqli_insert_id($conn);
    }

    // ----- SERVICE REQUEST -----
    $stmt = mysqli_prepare($conn, "INSERT INTO service_requests (customer_id, vehicle_id, concerns, additional_notes, preferred_date, preferred_time, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
    mysqli_stmt_bind_param($stmt, 'iissss', $customer_id, $vehicle_id, $concerns, $additional_notes, $preferred_date, $preferred_time);
    mysqli_stmt_execute($stmt);
    $request_id = mysqli_insert_id($conn);

    // ----- AUTO‑LOGIN -----
    $_SESSION['user_id'] = $user_id;
    $_SESSION['user_name'] = $full_name;
    $_SESSION['role'] = 'customer';
    $_SESSION['customer_id'] = $customer_id;

    // ----- NOTIFY ALL ADMINS – include request ID for click handling -----
    $title = "New Service Inquiry";
    $msg = "New inquiry #$request_id from $full_name ($plate_number)";
    $admin_result = mysqli_query($conn, "SELECT user_id FROM users WHERE role = 'admin'");
    if ($admin_result && mysqli_num_rows($admin_result) > 0) {
        while ($admin = mysqli_fetch_assoc($admin_result)) {
            $admin_id = $admin['user_id'];
            mysqli_query($conn, "INSERT INTO notifications (user_id, title, message) VALUES ($admin_id, '$title', '$msg')");
        }
    }

    mysqli_commit($conn);
    echo json_encode(['success' => true, 'message' => 'Inquiry submitted successfully! You are now logged in.']);
} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>