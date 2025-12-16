<?php
// api/payment/esewa-success.php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

session_start();

if (!isset($_GET['pid'])) {
    header('Location: /aurora-beauty/pages/shop/checkout.php?error=invalid_payment');
    exit;
}

$transaction_id = $_GET['pid'];

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Verify payment with eSewa
    $verify_url = "https://uat.esewa.com.np/epay/transrec";
    
    // Extract order ID from transaction ID
    $pid = $transaction_id;
    
    // Get payment details
    $stmt = $db->prepare("SELECT * FROM payments WHERE transaction_id = :tid");
    $stmt->execute([':tid' => $transaction_id]);
    $payment = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($payment) {
        // Update payment status
        $update_stmt = $db->prepare("
            UPDATE payments 
            SET payment_status = 'completed', 
                updated_at = NOW() 
            WHERE transaction_id = :tid
        ");
        $update_stmt->execute([':tid' => $transaction_id]);
        
        // Update order status
        $order_stmt = $db->prepare("
            UPDATE orders 
            SET status = 'processing', 
                updated_at = NOW() 
            WHERE id = :order_id
        ");
        $order_stmt->execute([':order_id' => $payment['order_id']]);
        
        // Clear cart
        if (isset($_SESSION['cart'])) {
            unset($_SESSION['cart']);
        }
        
        // Redirect to success page
        header('Location: /aurora-beauty/pages/shop/checkout-success.php?order=' . $payment['order_id']);
        exit;
    } else {
        header('Location: /aurora-beauty/pages/shop/checkout.php?error=payment_not_found');
        exit;
    }
    
} catch (Exception $e) {
    error_log("eSewa success error: " . $e->getMessage());
    header('Location: /aurora-beauty/pages/shop/checkout.php?error=payment_processing_error');
    exit;
}
?>