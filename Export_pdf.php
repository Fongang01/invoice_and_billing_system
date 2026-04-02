<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Invoice.php';
require_once __DIR__ . '/models/InvoiceItem.php';
require_once __DIR__ . '/models/Payment.php';
require_once __DIR__ . '/includes/functions.php';

function pdfEscape($text)
{
    return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
}

if (empty($_GET['id'])) {
    header('Location: invoices.php');
    exit;
}

$userId = $_SESSION['user_id'];
$invoice = Invoice::find($pdo, $_GET['id'], $userId);
if (!$invoice) {
    set_flash('Invoice not found.', 'danger');
    redirect('invoices.php');
}
$items = InvoiceItem::all($pdo, $invoice['id']);
$payment = Payment::findByInvoice($pdo, $invoice['id']);

$companyName = 'InvoicePro Billing';
$companyEmail = 'support@invoicepro.example';
$companyPhone = '+1 (800) 123-4567';
$companyAddress = "123 Billing Avenue\nFinance City, CA 90210";

$issueDate = $invoice['issue_date'];
$dueDate = $invoice['due_date'];
$status = ucfirst(compute_invoice_status($invoice));
$invoiceNumber = $invoice['invoice_number'];
$clientName = $invoice['client_name'];
$clientEmail = $invoice['client_email'];
$clientPhone = $invoice['client_phone'];
$clientAddress = $invoice['client_address'];
$notes = $invoice['notes'];

$content = "BT\n";
$content .= "/F2 22 Tf\n50 760 Td (Invoice) Tj\n";
$content .= "ET\n";
$content .= "BT\n/F1 10 Tf\n50 730 Td (" . pdfEscape($companyName) . ") Tj\n";
$content .= "0 -14 Td (" . pdfEscape($companyAddress) . ") Tj\n";
$content .= "0 -14 Td (" . pdfEscape($companyEmail) . ") Tj\n";
$content .= "0 -14 Td (" . pdfEscape($companyPhone) . ") Tj\n";
$content .= "ET\n";
$content .= "BT\n/F1 12 Tf\n360 730 Td (Invoice #" . pdfEscape($invoiceNumber) . ") Tj\n";
$content .= "0 -16 Td (Status: " . pdfEscape($status) . ") Tj\n";
$content .= "0 -16 Td (Issue Date: " . pdfEscape($issueDate) . ") Tj\n";
$content .= "0 -16 Td (Due Date: " . pdfEscape($dueDate) . ") Tj\n";
$content .= "ET\n";
$content .= "BT\n/F2 14 Tf\n50 650 Td (Bill To) Tj\nET\n";
$content .= "BT\n/F1 10 Tf\n50 632 Td (" . pdfEscape($clientName) . ") Tj\n";
$content .= "0 -14 Td (" . pdfEscape($clientEmail) . ") Tj\n";
$content .= "0 -14 Td (" . pdfEscape($clientPhone) . ") Tj\n";
$content .= "0 -14 Td (" . pdfEscape($clientAddress) . ") Tj\n";
$content .= "ET\n";

$y = 560;
$content .= "0.9 g\n";
$content .= "50 " . ($y + 4) . " m 540 " . ($y + 4) . " l S\n";
$content .= "0 G\n";
$content .= "BT\n/F2 11 Tf\n50 " . $y . " Td (Description) Tj\n";
$content .= "220 0 Td (Qty) Tj\n";
$content .= "100 0 Td (Unit Price) Tj\n";
$content .= "120 0 Td (Total) Tj\nET\n";
$y -= 24;

foreach ($items as $item) {
    if ($y < 100) {
        // no pagination support in this simple generator
        break;
    }
    $content .= "BT\n/F1 10 Tf\n50 " . $y . " Td (" . pdfEscape($item['description']) . ") Tj\n";
    $content .= "220 0 Td (" . pdfEscape((string)$item['quantity']) . ") Tj\n";
    $content .= "100 0 Td ($" . pdfEscape(number_format($item['unit_price'], 2, '.', ',')) . ") Tj\n";
    $content .= "120 0 Td ($" . pdfEscape(number_format($item['total'], 2, '.', ',')) . ") Tj\nET\n";
    $y -= 18;
}

$y -= 12;
$content .= "BT\n/F1 10 Tf\n360 " . $y . " Td (Subtotal:) Tj\n";
$content .= "120 0 Td ($" . pdfEscape(number_format($invoice['subtotal'], 2, '.', ',')) . ") Tj\nET\n";
$y -= 16;
$content .= "BT\n/F1 10 Tf\n360 " . $y . " Td (Tax " . pdfEscape(number_format($invoice['tax_rate'], 2, '.', ',')) . "%:) Tj\n";
$content .= "120 0 Td ($" . pdfEscape(number_format($invoice['tax_amount'], 2, '.', ',')) . ") Tj\nET\n";
$y -= 16;
$content .= "BT\n/F2 12 Tf\n360 " . $y . " Td (Total:) Tj\n";
$content .= "120 0 Td ($" . pdfEscape(number_format($invoice['total'], 2, '.', ',')) . ") Tj\nET\n";

if (!empty($notes)) {
    $y -= 30;
    $content .= "BT\n/F2 12 Tf\n50 " . $y . " Td (Notes) Tj\nET\n";
    $y -= 16;
    $noteLines = explode("\n", wordwrap($notes, 80, "\n"));
    foreach ($noteLines as $line) {
        $content .= "BT\n/F1 10 Tf\n50 " . $y . " Td (" . pdfEscape($line) . ") Tj\nET\n";
        $y -= 14;
    }
}

$stream = $content;
$length = strlen($stream);

$objects = [];
$objects[1] = "<< /Type /Catalog /Pages 2 0 R >>";
$objects[2] = "<< /Type /Pages /Kids [3 0 R] /Count 1 >>";
$objects[3] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 5 0 R /F2 6 0 R >> >> /Contents 4 0 R >>";
$objects[4] = "<< /Length $length >>\nstream\n$stream\nendstream";
$objects[5] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>";
$objects[6] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>";

$offsets = [];
$pdf = "%PDF-1.3\n%âãÏÓ\n";
$pos = strlen($pdf);
foreach ($objects as $id => $body) {
    $offsets[$id] = $pos;
    $obj = "$id 0 obj\n$body\nendobj\n";
    $pdf .= $obj;
    $pos += strlen($obj);
}

$xrefPos = $pos;
$pdf .= "xref\n0 " . (count($objects) + 1) . "\n0000000000 65535 f \n";
foreach ($offsets as $offset) {
    $pdf .= sprintf('%010d 00000 n \n', $offset);
}
$pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\nstartxref\n$xrefPos\n%%EOF";

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="invoice-' . preg_replace('/[^A-Za-z0-9_-]/', '', $invoiceNumber) . '.pdf"');
echo $pdf;
exit;
