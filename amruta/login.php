<?php
require 'db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.html');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    die('Email and password are required. <a href="login.html">Go back</a>');
}

$hash = hash('sha256', $password);

$stmt = $conn->prepare('SELECT id, name, role FROM users WHERE email = ? AND password = ?');
$stmt->bind_param('ss', $email, $hash);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    $stmt->close();
    die('Invalid login credentials. <a href="login.html">Try again</a>');
}

$stmt->bind_result($id, $name, $role);
$stmt->fetch();

$_SESSION['user_id'] = $id;
$_SESSION['user_name'] = $name;
$_SESSION['user_email'] = $email;
$_SESSION['user_role'] = $role;

$stmt->close();
$conn->close();

header('Location: website/home/index.html?login=success');
exit;
