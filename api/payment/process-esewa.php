<?php
// api/payment/process-esewa.php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../controllers/PaymentController.php';

header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to proceed']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['amount'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // First create order
    $orderController = new OrderController($db); // You need to create this
    $orderData = [
        'user_id' => $_SESSION['user_id'],
        'items' => $data['items'] ?? [],
        'total' => $data['amount'],
        'shipping_address' => $data['shipping_address'] ?? '',
        'billing_address' => $data['billing_address'] ?? ''
    ];
    
    $orderResult = $orderController->createOrder($orderData);
    
    if (!$orderResult['success']) {
        echo json_encode($orderResult);
        exit;
    }
    
    $orderId = $orderResult['order_id'];
    
    // Process eSewa payment
    $paymentController = new PaymentController($db);
    $paymentData = [
        'payment_method' => 'esewa',
        'amount' => $data['amount'],
        'currency' => 'NPR'
    ];
    
    $paymentResult = $paymentController->processPayment($orderId, $paymentData);
    
    echo json_encode($paymentResult);
    
} catch (Exception $e) {
    error_log("eSewa processing error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Error processing eSewa payment'
    ]);
}
?>