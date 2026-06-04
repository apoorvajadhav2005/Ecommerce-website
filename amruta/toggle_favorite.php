<?php
require 'db_connect.php';
session_start();
header('Content-Type: application/json');

if (empty($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

$user_id = intval($_SESSION['user_id']);
$saree_id = intval($_POST['saree_id'] ?? 0);
if ($saree_id <= 0) {
    echo json_encode(['error' => 'Invalid saree id']);
    exit;
}

$existsStmt = $conn->prepare('SELECT id FROM favorites WHERE user_id=? AND saree_id=?');
$existsStmt->bind_param('ii', $user_id, $saree_id);
$existsStmt->execute();
$existsStmt->store_result();

if ($existsStmt->num_rows > 0) {
    $existsStmt->bind_result($favorite_id);
    $existsStmt->fetch();
    $existsStmt->close();

    $deleteStmt = $conn->prepare('DELETE FROM favorites WHERE id=?');
    $deleteStmt->bind_param('i', $favorite_id);
    $deleteStmt->execute();
    $deleteStmt->close();
    echo json_encode(['status' => 'removed']);
    exit;
}

$existsStmt->close();

$insertStmt = $conn->prepare('INSERT INTO favorites (user_id, saree_id) VALUES (?, ?)');
$insertStmt->bind_param('ii', $user_id, $saree_id);
if ($insertStmt->execute()) {
    echo json_encode(['status' => 'added']);
} else {
    echo json_encode(['error' => 'Unable to save favorite']);
}
$insertStmt->close();
$conn->close();
