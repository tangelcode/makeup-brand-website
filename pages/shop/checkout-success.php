<?php
// aurora-beauty/pages/shop/checkout-success.php
ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

$page_title = "Order Confirmed | Aurora Beauty";
include __DIR__ . '/../../includes/header.php';

// Clear cart on success
if (isset($_SESSION['cart'])) {
    unset($_SESSION['cart']);
}
?>

<style>
/* Success Page Styles - Cohesive with checkout */
:root {
    --primary-gradient: linear-gradient(135deg, #f4c7e0 0%, #b9e4e3 50%, #d8d0f5 100%);
    --secondary-gradient: linear-gradient(135deg, #d8d0f5 0%, #f4d4c7 100%);
    --pastel-peach: #fce4d6;
    --pastel-mint: #e0f7fa;
    --pastel-lilac: #e9e4f6;
    --deep-lavender: #5d4e8d;
    --soft-charcoal: #4a4a5a;
    --soft-white: #f5f6fa;
    --text-dark: #2d2d38;
    --text-muted: #6b7280;
    --border-radius: 24px;
    --border-radius-sm: 16px;
}

.success-section {
    min-height: 80vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
    background: linear-gradient(135deg, var(--pastel-mint) 0%, var(--pastel-lilac) 100%);
}

.success-container {
    background: var(--soft-white);
    border-radius: var(--border-radius);
    padding: 3rem;
    max-width: 500px;
    width: 100%;
    text-align: center;
    box-shadow: 0 20px 60px rgba(0,0,0,0.1);
    border: 1px solid rgba(216, 180, 230, 0.3);
    animation: fadeIn 0.8s ease-out;
}

.success-icon {
    width: 100px;
    height: 100px;
    background: var(--primary-gradient);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 2rem;
    font-size: 3rem;
    color: white;
    animation: bounce 1s ease-in-out;
}

.success-container h1 {
    color: var(--deep-lavender);
    margin-bottom: 1rem;
    font-weight: 700;
    font-family: 'Playfair Display', serif;
    font-size: 2.2rem;
}

.success-container p {
    color: var(--text-muted);
    margin-bottom: 2rem;
    line-height: 1.6;
    font-size: 1.1rem;
    font-family: 'Poppins', sans-serif;
}

.order-id {
    background: rgba(244, 199, 224, 0.2);
    border: 2px dashed var(--pastel-peach);
    border-radius: var(--border-radius-sm);
    padding: 1rem;
    margin: 1.5rem 0;
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--deep-lavender);
    font-family: 'Poppins', sans-serif;
}

.actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin-top: 2rem;
}

.btn-primary, .btn-secondary {
    padding: 1rem 2rem;
    border-radius: var(--border-radius-sm);
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
    font-family: 'Poppins', sans-serif;
    font-size: 1rem;
}

.btn-primary {
    background: var(--primary-gradient);
    color: white;
}

.btn-secondary {
    background: var(--deep-lavender);
    color: white;
}

.btn-primary:hover, .btn-secondary:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.confirmation-message {
    color: var(--text-muted);
    font-size: 0.9rem;
    margin-top: 2rem;
    padding-top: 1.5rem;
    border-top: 1px solid var(--pastel-lilac);
    font-family: 'Poppins', sans-serif;
}

.confirmation-message i {
    color: var(--deep-lavender);
    margin-right: 0.5rem;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes bounce {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

@media (max-width: 768px) {
    .success-container {
        padding: 2rem;
        margin: 1rem;
    }
    
    .actions {
        flex-direction: column;
    }
    
    .btn-primary, .btn-secondary {
        width: 100%;
        justify-content: center;
    }
}
</style>

<section class="success-section">
    <div class="success-container">
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>
        
        <h1>Order Confirmed!</h1>
        <p>Thank you for your purchase. Your order has been successfully placed and is being processed.</p>
        
        <?php if (isset($_GET['order'])): ?>
        <div class="order-id">
            Order #<?php echo htmlspecialchars($_GET['order']); ?>
        </div>
        <?php endif; ?>
        
        <p>A confirmation email has been sent to your email address with order details and tracking information.</p>
        
        <div class="actions">
            <a href="?page=shop" class="btn-secondary">
                <i class="fas fa-shopping-bag"></i> Continue Shopping
            </a>
            <a href="?page=profile&tab=orders" class="btn-primary">
                <i class="fas fa-receipt"></i> View Orders
            </a>
        </div>
        
        <div class="confirmation-message">
           