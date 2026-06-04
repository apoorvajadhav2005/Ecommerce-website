<?php
require 'db_connect.php';
session_start();
header('Content-Type: application/json');

if (empty($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not logged in']);
    exit;
}
$user_id = intval($_SESSION['user_id']);

$sql = "SELECT f.saree_id, s.name, s.photo, s.price, s.stock FROM favorites f JOIN sarees s ON s.id = f.saree_id WHERE f.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_all(MYSQLI_ASSOC);

foreach ($data as &$row) {
    $row['photo_url'] = 'uploads/' . $row['photo'];
}

echo json_encode($data);
$stmt->close();
$conn->close();
