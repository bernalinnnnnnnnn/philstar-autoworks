<?php
require_once 'backend/config.php';
require_once 'backend/customer_check.php';

$user_id = $_SESSION['user_id'];
$cust_res = mysqli_query($conn, "SELECT customer_id FROM customers WHERE user_id = $user_id");
$cust_row = mysqli_fetch_assoc($cust_res);
$customer_id = $cust_row['customer_id'];

// Fetch unread notification count for the logged‑in customer (optional, for initial bell display)
$notif_count_res = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM notifications WHERE user_id = $user_id AND is_read = 0");
$notif_count = mysqli_fetch_assoc($notif_count_res)['cnt'];

$sql = "SELECT sr.*, v.plate_number, v.brand, v.model 
        FROM service_requests sr
        JOIN vehicles v ON sr.vehicle_id = v.vehicle_id
        WHERE sr.customer_id = $customer_id
        ORDER BY sr.created_at DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Service History - PhilStar Autoworks</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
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
        }

        .dashboard {
            width: 100%;
            max-width: 1400px;
            padding: 30px 20px;
        }

        /* ----- HEADER CARD (modified to include notification bell) ----- */
        .header-card {
            background: #182978;
            color: white;
            border-radius: 24px;
            padding: 30px;
            margin-bottom: 40px;
            box-shadow: 0 15px 30px rgba(24, 41, 120, 0.2);
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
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
            font-size: 2.2rem;
        }

        .header-title p {
            color: #acbfe6;
            margin-top: 8px;
            font-size: 1.1rem;
            font-weight: 300;
        }

        .header-actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
        }

        /* ----- NOTIFICATION BELL ----- */
        .notification-bell {
            position: relative;
            margin-right: 10px;
        }

        .notification-bell .bell-btn {
            background: none;
            border: none;
            font-size: 1.8rem;
            color: white;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .notification-bell .bell-btn:hover {
            transform: scale(1.1);
        }

        .customer-notification-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #e74c3c;
            color: white;
            font-size: 0.7rem;
            font-weight: 600;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #182978;
        }

        /* ----- BUTTONS ----- */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 28px;
            border: none;
            border-radius: 60px;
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

        .btn-danger {
            background: #e74c3c;
            box-shadow: 0 8px 16px rgba(231, 76, 60, 0.2);
        }

        .btn-danger:hover {
            background: #c0392b;
        }

        .btn-small {
            padding: 6px 14px;
            font-size: 0.85rem;
            border-radius: 30px;
            gap: 6px;
            box-shadow: 0 4px 8px rgba(102, 136, 204, 0.2);
        }

        .btn-small:hover {
            transform: translateY(-2px);
        }

        /* ----- SERVICE CARD GRID ----- */
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
        }

        .service-card {
            background: white;
            border-radius: 24px;
            padding: 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border: 1px solid #acbfe6;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 35px rgba(24, 41, 120, 0.1);
            border-color: #6688cc;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0e8d8;
        }

        .request-id {
            font-weight: 700;
            font-size: 1.2rem;
            color: #182978;
            background: #acbfe6;
            padding: 4px 12px;
            border-radius: 30px;
        }

        .request-date {
            color: #6688cc;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .vehicle-info {
            margin: 15px 0;
            padding: 12px;
            background: #faf0dc;
            border-radius: 16px;
            border-left: 5px solid #6688cc;
        }

        .vehicle-info p {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #182978;
            font-weight: 500;
        }

        .vehicle-info i {
            color: #6688cc;
            width: 20px;
        }

        .concerns-preview {
            margin: 15px 0;
            color: #4a5568;
            font-size: 0.95rem;
            line-height: 1.5;
            flex-grow: 1;
        }

        .concerns-preview i {
            color: #6688cc;
            margin-right: 5px;
        }

        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #f0e8d8;
        }

        /* ----- STATUS BADGES ----- */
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

        /* ----- EMPTY STATE ----- */
        .empty-state {
            text-align: center;
            padding: 70px 30px;
            background: white;
            border-radius: 40px;
            border: 3px dashed #acbfe6;
            max-width: 600px;
            margin: 40px auto;
        }

        .empty-state i {
            font-size: 5rem;
            color: #acbfe6;
            margin-bottom: 25px;
        }

        .empty-state h2 {
            color: #182978;
            font-size: 2rem;
            margin-bottom: 15px;
        }

        .empty-state p {
            color: #6688cc;
            font-size: 1.2rem;
            margin-bottom: 30px;
        }

        /* ===== NOTIFICATION MODAL & TOAST STYLES (new) ===== */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(24, 41, 120, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 24px;
            width: 100%;
            max-width: 500px;
            max-height: 90vh;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(24, 41, 120, 0.3);
            animation: modalSlideIn 0.3s ease;
            border: 2px solid #6688cc;
        }

        @keyframes modalSlideIn {
            from { opacity: 0; transform: translateY(-50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .modal-header {
            padding: 20px;
            border-bottom: 1px solid #acbfe6;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #182978;
            color: white;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 24px;
            color: white;
            cursor: pointer;
            opacity: 0.8;
        }

        .modal-close:hover {
            opacity: 1;
        }

        .modal-body {
            padding: 20px;
            overflow-y: auto;
            max-height: 60vh;
        }

        .modal-footer {
            padding: 15px 20px;
            border-top: 1px solid #acbfe6;
            text-align: right;
        }

        .notification-item {
            padding: 12px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: background 0.2s;
        }
        .notification-item:hover {
            background: #acbfe6;
        }
        .notification-item.unread {
            background: rgba(172, 191, 230, 0.3);
        }
        .notification-item .time {
            font-size: 12px;
            color: #6688cc;
            margin-top: 5px;
        }

        /* Toast container and toasts */
        #customerToastContainer {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999;
        }

        .toast {
            background: white;
            border-left: 4px solid #6688cc;
            box-shadow: 0 5px 15px rgba(24, 41, 120, 0.2);
            border-radius: 8px;
            padding: 15px 20px;
            margin-bottom: 10px;
            min-width: 250px;
            max-width: 350px;
            animation: slideIn 0.3s ease;
            position: relative;
            cursor: pointer;
        }
        .toast.success { border-left-color: #2ecc71; }
        .toast.warning { border-left-color: #f39c12; }
        .toast.error { border-left-color: #e74c3c; }
        .toast.info { border-left-color: #6688cc; }

        .toast-title {
            font-weight: 600;
            margin-bottom: 5px;
            color: #182978;
        }
        .toast-message {
            font-size: 14px;
            color: #4a5568;
        }
        .toast-close {
            position: absolute;
            top: 10px;
            right: 10px;
            cursor: pointer;
            color: #999;
            font-size: 18px;
        }
        .toast-close:hover {
            color: #333;
        }

        /* ===== RESPONSIVE TWEAKS ===== */
        @media (max-width: 600px) {
            .header-card {
                flex-direction: column;
                align-items: flex-start;
                padding: 25px;
            }

            .header-actions {
                width: 100%;
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .card-grid {
                grid-template-columns: 1fr;
            }

            .service-card {
                padding: 20px;
            }

            .card-footer {
                flex-wrap: wrap;
                gap: 10px;
            }

            .card-footer .status-badge,
            .card-footer .btn-small {
                flex: 1 1 auto;
                min-width: 120px;
                text-align: center;
                justify-content: center;
                display: flex;
                align-items: center;
            }

            .card-footer .btn-small {
                padding: 8px 12px;
            }

            .modal-content {
                max-width: 95%;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <!-- HEADER CARD (with notification bell added) -->
        <div class="header-card">
            <div class="header-title">
                <h1>
                    <i class="fas fa-history"></i> My Service History
                </h1>
                <p>Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?></p>
            </div>
            <div class="header-actions">
                <!-- Notification Bell -->
                <div class="notification-bell">
                    <button class="bell-btn" onclick="viewCustomerNotifications()">
                        <i class="fas fa-bell"></i>
                        <span class="customer-notification-count"><?= $notif_count ?></span>
                    </button>
                </div>
                <a href="inquiry.php" class="btn">
                    <i class="fas fa-plus-circle"></i> New Request
                </a>
                <a href="logout.php" class="btn btn-danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>

        <?php if (mysqli_num_rows($result) > 0): ?>
        <!-- GRID OF SERVICE CARDS -->
        <div class="card-grid">
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="service-card">
                <div class="card-header">
                    <span class="request-id">#<?= $row['request_id'] ?></span>
                    <span class="request-date"><i class="far fa-calendar-alt"></i> <?= date('M d, Y', strtotime($row['created_at'])) ?></span>
                </div>
                
                <div class="vehicle-info">
                    <p><i class="fas fa-car"></i> <?= htmlspecialchars($row['brand'] . ' ' . $row['model']) ?></p>
                    <p style="margin-top:5px;"><i class="fas fa-id-card"></i> <?= htmlspecialchars($row['plate_number']) ?></p>
                </div>

                <div class="concerns-preview">
                    <i class="fas fa-exclamation-circle"></i> 
                    <?= htmlspecialchars(substr($row['concerns'], 0, 70)) ?><?= strlen($row['concerns']) > 70 ? '...' : '' ?>
                </div>

                <div class="card-footer">
                    <span class="status-badge status-<?= strtolower($row['status']) ?>">
                        <?= $row['status'] ?>
                    </span>
                    <a href="view_service.php?id=<?= $row['request_id'] ?>" class="btn btn-small">
                        <i class="fas fa-eye"></i> Details
                    </a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <!-- EMPTY STATE -->
        <div class="empty-state">
            <i class="fas fa-clipboard-list"></i>
            <h2>No Service Requests Yet</h2>
            <p>Your vehicle is ready for its first check-up!</p>
            <a href="inquiry.php" class="btn">Schedule Service Now</a>
        </div>
        <?php endif; ?>
    </div>

    <!-- NOTIFICATION MODAL (hidden by default) -->
    <div class="modal" id="customerNotificationModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-bell"></i> Notifications</h3>
                <button class="modal-close" onclick="closeModal('customerNotificationModal')">&times;</button>
            </div>
            <div class="modal-body" id="customerNotificationList">
                <p style="text-align:center;">Loading...</p>
            </div>
            <div class="modal-footer">
                <button class="btn-small secondary" onclick="markAllCustomerNotificationsRead()">Mark All as Read</button>
            </div>
        </div>
    </div>

    <!-- TOAST CONTAINER (created by JavaScript if missing, but we include for safety) -->
    <div id="customerToastContainer"></div>

    <script>
        // --------------------------------------------------------------
        // CUSTOMER NOTIFICATION SYSTEM
        // --------------------------------------------------------------
        let customerLastNotificationCount = <?= $notif_count ?>; // start with current count
        let customerNotificationCheckInterval;

        function startCustomerNotificationPolling() {
            fetchCustomerNotifications();
            customerNotificationCheckInterval = setInterval(fetchCustomerNotifications, 30000);
        }

        function fetchCustomerNotifications() {
            fetch('backend/get_customer_notifications.php?_=' + Date.now())
                .then(res => res.json())
                .then(data => {
                    if (data.unread_count === undefined) return;
                    const countEl = document.querySelector('.customer-notification-count');
                    if (countEl) countEl.innerText = data.unread_count;

                    if (data.unread_count > customerLastNotificationCount) {
                        fetchNewCustomerNotificationDetails();
                    }
                    customerLastNotificationCount = data.unread_count;
                })
                .catch(err => console.error('Error fetching customer notifications:', err));
        }

        function fetchNewCustomerNotificationDetails() {
            fetch('backend/get_customer_notifications.php?list=1&_=' + Date.now())
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.notifications && data.notifications.length > 0) {
                        const latest = data.notifications[0];
                        showCustomerToast(latest.notification_id, latest.title, latest.message);
                    }
                })
                .catch(err => console.error('Error fetching notification details:', err));
        }

        function showCustomerToast(notifId, title, message) {
            const toastContainer = document.getElementById('customerToastContainer');
            if (!toastContainer) return;

            const toast = document.createElement('div');
            toast.className = 'toast info';
            toast.setAttribute('data-id', notifId);
            toast.innerHTML = `
                <div class="toast-close" onclick="event.stopPropagation(); this.parentElement.remove();">&times;</div>
                <div class="toast-title">${title}</div>
                <div class="toast-message">${message}</div>
            `;
            toast.addEventListener('click', function(e) {
                if (e.target.classList.contains('toast-close')) return;
                toast.remove();
                handleCustomerNotificationClick(notifId, message);
            });
            toastContainer.appendChild(toast);
            setTimeout(() => { if (toast.parentElement) toast.remove(); }, 8000);
        }

        function viewCustomerNotifications() {
            loadCustomerNotificationList();
            document.getElementById('customerNotificationModal').classList.add('active');
        }

        function loadCustomerNotificationList() {
            fetch('backend/get_customer_notifications.php?list=1&_=' + Date.now())
                .then(res => res.json())
                .then(data => {
                    const listDiv = document.getElementById('customerNotificationList');
                    if (!listDiv) return;
                    if (!data.success || !data.notifications || data.notifications.length === 0) {
                        listDiv.innerHTML = '<p style="text-align:center; color:#7f8c8d;">No new notifications</p>';
                        return;
                    }
                    let html = '';
                    data.notifications.forEach(notif => {
                        const escapedMessage = notif.message.replace(/'/g, "\\'");
                        html += `
                            <div class="notification-item unread" onclick="handleCustomerNotificationClick(${notif.notification_id}, '${escapedMessage}')">
                                <strong>${notif.title}</strong>
                                <div>${notif.message}</div>
                                <div class="time">${new Date(notif.created_at).toLocaleString()}</div>
                            </div>
                        `;
                    });
                    listDiv.innerHTML = html;
                })
                .catch(err => {
                    console.error('Error loading notification list:', err);
                    const listDiv = document.getElementById('customerNotificationList');
                    if (listDiv) listDiv.innerHTML = '<p style="text-align:center; color:#e74c3c;">Failed to load notifications</p>';
                });
        }

        function markCustomerNotificationRead(id, callback) {
            fetch('backend/mark_notifications_read.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'notification_id=' + id
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    fetchCustomerNotifications();
                    loadCustomerNotificationList();
                    if (callback) callback();
                }
            })
            .catch(err => console.error('Error marking notification read:', err));
        }

        function handleCustomerNotificationClick(notifId, message) {
            markCustomerNotificationRead(notifId, function() {
                // Extract request ID from message (format: "#123")
                const match = message.match(/#(\d+)/);
                if (match && match[1]) {
                    const requestId = match[1];
                    // Redirect to a page showing the service request details
                    // Adjust this URL to match your actual service details page.
                    window.location.href = 'view_service.php?id=' + requestId;
                } else {
                    // Fallback: just close modal
                    closeModal('customerNotificationModal');
                }
            });
        }

        function markAllCustomerNotificationsRead() {
            fetch('backend/mark_notifications_read.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'mark_all=1'
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    fetchCustomerNotifications();
                    document.getElementById('customerNotificationList').innerHTML = '<p style="text-align:center; color:#7f8c8d;">No new notifications</p>';
                }
            })
            .catch(err => console.error('Error marking all read:', err));
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            startCustomerNotificationPolling();
            // Toast container already exists in HTML, but if not, create it
            if (!document.getElementById('customerToastContainer')) {
                const div = document.createElement('div');
                div.id = 'customerToastContainer';
                div.style.position = 'fixed';
                div.style.bottom = '20px';
                div.style.right = '20px';
                div.style.zIndex = '9999';
                document.body.appendChild(div);
            }
        });
    </script>
</body>
</html>