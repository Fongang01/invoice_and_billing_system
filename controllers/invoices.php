<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Invoice.php';
require_once __DIR__ . '/../models/InvoiceItem.php';
require_once __DIR__ . '/../models/Payment.php';
require_once __DIR__ . '/../includes/functions.php';

function buildInvoiceData()
{
    $clientId = trim($_POST['client_id'] ?? '');
    $invoiceNumber = trim($_POST['invoice_number'] ?? '');
    $status = $_POST['status'];
    $issueDate = $_POST['issue_date'];
    $dueDate = $_POST['due_date'];
    $taxRate = floatval($_POST['tax_rate']);
    $notes = trim($_POST['notes']);

    $items = [];
    $subtotal = 0;
    $descriptions = $_POST['item_description'] ?? [];
    $quantities = $_POST['item_quantity'] ?? [];
    $prices = $_POST['item_price'] ?? [];

    for ($i = 0; $i < count($descriptions); $i++) {
        $description = trim($descriptions[$i]);
        $quantity = max(0, (float)$quantities[$i]);
        $unitPrice = max(0, (float)$prices[$i]);
        if ($description === '' || $quantity <= 0 || $unitPrice <= 0) {
            continue;
        }
        $total = $quantity * $unitPrice;
        $items[] = ['description' => $description, 'quantity' => $quantity, 'unit_price' => $unitPrice, 'total' => $total];
        $subtotal += $total;
    }

    $taxAmount = round($subtotal * ($taxRate / 100), 2);
    $total = round($subtotal + $taxAmount, 2);

    return [
        'client_id' => $clientId,
        'invoice_number' => $invoiceNumber,
        'status' => $status,
        'issue_date' => $issueDate,
        'due_date' => $dueDate,
        'tax_rate' => $taxRate,
        'subtotal' => $subtotal,
        'tax_amount' => $taxAmount,
        'total' => $total,
        'notes' => $notes,
        'items' => $items,
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];
    $invoiceId = $_POST['invoice_id'] ?? null;

    if (!empty($_POST['action']) && $_POST['action'] === 'create_invoice') {
        $data = buildInvoiceData();
        if (empty($data['client_id'])) {
            set_flash('Please select a client before saving the invoice.', 'danger');
            redirect('invoice_form.php');
        }
        if (empty($data['invoice_number'])) {
            set_flash('Invoice number is required.', 'danger');
            redirect('invoice_form.php');
        }
        if (empty($data['items'])) {
            set_flash('Please add at least one invoice item with quantity and price.', 'danger');
            redirect('invoice_form.php');
        }
        $id = Invoice::create($pdo, $userId, $data);
        InvoiceItem::createMany($pdo, $id, $data['items']);
        set_flash('Invoice created successfully.');
        redirect('invoices.php');
    }

    if (!empty($_POST['action']) && $_POST['action'] === 'update_invoice' && $invoiceId) {
        $data = buildInvoiceData();
        if (empty($data['client_id'])) {
            set_flash('Please select a client before saving the invoice.', 'danger');
            redirect('invoice_form.php?edit=' . intval($invoiceId));
        }
        if (empty($data['invoice_number'])) {
            set_flash('Invoice number is required.', 'danger');
            redirect('invoice_form.php?edit=' . intval($invoiceId));
        }
        if (empty($data['items'])) {
            set_flash('Please add at least one invoice item with quantity and price.', 'danger');
            redirect('invoice_form.php?edit=' . intval($invoiceId));
        }
        Invoice::update($pdo, $invoiceId, $userId, $data);
        InvoiceItem::deleteByInvoice($pdo, $invoiceId);
        InvoiceItem::createMany($pdo, $invoiceId, $data['items']);
        set_flash('Invoice updated successfully.');
        redirect('invoices.php');
    }

    if (!empty($_POST['action']) && $_POST['action'] === 'mark_paid' && $invoiceId) {
        $invoice = Invoice::find($pdo, $invoiceId, $userId);
        if ($invoice) {
            Invoice::updateStatus($pdo, $invoiceId, $userId, 'paid');
            Payment::deleteByInvoice($pdo, $invoiceId);
            Payment::create($pdo, $userId, $invoiceId, $invoice['total'], date('Y-m-d'));
            set_flash('Invoice marked as paid.');
        }
        redirect('invoices.php');
    }

    if (!empty($_POST['action']) && $_POST['action'] === 'mark_unpaid' && $invoiceId) {
        Invoice::updateStatus($pdo, $invoiceId, $userId, 'sent');
        Payment::deleteByInvoice($pdo, $invoiceId);
        set_flash('Invoice marked as unpaid.');
        redirect('invoices.php');
    }
}

if (!empty($_GET['delete'])) {
    Invoice::delete($pdo, $_GET['delete'], $_SESSION['user_id']);
    set_flash('Invoice deleted successfully.', 'warning');
    redirect('invoices.php');
}
