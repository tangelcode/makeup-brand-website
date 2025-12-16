<?php
// aurora-beauty/pages/shop/cart.php
ob_start();
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page_title = "Shopping Cart | Aurora Beauty";
include __DIR__ . '/../../includes/header.php';

try {
    $database = new Database();
    $db = $database->getConnection();
} catch (Exception $e) {
    error_log('Cart DB Error: ' . $e->getMessage(), 3, $_SERVER['DOCUMENT_ROOT'] . '/aurora-beauty/logs/errors.log');
    echo '<p>Error connecting to database. Please try again later.</p>';
    include __DIR__ . '/../../includes/footer.php';
    exit;
}
?>

<style>
/* Elegant & Cute Cart Styles with Pastel Palette */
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
    --shadow-soft: 0 4px 15px rgba(0, 0, 0, 0.05);
    --shadow-hover: 0 8px 20px rgba(0, 0, 0, 0.1);
    --border-radius: 24px;
    --border-radius-sm: 16px;
}

body {
    background: linear-gradient(135deg, var(--pastel-mint) 0%, var(--pastel-lilac) 100%);
    min-height: 100vh;
    margin: 0;
    padding: 0;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem 1rem;
}

.breadcrumb {
    font-size: 0.9rem;
    color: var(--text-muted);
    margin-bottom: 1.5rem;
    font-family: 'Poppins', sans-serif;
}

.breadcrumb a {
    color: var(--text-dark);
    text-decoration: none;
    transition: color 0.3s ease;
}

.breadcrumb a:hover {
    color: var(--pastel-peach);
}

h1 {
    font-size: 2.8rem;
    font-weight: 700;
    color: var(--deep-lavender);
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-align: center;
    margin-bottom: 2rem;
    position: relative;
    font-family: 'Playfair Display', serif;
}

h1::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background: var(--secondary-gradient);
    border-radius: 2px;
}

.cart-decor {
    text-align: center;
    margin-bottom: 2rem;
    padding: 1rem;
    background: rgba(255, 255, 255, 0.8);
    border-radius: var(--border-radius-sm);
    box-shadow: var(--shadow-soft);
}

.cart-decor i {
    font-size: 2.5rem;
    color: var(--pastel-peach);
    animation: bounce 1.5s infinite ease-in-out;
}

.cart-decor p {
    font-size: 1.1rem;
    color: var(--text-dark);
    margin-top: 0.5rem;
    font-family: 'Poppins', sans-serif;
    font-weight: 500;
}

.cart-container {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 2.5rem;
    align-items: flex-start;
    animation: fadeIn 0.6s ease-out;
}

.cart-items {
    background: var(--soft-white);
    border-radius: var(--border-radius);
    padding: 2rem;
    box-shadow: var(--shadow-soft);
    border: 1px solid rgba(216, 180, 230, 0.3);
}

.empty-cart {
    text-align: center;
    padding: 3rem;
    background: linear-gradient(135deg, var(--pastel-lilac), var(--pastel-mint));
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-soft);
    animation: glow 2s infinite alternate;
}

.empty-cart i {
    font-size: 3.5rem;
    color: var(--pastel-peach);
    margin-bottom: 1.5rem;
    animation: bounce 1.5s infinite ease-in-out;
}

.empty-cart h3 {
    font-size: 1.7rem;
    color: var(--deep-lavender);
    margin-bottom: 0.7rem;
    font-family: 'Playfair Display', serif;
}

.empty-cart p {
    color: var(--text-muted);
    margin-bottom: 2rem;
    font-size: 1.1rem;
    font-family: 'Poppins', sans-serif;
}

.empty-cart .btn {
    background: var(--primary-gradient);
    color: white;
    padding: 0.9rem 2rem;
    border-radius: var(--border-radius-sm);
    text-decoration: none;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    font-family: 'Poppins', sans-serif;
    font-weight: 600;
}

.empty-cart .btn:hover {
    transform: scale(1.08);
    box-shadow: var(--shadow-hover);
}

.cart-item {
    display: grid;
    grid-template-columns: 1fr 2fr 1fr;
    gap: 1.5rem;
    padding: 1.5rem;
    background: var(--soft-white);
    border-radius: var(--border-radius-sm);
    box-shadow: var(--shadow-soft);
    margin-bottom: 1.5rem;
    transition: transform 0.4s ease, box-shadow 0.4s ease;
    border-left: 4px solid var(--pastel-peach);
}

.cart-item:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-hover);
}

.cart-item-image img {
    width: 120px;
    height: 120px;
    object-fit: cover;
    border-radius: var(--border-radius-sm);
    box-shadow: var(--shadow-soft);
    border: 2px solid var(--pastel-mint);
    transition: transform 0.3s ease;
}

.cart-item:hover .cart-item-image img {
    transform: scale(1.05);
}

.cart-item-info h3 {
    font-size: 1.3rem;
    color: var(--text-dark);
    margin-bottom: 0.6rem;
    font-family: 'Playfair Display', serif;
}

.cart-item-price {
    font-size: 1.2rem;
    color: var(--soft-charcoal); /* Darker price for visibility */
    font-weight: 700;
    margin-bottom: 0.4rem;
    font-family: 'Poppins', sans-serif;
}

.cart-item-category {
    font-size: 0.95rem;
    color: var(--text-muted);
    margin-bottom: 0.4rem;
    font-family: 'Poppins', sans-serif;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.cart-item-description {
    font-size: 0.9rem;
    color: var(--text-muted);
    font-family: 'Poppins', sans-serif;
}

.cart-item-actions {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 1rem;
}

.quantity-control {
    display: flex;
    align-items: center;
    gap: 0.7rem;
    background: var(--pastel-lilac);
    padding: 0.5rem 1rem;
    border-radius: var(--border-radius-sm);
    border: 1px dashed var(--pastel-mint);
    box-shadow: var(--shadow-soft);
}

.quantity-btn {
    background: none;
    border: none;
    font-size: 1.3rem;
    color: var(--deep-lavender);
    cursor: pointer;
    transition: transform 0.3s ease, color 0.3s ease;
}

.quantity-btn:hover {
    transform: scale(1.3);
    color: var(--pastel-peach);
}

.quantity-input {
    width: 50px;
    text-align: center;
    border: none;
    background: transparent;
    font-size: 1.1rem;
    color: var(--text-dark);
    font-family: 'Poppins', sans-serif;
}

.remove-item-btn {
    background: var(--deep-lavender);
    color: white;
    border: none;
    padding: 0.5rem 1.2rem;
    border-radius: var(--border-radius-sm);
    cursor: pointer;
    transition: transform 0.3s ease, background 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.4rem;
    font-family: 'Poppins', sans-serif;
    font-weight: 500;
}

.remove-item-btn:hover {
    background: var(--pastel-peach);
    transform: scale(1.07);
}

.remove-item-btn i {
    font-size: 1.1rem;
}

.cart-summary {
    background: var(--soft-white);
    border-radius: var(--border-radius);
    padding: 2rem;
    box-shadow: var(--shadow-soft);
    border: 1px solid rgba(216, 180, 230, 0.3);
    animation: slideUp 0.6s ease-out;
}

.cart-summary h2 {
    font-size: 2rem;
    color: var(--soft-charcoal); /* Darker for visibility */
    margin-bottom: 1.8rem;
    text-align: center;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-family: 'Playfair Display', serif;
    position: relative;
}

.cart-summary h2::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 3px;
    background: var(--secondary-gradient);
    border-radius: 2px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    padding: 1rem 0;
    border-bottom: 1px dashed var(--pastel-lavender);
    font-size: 1.1rem;
    color: var(--soft-charcoal); /* Darker labels */
    font-family: 'Poppins', sans-serif;
    transition: transform 0.3s ease;
}

.summary-row:hover {
    transform: translateX(5px);
}

.summary-row:last-child {
    border-bottom: none;
}

.summary-label {
    color: var(--soft-charcoal);
    font-weight: 600;
}

.summary-value {
    font-weight: 700;
    color: var(--soft-charcoal); /* Darker prices */
}

.summary-total {
    font-size: 1.4rem;
    padding-top: 1.5rem;
    border-top: 2px solid var(--deep-lavender);
    margin-top: 1.5rem;
    background: var(--secondary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-family: 'Playfair Display', serif;
}

.coupon-section {
    margin: 2rem 0;
}

.coupon-code-input {
    width: 100%;
    padding: 0.8rem;
    border: 2px solid var(--pastel-lavender);
    border-radius: var(--border-radius-sm);
    font-size: 1rem;
    margin-bottom: 0.8rem;
    background: var(--soft-white);
    font-family: 'Poppins', sans-serif;
    transition: border-color 0.3s ease;
}

.coupon-code-input:focus {
    border-color: var(--pastel-peach);
    outline: none;
}

.apply-coupon-btn {
    background: var(--primary-gradient);
    color: white;
    border: none;
    padding: 0.8rem 1.5rem;
    border-radius: var(--border-radius-sm);
    cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    width: 100%;
    font-family: 'Poppins', sans-serif;
    font-weight: 600;
}

.apply-coupon-btn:hover {
    transform: scale(1.06);
    box-shadow: var(--shadow-hover);
}

.checkout-btn, .continue-shopping-btn {
    display: block;
    width: 100%;
    padding: 1rem;
    border-radius: var(--border-radius-sm);
    text-align: center;
    text-decoration: none;
    margin-top: 1.2rem;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    font-family: 'Poppins', sans-serif;
    font-weight: 600;
}

.checkout-btn {
    background: var(--primary-gradient);
    color: white;
}

.checkout-btn:hover {
    transform: scale(1.05);
    box-shadow: var(--shadow-hover);
}

.continue-shopping-btn {
    background: var(--deep-lavender);
    color: white;
}

.continue-shopping-btn:hover {
    background: var(--pastel-mint);
    transform: scale(1.05);
}

/* Animations */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideUp {
    from { transform: translateY(20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-12px); }
}

@keyframes glow {
    from { box-shadow: 0 0 10px rgba(244, 199, 224, 0.3); }
    to { box-shadow: 0 0 20px rgba(244, 199, 224, 0.6); }
}

/* Responsive Design */
@media (max-width: 768px) {
    .cart-container {
        grid-template-columns: 1fr;
    }

    .cart-summary {
        margin-top: 2.5rem;
    }

    .cart-item {
        grid-template-columns: 1fr 2fr;
        gap: 1rem;
        padding: 1rem;
    }

    .cart-item-actions {
        grid-column: span 2;
        flex-direction: row;
        justify-content: flex-end;
        gap: 0.8rem;
    }

    h1 {
        font-size: 2.2rem;
    }

    .cart-decor i {
        font-size: 2rem;
    }

    .cart-decor p {
        font-size: 1rem;
    }
}

@media (max-width: 480px) {
    .cart-item-image img {
        width: 90px;
        height: 90px;
    }

    .cart-item-info h3 {
        font-size: 1.1rem;
    }

    .cart-item-price {
        font-size: 1rem;
    }

    .summary-row {
        font-size: 1rem;
    }

    .summary-total {
        font-size: 1.2rem;
    }
}
</style>

<div class="container">
    <div class="breadcrumb">
        <a href="?page=home">Home</a> / 
        <a href="?page=shop">Shop</a> / 
        <span>Shopping Cart</span>
    </div>

    <h1>Shopping Cart</h1>
    <!-- <div class="cart-decor">
        <i class="fas fa-gift"></i>
        <p>Fill your cart with lovely treasures!</p>
    </div> -->

    <div class="cart-container">
        <div class="cart-items">
            <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
                <?php
                $product_ids = array_keys($_SESSION['cart']);
                if (!empty($product_ids)) {
                    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
                    $query = "SELECT id, name, price, image_url, category, description FROM products WHERE id IN ($placeholders)";
                    $stmt = $db->prepare($query);
                    $stmt->execute($product_ids);
                    $product_map = [];
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        $product_map[$row['id']] = $row;
                    }
                    $subtotal = 0;
                } else {
                    $product_map = [];
                    $subtotal = 0;
                }
                ?>
                
                <?php foreach ($_SESSION['cart'] as $product_id => $quantity): ?>
                    <?php if (isset($product_map[$product_id])): ?>
                        <?php
                        $product = $product_map[$product_id];
                        $item_total = $product['price'] * $quantity;
                        $subtotal += $item_total;
                        $product_image = !empty($product['image_url']) ? $product['image_url'] : '/aurora-beauty/public/assets/images/products/placeholder.jpg';
                        ?>
                        <div class="cart-item" data-product-id="<?php echo $product_id; ?>">
                            <div class="cart-item-image">
                                <img src="<?php echo htmlspecialchars($product_image); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" onerror="this.src='/aurora-beauty/public/assets/images/products/placeholder.jpg'">
                            </div>
                            <div class="cart-item-info">
                                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p class="cart-item-price"><?php echo CURRENCY_SYMBOL . number_format($product['price'], 0); ?></p>
                                <p class="cart-item-category">Category: <?php echo htmlspecialchars($product['category'] ?? 'Uncategorized'); ?></p>
                                <?php if (!empty($product['description'])): ?>
                                    <p class="cart-item-description" style="font-size: 0.9rem; color: var(--text-light);"><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="cart-item-actions">
                                <div class="quantity-control">
                                    <button class="quantity-btn quantity-minus">-</button>
                                    <input type="number" class="quantity-input" value="<?php echo $quantity; ?>" min="1" max="10">
                                    <button class="quantity-btn quantity-plus">+</button>
                                </div>
                                <button class="remove-item-btn" data-product-id="<?php echo $product_id; ?>">
                                    <i class="fas fa-trash"></i> Remove
                                </button>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-cart">
                    <i class="fas fa-shopping-cart"></i>
                    <h3>Your cart is empty</h3>
                    <p>Looks like you haven't added anything to your cart yet.</p>
                    <a href="?page=shop" class="btn btn-primary">Continue Shopping</a>
                </div>
            <?php endif; ?>
        </div>

        <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
        <div class="cart-summary">
            <h2>Order Summary</h2>
            
            <div class="summary-row">
                <span class="summary-label">Subtotal</span>
                <span class="summary-value"><?php echo CURRENCY_SYMBOL . number_format($subtotal, 0); ?></span>
            </div>
            
            <div class="summary-row">
                <span class="summary-label">Shipping</span>
                <span class="summary-value">
                    <?php if ($subtotal >= 5000): ?>
                        Free
                    <?php else: ?>
                        <?php echo CURRENCY_SYMBOL . '200'; ?>
                    <?php endif; ?>
                </span>
            </div>
            
            <div class="summary-row">
                <span class="summary-label">Tax (13%)</span>
                <span class="summary-value"><?php echo CURRENCY_SYMBOL . number_format($subtotal * 0.13, 0); ?></span>
            </div>
            
            <div class="summary-total">
                <span class="summary-label">Total</span>
                <span class="summary-value">
                    <?php 
                    $shipping = $subtotal >= 5000 ? 0 : 200;
                    $tax = $subtotal * 0.13;
                    $total = $subtotal + $shipping + $tax;
                    echo CURRENCY_SYMBOL . number_format($total, 0); 
                    ?>
                </span>
            </div>
            
            <div class="coupon-section">
                <input type="text" class="coupon-code-input" placeholder="Enter coupon code">
                <button class="apply-coupon-btn">Apply</button>
            </div>
            
            <a href="?page=checkout" class="checkout-btn">Proceed to Checkout</a>
            <a href="?page=shop" class="continue-shopping-btn">Continue Shopping</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Fixed Cart Page Script - Proper quantity decrease behavior

// Fixed Cart Page Script - Proper quantity decrease behavior

document.addEventListener('DOMContentLoaded', function() {
    // Quantity control buttons
    document.querySelectorAll('.quantity-btn').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.parentElement.querySelector('.quantity-input');
            let quantity = parseInt(input.value);
            
            if (this.classList.contains('quantity-minus')) {
                if (quantity > 1) {
                    // Just decrease by 1, don't remove the product
                    input.value = quantity - 1;
                    updateCartItem(input);
                } else {
                    // If quantity is 1, show a message instead of removing
                    alert('Quantity cannot be less than 1. Use the Remove button to delete this item.');
                }
            } else {
                if (quantity < 10) {
                    input.value = quantity + 1;
                    updateCartItem(input);
                } else {
                    alert('Maximum quantity is 10.');
                }
            }
        });
    });
    
    // Remove item buttons - completely remove the product
    document.querySelectorAll('.remove-item-btn').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            removeFromCart(productId);
        });
    });
    
    // Quantity input direct change
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', function() {
            let quantity = parseInt(this.value);
            if (isNaN(quantity) || quantity < 1) {
                this.value = 1;
                alert('Quantity must be at least 1.');
            } else if (quantity > 10) {
                this.value = 10;
                alert('Maximum quantity is 10.');
            }
            updateCartItem(this);
        });
    });
    
    // Update cart item quantity
    function updateCartItem(input) {
        const cartItem = input.closest('.cart-item');
        const productId = cartItem.getAttribute('data-product-id');
        const quantity = parseInt(input.value);
        
        // Disable input while updating
        input.disabled = true;
        const buttons = cartItem.querySelectorAll('.quantity-btn');
        buttons.forEach(btn => btn.disabled = true);
        
        fetch('/aurora-beauty/api/cart/update-cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                product_id: productId,
                quantity: quantity
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Refresh page to update totals
                location.reload();
            } else {
                input.disabled = false;
                buttons.forEach(btn => btn.disabled = false);
                alert(data.message || 'Failed to update cart');
            }
        })
        .catch(error => {
            input.disabled = false;
            buttons.forEach(btn => btn.disabled = false);
            console.error('Update cart error:', error);
            alert('An error occurred. Please try again.');
        });
    }
    
    // Remove entire product from cart (not just decrease quantity)
    function removeFromCart(productId) {
        fetch('/aurora-beauty/api/cart/remove-from-cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                product_id: productId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Failed to remove item');
            }
        })
        .catch(error => {
            console.error('Remove from cart error:', error);
            alert('An error occurred. Please try again.');
        });
    }
});

// Listen for cart updates (real-time)
window.addEventListener('cartUpdated', function() {
    location.reload();
});
</script>

<?php
include __DIR__ . '/../../includes/footer.php';
ob_end_flush();
?>