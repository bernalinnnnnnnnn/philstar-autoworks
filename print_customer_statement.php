<?php
require_once 'backend/config.php';

$customer_id = intval($_GET['id'] ?? 0);
if (!$customer_id) {
    die('Invalid customer');
}

// Get customer details
$cust_query = mysqli_query($conn, "
    SELECT c.customer_id, c.address, u.full_name, u.email, u.phone, u.created_at
    FROM customers c
    JOIN users u ON c.user_id = u.user_id
    WHERE c.customer_id = $customer_id
");
$customer = mysqli_fetch_assoc($cust_query);
if (!$customer) {
    die('Customer not found');
}

// Get all service records for this customer
$services_query = mysqli_query($conn, "
    SELECT sr.request_id, sr.created_at, sr.concerns, sr.status,
           v.plate_number, v.brand, v.model, v.odometer, v.chassis_number,
           sr2.diagnosis, sr2.parts_used, sr2.labor_cost, sr2.parts_cost, sr2.total_cost, sr2.completed_at,
           t.payment_method, t.transaction_date
    FROM service_requests sr
    JOIN vehicles v ON sr.vehicle_id = v.vehicle_id
    LEFT JOIN service_records sr2 ON sr.request_id = sr2.request_id
    LEFT JOIN transactions t ON sr.request_id = t.request_id
    WHERE sr.customer_id = $customer_id
    ORDER BY sr.created_at DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Customer Statement - <?= htmlspecialchars($customer['full_name']) ?></title>
    <style>
        /* ----- EXACT STYLES FROM PRINT_SERVICE.PHP ----- */
        body { font-family: Arial, sans-serif; margin:0; padding:20px; background:white; }
        .invoice { max-width:800px; margin:0 auto; background:white; padding:30px; }
        .header { text-align:center; border-bottom:2px solid #3498db; padding-bottom:20px; margin-bottom:20px; }
        .logo { max-width:150px; margin-bottom:10px; }
        h1 { color:#2c3e50; margin:0; }
        .shop-details { color:#7f8c8d; margin-top:5px; }
        .section { margin-bottom:25px; }
        .section h3 { color:#2c3e50; border-bottom:1px solid #eee; padding-bottom:8px; margin-bottom:15px; }
        .row { display:flex; margin-bottom:8px; }
        .label { font-weight:600; width:150px; color:#555; }
        .value { color:#2c3e50; }
        .total { background:#f8f9fa; padding:15px; border-radius:5px; margin-top:15px; }
        /* Special styling for the total amount row: label left, value right */
        .total .row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .total .row .label {
            width: auto;
            font-size: 18px;
            font-weight: bold;
        }
        .total .row .value {
            font-size: 20px;
            font-weight: bold;
            text-align: right;
        }
        .footer { margin-top:40px; text-align:center; color:#7f8c8d; border-top:1px solid #eee; padding-top:20px; }
        .badge { background:#2ecc71; color:white; padding:5px 10px; border-radius:20px; display:inline-block; }
        hr { border:0; border-top:2px dashed #ccc; margin:30px 0; }
        @media print { body { background:white; } .no-print { display:none; } }
    </style>
</head>
<body>
    <div class="invoice">
        <!-- HEADER -->
        <div class="header">
            <img src="assets/images/logo.png" alt="Philstar Autoworks" class="logo" onerror="this.style.display='none'">
            <h1>Philstar Autoworks</h1>
            <div class="shop-details">
                <p>Bahayang Pag-asa, 2A Avenida Rizal, Bacoor, Cavite</p>
                <p>0919 458 3828 | kherslyn11@gmail.com</p>
            </div>
            <p>Date: <?= date('F d, Y') ?></p>
        </div>

        <!-- CUSTOMER INFORMATION -->
        <div class="section">
            <h3>Customer Information</h3>
            <div class="row"><span class="label">Name:</span><span class="value"><?= htmlspecialchars($customer['full_name']) ?></span></div>
            <div class="row"><span class="label">Contact:</span><span class="value"><?= htmlspecialchars($customer['phone']) ?> | <?= htmlspecialchars($customer['email']) ?></span></div>
            <div class="row"><span class="label">Address:</span><span class="value"><?= htmlspecialchars($customer['address']) ?></span></div>
        </div>

        <!-- SERVICE RECORDS -->
        <?php if (mysqli_num_rows($services_query) > 0): ?>
            <?php 
            $service_count = 0;
            $grand_total = 0;
            while ($row = mysqli_fetch_assoc($services_query)): 
                $service_count++;
                $grand_total += $row['total_cost'] ?? 0;
            ?>
                <!-- Separator between services -->
                <?php if ($service_count > 1): ?><hr><?php endif; ?>

                <!-- Vehicle Information -->
                <div class="section">
                    <h3>Vehicle Information</h3>
                    <div class="row"><span class="label">Plate Number:</span><span class="value"><?= htmlspecialchars($row['plate_number']) ?></span></div>
                    <div class="row"><span class="label">Vehicle:</span><span class="value"><?= htmlspecialchars($row['brand'] . ' ' . $row['model']) ?></span></div>
                    <div class="row"><span class="label">Odometer:</span><span class="value"><?= number_format($row['odometer']) ?> km</span></div>
                    <div class="row"><span class="label">Chassis:</span><span class="value"><?= htmlspecialchars($row['chassis_number']) ?></span></div>
                </div>

                <!-- Service Details -->
                <div class="section">
                    <h3>Service Details</h3>
                    <div class="row"><span class="label">Concerns:</span><span class="value"><?= nl2br(htmlspecialchars($row['concerns'] ?? 'N/A')) ?></span></div>
                    <div class="row"><span class="label">Diagnosis:</span><span class="value"><?= nl2br(htmlspecialchars($row['diagnosis'] ?? 'N/A')) ?></span></div>
                    <?php if (!empty($row['parts_used'])): ?>
                        <div class="row"><span class="label">Parts Used:</span><span class="value"><?= nl2br(htmlspecialchars($row['parts_used'])) ?></span></div>
                    <?php endif; ?>
                    <div class="row"><span class="label">Labor Cost:</span><span class="value">₱<?= number_format($row['labor_cost'] ?? 0, 2) ?></span></div>
                    <div class="row"><span class="label">Parts Cost:</span><span class="value">₱<?= number_format($row['parts_cost'] ?? 0, 2) ?></span></div>
                    <div class="total">
                        <!-- This row now has label left, value right -->
                        <div class="row">
                            <span class="label">TOTAL AMOUNT:</span>
                            <span class="value">₱<?= number_format($row['total_cost'] ?? 0, 2) ?></span>
                        </div>
                        <!-- Optional payment method (commented out) -->
                        <!-- <div class="row"><span class="label">Payment Method:</span><span class="value"><?= ucfirst($row['payment_method'] ?? 'Cash') ?></span></div> -->
                    </div>
                </div>
            <?php endwhile; ?>

            <!-- Grand total for multiple services -->
            <?php if ($service_count > 1): ?>
                <hr>
                <div class="section">
                    <h3>Summary</h3>
                    <div class="total">
                        <div class="row">
                            <span class="label">GRAND TOTAL:</span>
                            <span class="value">₱<?= number_format($grand_total, 2) ?></span>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <p style="text-align:center; padding:20px; background:#f8f9fa; border-radius:5px;">No service records found for this customer.</p>
        <?php endif; ?>

        <!-- FOOTER with print/close buttons -->
        <div class="footer">
            <p class="no-print" style="margin-top:20px;">
                <button onclick="window.print()" style="background:#3498db; color:white; padding:10px 20px; border:none; border-radius:5px; cursor:pointer;"><i class="fas fa-print"></i> Print</button>
                <button onclick="window.close()" style="background:#95a5a6; color:white; padding:10px 20px; border:none; border-radius:5px; cursor:pointer; margin-left:10px;">Close</button>
            </p>
        </div>
    </div>

    <!-- Font Awesome (optional) -->
    <script src="https://kit.fontawesome.com/yourcode.js" crossorigin="anonymous"></script>
</body>
</html>