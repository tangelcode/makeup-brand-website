<?php
session_start();
require_once '../../config/database.php';
header('Content-Type: application/json');

if (isset($_SESSION['user_id'])) {
    try {
        $db = (new Database())->getConnection();
        $stmt = $db->prepare("SELECT SUM(quantity) as count FROM user_carts WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $count = $stmt->fetchColumn() ?: 0;
    } catch (Exception $e) {
        $count = 0;
    }
} else {
    $count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
}
echo json_encode(['count' => $count]);