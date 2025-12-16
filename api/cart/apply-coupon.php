<?php
// aurora-beauty/api/cart/apply-coupon.php

header('Content-Type: application/json');
require_once '../../config/config.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $coupon_code = isset($data['coupon_code']) ? $data['coupon_code'] : '';
    
    if (empty($coupon_code)) {
        echo json_encode([
            'success' => false,
            'message' => 'Coupon code is required'
        ]);
        exit;
    }
    
    // In a real application, this would validate against a database of coupons
    // For demo purposes, we'll use a hardcoded coupon
    $valid_coupons = [
        'WELCOME10' => ['discount' => 10, 'type' => 'percent'],
        'FREESHIP' => ['discount' => 5.99, 'type' => 'fixed'],
        'SAVE20' => ['discount' => 20, 'type' => 'percent']
    ];
    
    if (isset($valid_coupons[$coupon_code])) {
        $coupon = $valid_coupons[$coupon_code];
        $_SESSION['coupon'] = $coupon;
        
        echo json_encode([
            'success' => true,
            'message' => 'Coupon applied successfully',
            'coupon' => $coupon
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid coupon code'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}
?>