<?php
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /amruta/website/home/index.html');
    exit;
}

$email = trim($_POST['email'] ?? '');
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die('Invalid email. <a href="/amruta/website/home/index.html">Go back</a>');
}

$stmt = $conn->prepare('INSERT IGNORE INTO email_subscribers (email) VALUES (?)');
$stmt->bind_param('s', $email);
if ($stmt->execute()) {
    header('Location: /amruta/website/home/index.html?subscribed=1');
    exit;
} else {
    $error = $stmt->error;
    die('Could not save email (' . htmlspecialchars($error) . '). Please try again. <a href="/amruta/website/home/index.html">Go back</a>');
}
$stmt->close();
$conn->close();
?>