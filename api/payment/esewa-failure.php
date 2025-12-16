<?php
// api/payment/esewa-failure.php
require_once __DIR__ . '/../../config/config.php';

if (!isset($_GET['pid'])) {
    header('Location: /aurora-beauty/pages/shop/checkout.php?error=invalid_payment');
    exit;
}

$transaction_id = $_GET['pid'];

// Update payment status to failed if needed
// You might want to log this for manual review

header('Location: /aurora-beauty/pages/shop/checkout.php?error=esewa_payment_failed&tid=' . $transaction_id);
exit;
?>