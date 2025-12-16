<?php
// api/wishlist/save-wishlist.php
session_start();
require_once '../../config/database.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$wishlist = $data['wishlist'] ?? [];

// Debug log (remove in production)
error_log("Received wishlist data: " . print_r($wishlist, true));

try {
    $db = (new Database())->getConnection();
    $db->beginTransaction();
    
    // Clear existing wishlist for this user
    $stmt = $db->prepare("DELETE FROM user_wishlists WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    
    // Insert new items
    if (!empty($wishlist)) {
        $stmt = $db->prepare("INSERT INTO user_wishlists (user_id, product_id, product_name, product_price, product_image, added_at) VALUES (?, ?, ?, ?, ?, NOW())");
        foreach ($wishlist as $item) {
            // Map the fields correctly
            $productId = $item['id'] ?? null;
            $productName = $item['name'] ?? 'Unknown Product';
            $productPrice = $item['price'] ?? 0;
            $productImage = $item['image'] ?? '';
            
            // Skip invalid items
            if (!$productId) {
                continue;
            }
            
            $stmt->execute([
                $_SESSION['user_id'],
                $productId,
                $productName,
                $productPrice,
                $productImage
            ]);
        }
    }
    
    $db->commit();
    echo json_encode(['success' => true, 'count' => count($wishlist)]);
} catch (Exception $e) {
    if (isset($db)) {
        $db->rollBack();
    }
    error_log("Wishlist save error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>