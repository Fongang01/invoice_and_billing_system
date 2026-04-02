<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Invoice.php';
require_once __DIR__ . '/models/Client.php';
require_once __DIR__ . '/includes/functions.php';

$userId = $_SESSION['user_id'];
$totals = Invoice::totals($pdo, $userId);
$recentInvoices = Invoice::all($pdo, $userId, null, null);
$clientCount = count(Client::all($pdo, $userId));
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/views/dashboard.php';
require_once __DIR__ . '/includes/footer.php';
