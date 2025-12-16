<?php
// aurora-beauty/api/cart/get-cart-total.php

header('Content-Type: application/json');
require_once '../../config/config.php';
require_once '../../config/database.php';

session_start();

$database = new Database();
$db = $database->getConnection();

$subtotal = 0;
$shipping = 0;
$tax = 0;
$total = 0;

if (isset($_SESSION['user_id'])) {
    // Logged-in user: Load from DB
    $stmt = $db->prepare("SELECT uc.product_id, uc.quantity, p.price FROM user_carts uc JOIN products p ON uc.product_id = p.id WHERE uc.user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($cart_items as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }
} elseif (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    // Guest: Load from session
    $product_ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    
    $query = "SELECT id, price FROM products WHERE id IN ($placeholders)";
    $stmt = $db->prepare($query);
    $stmt->execute($product_ids);
    
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($products as $product) {
        $product_id = $product['id'];
        $quantity = $_SESSION['cart'][$product_id];
        $subtotal += $product['price'] * $quantity;
    }
}

// Calculate shipping (free over ₨5000, otherwise ₨200 - matches cart page)
if ($subtotal >= 5000) {
    $shipping = 0;
} else {
    $shipping = 200;
}

// Calculate tax (13% - matches cart page)
$tax = $subtotal * 0.13;

// Calculate total
$total = $subtotal + $shipping + $tax;

echo json_encode([
    'success' => true,
    'subtotal' => round($subtotal, 2),
    'shipping' => round($shipping, 2),
    'tax' => round($tax, 2),
    'total' => round($total, 2)
]);
?>