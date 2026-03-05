<?php
require_once 'backend/config.php';
$id = intval($_GET['id']);

$sql = "SELECT sr.*, c.user_id, u.full_name, u.email, u.phone, v.plate_number, v.brand, v.model, v.odometer, v.chassis_number,
               sr2.diagnosis, sr2.parts_used, sr2.labor_cost, sr2.parts_cost, sr2.total_cost, sr2.completed_at,
               t.payment_method, t.transaction_date
        FROM service_requests sr
        JOIN customers c ON sr.customer_id = c.customer_id
        JOIN users u ON c.user_id = u.user_id
        JOIN vehicles v ON sr.vehicle_id = v.vehicle_id
        LEFT JOIN service_records sr2 ON sr.request_id = sr2.request_id
        LEFT JOIN transactions t ON sr.request_id = t.request_id
        WHERE sr.request_id = $id";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) == 0) die('Service record not found');
$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Service Invoice #<?= $id ?> - PhilStar Autoworks</title>
    <style>
        body { font-family: Arial, sans-serif; margin:0; padding:20px; background:white; }
        .invoice { max-width:800px; margin:0 auto; background:white; padding:30px; }
        .header { text-align:center; border-bottom:2px solid #3498db; padding-bottom:20px; margin-bottom:20px; }
        .logo { max-width:150px; margin-bottom:10px; }
        h1 { color:#2c3e50; margin:0; }
        .shop-details { color:#7f8c8d; margin-top:5px; }
        .section { margin-bottom:25px; }
        .section h3 { color:#2c3e50; border-bottom:1px solid #eee; padding-bottom:8px; }
        .row { display:flex; margin-bottom:8px; }
        .label { font-weight:600; width:150px; color:#555; }
        .value { color:#2c3e50; }
        .total { background:#f8f9fa; padding:15px; border-radius:5px; margin-top:15px; }
        .total .row { font-size:18px; }
        .footer { margin-top:40px; text-align:center; color:#7f8c8d; border-top:1px solid #eee; padding-top:20px; }
        .badge { background:#2ecc71; color:white; padding:5px 10px; border-radius:20px; display:inline-block; }
        @media print { body { background:white; } .no-print { display:none; } }
    </style>
</head>
<body>
    <div class="invoice">
        <div class="header">
            <img src="assets/images/logo.png" alt="Philstar Autoworks" class="logo" onerror="this.style.display='none'">
            <h1>Philstar Autoworks</h1>
            <div class="shop-details">
                <p>Carlos, Tibayan Street, Molino 3, Bacoor, Cavite</p>
                <p>0919 458 3828 | kherslyn11@gmail.com</p>
            </div>
            <h2 style="margin-top:10px;">SERVICE INVOICE</h2>
            <p>Invoice #: SR-<?= str_pad($id, 5, '0', STR_PAD_LEFT) ?></p>
            <p>Date: <?= date('F d, Y', strtotime($row['transaction_date'] ?? $row['completed_at'] ?? 'now')) ?></p>
        </div>

        <div class="section">
            <h3>Customer Information</h3>
            <div class="row"><span class="label">Name:</span><span class="value"><?= $row['full_name'] ?></span></div>
            <div class="row"><span class="label">Contact:</span><span class="value"><?= $row['phone'] ?> | <?= $row['email'] ?></span></div>
        </div>

        <div class="section">
            <h3>Vehicle Information</h3>
            <div class="row"><span class="label">Plate Number:</span><span class="value"><?= $row['plate_number'] ?></span></div>
            <div class="row"><span class="label">Vehicle:</span><span class="value"><?= $row['brand'] . ' ' . $row['model'] ?></span></div>
            <div class="row"><span class="label">Odometer:</span><span class="value"><?= number_format($row['odometer']) ?> km</span></div>
            <div class="row"><span class="label">Chassis:</span><span class="value"><?= $row['chassis_number'] ?></span></div>
        </div>

        <div class="section">
            <h3>Service Details</h3>
            <div class="row"><span class="label">Diagnosis:</span><span class="value"><?= nl2br(htmlspecialchars($row['diagnosis'] ?? 'N/A')) ?></span></div>
            <?php if ($row['parts_used']): ?>
            <div class="row"><span class="label">Parts Used:</span><span class="value"><?= nl2br(htmlspecialchars($row['parts_used'])) ?></span></div>
            <?php endif; ?>
            <div class="row"><span class="label">Labor Cost:</span><span class="value">₱<?= number_format($row['labor_cost'] ?? 0, 2) ?></span></div>
            <div class="row"><span class="label">Parts Cost:</span><span class="value">₱<?= number_format($row['parts_cost'] ?? 0, 2) ?></span></div>
            <div class="total">
                <div class="row"><span class="label" style="font-size:18px;">TOTAL AMOUNT:</span><span class="value" style="font-size:20px; font-weight:bold;">₱<?= number_format($row['total_cost'] ?? 0, 2) ?></span></div>
                <div class="row"><span class="label">Payment Method:</span><span class="value"><?= ucfirst($row['payment_method'] ?? 'Cash') ?></span></div>
            </div>
        </div>

        <div style="text-align:center; margin:30px 0;">
            <span class="badge">PAID</span>
        </div>

        <div class="footer">
            <p>Thank you for choosing Philstar Autoworks!</p>
            <p>This is a computer-generated invoice. No signature required.</p>
            <p class="no-print" style="margin-top:20px;">
                <button onclick="window.print()" style="background:#3498db; color:white; padding:10px 20px; border:none; border-radius:5px; cursor:pointer;"><i class="fas fa-print"></i> Print Invoice</button>
                <button onclick="window.close()" style="background:#95a5a6; color:white; padding:10px 20px; border:none; border-radius:5px; cursor:pointer; margin-left:10px;">Close</button>
            </p>
        </div>
    </div>
    <script src="https://kit.fontawesome.com/yourcode.js" crossorigin="anonymous"></script>
</body>
</html>