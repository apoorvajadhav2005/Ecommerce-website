<?php
// =============================================
// STEP 7: get_sarees.php
// This sends saree data to your TEXT.html page
// Save as: C:/xampp/htdocs/AmrutaSaree/get_sarees.php
// =============================================

require 'db_connect.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Read URL parameters
// Example usage from your TEXT.html:
//   fetch('../get_sarees.php?category=Paithani&sort=price_low')
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$sort     = isset($_GET['sort'])     ? trim($_GET['sort'])     : 'newest';

// Safe sort options only
$order = "created_at DESC"; // default: newest first
if ($sort === 'price_low')  $order = "price ASC";
if ($sort === 'price_high') $order = "price DESC";

// Build query based on category
if ($category !== '') {
    $stmt = $conn->prepare(
        "SELECT *, (price - cost_price) AS profit_per_piece
         FROM sarees WHERE category = ? ORDER BY $order"
    );
    $stmt->bind_param("s", $category);
} else {
    $stmt = $conn->prepare(
        "SELECT *, (price - cost_price) AS profit_per_piece
         FROM sarees ORDER BY $order"
    );
}

$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Add the full photo URL so your HTML can use it directly
foreach ($rows as &$row) {
    $row['photo_url'] = 'uploads/' . $row['photo'];
}

echo json_encode($rows);

$stmt->close();
$conn->close();
?>