<?php
// aurora-beauty/pages/shop/checkout.php
ob_start();

// Check if session is already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: /aurora-beauty/?page=cart');
    exit;
}

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

$page_title = "Checkout | Aurora Beauty";
include __DIR__ . '/../../includes/header.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Get cart products from database
    $product_ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    
    $query = "SELECT id, name, price, image_url, category FROM products WHERE id IN ($placeholders)";
    $stmt = $db->prepare($query);
    $stmt->execute($product_ids);
    
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Create product map
    $product_map = [];
    foreach ($products as $product) {
        $product_map[$product['id']] = $product;
    }
    
    // Calculate totals
    $subtotal = 0;
    $cart_items = [];
    
    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        if (isset($product_map[$product_id])) {
            $product = $product_map[$product_id];
            $item_total = $product['price'] * $quantity;
            $subtotal += $item_total;
            
            $cart_items[] = [
                'id' => $product_id,
                'name' => $product['name'],
                'price' => $product['price'],
                'image_url' => $product['image_url'],
                'quantity' => $quantity,
                'total' => $item_total
            ];
        }
    }
    
    $shipping = $subtotal >= 5000 ? 0 : 200;
    $tax = $subtotal * 0.13;
    $grand_total = $subtotal + $shipping + $tax;
    
} catch (Exception $e) {
    error_log('Checkout DB Error: ' . $e->getMessage());
    echo '<p>Error loading checkout. Please try again later.</p>';
    include __DIR__ . '/../../includes/footer.php';
    exit;
}
?>

<style>
/* ===========================================
   CHECKOUT STYLES - COHESIVE WITH CART PAGE
   =========================================== */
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

.checkout-container {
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
    color: var(--deep-lavender);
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

.checkout-decor {
    text-align: center;
    margin-bottom: 2rem;
    padding: 1rem;
    background: rgba(255, 255, 255, 0.8);
    border-radius: var(--border-radius-sm);
    box-shadow: var(--shadow-soft);
}

.checkout-decor i {
    font-size: 2.5rem;
    color: var(--pastel-peach);
    animation: float 2s infinite ease-in-out;
}

.checkout-decor p {
    font-size: 1.1rem;
    color: var(--text-dark);
    margin-top: 0.5rem;
    font-family: 'Poppins', sans-serif;
    font-weight: 500;
}

.checkout-grid {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 2.5rem;
    align-items: flex-start;
    animation: fadeIn 0.6s ease-out;
}

/* Checkout Form */
.checkout-form {
    background: var(--soft-white);
    border-radius: var(--border-radius);
    padding: 2rem;
    box-shadow: var(--shadow-soft);
    border: 1px solid rgba(216, 180, 230, 0.3);
}

.section-title {
    font-size: 1.5rem;
    color: var(--deep-lavender);
    margin-bottom: 1.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid var(--pastel-lilac);
    font-family: 'Playfair Display', serif;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: var(--text-dark);
    font-family: 'Poppins', sans-serif;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 1rem;
    border: 2px solid #e5e7eb;
    border-radius: var(--border-radius-sm);
    font-size: 1rem;
    transition: all 0.3s ease;
    font-family: 'Poppins', sans-serif;
    background: white;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: var(--deep-lavender);
    box-shadow: 0 0 0 3px rgba(93, 78, 141, 0.1);
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

/* Order Review */
.order-review {
    background: var(--soft-white);
    border-radius: var(--border-radius);
    padding: 2rem;
    box-shadow: var(--shadow-soft);
    border: 1px solid rgba(216, 180, 230, 0.3);
    position: sticky;
    top: 2rem;
    animation: slideUp 0.6s ease-out;
}

.order-review-title {
    font-size: 1.8rem;
    color: var(--deep-lavender);
    margin-bottom: 1.5rem;
    text-align: center;
    font-family: 'Playfair Display', serif;
    position: relative;
}

.order-review-title::after {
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

.order-items {
    max-height: 300px;
    overflow-y: auto;
    margin-bottom: 1.5rem;
    padding-right: 0.5rem;
}

.order-item {
    display: flex;
    align-items: center;
    padding: 1rem;
    background: white;
    border-radius: var(--border-radius-sm);
    margin-bottom: 1rem;
    box-shadow: var(--shadow-soft);
    transition: transform 0.3s ease;
}

.order-item:hover {
    transform: translateX(5px);
}

.order-item-img {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    overflow: hidden;
    margin-right: 1rem;
    flex-shrink: 0;
}

.order-item-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.order-item-info {
    flex-grow: 1;
}

.order-item-name {
    font-weight: 600;
    color: var(--text-dark);
    font-family: 'Poppins', sans-serif;
    margin-bottom: 0.25rem;
}

.order-item-details {
    display: flex;
    justify-content: space-between;
    color: var(--text-muted);
    font-size: 0.9rem;
    font-family: 'Poppins', sans-serif;
}

.order-summary {
    border-top: 2px dashed var(--pastel-lilac);
    padding-top: 1.5rem;
    margin-top: 1.5rem;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    padding: 0.75rem 0;
    color: var(--text-dark);
    font-family: 'Poppins', sans-serif;
    border-bottom: 1px solid rgba(216, 180, 230, 0.2);
}

.summary-row:last-child {
    border-bottom: none;
}

.summary-total {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--deep-lavender);
    background: var(--secondary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 2px solid var(--deep-lavender);
}

/* Payment Methods */
.payment-methods {
    margin: 2rem 0;
}

.payment-options {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: 1rem;
    margin-top: 1rem;
}

.payment-option {
    position: relative;
}

.payment-option input[type="radio"] {
    position: absolute;
    opacity: 0;
}

.payment-option label {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 1.5rem 1rem;
    background: white;
    border: 2px solid #e9ecef;
    border-radius: var(--border-radius-sm);
    cursor: pointer;
    transition: all 0.3s ease;
    text-align: center;
    min-height: 110px;
}

.payment-option label i {
    font-size: 1.8rem;
    margin-bottom: 0.5rem;
    color: var(--deep-lavender);
}

.payment-option label span {
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.25rem;
    font-family: 'Poppins', sans-serif;
}

.payment-option label small {
    color: var(--text-muted);
    font-size: 0.8rem;
    font-family: 'Poppins', sans-serif;
}

.payment-option input[type="radio"]:checked + label {
    border-color: var(--deep-lavender);
    background: rgba(93, 78, 141, 0.05);
    box-shadow: 0 5px 15px rgba(93, 78, 141, 0.1);
}

.payment-option:hover label {
    transform: translateY(-5px);
    box-shadow: var(--shadow-hover);
}

/* Terms & Place Order */
.terms-agreement {
    margin: 2rem 0;
    padding: 1.5rem;
    background: rgba(244, 199, 224, 0.1);
    border-radius: var(--border-radius-sm);
    border: 1px solid var(--pastel-peach);
}

.terms-agreement label {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    cursor: pointer;
    font-family: 'Poppins', sans-serif;
    color: var(--text-dark);
}

.terms-agreement input[type="checkbox"] {
    margin-top: 0.25rem;
    transform: scale(1.2);
}

.terms-agreement a {
    color: var(--deep-lavender);
    text-decoration: underline;
    transition: color 0.3s ease;
}

.terms-agreement a:hover {
    color: var(--pastel-peach);
}

.place-order-btn {
    width: 100%;
    padding: 1.2rem;
    background: var(--primary-gradient);
    color: white;
    border: none;
    border-radius: var(--border-radius-sm);
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    font-family: 'Poppins', sans-serif;
}

.place-order-btn:hover:not(:disabled) {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(93, 78, 141, 0.3);
}

.place-order-btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

.place-order-btn i {
    font-size: 1.2rem;
}

.security-notice {
    text-align: center;
    margin-top: 1rem;
    color: var(--text-muted);
    font-size: 0.9rem;
    font-family: 'Poppins', sans-serif;
}

.security-notice i {
    color: var(--deep-lavender);
    margin-right: 0.5rem;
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

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

/* Responsive Design */
@media (max-width: 1024px) {
    .checkout-grid {
        grid-template-columns: 1fr;
    }
    
    .order-review {
        position: static;
        margin-top: 2rem;
    }
    
    h1 {
        font-size: 2.3rem;
    }
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .payment-options {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .checkout-container {
        padding: 1rem;
    }
    
    .checkout-form,
    .order-review {
        padding: 1.5rem;
    }
}

@media (max-width: 480px) {
    .payment-options {
        grid-template-columns: 1fr;
    }
    
    h1 {
        font-size: 2rem;
    }
    
    .checkout-decor i {
        font-size: 2rem;
    }
}
</style>

<div class="checkout-container">
    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="?page=home">Home</a> / 
        <a href="?page=shop">Shop</a> / 
        <a href="?page=cart">Cart</a> / 
        <span>Checkout</span>
    </div>

    <h1>Checkout</h1>
    
    <div class="checkout-decor">
        <i class="fas fa-heart"></i>
        <p>Almost there! Complete your order below</p>
    </div>

    <div class="checkout-grid">
        <!-- Checkout Form -->
        <div class="checkout-form">
            <!-- Billing Details -->
            <div class="section-title">Billing Details</div>
            
            <form id="checkoutForm">
                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name">First Name *</label>
                        <input type="text" id="first_name" name="first_name" required>
                    </div>
                    <div class="form-group">
                        <label for="last_name">Last Name *</label>
                        <input type="text" id="last_name" name="last_name" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number *</label>
                    <input type="tel" id="phone" name="phone" required>
                </div>
                
                <div class="form-group">
                    <label for="address">Street Address *</label>
                    <input type="text" id="address" name="address" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="city">City *</label>
                        <input type="text" id="city" name="city" required>
                    </div>
                    <div class="form-group">
                        <label for="district">District *</label>
                        <input type="text" id="district" name="district" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="province">Province *</label>
                    <select id="province" name="province" required>
                        <option value="">Select Province</option>
                        <option value="1">Province 1</option>
                        <option value="2">Province 2</option>
                        <option value="3">Bagmati Province</option>
                        <option value="4">Gandaki Province</option>
                        <option value="5">Lumbini Province</option>
                        <option value="6">Karnali Province</option>
                        <option value="7">Sudurpashchim Province</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="postal_code">Postal Code</label>
                    <input type="text" id="postal_code" name="postal_code">
                </div>
                
                <div class="form-group">
                    <label for="order_notes">Order Notes (optional)</label>
                    <textarea id="order_notes" name="order_notes" rows="3" placeholder="Any special instructions for your order..."></textarea>
                </div>
                
                <!-- Payment Methods -->
                <div class="payment-methods">
                    <div class="section-title">Payment Method</div>
                    <div class="payment-options">
                        <!-- Cash on Delivery -->
                        <div class="payment-option">
                            <input type="radio" id="cod" name="payment_method" value="cod" required>
                            <label for="cod">
                                <i class="fas fa-truck"></i>
                                <span>Cash on Delivery</span>
                                <small>Pay on delivery</small>
                            </label>
                        </div>
                        
                        <!-- eSewa -->
                        <div class="payment-option">
                            <input type="radio" id="esewa" name="payment_method" value="esewa">
                            <label for="esewa">
                                <i class="fas fa-wallet"></i>
                                <span>eSewa</span>
                                <small>Pay with eSewa</small>
                            </label>
                        </div>
                        
                        <!-- Stripe -->
                        <div class="payment-option">
                            <input type="radio" id="stripe" name="payment_method" value="stripe">
                            <label for="stripe">
                                <i class="fas fa-credit-card"></i>
                                <span>Card</span>
                                <small>Visa/MasterCard</small>
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- Terms Agreement -->
                <div class="terms-agreement">
                    <label>
                        <input type="checkbox" id="terms" name="terms" required>
                        <span>
                            I agree to the <a href="#" target="_blank">Terms & Conditions</a> and <a href="#" target="_blank">Privacy Policy</a> *
                        </span>
                    </label>
                </div>
            </form>
        </div>
        
        <!-- Order Review -->
        <div class="order-review">
            <div class="order-review-title">Order Review</div>
            
            <!-- Order Items -->
            <div class="order-items">
                <?php foreach ($cart_items as $item): ?>
                <div class="order-item">
                    <div class="order-item-img">
                        <img src="<?php echo htmlspecialchars($item['image_url']); ?>" 
                             alt="<?php echo htmlspecialchars($item['name']); ?>"
                             onerror="this.src='/aurora-beauty/public/assets/images/products/placeholder.jpg'">
                    </div>
                    <div class="order-item-info">
                        <div class="order-item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                        <div class="order-item-details">
                            <span><?php echo $item['quantity']; ?> × <?php echo CURRENCY_SYMBOL . number_format($item['price'], 0); ?></span>
                            <span><?php echo CURRENCY_SYMBOL . number_format($item['total'], 0); ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Order Summary -->
            <div class="order-summary">
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span><?php echo CURRENCY_SYMBOL . number_format($subtotal, 0); ?></span>
                </div>
                <div class="summary-row">
                    <span>Shipping</span>
                    <span><?php echo $shipping == 0 ? 'FREE' : CURRENCY_SYMBOL . number_format($shipping, 0); ?></span>
                </div>
                <div class="summary-row">
                    <span>Tax (13%)</span>
                    <span><?php echo CURRENCY_SYMBOL . number_format($tax, 0); ?></span>
                </div>
                <div class="summary-row summary-total">
                    <span>Total Amount</span>
                    <span><?php echo CURRENCY_SYMBOL . number_format($grand_total, 0); ?></span>
                </div>
            </div>
            
            <!-- Place Order Button -->
            <button type="button" id="placeOrderBtn" class="place-order-btn">
                <i class="fas fa-lock"></i> Place Order
            </button>
            
            <div class="security-notice">
                <i class="fas fa-shield-alt"></i> Your payment is secure and encrypted
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const placeOrderBtn = document.getElementById('placeOrderBtn');
    const checkoutForm = document.getElementById('checkoutForm');
    
    // Try to pre-fill user data if logged in
    <?php if (isset($_SESSION['user_id'])): ?>
        // You would typically fetch user data from database here
        // For now, we'll just set placeholder text
        document.getElementById('first_name').placeholder = "Enter your first name";
        document.getElementById('last_name').placeholder = "Enter your last name";
    <?php endif; ?>
    
    // Place Order Button Handler
    placeOrderBtn.addEventListener('click', function() {
        // Validate form
        if (!checkoutForm.checkValidity()) {
            checkoutForm.reportValidity();
            return;
        }
        
        // Check if payment method is selected
        const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
        if (!paymentMethod) {
            alert('Please select a payment method');
            return;
        }
        
        // Get form data
        const formData = new FormData(checkoutForm);
        const formValues = Object.fromEntries(formData.entries());
        
        // Prepare cart data from session
        const cartData = <?php echo json_encode($_SESSION['cart']); ?>;
        
        // Prepare order data
        const orderData = {
            ...formValues,
            cart: cartData,
            subtotal: <?php echo $subtotal; ?>,
            shipping: <?php echo $shipping; ?>,
            tax: <?php echo $tax; ?>,
            total: <?php echo $grand_total; ?>,
            items: <?php echo json_encode($cart_items); ?>
        };
        
        // Show loading state
        placeOrderBtn.disabled = true;
        placeOrderBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing Order...';
        
        // Send order to API
        fetch('/aurora-beauty/api/checkout.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(orderData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Clear cart
                localStorage.removeItem('cart');
                
                // Handle different payment methods
                const paymentMethod = formValues.payment_method;
                
                if (paymentMethod === 'esewa' && data.redirect_url) {
                    // Redirect to eSewa
                    window.location.href = data.redirect_url;
                } else if (paymentMethod === 'stripe' && data.client_secret) {
                    // Handle Stripe payment
                    handleStripePayment(data.client_secret, data.order_id);
                } else {
                    // For COD or other methods, go to success page
                    window.location.href = '/aurora-beauty/pages/shop/checkout-success.php?order=' + data.order_id;
                }
            } else {
                // Show error
                alert('Error: ' + data.message);
                placeOrderBtn.disabled = false;
                placeOrderBtn.innerHTML = '<i class="fas fa-lock"></i> Place Order';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
            placeOrderBtn.disabled = false;
            placeOrderBtn.innerHTML = '<i class="fas fa-lock"></i> Place Order';
        });
    });
    
    // Handle Stripe Payment
    function handleStripePayment(clientSecret, orderId) {
        // This would initialize Stripe Elements
        alert('Stripe payment selected. You would integrate Stripe Elements here.');
        // For now, redirect to success page
        window.location.href = '/aurora-beauty/pages/shop/checkout-success.php?order=' + orderId;
    }
    
    // Payment method change handler
    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const method = this.value;
            console.log('Payment method selected:', method);
            // You can show/hide additional payment fields here
        });
    });
    
    // Auto-calculate shipping based on total
    function updateShippingDisplay() {
        const subtotal = <?php echo $subtotal; ?>;
        const shipping = subtotal >= 5000 ? 0 : 200;
        
        // Update shipping display if needed
        const shippingElement = document.querySelector('.summary-row:nth-child(2) span:last-child');
        if (shippingElement) {
            shippingElement.textContent = shipping === 0 ? 'FREE' : 'Rs. ' + shipping;
        }
    }
    
    // Initialize
    updateShippingDisplay();
});
</script>

<?php
include __DIR__ . '/../../includes/footer.php';
ob_end_flush();
?>