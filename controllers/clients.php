<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models\Client.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $clientId = $_POST['client_id'] ?? null;

    if (!empty($_POST['action']) && $_POST['action'] === 'add_client') {
        Client::create($pdo, $userId, $name, $email, $phone, $address);
        set_flash('Client created successfully.');
        redirect('clients.php');
    }

    if (!empty($_POST['action']) && $_POST['action'] === 'edit_client' && $clientId) {
        Client::update($pdo, $clientId, $userId, $name, $email, $phone, $address);
        set_flash('Client updated successfully.');
        redirect('clients.php');
    }
}

if (!empty($_GET['delete'])) {
    Client::delete($pdo, $_GET['delete'], $_SESSION['user_id']);
    set_flash('Client deleted successfully.', 'warning');
    redirect('clients.php');
}
