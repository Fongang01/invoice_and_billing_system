<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../includes/functions.php';

$userName = $_SESSION['user_name'] ?? 'User';
$currentPage = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice & Billing System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="d-flex" id="app-shell">
    <aside class="sidebar border-end shadow-sm">
        <div class="sidebar-brand p-4 border-bottom">
            <h4 class="mb-0">InvoicePro</h4>
            <small class="text-muted">Billing system</small>
        </div>
        <nav class="nav flex-column p-3">
            <a class="nav-link mb-2 <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">Dashboard</a>
            <a class="nav-link mb-2 <?= $currentPage === 'clients.php' ? 'active' : '' ?>" href="clients.php">Clients</a>
            <a class="nav-link mb-2 <?= $currentPage === 'invoices.php' ? 'active' : '' ?>" href="invoices.php">Invoices</a>
            <a class="nav-link mb-2 <?= $currentPage === 'payments.php' ? 'active' : '' ?>" href="payments.php">Payments</a>
            <a class="nav-link mb-2 <?= $currentPage === 'reports.php' ? 'active' : '' ?>" href="reports.php">Reports</a>
        </nav>
    </aside>
    <div class="content flex-grow-1">
        <nav class="navbar navbar-expand-lg px-4">
            <div class="container-fluid p-0 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-outline-secondary btn-sm d-lg-none" id="sidebarToggle" type="button">☰</button>
                    <div class="navbar-brand mb-0">Welcome, <?= sanitize($userName) ?></div>
                </div>
                <div class="d-flex align-items-center">
                    <a class="btn btn-outline-secondary btn-sm" href="logout.php">Logout</a>
                </div>
            </div>
        </nav>
        <main class="container-fluid p-4">
            <?php $flash = get_flash(); if ($flash): ?>
                <div class="alert alert-<?= sanitize($flash['type']) ?> alert-dismissible fade show" role="alert">
                    <?= sanitize($flash['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
