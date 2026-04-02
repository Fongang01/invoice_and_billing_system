<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Invoice.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/controllers/invoices.php';

$userId = $_SESSION['user_id'];
$search = trim($_GET['search'] ?? '');
$status = trim($_GET['status'] ?? '');
$invoices = Invoice::all($pdo, $userId, $search ?: null, $status ?: null);
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/views/invoices.php';
require_once __DIR__ . '/includes/footer.php';
