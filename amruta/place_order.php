<?php
require 'db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cart.html');
    exit;
}

if (empty($_SESSION['user_id'])) {
    die('You must be logged in to place an order. <a href="login.html">Login</a>');
}

$user_id = intval($_SESSION['user_id']);
$address = trim($_POST['address'] ?? '');
$payment = trim($_POST['payment_method'] ?? 'Cash on Delivery');
$cart_json = $_POST['cart_json'] ?? '[]';

if ($address === '') {
    die('Address is required. <a href="cart.html">Go back</a>');
}

$cart_items = json_decode($cart_json, true);
if (!is_array($cart_items) || count($cart_items) === 0) {
    die('Cart is empty. <a href="cart.html">Go back</a>');
}

$total = 0;
foreach ($cart_items as $item) {
    $total += floatval($item['price']) * intval($item['quantity']);
}

$conn->begin_transaction();

$stmtOrder = $conn->prepare('INSERT INTO orders (user_id, total_amount, payment_method, delivery_address) VALUES (?, ?, ?, ?)');
$stmtOrder->bind_param('idss', $user_id, $total, $payment, $address);
if (!$stmtOrder->execute()) {
    $conn->rollback();
    die('Order failed: ' . $stmtOrder->error);
}
$order_id = $stmtOrder->insert_id;

$stmtItem = $conn->prepare('INSERT INTO order_items (order_id, saree_id, quantity, price) VALUES (?, ?, ?, ?)');
foreach ($cart_items as $item) {
    $qty = intval($item['quantity']);
    $price = floatval($item['price']);
    $saree_id = intval($item['id']);
    $stmtItem->bind_param('iiid', $order_id, $saree_id, $qty, $price);
    if (!$stmtItem->execute()) {
        $conn->rollback();
        die('Order item insert failed: ' . $stmtItem->error);
    }
    // update stock and sold
    $update = $conn->prepare('UPDATE sarees SET stock = GREATEST(stock-?,0), total_sold = total_sold+? WHERE id = ?');
    $update->bind_param('iii', $qty, $qty, $saree_id);
    $update->execute();
    $update->close();
}

$conn->commit();
$stmtItem->close();
$stmtOrder->close();

$conn->close();

header('Location: website/home/order-success.html');
exit;
