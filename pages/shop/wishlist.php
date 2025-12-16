<?php
// aurora-beauty/pages/shop/wishlist.php
ob_start();
$page_title = "My Wishlist | Aurora Beauty";
include __DIR__ . '/../../includes/header.php';

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

// Get wishlist from localStorage via JavaScript or create empty array
$wishlist_items = []; // This will be populated by JavaScript
?>

<style>
/* Custom Wishlist Styles with Pastel Color Palette */
:root {
    --primary-gradient: linear-gradient(135deg, #f4c7e0 0%, #b9e4e3 50%, #d8d0f5 100%);
    --secondary-gradient: linear-gradient(135deg, #d8d0f5 0%, #f4d4c7 100%);
    --pastel-lilac: #e9e4f6;
    --pastel-mint: #e0f7fa;
    --pastel-peach: #fce4d6;
    --pastel-lavender: #e6e0fa;
    --soft-white: #f5f6fa;
    --text-dark: #374151;
    --text-muted: #6b7280;
    --shadow-soft: 0 8px 30px rgba(0, 0, 0, 0.05);
    --shadow-hover: 0 12px 35px rgba(0, 0, 0, 0.08);
    --border-radius: 24px;
    --border-radius-sm: 16px;
}

.wishlist-section {
    background: linear-gradient(135deg, var(--pastel-lilac), var(--pastel-mint));
    position: relative;
    overflow: hidden;
    min-height: 70vh;
}

.wishlist-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url('/aurora-beauty/public/assets/images/lotus-motif.png') no-repeat center;
    background-size: cover;
    opacity: 0.1;
    z-index: 0;
}

.wishlist-container {
    position: relative;
    z-index: 1;
    background: rgba(245, 246, 250, 0.95);
    padding: 3rem;
    border-radius: var(--border-radius);
    margin: 2rem auto;
    box-shadow: var(--shadow-soft);
    transition: transform 0.3s ease;
}

.wishlist-container:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-hover);
}

.wishlist-title {
    font-family: 'Playfair Display', serif;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-size: 2.5rem;
    margin-bottom: 1.5rem;
    text-align: center;
}

.wishlist-subtitle {
    font-family: 'Lato', sans-serif;
    color: var(--text-muted);
    font-size: 1.2rem;
    margin-bottom: 2rem;
    line-height: 1.6;
    text-align: center;
}

.empty-wishlist-icon {
    font-size: 4rem;
    margin-bottom: 2rem;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    text-align: center;
}

.wishlist-btn {
    font-family: 'Lato', sans-serif;
    background: var(--primary-gradient);
    color: white;
    border: none;
    border-radius: var(--border-radius-sm);
    padding: 1rem 2.5rem;
    font-size: 1.1rem;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
    box-shadow: var(--shadow-soft);
    position: relative;
    overflow: hidden;
}

.wishlist-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.5s;
}

.wishlist-btn:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-hover);
    color: white;
    text-decoration: none;
}

.wishlist-btn:hover::before {
    left: 100%;
}

/* Wishlist Products Grid */
.wishlist-products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 2rem;
    margin-top: 2rem;
}

.wishlist-product-card {
    background: var(--soft-white);
    border: 1px solid var(--pastel-mint);
    border-radius: var(--border-radius);
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: var(--shadow-soft);
    position: relative;
}

.wishlist-product-card:hover {
    box-shadow: var(--shadow-hover);
    transform: translateY(-5px);
}

.wishlist-product-image {
    position: relative;
    aspect-ratio: 1.2;
    background: var(--pastel-peach);
}

.wishlist-product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.wishlist-product-card:hover .wishlist-product-image img {
    transform: scale(1.05);
}

.wishlist-product-actions {
    position: absolute;
    top: 1rem;
    right: 1rem;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.wishlist-remove-btn {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: none;
    background: var(--soft-white);
    color: var(--text-dark);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    box-shadow: var(--shadow-soft);
}

.wishlist-remove-btn:hover {
    background: #f06292;
    color: white;
    transform: scale(1.1);
}

.wishlist-product-info {
    padding: 1.5rem;
}

.wishlist-product-title {
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.8rem;
    line-height: 1.3;
}

.wishlist-product-price {
    font-size: 1.3rem;
    font-weight: 700;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 1rem;
}

.wishlist-action-buttons {
    display: flex;
    gap: 0.5rem;
    margin-top: 1rem;
}

.wishlist-add-to-cart-btn {
    flex: 1;
    background: var(--primary-gradient);
    color: white;
    border: none;
    padding: 0.8rem;
    border-radius: var(--border-radius-sm);
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.95rem;
}

.wishlist-add-to-cart-btn:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-hover);
}

@keyframes wishlistFade {
    0% { opacity: 0; transform: translateY(30px); }
    100% { opacity: 1; transform: translateY(0); }
}

.animated .wishlist-container {
    animation: wishlistFade 1s ease forwards;
}

.text-center {
    text-align: center;
}
</style>

<section class="section wishlist-section">
    <div class="container">
        <div class="wishlist-container animated">
            <h1 class="wishlist-title">My Wishlist</h1>
            
            <!-- Empty State -->
            <div id="emptyWishlist" class="text-center">
                <div class="empty-wishlist-icon">
                    <i class="fas fa-heart"></i>
                </div>
                <p class="wishlist-subtitle">Your curated collection of beauty favorites is waiting to be filled.<br>Discover products that speak to your soul and save them for later.</p>
                <p style="font-family: 'Lato', sans-serif; color: var(--text-muted); margin-bottom: 2rem; font-style: italic;">
                    "Beauty begins the moment you decide to be yourself" - Coco Chanel
                </p>
                <a href="?page=shop" class="shop-link">
                    Start Your Beauty Journey
                </a>
            </div>

            <!-- Wishlist with Items -->
            <div id="wishlistWithItems" style="display: none;">
                <p class="wishlist-subtitle">Your saved beauty treasures</p>
                <div class="wishlist-products-grid" id="wishlistProductsGrid">
                    <!-- Wishlist items will be populated by JavaScript -->
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Check login status
function checkUserLoggedIn() {
    return fetch('/aurora-beauty/api/auth.php?action=check')
        .then(response => response.json())
        .then(data => {
            window.userLoggedIn = data.loggedIn || false;
            return window.userLoggedIn;
        })
        .catch(() => {
            window.userLoggedIn = false;
            return false;
        });
}

document.addEventListener('DOMContentLoaded', function() {
    checkUserLoggedIn().then(() => {
        const tryUpdate = () => {
            if (window.wishlistManager) {
                console.log('WishlistManager ready, loading items');
                
                // Load from database first (if logged in), then update display
                window.wishlistManager.loadFromDatabase().then(() => {
                    updateWishlistDisplay();
                });
                
                // Listen for wishlist updates
                window.addEventListener('wishlistUpdated', updateWishlistDisplay);
                
                // Listen for storage changes (cross-tab updates)
                window.addEventListener('storage', function(e) {
                    if (e.key === 'aurora_wishlist') {
                        updateWishlistDisplay();
                    }
                });
            } else {
                setTimeout(tryUpdate, 100);
            }
        };
        tryUpdate();
    });
});
// Updated wishlist.php page script (replace the existing script section)
document.addEventListener('DOMContentLoaded', function() {
    const tryUpdate = () => {
        if (window.wishlistManager) {
            console.log('WishlistManager ready, loading items');
            
            // Load from database first (if logged in), then update display
            window.wishlistManager.loadFromDatabase().then(() => {
                updateWishlistDisplay();
            });
            
            // Listen for wishlist updates
            window.addEventListener('wishlistUpdated', updateWishlistDisplay);
            
            // Listen for storage changes (cross-tab updates)
            window.addEventListener('storage', function(e) {
                if (e.key === 'aurora_wishlist') {
                    updateWishlistDisplay();
                }
            });
        } else {
            setTimeout(tryUpdate, 100);
        }
    };
    tryUpdate();
});

function updateWishlistDisplay() {
    if (typeof window.wishlistManager === 'undefined') {
        console.error('WishlistManager not loaded');
        return;
    }
    
    const rawWishlist = window.wishlistManager.getAll();
    
    // Filter out invalid items (missing id, name, or price)
    const validWishlist = rawWishlist.filter(item => {
        const isValid = item.id && item.name && (item.price !== undefined && item.price !== null);
        if (!isValid) {
            console.warn('Skipping invalid wishlist item:', item);
        }
        return isValid;
    });
    
    console.log('Valid wishlist items:', validWishlist);
    
    const emptyWishlist = document.getElementById('emptyWishlist');
    const wishlistWithItems = document.getElementById('wishlistWithItems');
    const wishlistProductsGrid = document.getElementById('wishlistProductsGrid');
    
    if (!validWishlist || validWishlist.length === 0) {
        emptyWishlist.style.display = 'block';
        wishlistWithItems.style.display = 'none';
        console.log('Wishlist is empty or all items invalid');
    } else {
        emptyWishlist.style.display = 'none';
        wishlistWithItems.style.display = 'block';
        
        wishlistProductsGrid.innerHTML = '';
        
        validWishlist.forEach((item, index) => {
            console.log(`Displaying item ${index + 1}:`, item);
            const productCard = createWishlistProductCard(item);
            wishlistProductsGrid.appendChild(productCard);
        });
        
        console.log('Displayed', validWishlist.length, 'valid items');
    }
}

function createWishlistProductCard(product) {
    const card = document.createElement('div');
    card.className = 'wishlist-product-card';
    const currencySymbol = window.CURRENCY_SYMBOL || '₨';
    
    // Ensure data exists with fallbacks
    const name = product.name || 'Unknown Product';
    const price = parseFloat(product.price) || 0;
    const image = product.image || '/aurora-beauty/public/assets/images/products/placeholder.jpg';
    const id = product.id || '';
    
    card.innerHTML = `
        <div class="wishlist-product-image">
            <img src="${image}" 
                 alt="${name}" 
                 onerror="this.src='/aurora-beauty/public/assets/images/products/placeholder.jpg'">
            <div class="wishlist-product-actions">
                <button class="wishlist-remove-btn" onclick="removeFromWishlist('${id}')" type="button">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="wishlist-product-info">
            <h3 class="wishlist-product-title">${name}</h3>
            <div class="wishlist-product-price">${currencySymbol}${price.toFixed(2)}</div>
            <div class="wishlist-action-buttons">
                <button class="wishlist-add-to-cart-btn" onclick="addToCartFromWishlist('${id}')">
                    <i class="fas fa-shopping-bag"></i> Add to Cart
                </button>
            </div>
        </div>
    `;
    return card;
}

function removeFromWishlist(productId) {
    if (productId) {
        window.wishlistManager.remove(productId);
        showToast('Removed from wishlist', 'success');
        // Display will update automatically via wishlistUpdated event
    }
}

function addToCartFromWishlist(productId) {
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', 1);

    fetch('/aurora-beauty/api/cart/add-to-cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Product added to cart successfully!', 'success');
            updateCartCount();
        } else {
            showToast(data.message || 'Failed to add product to cart', 'error');
        }
    })
    .catch(error => {
        showToast('An error occurred. Please try again.', 'error');
    });
}

function showToast(message, type) {
    document.querySelectorAll('.toast-notification').forEach(toast => {
        toast.classList.remove('active');
        setTimeout(() => toast.remove(), 400);
    });

    const toast = document.createElement('div');
    toast.className = `toast-notification ${type}`;
    toast.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} toast-icon"></i> 
        ${message}
    `;
    document.body.appendChild(toast);
    
    toast.classList.add('active');
    
    setTimeout(() => {
        toast.classList.remove('active');
        setTimeout(() => toast.remove(), 400);
    }, 3000);
}

function updateCartCount() {
    fetch('/aurora-beauty/api/cart/get-cart-count.php')
        .then(response => response.json())
        .then(data => {
            const cartCount = document.querySelector('.cart-count');
            if (cartCount && data.count !== undefined) {
                cartCount.textContent = data.count;
                cartCount.style.display = data.count > 0 ? 'flex' : 'none';
            }
        })
        .catch(error => console.error('Error updating cart count:', error));
}
</script>

<?php 
include __DIR__ . '/../../includes/footer.php';
ob_end_flush();
?>