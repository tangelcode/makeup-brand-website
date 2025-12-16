<?php
// aurora-beauty/includes/header.php
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(dirname(__FILE__)));
}

// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
$isUserLoggedIn = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' | ' : ''; ?><?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="/aurora-beauty/public/assets/css/style.css">
    <link rel="stylesheet" href="/aurora-beauty/public/assets/css/animations.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
<!-- Global constants and configuration -->
<script>
// Define constants safely
window.CURRENCY_SYMBOL = <?php echo json_encode(defined('CURRENCY_SYMBOL') ? CURRENCY_SYMBOL : '₨'); ?>;
window.SITE_NAME = <?php echo json_encode(defined('SITE_NAME') ? SITE_NAME : 'Aurora Beauty'); ?>;
window.BASE_URL = <?php echo json_encode(defined('BASE_URL') ? BASE_URL : '/aurora-beauty/'); ?>;

// Set user login status (proper boolean, not string)
window.userLoggedIn = <?php echo $isUserLoggedIn ? 'true' : 'false'; ?>;

console.log('User logged in:', window.userLoggedIn);
console.log('Session data available:', <?php echo $isUserLoggedIn ? 'true' : 'false'; ?>);
</script>

<!-- Load wishlist manager -->
<script src="/aurora-beauty/public/assets/js/wishlist-manager.js" defer></script>
</head>
<body>
    <div class="page-wrapper">
        <!-- Loading overlay -->
        <div class="loading-overlay">
            <div class="loader"></div>
        </div>
        
        <!-- Notification toast -->
        <div class="toast-notification"></div>
        
        <!-- Header and navigation will be included from navbar.php -->
        <?php include 'navbar.php'; ?>
        
        <main class="main-content">

<!-- For QR Code generation -->
<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.0/build/qrcode.min.js"></script>

<!-- For Khalti Payment -->
<script src="https://khalti.s3.ap-south-1.amazonaws.com/KhaltiCheckout.js"></script>

<!-- For Stripe -->
<script src="https://js.stripe.com/v3/"></script>