<?php
require_once 'backend/config.php';
require_once 'backend/customer_check.php';

$request_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Ensure the request belongs to this customer and fetch all details
$sql = "SELECT sr.*, v.plate_number, v.brand, v.model, v.odometer, v.chassis_number,
               sr.preferred_date, sr.preferred_time, sr.concerns, sr.additional_notes,
               sr.status, sr.created_at,
               sr2.diagnosis, sr2.parts_used, sr2.labor_cost, sr2.parts_cost, sr2.total_cost, sr2.completed_at,
               t.payment_method, t.transaction_date,
               u.full_name, u.email, u.phone, c.address
        FROM service_requests sr
        JOIN vehicles v ON sr.vehicle_id = v.vehicle_id
        JOIN customers c ON sr.customer_id = c.customer_id
        JOIN users u ON c.user_id = u.user_id
        LEFT JOIN service_records sr2 ON sr.request_id = sr2.request_id
        LEFT JOIN transactions t ON sr.request_id = t.request_id
        WHERE sr.request_id = $request_id AND c.user_id = $user_id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    header('Location: customer_dashboard.php');
    exit;
}
$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Record #<?= $request_id ?> - PhilStar Autoworks</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Base styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #faf0dc;
            min-height: 100vh;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 30px 20px;
        }

        .container {
            width: 100%;
            max-width: 900px;
        }

        /* ----- HEADER CARD (always visible) ----- */
        .header-card {
            background: #182978;
            color: white;
            border-radius: 24px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 15px 30px rgba(24, 41, 120, 0.2);
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .header-title h1 {
            font-size: 2rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-title h1 i {
            color: #acbfe6;
            font-size: 2rem;
        }

        .header-title p {
            color: #acbfe6;
            margin-top: 5px;
            font-size: 1rem;
            font-weight: 300;
        }

        .header-actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        /* ----- BUTTONS ----- */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px 24px;
            border: none;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #6688cc;
            color: white;
            box-shadow: 0 8px 16px rgba(102, 136, 204, 0.3);
        }

        .btn:hover {
            background: #182978;
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(24, 41, 120, 0.3);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid #6688cc;
            color: #6688cc;
            box-shadow: none;
        }

        .btn-outline:hover {
            background: #6688cc;
            color: white;
        }

        /* ----- SHARED CARD STYLE (for all content) ----- */
        .content-card {
            background: white;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border: 2px solid #6688cc;
        }

        /* ----- STATUS BADGE (for non-completed) ----- */
        .status-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: capitalize;
            letter-spacing: 0.3px;
        }

        .status-pending {
            background: #acbfe6;
            color: #182978;
        }

        .status-confirmed {
            background: #6688cc;
            color: white;
        }

        .status-in-progress {
            background: #182978;
            color: white;
        }

        .status-completed {
            background: #2ecc71;
            color: white;
        }

        .status-cancelled {
            background: #e74c3c;
            color: white;
        }

        /* ----- SECTION HEADINGS (used in both invoice and simple card) ----- */
        .section-heading {
            color: #182978;
            font-size: 1.3rem;
            font-weight: 600;
            margin: 20px 0 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 2px solid #f0e8d8;
            padding-bottom: 8px;
        }

        .section-heading i {
            color: #6688cc;
        }

        .section-heading:first-of-type {
            margin-top: 0;
        }

        /* ----- INFO ROWS (used in both) ----- */
        .info-row {
            display: flex;
            margin-bottom: 12px;
        }

        .info-label {
            font-weight: 600;
            width: 150px;
            color: #555;
        }

        .info-value {
            color: #2c3e50;
            flex: 1;
            word-break: break-word;
        }

        /* ===== INVOICE STYLES (only for completed) ===== */
        .invoice-header {
            text-align: center;
            border-bottom: 2px solid #3498db;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        .invoice-header .logo {
            max-width: 150px;
            margin-bottom: 10px;
        }

        .invoice-header h1 {
            color: #2c3e50;
            margin: 0;
            font-size: 2rem;
        }

        .invoice-header .shop-details {
            color: #7f8c8d;
            margin-top: 5px;
            font-size: 0.95rem;
        }

        .invoice-header p {
            color: #4a5568;
            margin: 3px 0;
        }

        .invoice-total {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-top: 15px;
        }

        .invoice-total .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .invoice-total .info-label {
            width: auto;
            font-size: 18px;
            font-weight: bold;
        }

        .invoice-total .info-value {
            font-size: 20px;
            font-weight: bold;
            text-align: right;
        }

        .paid-badge {
            background: #2ecc71;
            color: white;
            padding: 8px 25px;
            border-radius: 50px;
            font-size: 1.2rem;
            font-weight: 600;
            display: inline-block;
            margin: 20px 0;
        }

        .invoice-footer {
            margin-top: 30px;
            text-align: center;
            color: #7f8c8d;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }

        .receipt-note {
            font-style: italic;
            color: #182978;
            font-weight: 500;
            margin-top: 10px;
        }

        /* ----- RESPONSIVE ----- */
        @media (max-width: 600px) {
            body { padding: 15px; }
            .header-card {
                flex-direction: column;
                align-items: flex-start;
                padding: 20px;
            }
            .header-actions {
                width: 100%;
            }
            .btn {
                width: 100%;
            }
            .info-row {
                flex-direction: column;
                gap: 5px;
            }
            .info-label {
                width: auto;
            }
            .invoice-total .info-row {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- HEADER CARD (always visible) -->
        <div class="header-card">
            <div class="header-title">
                <h1>
                    <i class="fas fa-clipboard-list"></i> Service Record #<?= $request_id ?>
                </h1>
                <p>Requested on <?= date('F d, Y', strtotime($row['created_at'])) ?></p>
            </div>
            <div class="header-actions">
                <a href="customer_dashboard.php" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i> Back to History
                </a>
                <!-- No print button for customer -->
            </div>
        </div>

        <?php if ($row['status'] == 'completed'): ?>
        <!-- ========== COMPLETED SERVICE = full invoice ========== -->
        <div class="content-card">
            <div class="invoice-header">
                <img src="assets/images/logo.png" alt="Philstar Autoworks" class="logo" onerror="this.style.display='none'">
                <h1>Philstar Autoworks</h1>
                <div class="shop-details">
                    <p>Bahayang Pag-asa, 2A Avenida Rizal, Bacoor, Cavite</p>
                    <p>0919 458 3828 | kherslyn11@gmail.com</p>
                </div>
                <p>Date: <?= date('F d, Y', strtotime($row['transaction_date'] ?? $row['completed_at'] ?? 'now')) ?></p>
            </div>

            <!-- Customer Information -->
            <div class="section-heading"><i class="fas fa-user"></i> Customer Information</div>
            <div class="info-row">
                <span class="info-label">Name:</span>
                <span class="info-value"><?= htmlspecialchars($row['full_name']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Contact:</span>
                <span class="info-value"><?= htmlspecialchars($row['phone']) ?> | <?= htmlspecialchars($row['email']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Address:</span>
                <span class="info-value"><?= htmlspecialchars($row['address']) ?></span>
            </div>

            <!-- Vehicle Information -->
            <div class="section-heading"><i class="fas fa-car"></i> Vehicle Information</div>
            <div class="info-row">
                <span class="info-label">Plate Number:</span>
                <span class="info-value"><?= htmlspecialchars($row['plate_number']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Vehicle:</span>
                <span class="info-value"><?= htmlspecialchars($row['brand'] . ' ' . $row['model']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Odometer:</span>
                <span class="info-value"><?= number_format($row['odometer']) ?> km</span>
            </div>
            <div class="info-row">
                <span class="info-label">Chassis:</span>
                <span class="info-value"><?= htmlspecialchars($row['chassis_number']) ?></span>
            </div>

            <!-- Service Details -->
            <div class="section-heading"><i class="fas fa-tools"></i> Service Details</div>
            <div class="info-row">
                <span class="info-label">Concerns:</span>
                <span class="info-value"><?= nl2br(htmlspecialchars($row['concerns'] ?? 'N/A')) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Diagnosis:</span>
                <span class="info-value"><?= nl2br(htmlspecialchars($row['diagnosis'] ?? 'N/A')) ?></span>
            </div>
            <?php if (!empty($row['parts_used'])): ?>
            <div class="info-row">
                <span class="info-label">Parts Used:</span>
                <span class="info-value"><?= nl2br(htmlspecialchars($row['parts_used'])) ?></span>
            </div>
            <?php endif; ?>
            <div class="info-row">
                <span class="info-label">Labor Cost:</span>
                <span class="info-value">₱<?= number_format($row['labor_cost'] ?? 0, 2) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Parts Cost:</span>
                <span class="info-value">₱<?= number_format($row['parts_cost'] ?? 0, 2) ?></span>
            </div>
            <div class="invoice-total">
                <div class="info-row">
                    <span class="info-label">TOTAL AMOUNT:</span>
                    <span class="info-value">₱<?= number_format($row['total_cost'] ?? 0, 2) ?></span>
                </div>
            </div>
            <div class="info-row">
                <span class="info-label">Payment Method:</span>
                <span class="info-value"><?= ucfirst($row['payment_method'] ?? 'Cash') ?></span>
            </div>

            <div style="text-align: center;">
                <span class="paid-badge">PAID</span>
            </div>

            <div class="invoice-footer">
                <p>Thank you for choosing Philstar Autoworks!</p>
                <!-- <p>This is a computer-generated invoice. No signature required.</p> -->
                <p class="receipt-note"><i class="fas fa-receipt"></i> This will serve as your online receipt.</p>
            </div>
        </div>

        <?php else: ?>
        <!-- ========== NON-COMPLETED SERVICE = single card with basic info ========== -->
        <div class="content-card">
            <!-- Vehicle Information -->
            <div class="section-heading"><i class="fas fa-car"></i> Vehicle Information</div>
            <div class="info-row">
                <span class="info-label">Plate Number:</span>
                <span class="info-value"><?= htmlspecialchars($row['plate_number']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Brand / Model:</span>
                <span class="info-value"><?= htmlspecialchars($row['brand'] . ' ' . $row['model']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Odometer:</span>
                <span class="info-value"><?= number_format($row['odometer']) ?> km</span>
            </div>
            <div class="info-row">
                <span class="info-label">Chassis Number:</span>
                <span class="info-value"><?= htmlspecialchars($row['chassis_number']) ?></span>
            </div>

            <!-- Service Request -->
            <div class="section-heading"><i class="fas fa-clipboard"></i> Service Request</div>
            <div class="info-row">
                <span class="info-label">Preferred Date:</span>
                <span class="info-value"><?= date('F d, Y', strtotime($row['preferred_date'])) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Preferred Time:</span>
                <span class="info-value"><?= $row['preferred_time'] ? date('h:i A', strtotime($row['preferred_time'])) : 'Any time' ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Concerns:</span>
                <span class="info-value"><?= nl2br(htmlspecialchars($row['concerns'])) ?></span>
            </div>
            <?php if (!empty($row['additional_notes'])): ?>
            <div class="info-row">
                <span class="info-label">Additional Notes:</span>
                <span class="info-value"><?= nl2br(htmlspecialchars($row['additional_notes'])) ?></span>
            </div>
            <?php endif; ?>
            <div class="info-row">
                <span class="info-label">Current Status:</span>
                <span class="info-value">
                    <span class="status-badge status-<?= strtolower($row['status']) ?>">
                        <?= $row['status'] ?>
                    </span>
                </span>
            </div>

            <!-- Note about future invoice -->
            <div style="margin-top: 25px; padding-top: 15px; border-top: 1px dashed #acbfe6; text-align: center; color: #6688cc;">
                <i class="fas fa-info-circle"></i> This service is still <strong><?= $row['status'] ?></strong>. The full invoice will be available upon completion.
            </div>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>