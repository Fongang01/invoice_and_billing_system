<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Payment.php';
require_once __DIR__ . '/includes/functions.php';

$userId = $_SESSION['user_id'];
$payments = Payment::all($pdo, $userId);
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/views/payments.php';
require_once __DIR__ . '/includes/footer.php';
