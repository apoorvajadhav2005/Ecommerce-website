<?php
require 'db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.html');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($name === '' || $email === '' || $password === '') {
    die('All fields are required. <a href="register.html">Go back</a>');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die('Invalid email. <a href="register.html">Go back</a>');
}

$hash = hash('sha256', $password);

$stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    die('Email already registered. <a href="login.html">Login</a>');
}
$stmt->close();

$stmt = $conn->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
$stmt->bind_param('sss', $name, $email, $hash);
if (!$stmt->execute()) {
    die('Registration failed: ' . $stmt->error);
}

$_SESSION['user_id'] = $stmt->insert_id;
$_SESSION['user_name'] = $name;
$_SESSION['user_email'] = $email;
$_SESSION['user_role'] = 'customer';

$stmt->close();
$conn->close();

header('Location: website/home/index.html?register=success');
exit;
