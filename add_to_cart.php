<?php
session_start();
require_once __DIR__ . '/db.php';
$user_id = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;
if ($user_id <= 0) {
    header('Location: login.php');
    exit;
}
$product_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($product_id <= 0) {
    header('Location: cart.php');
    exit;
}
$exists = $conn->query("SELECT id FROM products WHERE id = $product_id LIMIT 1");
if (!$exists || $exists->num_rows === 0) {
    header('Location: index.php');
    exit;
}
$check = $conn->query("SELECT id, quantity FROM cart WHERE user_id = $user_id AND product_id = $product_id LIMIT 1");
if ($check && $check->num_rows > 0) {
    $row = $check->fetch_assoc();
    $new_qty = (int) $row['quantity'] + 1;
    $cid = (int) $row['id'];
    $conn->query("UPDATE cart SET quantity = $new_qty WHERE id = $cid AND user_id = $user_id");
} else {
    $conn->query("INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, 1)");
}
header('Location: cart.php');
exit;
