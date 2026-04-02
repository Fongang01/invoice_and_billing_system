<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

function set_flash($message, $type = 'success')
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function get_flash()
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function currency($value)
{
    return number_format((float) $value, 2, '.', ',');
}

function invoice_status_label($status)
{
    $map = [
        'draft' => 'secondary',
        'sent' => 'info',
        'paid' => 'success',
        'overdue' => 'danger',
    ];
    return $map[$status] ?? 'dark';
}

function sanitize($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function compute_invoice_status($invoice)
{
    if ($invoice['status'] === 'paid') {
        return 'paid';
    }
    $due = strtotime($invoice['due_date']);
    if ($due < strtotime(date('Y-m-d'))) {
        return 'overdue';
    }
    return $invoice['status'];
}
