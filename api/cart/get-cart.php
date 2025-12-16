<?php
session_start();
require_once '../../config/database.php';
header('Content-Type: application/json');

if (isset($_SESSION['user_id'])) {
    try {
        $db = (new Database())->getConnection();
        $stmt = $db->prepare("SELECT product_id, quantity FROM user_carts WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $cart = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
        echo json_encode(['success' => true, 'cart' => $cart]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    $cart = $_SESSION['cart'] ?? [];
    echo json_encode(['success' => true, 'cart' => $cart]);
}