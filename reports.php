<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Invoice.php';
require_once __DIR__ . '/includes/functions.php';

$userId = $_SESSION['user_id'];
$totals = Invoice::totals($pdo, $userId);
$monthlyData = Invoice::monthlyRevenue($pdo, $userId);
$paidInvoices = Invoice::all($pdo, $userId, null, 'paid');
$unpaidInvoices = Invoice::unpaid($pdo, $userId);
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/views/reports.php';
require_once __DIR__ . '/includes/footer.php';
