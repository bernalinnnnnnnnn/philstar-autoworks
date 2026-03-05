<?php
require_once 'backend/config.php';
require_once 'backend/admin_check.php';

// ----- STATS FOR DASHBOARD CARDS -----
$today = date('Y-m-d');
$income_today = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COALESCE(SUM(amount),0) as total FROM transactions WHERE DATE(transaction_date) = '$today'"
))['total'];

$services_today = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COUNT(*) as total FROM service_requests WHERE DATE(created_at) = '$today'"
))['total'];

$month_start = date('Y-m-01');
$new_customers = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COUNT(*) as total FROM users WHERE role='customer' AND DATE(created_at) >= '$month_start'"
))['total'];

// Low stock count (quantity < 10)
$low_stock = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COUNT(*) as total FROM inventory WHERE quantity < 10"
))['total'];

$admin_id = $_SESSION['user_id'];
$unread = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COUNT(*) as total FROM notifications WHERE user_id = $admin_id AND is_read = 0"
))['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - PhilStar Autoworks</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.css">
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
<style>
    /* ==== (All your existing CSS remains exactly the same) ==== */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    :root {
        --primary-dark: #182978;
        --primary-medium: #6688cc;
        --primary-light: #acbfe6;
        --background-soft: #faf0dc;
        --white: #ffffff;
        --text-dark: #2c3e50;
        --text-light: #6c757d;
        --success: #2ecc71;
        --danger: #e74c3c;
        --warning: #f39c12;
    }

    body {
        background: var(--background-soft);
        height: 100vh;
        overflow: hidden;
    }

    .dashboard-container {
        display: flex;
        height: 100vh;
        background: var(--background-soft);
    }

    /* ===== SIDEBAR ===== */
    .sidebar {
        width: 250px;
        background: var(--background-soft);
        color: var(--primary-dark);
        position: fixed;
        height: 100vh;
        display: flex;
        flex-direction: column;
        transition: transform 0.3s ease;
        z-index: 1000;
        box-shadow: 2px 0 10px rgba(0,0,0,0.05);
        border-right: 1px solid var(--primary-light);
    }

    .sidebar-header {
        padding: 20px;
        border-bottom: 1px solid var(--primary-light);
        display: flex;
        align-items: center;
        gap: 12px;
        flex-shrink: 0;
    }

    .sidebar-header img {
        height: 40px;
        filter: none;
    }

    .sidebar-header h3 {
        font-size: 18px;
        font-weight: 600;
        color: var(--primary-dark);
        margin: 0;
    }

    .sidebar-menu {
        flex: 1;
        overflow-y: auto;
        padding: 20px 0 0 0;
    }

    .sidebar-menu::-webkit-scrollbar {
        width: 4px;
    }
    .sidebar-menu::-webkit-scrollbar-track {
        background: var(--primary-light);
    }
    .sidebar-menu::-webkit-scrollbar-thumb {
        background: var(--primary-medium);
        border-radius: 4px;
    }

    .menu-section {
        margin-bottom: 15px;
    }

    .menu-section h4 {
        padding: 0 20px 10px;
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--primary-medium);
        margin: 0;
    }

    .menu-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 20px;
        color: var(--primary-dark);
        text-decoration: none;
        transition: all 0.2s ease;
        border-left: 3px solid transparent;
        font-weight: 400;
        font-size: 15px;
        line-height: 1.4;
    }

    .menu-item i {
        width: 20px;
        text-align: center;
        color: var(--primary-medium);
        font-size: 16px;
    }

    .menu-item:hover {
        background: var(--primary-light);
        color: var(--primary-dark);
        border-left-color: var(--primary-dark);
    }

    .menu-item:hover i {
        color: var(--primary-dark);
    }

    .menu-item.active {
        background: var(--primary-medium);
        color: white;
        border-left-color: var(--primary-dark);
        font-weight: 500;
    }

    .menu-item.active i {
        color: white;
    }

    .user-profile {
        padding: 20px;
        border-top: 1px solid var(--primary-light);
        background: rgba(172, 191, 230, 0.2);
        display: flex;
        align-items: center;
        gap: 12px;
        flex-shrink: 0;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        background: var(--primary-medium);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        color: white;
        font-size: 16px;
    }

    .user-info h4 {
        font-size: 14px;
        font-weight: 600;
        color: var(--primary-dark);
        margin: 0 0 4px;
    }

    .user-info span {
        font-size: 12px;
        color: var(--primary-medium);
    }

    /* MAIN CONTENT */
    .main-content {
        flex: 1;
        margin-left: 250px;
        height: 100vh;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
    }

    /* TOP BAR */
    .top-bar {
        background: var(--white);
        padding: 15px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        position: sticky;
        top: 0;
        z-index: 100;
        flex-shrink: 0;
    }

    .top-bar-left {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .menu-toggle {
        background: none;
        border: none;
        font-size: 20px;
        color: var(--primary-dark);
        cursor: pointer;
        display: none;
    }

    .page-title h1 {
        font-size: 24px;
        font-weight: 600;
        color: var(--primary-dark);
    }

    .top-bar-right {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    /* NOTIFICATIONS */
    .notifications {
        position: relative;
    }

    .notification-btn {
        background: none;
        border: none;
        font-size: 20px;
        color: var(--primary-dark);
        cursor: pointer;
        position: relative;
    }

    .notification-count {
        position: absolute;
        top: -5px;
        right: -5px;
        background: var(--danger);
        color: white;
        font-size: 12px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* DASHBOARD CONTENT */
    .dashboard-content {
        padding: 30px;
        flex: 1;
    }

    /* STATS CARDS */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: var(--white);
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        display: flex;
        align-items: center;
        gap: 20px;
        transition: transform 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.1);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: white;
    }

    .stat-icon.income {
        background: linear-gradient(135deg, #2ecc71, #27ae60);
    }
    .stat-icon.services {
        background: linear-gradient(135deg, var(--primary-medium), var(--primary-dark));
    }
    .stat-icon.customers {
        background: linear-gradient(135deg, #9b59b6, #8e44ad);
    }
    .stat-icon.inventory {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
    }

    .stat-info h3 {
        font-size: 24px;
        font-weight: 600;
        color: var(--primary-dark);
        margin-bottom: 5px;
    }

    .stat-info p {
        color: var(--text-light);
        font-size: 14px;
        margin: 0;
    }

    .stat-change {
        font-size: 12px;
        margin-top: 5px;
    }
    .stat-change.positive { color: var(--success); }
    .stat-change.negative { color: var(--danger); }

    /* CHARTS GRID */
    .charts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    @media (max-width: 1200px) {
        .charts-grid { grid-template-columns: 1fr; }
    }

    .chart-card {
        background: var(--white);
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .chart-card h3 {
        font-size: 18px;
        font-weight: 600;
        color: var(--primary-dark);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .chart-container {
        height: 300px;
        position: relative;
    }

    /* RECENT ACTIVITY */
    .recent-activity {
        background: var(--white);
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        margin-bottom: 30px;
    }

    .activity-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .activity-header h3 {
        font-size: 18px;
        font-weight: 600;
        color: var(--primary-dark);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .activity-list {
        max-height: 400px;
        overflow-y: auto;
    }

    .activity-item {
        padding: 15px 0;
        border-bottom: 1px solid #eee;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .activity-item:last-child { border-bottom: none; }

    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 14px;
    }
    .activity-icon.service { background: var(--primary-medium); }
    .activity-icon.payment { background: var(--success); }
    .activity-icon.inquiry { background: #9b59b6; }
    .activity-icon.inventory { background: var(--danger); }

    .activity-content {
        flex: 1;
    }
    .activity-content h4 {
        font-size: 14px;
        font-weight: 600;
        color: var(--primary-dark);
        margin-bottom: 5px;
    }
    .activity-content p {
        font-size: 13px;
        color: var(--text-light);
        margin: 0;
    }
    .activity-time {
        font-size: 12px;
        color: #95a5a6;
    }

    /* DATA TABLES */
    .data-table-container {
        background: var(--white);
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        margin-bottom: 30px;
        overflow-x: auto;
    }

    .data-table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .data-table-header h3 {
        font-size: 18px;
        font-weight: 600;
        color: var(--primary-dark);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .table-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    /* BUTTONS */
    .btn-action {
        padding: 8px 16px;
        background: var(--primary-medium);
        color: white;
        border: none;
        border-radius: 30px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.3s;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        white-space: nowrap;
    }

    .btn-action:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(0,0,0,0.15);
    }

    .btn-action.secondary {
        background: var(--primary-light);
        color: var(--primary-dark);
    }

    .btn-action.secondary:hover {
        background: var(--primary-medium);
        color: white;
    }

    /* New danger button style for delete */
    .btn-action.danger {
        background: var(--danger);
        color: white;
    }
    .btn-action.danger:hover {
        background: #c0392b;
    }

    .btn-action:active {
        transform: translateY(0);
    }

    /* TABLES */
    table.data-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }

    table.data-table th {
        background: #f8f9fa;
        padding: 12px 15px;
        text-align: left;
        font-weight: 600;
        color: var(--primary-dark);
        border-bottom: 2px solid var(--primary-light);
        font-size: 14px;
    }

    table.data-table td {
        padding: 12px 15px;
        border-bottom: 1px solid #dee2e6;
        font-size: 14px;
        color: var(--text-dark);
    }

    table.data-table tbody tr {
        transition: background 0.2s;
    }

    table.data-table tbody tr:hover {
        background: rgba(172, 191, 230, 0.2);
        cursor: pointer;
    }

    /* STATUS BADGES */
    .status-badge {
        padding: 4px 8px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 500;
        display: inline-block;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .status-badge:hover {
        transform: scale(1.05);
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .status-pending { background: #ffeaa7; color: #d63031; }
    .status-confirmed { background: #a29bfe; color: #2d3436; }
    .status-in-progress { background: #74b9ff; color: #2d3436; }
    .status-completed { background: #55efc4; color: #2d3436; }
    .status-cancelled { background: #fab1a0; color: #2d3436; }

    /* MODALS */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 1000;
        align-items: center;
        justify-content: center;
        padding: 15px;
    }
    .modal.active { display: flex; }

    .modal-content {
        background: white;
        border-radius: 12px;
        width: 100%;
        max-width: 800px;
        max-height: 90vh;
        overflow-y: auto;
        animation: modalSlideIn 0.3s ease;
        padding: 0; /* padding controlled by header/body */
    }

    @keyframes modalSlideIn {
        from { opacity: 0; transform: translateY(-50px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .modal-header {
        padding: 20px;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: var(--white);
        position: sticky;
        top: 0;
        z-index: 10;
        border-radius: 12px 12px 0 0;
    }

    .modal-header h3 {
        font-size: 20px;
        font-weight: 600;
        color: var(--primary-dark);
    }

    .modal-close {
        background: none;
        border: none;
        font-size: 24px;
        color: var(--text-light);
        cursor: pointer;
        line-height: 1;
        transition: color 0.2s, transform 0.2s;
    }

    .modal-close:hover {
        color: var(--primary-dark);
        transform: scale(1.1);
    }

    .modal-body {
        padding: 20px;
    }

    /* FORMS */
    .form-group {
        margin-bottom: 20px; /* increased from 15px to give more room */
    }
    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: 500;
        color: var(--primary-dark);
    }
    .form-group .required { color: var(--danger); }

    .form-control {
        width: 100%;
        padding: 10px 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        font-family: 'Poppins', sans-serif;
        transition: all 0.3s;
        background: #fff;
    }
    .form-control:focus {
        outline: none;
        border-color: var(--primary-medium);
        box-shadow: 0 0 0 3px rgba(102, 136, 204, 0.2);
    }

    /* Style select dropdowns to match inputs – extra bottom margin to prevent overlap */
    select.form-control {
        appearance: none;
        background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236688cc' stroke-width='2'><polyline points='6 9 12 15 18 9'/></svg>");
        background-repeat: no-repeat;
        background-position: right 15px center;
        background-size: 16px;
        padding-right: 40px;
        margin-bottom: 10px; /* extra space for dropdown */
    }

    /* Ensure selects inside modals have enough room below */
    .modal-body select.form-control {
        margin-bottom: 20px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    /* SEARCH SUGGESTIONS */
    .search-filters { margin-bottom: 20px; }
    .suggestions-container { position: relative; }

    .search-filters input[type="text"] {
        width: 100%;
        padding: 12px 20px 12px 45px;
        border-radius: 30px;
        border: 1px solid #ddd;
        font-size: 15px;
        background: white url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="%23999" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>') no-repeat 15px center;
        background-size: 18px;
        font-family: 'Poppins', sans-serif;
    }

    .search-filters input[type="text"]:focus {
        border-color: var(--primary-medium);
        box-shadow: 0 0 0 3px rgba(102,136,204,0.2);
        outline: none;
    }

    .suggestions-list {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        border: 1px solid var(--primary-light);
        border-top: none;
        border-radius: 0 0 12px 12px;
        box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        z-index: 2000; /* very high to stay above modals */
        max-height: 250px;
        overflow-y: auto;
        display: none;
    }

    .suggestions-list.show {
        display: block;
    }

    .suggestion-item {
        padding: 12px 16px;
        cursor: pointer;
        border-bottom: 1px solid #f0f0f0;
        font-size: 14px;
        transition: background 0.2s;
    }

    .suggestion-item:hover {
        background: var(--primary-light);
    }

    .suggestion-item:last-child {
        border-bottom: none;
    }

    /* TOAST */
    #toastContainer {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 9999;
    }

    .toast {
        background: white;
        border-left: 4px solid var(--primary-medium);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        border-radius: 8px;
        padding: 15px 20px;
        margin-bottom: 10px;
        min-width: 250px;
        max-width: 350px;
        animation: slideIn 0.3s ease;
        position: relative;
    }
    .toast.success { border-left-color: var(--success); }
    .toast.warning { border-left-color: var(--warning); }
    .toast.error { border-left-color: var(--danger); }

    .toast-title { font-weight: 600; margin-bottom: 5px; color: var(--primary-dark); }
    .toast-message { font-size: 14px; color: var(--text-light); }
    .toast-close {
        position: absolute;
        top: 10px;
        right: 10px;
        cursor: pointer;
        color: #999;
        font-size: 18px;
    }

    /* CUSTOMER DETAILS MODAL */
    .detail-row {
        display: flex;
        margin-bottom: 10px;
        border-bottom: 1px solid #f0f0f0;
        padding-bottom: 8px;
    }
    .detail-label {
        font-weight: 600;
        width: 150px;
        color: var(--primary-dark);
    }
    .detail-value { flex: 1; color: var(--text-dark); }

    .history-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }
    .history-table th {
        background: #f8f9fa;
        padding: 10px;
        text-align: left;
        font-size: 13px;
        color: var(--primary-dark);
    }
    .history-table td {
        padding: 10px;
        border-bottom: 1px solid #eee;
        font-size: 13px;
    }

    /* TABS */
    .tabs {
        display: flex;
        border-bottom: 1px solid #eee;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 5px;
    }
    .tab-btn {
        padding: 10px 20px;
        background: none;
        border: none;
        border-bottom: 2px solid transparent;
        font-size: 14px;
        font-weight: 500;
        color: var(--text-light);
        cursor: pointer;
        transition: all 0.3s;
        font-family: 'Poppins', sans-serif;
    }
    .tab-btn:hover {
        color: var(--primary-dark);
        background: rgba(172, 191, 230, 0.3);
        border-radius: 30px 30px 0 0;
    }
    .tab-btn.active {
        color: var(--primary-dark);
        border-bottom-color: var(--primary-medium);
    }
    .tab-content { display: none; }
    .tab-content.active { display: block; }

    /* NOTIFICATION ITEMS */
    .notification-item {
        padding: 12px;
        border-bottom: 1px solid #eee;
        cursor: pointer;
        transition: background 0.2s;
    }
    .notification-item:hover { background: var(--primary-light); }
    .notification-item.unread { background: rgba(172, 191, 230, 0.3); }
    .notification-item .time {
        font-size: 12px;
        color: var(--text-light);
        margin-top: 5px;
    }

    /* MISC */
    #viewInquiryBody p {
        white-space: pre-wrap;
        word-break: break-word;
    }

    /* FOCUS STYLES FOR ACCESSIBILITY */
    .form-control:focus,
    .btn-action:focus,
    .menu-item:focus,
    .tab-btn:focus,
    .modal-close:focus {
        outline: 2px solid var(--primary-medium);
        outline-offset: 2px;
    }

    /* ===== ENHANCED MOBILE RESPONSIVENESS ===== */
    @media (max-width: 992px) {
        .sidebar {
            transform: translateX(-100%);
        }
        .sidebar.active {
            transform: translateX(0);
            box-shadow: 2px 0 20px rgba(0,0,0,0.1);
        }
        .main-content {
            margin-left: 0;
        }
        .menu-toggle {
            display: block;
        }
        .stats-grid {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        }
        .menu-item, .btn-action, .notification-btn, .tab-btn {
            cursor: pointer;
            -webkit-tap-highlight-color: transparent;
        }
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        .top-bar {
            padding: 12px 15px;
        }
        .top-bar-right {
            gap: 10px;
        }
        .page-title h1 {
            font-size: 20px;
        }
        .dashboard-content {
            padding: 20px 15px;
        }
        .form-row {
            grid-template-columns: 1fr;
            gap: 0;
        }
        .table-actions {
            width: 100%;
            justify-content: flex-start;
        }
        .btn-action {
            padding: 10px 14px;
            font-size: 14px;
        }
        .data-table-header {
            flex-direction: column;
            align-items: flex-start;
        }
        .stat-card {
            padding: 15px;
            gap: 15px;
        }
        .stat-icon {
            width: 50px;
            height: 50px;
            font-size: 20px;
        }
        .stat-info h3 {
            font-size: 22px;
        }
        .chart-container {
            height: 250px;
        }
        .modal-content {
            max-width: 95%;
            margin: 10px;
        }
        .modal-header h3 {
            font-size: 18px;
        }
        .suggestions-list {
            max-height: 200px;
            font-size: 14px;
        }
        .suggestion-item {
            padding: 10px 12px;
        }
    }

    @media (max-width: 576px) {
        .dashboard-content {
            padding: 15px 10px;
        }
        .stat-card {
            padding: 12px;
            gap: 12px;
        }
        .stat-icon {
            width: 45px;
            height: 45px;
            font-size: 18px;
        }
        .stat-info h3 {
            font-size: 20px;
        }
        .btn-action {
            width: 100%;
            justify-content: center;
            margin-bottom: 8px;
            padding: 12px;
        }
        .table-actions {
            flex-direction: column;
            width: 100%;
        }
        .top-bar-left {
            gap: 10px;
        }
        .page-title h1 {
            font-size: 18px;
        }
        .notification-btn {
            font-size: 18px;
        }
        .form-footer {
            flex-direction: column;
            gap: 10px;
        }
        .form-footer .btn-action {
            margin-bottom: 0;
        }
        table.data-table th,
        table.data-table td {
            padding: 10px 8px;
            font-size: 13px;
        }
        .status-badge {
            font-size: 11px;
            padding: 3px 6px;
        }
        .activity-item {
            padding: 12px 0;
            gap: 10px;
        }
        .activity-icon {
            width: 35px;
            height: 35px;
            font-size: 12px;
        }
        .activity-content h4 {
            font-size: 13px;
        }
        .activity-content p {
            font-size: 12px;
        }
    }

    @media (max-width: 400px) {
        .top-bar {
            padding: 10px;
        }
        .menu-toggle {
            font-size: 18px;
        }
        .page-title h1 {
            font-size: 16px;
        }
        .user-avatar {
            width: 35px;
            height: 35px;
            font-size: 14px;
        }
        .user-info h4 {
            font-size: 13px;
        }
        .user-info span {
            font-size: 11px;
        }
    }
</style>
</head>
<body>
    <div class="dashboard-container">
        <!-- SIDEBAR -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <img src="assets/images/logo.png" alt="PhilStar Autoworks" onerror="this.style.display='none';">
                <h3>Admin Panel</h3>
            </div>
            <div class="sidebar-menu">
                <div class="menu-section">
                    <h4>Dashboard</h4>
                    <a href="#dashboard" class="menu-item active" onclick="showTab('dashboard'); return false;">
                        <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
                    </a>
                </div>
                <div class="menu-section">
                    <h4>Customer Management</h4>
                    <a href="#customers" class="menu-item" onclick="showTab('customers'); loadCustomers(); return false;">
                        <i class="fas fa-users"></i> <span>Customers</span>
                    </a>
                    <a href="#inquiries" class="menu-item" onclick="showTab('inquiries'); loadInquiries(); return false;">
                        <i class="fas fa-clipboard-list"></i> <span>Service Inquiries</span>
                    </a>
                </div>
                <div class="menu-section">
                    <h4>Operations</h4>
                    <a href="#inventory" class="menu-item" onclick="showTab('inventory'); loadInventory(); return false;">
                        <i class="fas fa-boxes"></i> <span>Inventory</span>
                    </a>
                    <a href="#services" class="menu-item" onclick="showTab('services'); loadServiceRecords(); return false;">
                        <i class="fas fa-tools"></i> <span>Service Records</span>
                    </a>
                </div>
                <div class="menu-section">
                    <h4>Financial</h4>
                    <a href="#income" class="menu-item" onclick="showTab('income'); loadIncomeSummary(); loadWeeklyChart(); loadTransactions(); loadExpenses(); return false;">
                        <i class="fas fa-chart-line"></i> <span>Income Tracking</span>
                    </a>
                </div>
                <div class="menu-section">
                    <h4>Administration</h4>
                    <a href="#staff" class="menu-item" onclick="showTab('staff'); loadStaff(); return false;">
                        <i class="fas fa-user-cog"></i> <span>Staff Management</span>
                    </a>
                </div>
            </div>
            <div class="user-profile">
                <div class="user-avatar"><?= strtoupper(substr($_SESSION['user_name'],0,2)) ?></div>
                <div class="user-info">
                    <h4><?= htmlspecialchars($_SESSION['user_name']) ?></h4>
                    <span>Administrator</span>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content" id="mainContent">
            <!-- TOP BAR -->
            <div class="top-bar">
                <div class="top-bar-left">
                    <button class="menu-toggle" onclick="toggleSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="page-title">
                        <h1 id="pageTitle">Dashboard Overview</h1>
                    </div>
                </div>
                <div class="top-bar-right">
                    <div class="notifications">
                        <button class="notification-btn" onclick="viewNotifications()">
                            <i class="fas fa-bell"></i>
                            <span class="notification-count"><?= $unread ?></span>
                        </button>
                    </div>
                    <button class="btn-action secondary" onclick="logout()">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </div>
            </div>

            <!-- DASHBOARD CONTENT (ALL TABS) -->
            <div class="dashboard-content" id="dashboardContent">
                <!-- DASHBOARD TAB -->
                <div id="dashboard-tab" class="tab-content active">
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon income"><i class="fas fa-money-bill-wave"></i></div>
                            <div class="stat-info">
                                <h3>₱<?= number_format($income_today, 2) ?></h3>
                                <p>Today's Income</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon services"><i class="fas fa-tools"></i></div>
                            <div class="stat-info">
                                <h3><?= $services_today ?></h3>
                                <p>Services Today</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon customers"><i class="fas fa-users"></i></div>
                            <div class="stat-info">
                                <h3><?= $new_customers ?></h3>
                                <p>New Customers (Month)</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon inventory"><i class="fas fa-box"></i></div>
                            <div class="stat-info">
                                <h3><?= $low_stock ?></h3>
                                <p>Low Stock Items</p>
                                <?php if ($low_stock > 0): ?>
                                <div class="stat-change negative"><i class="fas fa-exclamation-circle"></i> Needs attention</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="charts-grid">
                        <div class="chart-card">
                            <h3><i class="fas fa-chart-line"></i> Weekly Income Trend</h3>
                            <div class="chart-container">
                                <canvas id="incomeChart"></canvas>
                            </div>
                        </div>
                        <div class="chart-card">
                            <h3><i class="fas fa-chart-pie"></i> Payment Methods</h3>
                            <div class="chart-container">
                                <canvas id="paymentChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="recent-activity">
                        <div class="activity-header">
                            <h3><i class="fas fa-history"></i> Recent Activity</h3>
                            <button class="btn-action secondary" onclick="loadRecentActivity()"><i class="fas fa-sync"></i> Refresh</button>
                        </div>
                        <div class="activity-list" id="recentActivityList">
                            <div style="text-align:center; padding:20px;">Loading...</div>
                        </div>
                    </div>

                    <div class="data-table-container">
                        <div class="data-table-header">
                            <h3><i class="fas fa-clipboard-list"></i> Recent Service Inquiries</h3>
                            <div class="table-actions">
                                <button class="btn-action" onclick="showTabByName('inquiries'); loadInquiries();"><i class="fas fa-eye"></i> View All</button>
                            </div>
                        </div>
                        <table class="data-table" id="recent-inquiries-table">
                            <thead>
                                <tr><th>Date</th><th>Customer</th><th>Vehicle</th><th>Concerns</th><th>Status</th><th>Actions</th></tr>
                            </thead>
                            <tbody id="recentInquiriesTbody">
                                <?php
                                $recent = mysqli_query($conn, "
                                    SELECT sr.request_id, sr.created_at, u.full_name, v.plate_number, sr.concerns, sr.status
                                    FROM service_requests sr
                                    JOIN customers c ON sr.customer_id = c.customer_id
                                    JOIN users u ON c.user_id = u.user_id
                                    JOIN vehicles v ON sr.vehicle_id = v.vehicle_id
                                    ORDER BY sr.created_at DESC LIMIT 5
                                ");
                                while ($row = mysqli_fetch_assoc($recent)):
                                ?>
                                <tr>
                                    <td><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                                    <td><?= $row['full_name'] ?></td>
                                    <td><?= $row['plate_number'] ?></td>
                                    <td><?= htmlspecialchars(substr($row['concerns'],0,40)) ?>...</td>
                                    <td><span class="status-badge status-<?= $row['status'] ?>"><?= ucfirst(str_replace('-', ' ', $row['status'])) ?></span></td>
                                    <td>
                                        <button class="btn-action" onclick="viewInquiry(<?= $row['request_id'] ?>)">
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- CUSTOMERS TAB -->
                <div id="customers-tab" class="tab-content">
                    <div class="data-table-container">
                        <div class="data-table-header">
                            <h3><i class="fas fa-users"></i> Customer Management</h3>
                            <div class="table-actions">
                                <button class="btn-action" onclick="openAddCustomerModal()"><i class="fas fa-user-plus"></i> Add Customer</button>
                            </div>
                        </div>
                        <div class="search-filters">
                            <div class="suggestions-container">
                                <input type="text" id="customerSearch" placeholder="Search customers..." autocomplete="off">
                                <div id="customerSuggestions" class="suggestions-list"></div>
                            </div>
                        </div>
                        <table class="data-table" id="customers-table">
                            <thead>
                                <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Total Services</th><th>Total Spent</th><th>Last Service</th><th>Actions</th></tr>
                            </thead>
                            <tbody id="customersTbody">
                                <tr><td colspan="8" style="text-align:center;">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- INQUIRIES TAB (with search) -->
                <div id="inquiries-tab" class="tab-content">
                    <div class="data-table-container">
                        <div class="data-table-header">
                            <h3><i class="fas fa-clipboard-list"></i> Service Inquiries</h3>
                            <div class="table-actions">
                                <button class="btn-action" onclick="filterInquiries('all')">All</button>
                                <button class="btn-action secondary" onclick="filterInquiries('pending')">Pending</button>
                                <button class="btn-action secondary" onclick="filterInquiries('today')">Today</button>
                            </div>
                        </div>
                        <!-- Search bar added -->
                        <div class="search-filters">
                            <div class="suggestions-container">
                                <input type="text" id="inquirySearch" placeholder="Search by customer name or plate..." autocomplete="off">
                                <div id="inquirySuggestions" class="suggestions-list"></div>
                            </div>
                        </div>
                        <table class="data-table" id="inquiries-table">
                            <thead>
                                <tr><th>ID</th><th>Date</th><th>Customer</th><th>Vehicle</th><th>Concerns</th><th>Status</th><th>Actions</th></tr>
                            </thead>
                            <tbody id="inquiriesTbody">
                                <tr><td colspan="7" style="text-align:center;">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- INVENTORY TAB (Updated -> Date) -->
                <div id="inventory-tab" class="tab-content">
                    <div class="data-table-container">
                        <div class="data-table-header">
                            <h3><i class="fas fa-boxes"></i> Parts Inventory</h3>
                            <div class="table-actions">
                                <button class="btn-action" onclick="openAddPartModal()"><i class="fas fa-plus"></i> Add New Part</button>
                            </div>
                        </div>
                        <div class="search-filters">
                            <div class="suggestions-container">
                                <input type="text" id="inventorySearch" placeholder="Search parts..." autocomplete="off">
                                <div id="inventorySuggestions" class="suggestions-list"></div>
                            </div>
                        </div>
                        <table class="data-table" id="inventory-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Part Name</th>
                                    <th>Part #</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                    <th>Supplier</th>
                                    <th>Date</th> <!-- Changed from "Updated" -->
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="inventoryTbody">
                                <tr><td colspan="8" style="text-align:center;">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- SERVICE RECORDS TAB -->
                <div id="services-tab" class="tab-content">
                    <div class="data-table-container">
                        <div class="data-table-header">
                            <h3><i class="fas fa-tools"></i> Service Records</h3>
                            <div class="table-actions">
                                <!-- no export -->
                            </div>
                        </div>
                        <div class="search-filters">
                            <div class="suggestions-container">
                                <input type="text" id="serviceSearch" placeholder="Search by customer name or plate..." autocomplete="off">
                                <div id="serviceSuggestions" class="suggestions-list"></div>
                            </div>
                        </div>
                        <table class="data-table" id="service-records-table">
                            <thead>
                                <tr><th>Request ID</th><th>Customer</th><th>Vehicle</th><th>Diagnosis</th><th>Total Cost</th><th>Status</th><th>Completed</th><th>Actions</th></tr>
                            </thead>
                            <tbody id="serviceRecordsTbody">
                                <tr><td colspan="8" style="text-align:center;">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- INCOME TRACKING TAB -->
                <div id="income-tab" class="tab-content">
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon income"><i class="fas fa-money-bill-wave"></i></div>
                            <div class="stat-info"><h3 id="todayIncome">₱0.00</h3><p>Today's Income</p></div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon income"><i class="fas fa-calendar-week"></i></div>
                            <div class="stat-info"><h3 id="weekIncome">₱0.00</h3><p>This Week</p></div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon income"><i class="fas fa-calendar-alt"></i></div>
                            <div class="stat-info"><h3 id="monthIncome">₱0.00</h3><p>This Month</p></div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon inventory"><i class="fas fa-shopping-cart"></i></div>
                            <div class="stat-info"><h3 id="weekExpense">₱0.00</h3><p>This Week Expenses</p></div>
                        </div>
                    </div>
                    <div class="charts-grid">
                        <div class="chart-card">
                            <h3><i class="fas fa-chart-line"></i> Weekly Income (Last 7 Weeks)</h3>
                            <div class="chart-container"><canvas id="incomeChart2"></canvas></div>
                        </div>
                        <div class="chart-card">
                            <h3><i class="fas fa-chart-pie"></i> Income vs Expenses</h3>
                            <div class="chart-container"><canvas id="incomeExpenseChart"></canvas></div>
                        </div>
                    </div>
                    <div class="data-table-container">
                        <div class="data-table-header">
                            <h3><i class="fas fa-receipt"></i> Recent Transactions</h3>
                        </div>
                        <table class="data-table" id="transactions-table">
                            <thead>
                            <tr>
                              <th>Date</th>
                              <th>Customer</th>
                              <th>Vehicle</th>
                              <th>Service</th>
                              <th>Amount</th>
                              <th>Payment</th>
                              <th>Actions</th>
                              </tr>
                           </thead>
                            <tbody id="transactionsTbody"><tr><td colspan="6">Loading...</td></tr></tbody>
                        </table>
                    </div>
                    <div class="data-table-container">
                        <div class="data-table-header">
                            <h3><i class="fas fa-shopping-cart"></i> Expenses</h3>
                            <button class="btn-action" onclick="openAddExpenseModal()"><i class="fas fa-plus"></i> Add Expense</button>
                        </div>
                        <table class="data-table" id="expenses-table">
                            <thead><tr><th>Date</th><th>Description</th><th>Category</th><th>Amount</th><th>Actions</th></tr></thead>
                            <tbody id="expensesTbody"><tr><td colspan="5">Loading...</td></tr></tbody>
                        </table>
                    </div>
                </div>

                <!-- STAFF MANAGEMENT TAB -->
                <div id="staff-tab" class="tab-content">
                    <div class="data-table-container">
                        <div class="data-table-header">
                            <h3><i class="fas fa-users-cog"></i> Admin Staff Management</h3>
                            <div class="table-actions">
                                <!-- <button class="btn-action" onclick="openAddAdminModal()">
                                    <i class="fas fa-user-plus"></i> Add New Admin
                                </button> -->
                            </div>
                        </div>
                        <table class="data-table" id="staff-table">
                            <thead>
                                <tr><th>ID</th><th>Full Name</th><th>Email</th><th>Registered</th><th>Actions</th></tr>
                            </thead>
                            <tbody id="staffTbody">
                                <tr><td colspan="5" style="text-align:center;">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- ========== MODALS ========== -->
    <!-- ADD CUSTOMER MODAL -->
    <div class="modal" id="addCustomerModal">
        <div class="modal-content" style="max-width:600px;">
            <div class="modal-header">
                <h3>Add New Customer</h3>
                <button class="modal-close" onclick="closeModal('addCustomerModal')">&times;</button>
            </div>
            <div class="modal-body">
                <form id="addCustomerForm" method="POST">
                    <div class="form-group">
                        <label>Full Name <span class="required">*</span></label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Email <span class="required">*</span></label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Phone <span class="required">*</span></label>
                            <input type="tel" name="phone" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Address <span class="required">*</span></label>
                        <textarea name="address" rows="2" class="form-control" required></textarea>
                    </div>
                    <hr style="margin:20px 0;">
                    <h4 style="margin-bottom:15px;">Vehicle Information (Optional)</h4>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Plate Number</label>
                            <input type="text" name="plate_number" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Brand</label>
                            <input type="text" name="brand" class="form-control" placeholder="e.g., Chevrolet">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Model</label>
                            <input type="text" name="model" class="form-control" placeholder="e.g., Malibu">
                        </div>
                        <div class="form-group">
                            <label>Chassis Number</label>
                            <input type="text" name="chassis_number" class="form-control" placeholder="Last 6 characters">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Odometer (km)</label>
                        <input type="number" name="odometer" class="form-control" min="0">
                    </div>
                    <div class="form-group">
                        <label>Concerns (Optional)</label>
                        <textarea name="concerns" rows="3" class="form-control" placeholder="Describe any issues with the vehicle..."></textarea>
                    </div>
                    <div class="form-footer" style="display:flex; gap:10px; justify-content:flex-end; margin-top:20px;">
                        <button type="submit" class="btn-action">Save Customer</button>
                        <button type="button" class="btn-action secondary" onclick="closeModal('addCustomerModal')">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<!-- VIEW CUSTOMER MODAL -->
<div class="modal" id="viewCustomerModal">
    <div class="modal-content" style="max-width:700px;">
        <div class="modal-header">
            <h3>Customer Details</h3>
            <button class="modal-close" onclick="closeModal('viewCustomerModal')">&times;</button>
        </div>
        <div class="modal-body" id="viewCustomerBody">
            <div style="text-align:center;">Loading...</div>
        </div>
    </div>
</div>

    <!-- INVENTORY MODAL -->
    <div class="modal" id="inventoryModal">
        <div class="modal-content" style="max-width:500px;">
            <div class="modal-header">
                <h3 id="inventoryModalTitle">Add New Part</h3>
                <button class="modal-close" onclick="closeModal('inventoryModal')">&times;</button>
            </div>
            <div class="modal-body">
                <form id="inventoryForm" method="POST">
                    <input type="hidden" name="part_id" id="inv_part_id">
                    <div class="form-group">
                        <label>Part Name <span class="required">*</span></label>
                        <input type="text" name="part_name" id="inv_part_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Part Number</label>
                        <input type="text" name="part_number" id="inv_part_number" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Quantity <span class="required">*</span></label>
                        <input type="number" name="quantity" id="inv_quantity" class="form-control" min="0" required>
                    </div>
                    <div class="form-group">
                        <label>Unit Price (₱) <span class="required">*</span></label>
                        <input type="number" step="0.01" name="unit_price" id="inv_unit_price" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Supplier</label>
                        <input type="text" name="supplier" id="inv_supplier" class="form-control">
                    </div>
                    <div class="form-footer" style="display:flex; gap:10px; justify-content:flex-end;">
                        <button type="submit" class="btn-action">Save Part</button>
                        <button type="button" class="btn-action secondary" onclick="closeModal('inventoryModal')">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- EXPENSE MODAL -->
    <div class="modal" id="expenseModal">
        <div class="modal-content" style="max-width:500px;">
            <div class="modal-header">
                <h3 id="expenseModalTitle">Add Expense</h3>
                <button class="modal-close" onclick="closeModal('expenseModal')">&times;</button>
            </div>
            <div class="modal-body">
                <form id="expenseForm" method="POST">
                    <div class="form-group">
                        <label>Description <span class="required">*</span></label>
                        <input type="text" name="description" id="exp_description" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Amount (₱) <span class="required">*</span></label>
                        <input type="number" step="0.01" name="amount" id="exp_amount" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <input type="text" name="category" id="exp_category" class="form-control" placeholder="e.g., Rent, Utilities">
                    </div>
                    <div class="form-group">
                        <label>Date <span class="required">*</span></label>
                        <input type="date" name="expense_date" id="exp_date" class="form-control" required>
                    </div>
                    <div class="form-footer" style="display:flex; gap:10px; justify-content:flex-end;">
                        <button type="submit" class="btn-action">Save Expense</button>
                        <button type="button" class="btn-action secondary" onclick="closeModal('expenseModal')">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- SERVICE EDIT MODAL -->
    <div class="modal" id="serviceModal">
        <div class="modal-content" style="max-width:700px;">
            <div class="modal-header">
                <h3>Edit Service Record</h3>
                <button class="modal-close" onclick="closeModal('serviceModal')">&times;</button>
            </div>
            <div class="modal-body">
                <form id="serviceForm" method="POST">
                    <input type="hidden" name="request_id" id="service_request_id">
                    <div class="form-group">
                        <label>Diagnosis / Work Performed</label>
                        <textarea name="diagnosis" id="service_diagnosis" rows="3" class="form-control"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Parts Used</label>
                        <textarea name="parts_used" id="service_parts_used" rows="2" class="form-control" placeholder="Part names, quantities, etc."></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Labor Cost (₱)</label>
                            <input type="number" step="0.01" name="labor_cost" id="service_labor_cost" class="form-control" value="0">
                        </div>
                        <div class="form-group">
                            <label>Parts Cost (₱)</label>
                            <input type="number" step="0.01" name="parts_cost" id="service_parts_cost" class="form-control" value="0">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" id="service_status" class="form-control">
                                <option value="pending">Pending</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="in-progress">In Progress</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Payment Method (if completed)</label>
                            <select name="payment_method" id="service_payment" class="form-control">
                                <option value="cash">Cash</option>
                                <option value="gcash">GCash</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="credit_card">Credit Card</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-footer" style="display:flex; gap:10px; justify-content:flex-end;">
                        <button type="submit" class="btn-action">Update Service</button>
                        <button type="button" class="btn-action secondary" onclick="closeModal('serviceModal')">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<!-- ADD ADMIN MODAL (simplified) -->
<!-- <div class="modal" id="addAdminModal">
    <div class="modal-content" style="max-width:500px;">
        <div class="modal-header">
            <h3>Add New Administrator</h3>
            <button class="modal-close" onclick="closeModal('addAdminModal')">&times;</button>
        </div>
        <div class="modal-body">
            <form id="addAdminForm" method="POST">
                <div class="form-group">
                    <label>Full Name <span class="required">*</span></label>
                    <input type="text" name="full_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Email <span class="required">*</span></label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Password <span class="required">*</span></label>
                    <input type="password" name="password" class="form-control" required minlength="8">
                </div>
                <-- Confirm password removed -->
                <!-- <div class="form-footer" style="display:flex; gap:10px; justify-content:flex-end;">
                    <button type="submit" class="btn-action">Create Admin</button>
                    <button type="button" class="btn-action secondary" onclick="closeModal('addAdminModal')">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>  -->

    <!-- NOTIFICATION MODAL -->
    <div class="modal" id="notificationModal">
        <div class="modal-content" style="max-width:500px;">
            <div class="modal-header">
                <h3><i class="fas fa-bell"></i> Notifications</h3>
                <button class="modal-close" onclick="closeModal('notificationModal')">&times;</button>
            </div>
            <div class="modal-body" id="notificationList">
                <p style="text-align:center;">Loading...</p>
            </div>
            <div class="modal-footer" style="padding:15px; border-top:1px solid #eee; text-align:right;">
                <button class="btn-action secondary" onclick="markAllNotificationsRead()">Mark All as Read</button>
            </div>
        </div>
    </div>

    <!-- VIEW INQUIRY MODAL -->
<div class="modal" id="viewInquiryModal">
    <div class="modal-content" style="max-width:700px;">
        <div class="modal-header">
            <h3>Service Inquiry Details</h3>
            <button class="modal-close" onclick="closeModal('viewInquiryModal')">&times;</button>
        </div>
        <div class="modal-body" id="viewInquiryBody">
            <div style="text-align:center;">Loading...</div>
        </div>
    </div>
</div>

<!-- VIEW SERVICE RECORD MODAL -->
<div class="modal" id="viewServiceModal">
    <div class="modal-content" style="max-width:700px;">
        <div class="modal-header">
            <h3>Service Record Details</h3>
            <button class="modal-close" onclick="closeModal('viewServiceModal')">&times;</button>
        </div>
        <div class="modal-body" id="viewServiceBody">
            <div style="text-align:center;">Loading...</div>
        </div>
    </div>
</div>

<!-- VIEW TRANSACTION MODAL -->
<div class="modal" id="viewTransactionModal">
    <div class="modal-content" style="max-width:700px;">
        <div class="modal-header">
            <h3>Transaction Details</h3>
            <button class="modal-close" onclick="closeModal('viewTransactionModal')">&times;</button>
        </div>
        <div class="modal-body" id="viewTransactionBody">
            <div style="text-align:center;">Loading...</div>
        </div>
    </div>
</div>

    <!-- TOAST CONTAINER -->
    <div id="toastContainer" style="position:fixed; bottom:20px; right:20px; z-index:9999;"></div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <script>
        // --------------------------------------------------------------
        // GLOBAL VARIABLES & INIT
        // --------------------------------------------------------------
        let incomeChart, paymentChart, incomeChart2, incomeExpenseChart;
        let lastNotificationCount = <?= $unread ?>; // Single declaration
        let notificationCheckInterval;

        document.addEventListener('DOMContentLoaded', function() {
            initDashboardCharts();
            loadRecentActivity();
            startNotificationPolling();
            document.getElementById('exp_date').valueAsDate = new Date();

            // Inventory form submission
            document.getElementById('inventoryForm')?.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                fetch(this.action, { method: 'POST', body: formData })
                    .then(res => {
                        if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
                        return res.json();
                    })
                    .then(data => {
                        alert(data.message);
                        if (data.success) {
                            closeModal('inventoryModal');
                            loadInventory();
                            loadRecentActivity(); // <-- ADDED
                        }
                    })
                    .catch(err => {
                        console.error('Fetch error:', err);
                        alert('Failed to add part. Check console for details.');
                    });
            });
        });

        // --------------------------------------------------------------
        // SIDEBAR & TAB NAVIGATION
        // --------------------------------------------------------------
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }

        function showTab(tabName) {
            showTabByName(tabName);
        }

        function showTabByName(tabName) {
            document.querySelectorAll('.menu-item').forEach(el => {
                if (el.getAttribute('href') === '#' + tabName) {
                    el.classList.add('active');
                } else {
                    el.classList.remove('active');
                }
            });

            const titles = {
                'dashboard': 'Dashboard Overview',
                'customers': 'Customer Management',
                'inquiries': 'Service Inquiries',
                'inventory': 'Inventory Management',
                'services': 'Service Records',
                'income': 'Income Tracking',
                'staff': 'Staff Management'
            };
            document.getElementById('pageTitle').innerText = titles[tabName] || 'Dashboard';

            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            document.getElementById(tabName + '-tab').classList.add('active');

            if (window.innerWidth < 992) toggleSidebar();

            // Special handling for income tab charts (delay to ensure canvas is rendered)
            if (tabName === 'income') {
                setTimeout(() => {
                    loadIncomeSummary();
                    loadWeeklyChart();
                    loadTransactions();
                    loadExpenses();
                }, 200);
            }
        }

        // --------------------------------------------------------------
        // NOTIFICATION SYSTEM (fixed duplicate variable)
        // --------------------------------------------------------------
        function startNotificationPolling() {
            fetchNotifications();
            notificationCheckInterval = setInterval(fetchNotifications, 30000);
        }

        function fetchNotifications() {
            fetch('backend/get_notifications.php?_=' + Date.now())
                .then(res => {
                    if (!res.ok) {
                        throw new Error(`HTTP error ${res.status}`);
                    }
                    return res.json();
                })
                .then(data => {
                    if (data.unread_count === undefined) {
                        console.error('Invalid response format:', data);
                        return;
                    }
                    const newCount = data.unread_count;
                    const countEl = document.querySelector('.notification-count');
                    if (countEl) {
                        countEl.innerText = newCount;
                    }

                    if (newCount > lastNotificationCount) {
                        fetchNewNotificationsDetails();
                    }
                    lastNotificationCount = newCount;
                })
                .catch(err => {
                    console.error('Error fetching notifications:', err);
                });
        }

        function fetchNewNotificationsDetails() {
            fetch('backend/get_notifications.php?list=1&_=' + Date.now())
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.notifications && data.notifications.length > 0) {
                        const latest = data.notifications[0];
                        showToast(latest.title, latest.message);
                    }
                })
                .catch(err => {
                    console.error('Error fetching notification details:', err);
                });
        }

        function showToast(title, message, type = 'info') {
            const toastContainer = document.getElementById('toastContainer');
            if (!toastContainer) return;
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            toast.innerHTML = `
                <div class="toast-close" onclick="this.parentElement.remove()">&times;</div>
                <div class="toast-title">${title}</div>
                <div class="toast-message">${message}</div>
            `;
            toastContainer.appendChild(toast);
            setTimeout(() => {
                if (toast.parentElement) toast.remove();
            }, 5000);
        }

        function viewNotifications() {
            loadNotificationList();
            document.getElementById('notificationModal').classList.add('active');
        }

        function loadNotificationList() {
            fetch('backend/get_notifications.php?list=1&_=' + Date.now())
                .then(res => res.json())
                .then(data => {
                    const listDiv = document.getElementById('notificationList');
                    if (!listDiv) return;
                    if (!data.success || !data.notifications || data.notifications.length === 0) {
                        listDiv.innerHTML = '<p style="text-align:center; color:#7f8c8d;">No new notifications</p>';
                        return;
                    }
                    let html = '';
                    data.notifications.forEach(notif => {
                        html += `
                            <div class="notification-item unread" onclick="markNotificationRead(${notif.notification_id})">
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
                    const listDiv = document.getElementById('notificationList');
                    if (listDiv) {
                        listDiv.innerHTML = '<p style="text-align:center; color:#e74c3c;">Failed to load notifications</p>';
                    }
                });
        }

        function markNotificationRead(id) {
            fetch('backend/mark_notifications_read.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'notification_id=' + id
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    fetchNotifications();
                    loadNotificationList();
                }
            })
            .catch(err => console.error('Error marking notification read:', err));
        }

        function markAllNotificationsRead() {
            fetch('backend/mark_notifications_read.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'mark_all=1'
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    fetchNotifications();
                    document.getElementById('notificationList').innerHTML = '<p style="text-align:center; color:#7f8c8d;">No new notifications</p>';
                }
            })
            .catch(err => console.error('Error marking all read:', err));
        }

        // --------------------------------------------------------------
        // LOGOUT
        // --------------------------------------------------------------
        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = 'logout.php';
            }
        }

        // --------------------------------------------------------------
        // DASHBOARD CHARTS (with proper destruction and error handling)
        // --------------------------------------------------------------
        function initDashboardCharts() {
            // Destroy existing charts if any
            if (incomeChart) incomeChart.destroy();
            if (paymentChart) paymentChart.destroy();

            const incomeCtx = document.getElementById('incomeChart')?.getContext('2d');
            if (incomeCtx) {
                incomeChart = new Chart(incomeCtx, {
                    type: 'line',
                    data: {
                        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                        datasets: [{
                            label: 'Daily Income (₱)',
                            data: [12500, 18900, 15400, 27800, 20900, <?= $income_today ?>],
                            borderColor: '#3498db',
                            backgroundColor: 'rgba(52,152,219,0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: false }
                });
            }

            const paymentCtx = document.getElementById('paymentChart')?.getContext('2d');
            if (paymentCtx) {
                paymentChart = new Chart(paymentCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Cash', 'GCash', 'Bank Transfer', 'Credit Card'],
                        datasets: [{
                            data: [45, 30, 15, 10],
                            backgroundColor: ['#2ecc71','#3498db','#9b59b6','#e74c3c']
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: false }
                });
            }
        }

        // --------------------------------------------------------------
        // RECENT ACTIVITY
        // --------------------------------------------------------------
        function loadRecentActivity() {
            fetch('backend/get_recent_activity.php')
                .then(res => res.json())
                .then(data => {
                    let html = '';
                    data.forEach(item => {
                        html += `<div class="activity-item">
                            <div class="activity-icon ${item.type}"><i class="fas ${item.icon}"></i></div>
                            <div class="activity-content">
                                <h4>${item.title}</h4>
                                <p>${item.description} <br><small>by ${item.user} • ${item.time}</small></p>
                            </div>
                        </div>`;
                    });
                    document.getElementById('recentActivityList').innerHTML = html || '<div style="padding:20px; text-align:center;">No recent activity</div>';
                })
                .catch(() => {
                    document.getElementById('recentActivityList').innerHTML = '<div style="padding:20px; text-align:center;">Failed to load activity</div>';
                });
        }

        // --------------------------------------------------------------
        // CUSTOMER MANAGEMENT
        // --------------------------------------------------------------
        function loadCustomers(search = '') {
            fetch('backend/get_customers.php?search=' + encodeURIComponent(search))
                .then(res => res.json())
                .then(data => {
                    let html = '';
                    data.forEach(c => {
                        let totalServices = Number(c.total_services || 0).toLocaleString();
                        let totalSpent = Number(c.total_spent || 0).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2});
                        html += `<tr>
                            <td>${c.customer_id}</td>
                            <td>${c.full_name}</td>
                            <td>${c.email}</td>
                            <td>${c.phone || '-'}</td>
                            <td>${totalServices}</td>
                            <td>₱${totalSpent}</td>
                            <td>${c.last_service ? new Date(c.last_service).toLocaleDateString() : '-'}</td>
                            <td>
                                <button class="btn-action" onclick="viewCustomer(${c.customer_id})"><i class="fas fa-eye"></i></button>
                                <button class="btn-action secondary" onclick="window.open('print_customer_statement.php?id=${c.customer_id}', '_blank')"><i class="fas fa-print"></i></button>
                                <button class="btn-action danger" onclick="deleteCustomer(${c.customer_id})"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>`;
                    });
                    document.getElementById('customersTbody').innerHTML = html || '<tr><td colspan="8">No customers found</td></tr>';
                });
        }

        function openAddCustomerModal() {
            document.getElementById('addCustomerForm').reset();
            document.getElementById('addCustomerModal').classList.add('active');
        }

        document.getElementById('addCustomerForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            fetch('backend/add_customer.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                alert(data.message);
                if (data.success) {
                    closeModal('addCustomerModal');
                    loadCustomers();
                    loadRecentActivity(); // <-- ADDED
                }
            });
        });

        function viewCustomer(id) {
            fetch('backend/get_customer_details.php?id=' + id)
                .then(res => res.json())
                .then(data => {
                    if (data.error) {
                        alert('Error: ' + data.error);
                        return;
                    }

                    function formatDate(dateStr) {
                        if (!dateStr) return '-';
                        let d = new Date(dateStr);
                        return isNaN(d.getTime()) ? '-' : d.toLocaleDateString();
                    }

                    let memberSince = formatDate(data.created_at);

                    let html = `
                        <div class="detail-row"><span class="detail-label">Customer ID:</span><span class="detail-value">${data.customer_id}</span></div>
                        <div class="detail-row"><span class="detail-label">Full Name:</span><span class="detail-value">${data.full_name}</span></div>
                        <div class="detail-row"><span class="detail-label">Email:</span><span class="detail-value">${data.email}</span></div>
                        <div class="detail-row"><span class="detail-label">Phone:</span><span class="detail-value">${data.phone || '-'}</span></div>
                        <div class="detail-row"><span class="detail-label">Address:</span><span class="detail-value">${data.address || '-'}</span></div>
                        <div class="detail-row"><span class="detail-label">Member Since:</span><span class="detail-value">${memberSince}</span></div>
                        <h4 style="margin:20px 0 10px;">Vehicles</h4>
                        <table class="history-table">
                            <thead><tr><th>Plate</th><th>Brand/Model</th><th>Chassis</th><th>Odometer</th></tr></thead>
                            <tbody>
                    `;
                    if (data.vehicles && data.vehicles.length) {
                        data.vehicles.forEach(v => {
                            let odometer = Number(v.odometer || 0).toLocaleString();
                            html += `<tr><td>${v.plate_number}</td><td>${v.brand} ${v.model}</td><td>${v.chassis_number || '-'}</td><td>${odometer} km</td></tr>`;
                        });
                    } else {
                        html += `<tr><td colspan="4">No vehicles registered</td></tr>`;
                    }
                    html += `</tbody></table>
                        <h4 style="margin:20px 0 10px;">Service History</h4>
                        <table class="history-table">
                            <thead><tr><th>Date</th><th>Vehicle</th><th>Concerns</th><th>Status</th><th>Total Cost</th></tr></thead>
                            <tbody>
                    `;
                    if (data.services && data.services.length) {
                        data.services.forEach(s => {
                            let serviceDate = formatDate(s.created_at);
                            let totalCost = Number(s.total_cost || 0).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2});
                            let statusDisplay = s.status.charAt(0).toUpperCase() + s.status.slice(1).replace('-', ' ');
                            html += `<tr>
                                <td>${serviceDate}</td>
                                <td>${s.plate_number}</td>
                                <td style="max-width:300px; word-wrap:break-word;">${s.concerns}</td>
                                <td><span class="status-badge status-${s.status}">${statusDisplay}</span></td>
                                <td>₱${totalCost}</td>
                            </tr>`;
                        });
                    } else {
                        html += `<tr><td colspan="5">No service history</td></tr>`;
                    }
                    html += `</tbody></table>`;
                    html += `
                        <div style="text-align:right; margin-top:20px;">
                            <button class="btn-action" onclick="window.open('print_customer_statement.php?id=${data.customer_id}', '_blank')">
                                <i class="fas fa-print"></i> Print Statement
                            </button>
                        </div>
                    `;
                    document.getElementById('viewCustomerBody').innerHTML = html;
                    document.getElementById('viewCustomerModal').classList.add('active');
                })
                .catch(err => {
                    console.error('Error fetching customer details:', err);
                    alert('Failed to load customer details.');
                });
        }

        // --------------------------------------------------------------
        // DELETE CUSTOMER
        // --------------------------------------------------------------
        function deleteCustomer(id) {
            if (confirm('Are you sure you want to delete this customer? This will also delete all their vehicles, service records, and transactions.')) {
                fetch('backend/delete_customer.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'customer_id=' + id
                })
                .then(res => res.json())
                .then(data => {
                    alert(data.message);
                    if (data.success) {
                        loadCustomers();
                        loadRecentActivity(); // <-- ADDED
                    }
                })
                .catch(err => {
                    console.error('Error:', err);
                    alert('Failed to delete customer.');
                });
            }
        }

        // --------------------------------------------------------------
        // INVENTORY MANAGEMENT
        // --------------------------------------------------------------
        function loadInventory(search = '') {
            fetch('backend/get_inventory.php?search=' + encodeURIComponent(search))
                .then(res => res.json())
                .then(data => {
                    let html = '';
                    data.forEach(item => {
                        let lowStock = item.low_stock ? '<span class="status-badge status-pending" style="margin-left:8px;">Low Stock</span>' : '';
                        let quantity = Number(item.quantity).toLocaleString();
                        let price = Number(item.unit_price).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2});
                        html += `<tr>
                            <td>${item.part_id}</td>
                            <td>${item.part_name}</td>
                            <td>${item.part_number || '-'}</td>
                            <td>${quantity} ${lowStock}</td>
                            <td>₱${price}</td>
                            <td>${item.supplier || '-'}</td>
                            <td>${item.last_updated ? new Date(item.last_updated).toLocaleDateString() : '-'}</td>
                            <td>
                                <button class="btn-action" onclick="editPart(${item.part_id})"><i class="fas fa-edit"></i></button>
                                <button class="btn-action secondary" onclick="deletePart(${item.part_id})"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>`;
                    });
                    document.getElementById('inventoryTbody').innerHTML = html || '<tr><td colspan="8">No parts found.</td></tr>';
                });
        }

        function openAddPartModal() {
            document.getElementById('inventoryModalTitle').innerText = 'Add New Part';
            document.getElementById('inventoryForm').reset();
            document.getElementById('inv_part_id').value = '';
            document.getElementById('inventoryForm').action = 'backend/add_inventory.php';
            document.getElementById('inventoryModal').classList.add('active');
        }

        function editPart(id) {
            fetch('backend/get_inventory.php?part_id=' + id)
                .then(res => res.json())
                .then(data => {
                    document.getElementById('inventoryModalTitle').innerText = 'Edit Part';
                    document.getElementById('inv_part_id').value = data.part_id;
                    document.getElementById('inv_part_name').value = data.part_name;
                    document.getElementById('inv_part_number').value = data.part_number || '';
                    document.getElementById('inv_quantity').value = data.quantity;
                    document.getElementById('inv_unit_price').value = data.unit_price;
                    document.getElementById('inv_supplier').value = data.supplier || '';
                    document.getElementById('inventoryForm').action = 'backend/update_inventory.php';
                    document.getElementById('inventoryModal').classList.add('active');
                });
        }

        function deletePart(id) {
            if (confirm('Delete this part?')) {
                fetch('backend/delete_inventory.php', {
                    method: 'POST',
                    headers: {'Content-Type':'application/x-www-form-urlencoded'},
                    body: 'part_id=' + id
                })
                .then(res => res.json())
                .then(data => {
                    alert(data.message);
                    if (data.success) {
                        loadInventory();
                        loadRecentActivity(); // <-- ADDED
                    }
                });
            }
        }

        // --------------------------------------------------------------
        // EXPENSE MANAGEMENT
        // --------------------------------------------------------------
        function openAddExpenseModal() {
            document.getElementById('expenseForm').reset();
            document.getElementById('exp_date').valueAsDate = new Date();
            document.getElementById('expenseModal').classList.add('active');
        }

        document.getElementById('expenseForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            fetch('backend/add_expense.php', { method:'POST', body:formData })
                .then(res => res.json())
                .then(data => {
                    alert(data.message);
                    if (data.success) {
                        closeModal('expenseModal');
                        loadExpenses();
                        loadIncomeSummary();
                        loadRecentActivity(); // <-- ADDED
                    }
                });
        });

        function deleteExpense(id) {
            if (confirm('Delete this expense?')) {
                fetch('backend/delete_expense.php', {
                    method: 'POST',
                    headers: {'Content-Type':'application/x-www-form-urlencoded'},
                    body: 'expense_id=' + id
                })
                .then(res => res.json())
                .then(data => {
                    alert(data.message);
                    if (data.success) {
                        loadExpenses();
                        loadRecentActivity(); // <-- ADDED
                    }
                });
            }
        }

        // --------------------------------------------------------------
        // INCOME & EXPENSES (with chart fixes)
        // --------------------------------------------------------------
        function loadIncomeSummary() {
            fetch('backend/get_income_summary.php')
                .then(res => res.json())
                .then(data => {
                    document.getElementById('todayIncome').innerText = '₱' + Number(data.today.income).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2});
                    document.getElementById('weekIncome').innerText = '₱' + Number(data.week.income).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2});
                    document.getElementById('monthIncome').innerText = '₱' + Number(data.month.income).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2});
                    document.getElementById('weekExpense').innerText = '₱' + Number(data.week.expense).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2});

                    const ctx = document.getElementById('incomeExpenseChart')?.getContext('2d');
                    if (ctx) {
                        const income = parseFloat(data.week.income);
                        const expense = parseFloat(data.week.expense);
                        
                        if (incomeExpenseChart) {
                            incomeExpenseChart.destroy();
                            incomeExpenseChart = null;
                        }

                        incomeExpenseChart = new Chart(ctx, {
                            type: 'doughnut',
                            data: {
                                labels: ['Income', 'Expenses'],
                                datasets: [{
                                    data: [income, expense],
                                    backgroundColor: ['#2ecc71', '#e74c3c'],
                                    borderWidth: 0
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: { position: 'bottom' }
                                }
                            }
                        });
                    }
                })
                .catch(err => console.error('Income summary error:', err));
        }

        function loadWeeklyChart() {
            fetch('backend/get_weekly_income.php')
                .then(res => res.json())
                .then(data => {
                    if (!data || data.length === 0) {
                        console.warn('No weekly income data');
                        return;
                    }
                    const labels = data.map(d => d.week);
                    const values = data.map(d => d.income);
                    
                    if (incomeChart2) {
                        incomeChart2.destroy();
                        incomeChart2 = null;
                    }
                    
                    const ctx = document.getElementById('incomeChart2')?.getContext('2d');
                    if (ctx) {
                        incomeChart2 = new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: labels,
                                datasets: [{
                                    label: 'Weekly Income (₱)',
                                    data: values,
                                    borderColor: '#2ecc71',
                                    backgroundColor: 'rgba(46,204,113,0.1)',
                                    tension: 0.4
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false
                            }
                        });
                    }
                })
                .catch(err => console.error('Weekly chart error:', err));
        }

        function loadTransactions() {
            fetch('backend/get_transactions.php')
                .then(res => res.json())
                .then(data => {
                    let html = '';
                    data.forEach(t => {
                        let amount = Number(t.amount).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2});
                        let paymentDisplay = t.payment_method
                            .replace(/_/g, ' ')
                            .split(' ')
                            .map(word => word.charAt(0).toUpperCase() + word.slice(1))
                            .join(' ');
                        if (paymentDisplay.toLowerCase() === 'gcash') paymentDisplay = 'GCash';
                        html += `<tr>
                            <td>${new Date(t.transaction_date).toLocaleDateString()}</td>
                            <td>${t.customer_name}</td>
                            <td>${t.plate_number}</td>
                            <td>${t.concerns.substring(0,30)}...</td>
                            <td>₱${amount}</td>
                            <td>${paymentDisplay}</td>
                            <td>
                                <button class="btn-action" onclick="viewTransaction(${t.transaction_id})"><i class="fas fa-eye"></i></button>
                            </td>
                        </tr>`;
                    });
                    document.getElementById('transactionsTbody').innerHTML = html || '<tr><td colspan="7">No transactions</td></tr>';
                });
        }

        function loadExpenses() {
            fetch('backend/get_expenses.php')
                .then(res => res.json())
                .then(data => {
                    let html = '';
                    data.forEach(e => {
                        let amount = Number(e.amount).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2});
                        html += `<tr>
                            <td>${e.expense_date}</td>
                            <td>${e.description}</td>
                            <td>${e.category || '-'}</td>
                            <td>₱${amount}</td>
                            <td><button class="btn-action secondary" onclick="deleteExpense(${e.expense_id})"><i class="fas fa-trash"></i></button></td>
                        </tr>`;
                    });
                    document.getElementById('expensesTbody').innerHTML = html || '<tr><td colspan="5">No expenses</td></tr>';
                });
        }

        // --------------------------------------------------------------
        // SERVICE INQUIRIES (with search)
        // --------------------------------------------------------------
        function loadInquiries(filter = 'all', search = '') {
            let url = 'backend/get_inquiries.php?filter=' + filter;
            if (search) {
                url += '&search=' + encodeURIComponent(search);
            }
            fetch(url)
                .then(res => res.json())
                .then(data => {
                    let html = '';
                    data.forEach(sr => {
                        let statusDisplay = sr.status.charAt(0).toUpperCase() + sr.status.slice(1).replace('-', ' ');
                        html += `<tr>
                            <td>#${sr.request_id}</td>
                            <td>${new Date(sr.created_at).toLocaleDateString()}</td>
                            <td>${sr.full_name}</td>
                            <td>${sr.plate_number}</td>
                            <td>${sr.concerns.substring(0,40)}...</td>
                            <td><span class="status-badge status-${sr.status}">${statusDisplay}</span></td>
                            <td>
                                <button class="btn-action" onclick="viewInquiry(${sr.request_id})"><i class="fas fa-eye"></i></button>
                                <button class="btn-action secondary" onclick="editService(${sr.request_id})"><i class="fas fa-edit"></i></button>
                                <button class="btn-action danger" onclick="deleteInquiry(${sr.request_id})"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>`;
                    });
                    document.getElementById('inquiriesTbody').innerHTML = html || '<tr><td colspan="7">No inquiries found</td></tr>';
                });
        }

        function filterInquiries(filter) {
            document.getElementById('inquirySearch').value = '';
            loadInquiries(filter, '');
        }

        // --------------------------------------------------------------
        // DELETE INQUIRY
        // --------------------------------------------------------------
        function deleteInquiry(id) {
            if (confirm('Are you sure you want to delete this service inquiry?')) {
                fetch('backend/delete_inquiry.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'request_id=' + id
                })
                .then(res => res.json())
                .then(data => {
                    alert(data.message);
                    if (data.success) {
                        loadInquiries();
                        loadRecentActivity(); // <-- ADDED
                    }
                })
                .catch(err => {
                    console.error('Error:', err);
                    alert('Failed to delete inquiry.');
                });
            }
        }

        // --------------------------------------------------------------
        // SERVICE RECORDS
        // --------------------------------------------------------------
        function loadServiceRecords(search = '') {
            fetch('backend/get_service_records.php?search=' + encodeURIComponent(search))
                .then(res => res.json())
                .then(data => {
                    let html = '';
                    data.forEach(r => {
                        let totalCost = Number(r.total_cost || 0).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2});
                        let statusDisplay = r.status.charAt(0).toUpperCase() + r.status.slice(1).replace('-', ' ');
                        html += `<tr>
                            <td>#${r.request_id}</td>
                            <td>${r.customer_name}</td>
                            <td>${r.plate_number}</td>
                            <td>${r.diagnosis ? r.diagnosis.substring(0,30)+'...' : '-'}</td>
                            <td>₱${totalCost}</td>
                            <td><span class="status-badge status-${r.status}">${statusDisplay}</span></td>
                            <td>${r.completed_at ? new Date(r.completed_at).toLocaleDateString() : '-'}</td>
                            <td>
                                <button class="btn-action" onclick="viewServiceRecord(${r.request_id})"><i class="fas fa-eye"></i></button>
                                <button class="btn-action" onclick="editService(${r.request_id})"><i class="fas fa-edit"></i></button>
                                <button class="btn-action secondary" onclick="printService(${r.request_id})"><i class="fas fa-print"></i></button>
                            </td>
                        </tr>`;
                    });
                    document.getElementById('serviceRecordsTbody').innerHTML = html || '<tr><td colspan="8">No service records</td></tr>';
                });
        }

        // --------------------------------------------------------------
        // SERVICE EDIT & PRINT
        // --------------------------------------------------------------
        function editService(request_id) {
            fetch('backend/get_service_request.php?id=' + request_id)
                .then(res => res.json())
                .then(data => {
                    if (data.error) {
                        alert('Error: ' + data.error);
                        return;
                    }
                    document.getElementById('service_request_id').value = data.request_id;
                    document.getElementById('service_diagnosis').value = data.diagnosis || '';
                    document.getElementById('service_parts_used').value = data.parts_used || '';
                    document.getElementById('service_labor_cost').value = data.labor_cost || 0;
                    document.getElementById('service_parts_cost').value = data.parts_cost || 0;
                    document.getElementById('service_status').value = data.status || 'pending';
                    document.getElementById('service_payment').value = data.payment_method || 'cash';
                    document.getElementById('serviceModal').classList.add('active');
                })
                .catch(err => {
                    console.error('Error fetching service request:', err);
                    alert('Failed to load service details. Check console.');
                });
        }

        document.getElementById('serviceForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            fetch('backend/update_service.php', { method:'POST', body:formData })
                .then(res => res.json())
                .then(data => {
                    alert(data.message);
                    if (data.success) {
                        closeModal('serviceModal');
                        loadServiceRecords();
                        loadInquiries();
                        loadRecentActivity(); // <-- ALREADY PRESENT
                    }
                })
                .catch(err => {
                    console.error('Error updating service:', err);
                    alert('Update failed. Check console.');
                });
        });

        function printService(id) {
            window.open('print_service.php?id=' + id, '_blank');
        }

        // --------------------------------------------------------------
        // STAFF MANAGEMENT
        // --------------------------------------------------------------
        function loadStaff() {
            fetch('backend/get_admins.php')
                .then(res => res.json())
                .then(data => {
                    let html = '';
                    if (data && data.length > 0) {
                        data.forEach(admin => {
                            html += `<tr>
                                <td>${admin.user_id}</td>
                                <td>${admin.full_name}</td>
                                <td>${admin.email}</td>
                                <td>${new Date(admin.created_at).toLocaleDateString()}</td>
                                <td>
                                    ${admin.user_id != 1 ? `<button class="btn-action secondary" onclick="deleteAdmin(${admin.user_id})"><i class="fas fa-trash"></i></button>` : ''}
                                </td>
                            </tr>`;
                        });
                        document.getElementById('staffTbody').innerHTML = html;
                    } else {
                        document.getElementById('staffTbody').innerHTML = '<tr><td colspan="5">No admins found</td></tr>';
                    }
                })
                .catch(err => {
                    console.error('Error loading staff:', err);
                    document.getElementById('staffTbody').innerHTML = '<tr><td colspan="5">Error loading staff</td></tr>';
                });
        }

        function openAddAdminModal() {
            document.getElementById('addAdminForm').reset();
            document.getElementById('addAdminModal').classList.add('active');
        }

        document.getElementById('addAdminForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            fetch('backend/add_admin.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                alert(data.message);
                if (data.success) {
                    closeModal('addAdminModal');
                    loadStaff();
                    loadRecentActivity(); // <-- ADDED (if you ever use this modal)
                }
            })
            .catch(err => {
                console.error('Error adding admin:', err);
                alert('Failed to add admin. Check console.');
            });
        });

        function deleteAdmin(id) {
            if (confirm('Are you sure you want to delete this admin?')) {
                fetch('backend/delete_admin.php', {
                    method: 'POST',
                    headers: {'Content-Type':'application/x-www-form-urlencoded'},
                    body: 'user_id=' + id
                })
                .then(res => res.json())
                .then(data => {
                    alert(data.message);
                    if (data.success) {
                        loadStaff();
                        loadRecentActivity(); // <-- ADDED
                    }
                });
            }
        }

        // --------------------------------------------------------------
        // LIVE SEARCH SUGGESTIONS
        // --------------------------------------------------------------
        function setupSearchSuggestions(inputId, suggestionsId, type, callback) {
            const input = document.getElementById(inputId);
            const suggestionsDiv = document.getElementById(suggestionsId);
            let timeout = null;

            if (!input || !suggestionsDiv) return;

            input.addEventListener('input', function() {
                const query = this.value.trim();
                if (timeout) clearTimeout(timeout);
                if (query.length < 2) {
                    suggestionsDiv.classList.remove('show');
                    callback(query);
                    return;
                }
                timeout = setTimeout(() => {
                    fetch(`backend/search_suggestions.php?type=${type}&query=${encodeURIComponent(query)}`)
                        .then(res => res.json())
                        .then(data => {
                            suggestionsDiv.innerHTML = '';
                            if (data.length > 0) {
                                data.forEach(item => {
                                    const div = document.createElement('div');
                                    div.className = 'suggestion-item';
                                    div.innerHTML = item.label;
                                    div.addEventListener('click', function() {
                                        input.value = item.value;
                                        suggestionsDiv.classList.remove('show');
                                        callback(item.value);
                                    });
                                    suggestionsDiv.appendChild(div);
                                });
                                suggestionsDiv.classList.add('show');
                            } else {
                                suggestionsDiv.classList.remove('show');
                            }
                        });
                }, 300);
            });

            document.addEventListener('click', function(e) {
                if (!input.contains(e.target) && !suggestionsDiv.contains(e.target)) {
                    suggestionsDiv.classList.remove('show');
                }
            });

            input.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    suggestionsDiv.classList.remove('show');
                    callback(this.value.trim());
                }
            });
        }

        // Initialize all search suggestions
        setupSearchSuggestions('customerSearch', 'customerSuggestions', 'customers', loadCustomers);
        setupSearchSuggestions('inventorySearch', 'inventorySuggestions', 'inventory', loadInventory);
        setupSearchSuggestions('serviceSearch', 'serviceSuggestions', 'service_records', loadServiceRecords);
        setupSearchSuggestions('inquirySearch', 'inquirySuggestions', 'inquiries', function(search) {
            const activeFilter = document.querySelector('#inquiries-tab .btn-action.active')?.innerText.toLowerCase() || 'all';
            loadInquiries(activeFilter, search);
        });

        // --------------------------------------------------------------
        // UTILITIES
        // --------------------------------------------------------------
        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }

        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.classList.remove('active');
            }
        };

        // View inquiry details
        function viewInquiry(id) {
            fetch('backend/get_inquiry_details.php?id=' + id)
                .then(res => res.json())
                .then(data => {
                    if (data.error) {
                        alert('Error: ' + data.error);
                        return;
                    }
                    let odometer = Number(data.odometer || 0).toLocaleString();
                    let statusDisplay = data.status.charAt(0).toUpperCase() + data.status.slice(1).replace('-', ' ');
                    let html = `
                        <div class="detail-row"><span class="detail-label">Request ID:</span><span class="detail-value">#${data.request_id}</span></div>
                        <div class="detail-row"><span class="detail-label">Customer:</span><span class="detail-value">${data.full_name}</span></div>
                        <div class="detail-row"><span class="detail-label">Email:</span><span class="detail-value">${data.email}</span></div>
                        <div class="detail-row"><span class="detail-label">Phone:</span><span class="detail-value">${data.phone}</span></div>
                        <div class="detail-row"><span class="detail-label">Vehicle:</span><span class="detail-value">${data.brand} ${data.model} (${data.plate_number})</span></div>
                        <div class="detail-row"><span class="detail-label">Chassis:</span><span class="detail-value">${data.chassis_number || '-'}</span></div>
                        <div class="detail-row"><span class="detail-label">Odometer:</span><span class="detail-value">${odometer} km</span></div>
                        <div class="detail-row"><span class="detail-label">Date Requested:</span><span class="detail-value">${new Date(data.created_at).toLocaleString()}</span></div>
                        <div class="detail-row"><span class="detail-label">Preferred:</span><span class="detail-value">${data.preferred_date ? new Date(data.preferred_date).toLocaleDateString() : 'Not set'} ${data.preferred_time || ''}</span></div>
                        <div class="detail-row"><span class="detail-label">Status:</span><span class="detail-value"><span class="status-badge status-${data.status}">${statusDisplay}</span></span></div>
                        <h4 style="margin:20px 0 10px;">Concerns</h4>
                        <p style="background:#f8f9fa; padding:15px; border-radius:5px; white-space:pre-wrap;">${data.concerns}</p>
                        ${data.additional_notes ? `
                            <h4 style="margin:20px 0 10px;">Additional Notes</h4>
                            <p style="background:#f8f9fa; padding:15px; border-radius:5px;">${data.additional_notes}</p>
                        ` : ''}
                    `;
                    document.getElementById('viewInquiryBody').innerHTML = html;
                    document.getElementById('viewInquiryModal').classList.add('active');
                })
                .catch(err => {
                    console.error('Error fetching inquiry details:', err);
                    alert('Failed to load inquiry details.');
                });
        }

        function viewServiceRecord(request_id) {
            fetch('backend/get_service_record_details.php?id=' + request_id)
                .then(res => res.json())
                .then(data => {
                    if (data.error) {
                        alert('Error: ' + data.error);
                        return;
                    }
                    let odometer = Number(data.odometer || 0).toLocaleString();
                    let laborCost = Number(data.labor_cost || 0).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2});
                    let partsCost = Number(data.parts_cost || 0).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2});
                    let totalCost = Number(data.total_cost || 0).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2});
                    let statusDisplay = data.status.charAt(0).toUpperCase() + data.status.slice(1).replace('-', ' ');
                    let html = `
                        <div class="detail-row"><span class="detail-label">Request ID:</span><span class="detail-value">#${data.request_id}</span></div>
                        <div class="detail-row"><span class="detail-label">Customer:</span><span class="detail-value">${data.full_name}</span></div>
                        <div class="detail-row"><span class="detail-label">Email:</span><span class="detail-value">${data.email}</span></div>
                        <div class="detail-row"><span class="detail-label">Phone:</span><span class="detail-value">${data.phone}</span></div>
                        <div class="detail-row"><span class="detail-label">Vehicle:</span><span class="detail-value">${data.brand} ${data.model} (${data.plate_number})</span></div>
                        <div class="detail-row"><span class="detail-label">Chassis:</span><span class="detail-value">${data.chassis_number || '-'}</span></div>
                        <div class="detail-row"><span class="detail-label">Odometer:</span><span class="detail-value">${odometer} km</span></div>
                        <div class="detail-row"><span class="detail-label">Date Requested:</span><span class="detail-value">${new Date(data.created_at).toLocaleString()}</span></div>
                        <div class="detail-row"><span class="detail-label">Completed:</span><span class="detail-value">${data.completed_at ? new Date(data.completed_at).toLocaleString() : '-'}</span></div>
                        <div class="detail-row"><span class="detail-label">Status:</span><span class="detail-value"><span class="status-badge status-${data.status}">${statusDisplay}</span></span></div>
                        <h4 style="margin:20px 0 10px;">Diagnosis</h4>
                        <p style="background:#f8f9fa; padding:15px; border-radius:5px; white-space:pre-wrap;">${data.diagnosis || 'N/A'}</p>
                        <h4 style="margin:20px 0 10px;">Parts Used</h4>
                        <p style="background:#f8f9fa; padding:15px; border-radius:5px;">${data.parts_used || 'N/A'}</p>
                        <h4 style="margin:20px 0 10px;">Costs</h4>
                        <div class="detail-row"><span class="detail-label">Labor Cost:</span><span class="detail-value">₱${laborCost}</span></div>
                        <div class="detail-row"><span class="detail-label">Parts Cost:</span><span class="detail-value">₱${partsCost}</span></div>
                        <div class="detail-row"><span class="detail-label">Total Cost:</span><span class="detail-value">₱${totalCost}</span></div>
                        ${data.payment_method ? `
                            <div class="detail-row"><span class="detail-label">Payment Method:</span><span class="detail-value">${data.payment_method}</span></div>
                            <div class="detail-row"><span class="detail-label">Transaction Date:</span><span class="detail-value">${new Date(data.transaction_date).toLocaleString()}</span></div>
                        ` : ''}
                    `;
                    document.getElementById('viewServiceBody').innerHTML = html;
                    document.getElementById('viewServiceModal').classList.add('active');
                })
                .catch(err => {
                    console.error('Error fetching service record:', err);
                    alert('Failed to load service record details.');
                });
        }

        function viewTransaction(id) {
            fetch('backend/get_transaction_details.php?id=' + id)
                .then(res => res.json())
                .then(data => {
                    if (data.error) {
                        alert('Error: ' + data.error);
                        return;
                    }
                    let amount = Number(data.amount).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2});
                    let laborCost = data.labor_cost ? Number(data.labor_cost).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2}) : null;
                    let partsCost = data.parts_cost ? Number(data.parts_cost).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2}) : null;
                    let totalCost = data.total_cost ? Number(data.total_cost).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2}) : null;
                    let paymentDisplay = data.payment_method
                        .replace(/_/g, ' ')
                        .split(' ')
                        .map(word => word.charAt(0).toUpperCase() + word.slice(1))
                        .join(' ');
                    if (paymentDisplay.toLowerCase() === 'gcash') paymentDisplay = 'GCash';
                    let html = `
                        <div class="detail-row"><span class="detail-label">Transaction ID:</span><span class="detail-value">#${data.transaction_id}</span></div>
                        <div class="detail-row"><span class="detail-label">Date:</span><span class="detail-value">${new Date(data.transaction_date).toLocaleString()}</span></div>
                        <div class="detail-row"><span class="detail-label">Customer:</span><span class="detail-value">${data.full_name}</span></div>
                        <div class="detail-row"><span class="detail-label">Email:</span><span class="detail-value">${data.email}</span></div>
                        <div class="detail-row"><span class="detail-label">Phone:</span><span class="detail-value">${data.phone}</span></div>
                        <div class="detail-row"><span class="detail-label">Vehicle:</span><span class="detail-value">${data.brand} ${data.model} (${data.plate_number})</span></div>
                        <div class="detail-row"><span class="detail-label">Amount:</span><span class="detail-value">₱${amount}</span></div>
                        <div class="detail-row"><span class="detail-label">Payment Method:</span><span class="detail-value">${paymentDisplay}</span></div>
                        <h4 style="margin:20px 0 10px;">Service Details</h4>
                        <p><strong>Concerns:</strong> ${data.concerns}</p>
                        ${data.diagnosis ? `<p><strong>Diagnosis:</strong> ${data.diagnosis}</p>` : ''}
                        ${data.parts_used ? `<p><strong>Parts Used:</strong> ${data.parts_used}</p>` : ''}
                        ${laborCost ? `<p><strong>Labor Cost:</strong> ₱${laborCost}</p>` : ''}
                        ${partsCost ? `<p><strong>Parts Cost:</strong> ₱${partsCost}</p>` : ''}
                        ${totalCost ? `<p><strong>Total Cost:</strong> ₱${totalCost}</p>` : ''}
                    `;
                    document.getElementById('viewTransactionBody').innerHTML = html;
                    document.getElementById('viewTransactionModal').classList.add('active');
                })
                .catch(err => {
                    console.error('Error fetching transaction details:', err);
                    alert('Failed to load transaction details.');
                });
        }
    </script>
</body>
</html>