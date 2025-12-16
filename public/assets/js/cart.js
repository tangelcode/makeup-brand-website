document.addEventListener('DOMContentLoaded', function() {
    initCartPage();
});

function initCartPage() {
    if (!document.querySelector('.cart-container')) return;
    updateCartSummary();
    initCartItemEvents();
}

function initCartItemEvents() {
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', function() {
            const productId = this.closest('.cart-item').dataset.productId;
            const quantity = parseInt(this.value);
            if (isNaN(quantity) || quantity < 1) {
                this.value = 1;
                quantity = 1;
            }
            updateCartQuantity(productId, quantity);
        });
    });
    
    document.querySelectorAll('.remove-item-btn').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.dataset.productId;
            removeFromCart(productId);
        });
    });
}

function updateCartSummary() {
    fetch('api/cart/get-cart-total.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update subtotal
                const subtotalElement = document.querySelector('.summary-subtotal .summary-value');
                if (subtotalElement) {
                    subtotalElement.textContent = formatPrice(data.subtotal);
                }
                
                // Update shipping
                const shippingElement = document.querySelector('.summary-shipping .summary-value');
                if (shippingElement) {
                    shippingElement.textContent = formatPrice(data.shipping);
                }
                
                // Update tax
                const taxElement = document.querySelector('.summary-tax .summary-value');
                if (taxElement) {
                    taxElement.textContent = formatPrice(data.tax);
                }
                
                // Update total
                const totalElement = document.querySelector('.summary-total .summary-value');
                if (totalElement) {
                    totalElement.textContent = formatPrice(data.total);
                }
            }
        })
        .catch(error => {
            console.error('Error updating cart summary:', error);
        });
}

// Format price with currency symbol
function formatPrice(price) {
    return '₨' + parseFloat(price).toFixed(2); // Adjust currency symbol if needed
}

// Update cart quantity
function updateCartQuantity(productId, quantity) {
    fetch('api/cart/update-cart.php', {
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
            updateCartSummary();
            window.dispatchEvent(new Event('cartUpdated')); // Trigger real-time update
        } else {
            console.error('Update cart error:', data.message);
        }
    })
    .catch(error => {
        console.error('Update cart error:', error);
    });
}

// Remove from cart
function removeFromCart(productId) {
    fetch('api/cart/remove-from-cart.php', {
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
            updateCartSummary();
            window.dispatchEvent(new Event('cartUpdated')); // Trigger real-time update
        } else {
            console.error('Remove from cart error:', data.message);
        }
    })
    .catch(error => {
        console.error('Remove from cart error:', error);
    });
}

// Continue shopping button
const continueShoppingBtn = document.querySelector('.continue-shopping-btn');
if (continueShoppingBtn) {
    continueShoppingBtn.addEventListener('click', function() {
        window.location.href = '?page=shop';
    });
}

// Proceed to checkout button
const checkoutBtn = document.querySelector('.checkout-btn');
if (checkoutBtn) {
    checkoutBtn.addEventListener('click', function() {
        window.location.href = '?page=checkout';
    });
}

// Apply coupon code
const applyCouponBtn = document.querySelector('.apply-coupon-btn');
if (applyCouponBtn) {
    applyCouponBtn.addEventListener('click', function() {
        const couponCode = document.querySelector('.coupon-code-input').value;
        
        if (!couponCode) {
            showToast('Please enter a coupon code', 'warning');
            return;
        }
        
        applyCoupon(couponCode);
    });
}

// Apply coupon
function applyCoupon(code) {
    fetch('api/cart/apply-coupon.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            coupon_code: code
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            updateCartSummary();
        } else {
            showToast(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Apply coupon error:', error);
        showToast('An error occurred', 'error');
    });
}