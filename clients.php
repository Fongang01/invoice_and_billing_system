<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Client.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/controllers/clients.php';

$userId = $_SESSION['user_id'];
$clients = Client::all($pdo, $userId);
$editClient = null;
if (!empty($_GET['edit'])) {
    $editClient = Client::find($pdo, $_GET['edit'], $userId);
}
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/views/clients.php';
require_once __DIR__ . '/includes/footer.php';
