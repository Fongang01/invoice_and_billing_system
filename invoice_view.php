<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Invoice.php';
require_once __DIR__ . '/models/InvoiceItem.php';
require_once __DIR__ . '/models/Payment.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/controllers/invoices.php';

$userId = $_SESSION['user_id'];
if (empty($_GET['id'])) {
    header('Location: invoices.php');
    exit;
}
$invoice = Invoice::find($pdo, $_GET['id'], $userId);
if (!$invoice) {
    set_flash('Invoice not found.', 'danger');
    redirect('invoices.php');
}
$items = InvoiceItem::all($pdo, $invoice['id']);
$payment = Payment::findByInvoice($pdo, $invoice['id']);
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/views/invoice_view.php';
require_once __DIR__ . '/includes/footer.php';
