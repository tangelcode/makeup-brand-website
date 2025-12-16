<?php
// api/wishlist/get-wishlist.php
session_start();
require_once '../../config/database.php';
header('Content-Type: application/json');

// Return empty array if not logged in (but don't fail)
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => true, 'wishlist' => []]);
    exit;
}

try {
    $db = (new Database())->getConnection();
    $stmt = $db->prepare("SELECT 
        product_id as id, 
        product_name as name, 
        product_price as price, 
        product_image as image, 
        added_at 
        FROM user_wishlists 
        WHERE user_id = ? 
        ORDER BY added_at DESC");
    
    $stmt->execute([$_SESSION['user_id']]);
    $wishlist = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Ensure consistent format
    foreach ($wishlist as &$item) {
        $item['id'] = (string)$item['id']; // Ensure ID is string
        $item['price'] = (float)$item['price']; // Ensure price is float
    }
    
    echo json_encode(['success' => true, 'wishlist' => $wishlist]);
} catch (Exception $e) {
    error_log("Wishlist get error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => $e->getMessage(), 'wishlist' => []]);
}
?>