<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['action']) && $_POST['action'] === 'register') {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $confirm = $_POST['confirm_password'];

        if ($password !== $confirm) {
            set_flash('Passwords do not match.', 'danger');
            redirect('register.php');
        }

        if (User::findByEmail($pdo, $email)) {
            set_flash('Email already exists.', 'danger');
            redirect('register.php');
        }

        User::create($pdo, $name, $email, $password);
        set_flash('Registration successful. Please log in.', 'success');
        redirect('index.php');
    }

    if (!empty($_POST['action']) && $_POST['action'] === 'login') {
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $user = User::findByEmail($pdo, $email);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            set_flash('Invalid email or password.', 'danger');
            redirect('index.php');
        }
        session_start();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        redirect('dashboard.php');
    }
}
