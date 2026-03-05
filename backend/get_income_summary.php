<?php
require_once 'config.php';
require_once 'admin_check.php';

// Today
$today = date('Y-m-d');
$today_income = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(amount),0) as total FROM transactions WHERE DATE(transaction_date) = '$today'"))['total'];
$today_expense = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(amount),0) as total FROM expenses WHERE expense_date = '$today'"))['total'];

// This week (Monday - Saturday; Sunday closed)
$week_start = date('Y-m-d', strtotime('monday this week'));
$week_end = date('Y-m-d', strtotime('saturday this week'));
$week_income = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(amount),0) as total FROM transactions WHERE DATE(transaction_date) BETWEEN '$week_start' AND '$week_end'"))['total'];
$week_expense = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(amount),0) as total FROM expenses WHERE expense_date BETWEEN '$week_start' AND '$week_end'"))['total'];

// This month
$month_start = date('Y-m-01');
$month_end = date('Y-m-t');
$month_income = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(amount),0) as total FROM transactions WHERE DATE(transaction_date) BETWEEN '$month_start' AND '$month_end'"))['total'];

echo json_encode([
    'today' => ['income' => $today_income, 'expense' => $today_expense],
    'week' => ['income' => $week_income, 'expense' => $week_expense],
    'month' => ['income' => $month_income]
]);
?>