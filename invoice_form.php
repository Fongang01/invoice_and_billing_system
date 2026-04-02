<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Invoice.php';
require_once __DIR__ . '/models/InvoiceItem.php';
require_once __DIR__ . '/models/Client.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/controllers/invoices.php';

$userId = $_SESSION['user_id'];
$clients = Client::all($pdo, $userId);
$invoice = null;
$items = [];
if (!empty($_GET['edit'])) {
    $invoice = Invoice::find($pdo, $_GET['edit'], $userId);
    if ($invoice) {
        $items = InvoiceItem::all($pdo, $invoice['id']);
    }
}
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/views/invoice_form.php';
require_once __DIR__ . '/includes/footer.php';
