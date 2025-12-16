<?php
// aurora-beauty/pages/shop/products.php
ob_start();
$page_title = "Shop All Products | Aurora Beauty";
include __DIR__ . '/../../includes/header.php';

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

// Get and sanitize category filter
$raw_category = $_GET['category'] ?? null;
$category = !empty($raw_category) ? urldecode(trim(str_replace('+', ' ', $raw_category))) : '';
$valid_categories = ['Skincare', 'Makeup', 'Body Care', 'Tools'];

// Debug: Log comprehensive details
$debug_info = [
    'Timestamp' => date('Y-m-d H:i:s'),
    'Raw URL' => $_SERVER['REQUEST_URI'],
    'Query String' => $_SERVER['QUERY_STRING'],
    'Raw GET[category]' => var_export($raw_category, true),
    'Decoded Category' => $category,
    'Valid Category' => in_array($category, $valid_categories) ? 'Yes' : 'No',
    'HTTP Referer' => $_SERVER['HTTP_REFERER'] ?? 'None',
    'Full GET' => print_r($_GET, true)
];
file_put_contents('C:/xampp/htdocs/aurora-beauty/debug.txt', print_r($debug_info, true) . "\n", FILE_APPEND);
try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Fetch distinct categories
    $stmt = $db->query("SELECT DISTINCT TRIM(category) AS category FROM products");
    $db_categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Build query
$query = "SELECT id, name, price, image_url, category 
          FROM products";
$params = [];
if ($category && in_array($category, $valid_categories)) {
    $query .= " WHERE TRIM(LOWER(category)) = TRIM(LOWER(:category))";
    $params[':category'] = $category;
    $page_title = "Shop $category | Aurora Beauty";
}
$query .= " ORDER BY name";

$stmt = $db->prepare($query);
foreach ($params as $key => &$value) {
    $stmt->bindParam($key, $value, PDO::PARAM_STR);
}
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    file_put_contents('C:/xampp/htdocs/aurora-beauty/errors.log', date('Y-m-d H:i:s') . " - products.php Error: " . $e->getMessage() . "\n", FILE_APPEND);
    $products = [];
    $error_message = "Database error: " . $e->getMessage();
}
?>

<style>
/* Custom Shop Page Styles with Pastel Color Palette */
:root {
    --primary-gradient: linear-gradient(135deg, #f9b1c0 0%, #a8d5e2 50%, #d9c2f0 100%); /* Soft pastel pink to blue to purple */
    --secondary-gradient: linear-gradient(135deg, #b8d8eb 0%, #d4b9e6 100%); /* Light blue to soft purple */
    --pastel-pink: #fce4ec;
    --pastel-blue: #e3f2fd;
    --pastel-purple: #ede7f6;
    --pastel-mint: #e0f7fa;
    --soft-white: #f5f6fa;
    --text-dark: #374151;
    --text-muted: #6b7280;
    --shadow-soft: 0 8px 30px rgba(0, 0, 0, 0.05);
    --shadow-hover: 0 12px 35px rgba(0, 0, 0, 0.08);
    --border-radius: 24px;
    --border-radius-sm: 16px;
}

.shop-section {
    background: var(--pastel-blue);
    padding: 2rem 0;
}

.section-header {
    text-align: center;
    margin-bottom: 1.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid var(--pastel-mint);
}

.section-header h2 {
    font-family: 'Playfair Display', serif;
    color: var(--text-dark);
    font-size: 2.2rem;
    font-weight: 700;
    margin-bottom: 0.3rem;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.section-header p {
    font-family: 'Lato', sans-serif;
    color: var(--text-muted);
    font-size: 1rem;
    font-weight: 400;
}

.category-filters {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    justify-content: center;
    margin-bottom: 1.5rem;
    padding: 0.5rem;
    background: var(--soft-white);
    border: 1px solid var(--pastel-mint);
    border-radius: var(--border-radius-sm);
}

.category-filter-buttons a {
    font-family: 'Lato', sans-serif;
    color: var(--text-dark);
    background: var(--pastel-pink);
    padding: 0.4rem 0.8rem;
    border: 1px solid var(--pastel-mint);
    border-radius: var(--border-radius-sm);
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.category-filter-buttons a:hover, .category-filter-buttons a.active {
    background: var(--pastel-purple);
    color: var(--text-dark);
    box-shadow: var(--shadow-soft);
}

.products-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    padding: 0 1rem;
    justify-content: center; /* Centers items in each row, reducing gaps */
}

.products-grid.center-grid {
    justify-content: center;
    max-width: fit-content;
    margin: 0 auto;
}



.product-card {
    background: var(--soft-white);
    border: 1px solid var(--pastel-mint);
    border-radius: var(--border-radius);
    overflow: hidden; /* CHANGED BACK */
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: var(--shadow-soft);
    position: relative;
}

/* Make the entire product card clickable but exclude buttons */
.product-card > a {
    display: block;
    text-decoration: none;
    color: inherit;
}

/* Ensure action buttons stay above the link */
.product-actions {
    position: absolute;
    top: 12px;
    right: 12px;
    z-index: 10; /* Add this */
}

.product-card:hover {
    box-shadow: var(--shadow-hover);
    transform: translateY(-5px);
    cursor: pointer; /* Add this */
}

.product-image {
    position: relative;
    overflow: hidden;
    aspect-ratio: 1;
    background: var(--pastel-pink);
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.1);
}

.product-info {
    padding: 0.8rem;
}

.product-category {
    font-family: 'Lato', sans-serif;
    color: var(--text-muted);
    font-size: 0.8rem;
    text-transform: uppercase;
    margin-bottom: 0.2rem;
    font-weight: 400;
}

.product-title a {
    font-family: 'Playfair Display', serif;
    color: var(--text-dark);
    font-size: 1.2rem;
    font-weight: 600;
    text-decoration: none;
    line-height: 1.3;
    transition: color 0.3s ease;
}

.product-title a:hover {
    color: #a5b4fc; /* Soft indigo for hover */
}

.product-price .current-price {
    font-family: 'Lato', sans-serif;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: 700;
    font-size: 1rem;
    margin-top: 0.3rem;
}

.product-badge {
    background: var(--secondary-gradient);
    color: white;
    padding: 0.4rem 0.8rem;
    border-radius: 20px;
    position: absolute;
    top: 12px;
    left: 12px;
    font-size: 0.75rem;
    font-family: 'Lato', sans-serif;
    z-index: 5;
}

.product-actions {
    position: absolute;
    top: 12px;
    right: 12px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    z-index: 10;
    opacity: 0;
    transform: translateY(-10px); /* Changed from translateX */
    transition: all 0.3s ease;
    pointer-events: none;
}

.product-card:hover .product-actions {
    opacity: 1;
    transform: translateY(0);
    pointer-events: auto;
}

.product-action-btn {
    width: 36px; /* Slightly smaller */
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
    text-decoration: none;
}

.product-action-btn:hover {
    background: var(--pastel-purple);
    color: white;
    transform: scale(1.1);
}
/* Fix for product card link */
.product-card-link {
    position: relative;
    z-index: 1;
}

.add-to-cart-btn {
    background: var(--primary-gradient);
    color: white;
    border: none;
    padding: 0.4rem 0.8rem;
    border-radius: var(--border-radius-sm);
    font-family: 'Lato', sans-serif;
    cursor: pointer;
    transition: all 0.3s ease;
    width: 100%;
    font-size: 0.9rem;
    margin-top: 0.5rem;
    position: relative;
    overflow: hidden;
}

.add-to-cart-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.add-to-cart-btn:hover::before {
    left: 100%;
}

.add-to-cart-btn:hover {
    box-shadow: 0 8px 25px rgba(169, 189, 252, 0.2);
    transform: translateY(-2px);
}

.product-rating .fas {
    color: #a5b4fc; /* Soft indigo for stars */
    font-size: 0.9rem;
}

.product-rating span {
    color: var(--text-muted);
    font-size: 0.9rem;
    margin-left: 0.5rem;
}

@keyframes auroraFade {
    0% { opacity: 0; transform: translateY(5px); }
    100% { opacity: 1; transform: translateY(0); }
}

.animated .stagger-item {
    animation: auroraFade 0.5s ease forwards;
}

/* Toast Notifications */
.toast-notification {
    position: fixed;
    top: 2rem;
    right: 2rem;
    background: var(--soft-white);
    border-radius: var(--border-radius-sm);
    padding: 1rem 1.5rem;
    box-shadow: var(--shadow-hover);
    display: flex;
    align-items: center;
    gap: 0.8rem;
    transform: translateX(400px);
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    z-index: 1000;
    border: 1px solid rgba(0,0,0,0.1);
    border-left: 4px solid;
    backdrop-filter: blur(10px);
}

.toast-notification.active {
    transform: translateX(0);
}

.toast-notification.success {
    border-left-color: #81c784; /* Soft green */
    background: linear-gradient(135deg, rgba(129, 199, 132, 0.1), rgba(129, 199, 132, 0.05));
}

.toast-notification.error {
    border-left-color: #f06292; /* Soft pink-red */
    background: linear-gradient(135deg, rgba(240, 98, 146, 0.1), rgba(240, 98, 146, 0.05));
}

.toast-icon {
    font-size: 1.2rem;
}

.toast-notification.success .toast-icon {
    color: #81c784;
}

.toast-notification.error .toast-icon {
    color: #f06292;
}

/* Loading Overlay */
.loading-overlay {
    position: fixed;
    inset: 0;
    background: rgba(245, 246, 250, 0.9);
    backdrop-filter: blur(5px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
}

.loading-overlay.active {
    opacity: 1;
    visibility: visible;
}

.loader {
    width: 50px;
    height: 50px;
    border: 4px solid #e5e7eb;
    border-top: 4px solid;
    border-image: var(--secondary-gradient) 1;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Wishlist button styles */
.wishlist-btn.active i {
    color: #f06292;
}

/* Responsive Design */
@media (max-width: 768px) {
    .products-grid {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    }

    .category-filters {
        flex-direction: column;
        align-items: center;
    }

    .category-filter-buttons a {
        width: 100%;
        text-align: center;
    }

    .toast-notification {
        right: 1rem;
        left: 1rem;
        transform: translateY(-100px);
    }

    .toast-notification.active {
        transform: translateY(0);
    }
}

@media (max-width: 480px) {
    .products-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<section class="section shop-section">
    <div class="container">
        <div class="section-header fade-in">
            <h2 class="section-title">Shop Our Collection</h2>
            <p class="section-subtitle">Discover premium beauty products.</p>
        </div>

        <!-- Debug Output -->
        <!-- <div style="margin-bottom: 1.5rem; padding: 0.8rem; background: var(--soft-white); border: 1px solid var(--pastel-mint); border-radius: var(--border-radius-sm);"> -->
            <!-- <p><strong>Debug Info:</strong></p> -->
            <!-- <p>Raw URL: <?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?></p>
            <p>GET Parameters: <?php echo htmlspecialchars(print_r($_GET, true)); ?></p>
            <p>Category Parameter: <?php echo htmlspecialchars($category) ?: 'None'; ?></p>
            <p>Database Categories: <?php echo implode(', ', $db_categories); ?></p>
            <p>SQL Query: <?php echo htmlspecialchars($query); ?></p>
            <p>Products Found: <?php echo count($products); ?></p>
            <p>Product IDs: <?php echo implode(', ', array_column($products, 'id')); ?></p>
            <?php if (isset($error_message)): ?>
                <p class="error-message"><?php echo htmlspecialchars($error_message); ?></p>
            <?php endif; ?>
            <?php if (isset($_GET['category']) && empty($category)): ?>
                <p class="error-message">Empty category parameter received.</p>
            <?php endif; ?>
        </div> -->

        <!-- Category Filters -->
        <div class="category-filters">
            <div class="category-filter-buttons">
                <a href="?page=shop" class="btn btn-secondary <?php echo !$category ? 'active' : ''; ?>">All Products</a>
                <a href="?page=shop&category=Skincare" class="btn btn-secondary <?php echo $category === 'Skincare' ? 'active' : ''; ?>">Skincare</a>
                <a href="?page=shop&category=Makeup" class="btn btn-secondary <?php echo $category === 'Makeup' ? 'active' : ''; ?>">Makeup</a>
                <a href="?page=shop&category=Body+Care" class="btn btn-secondary <?php echo $category === 'Body Care' ? 'active' : ''; ?>">Body Care</a>
                <a href="?page=shop&category=Tools" class="btn btn-secondary <?php echo $category === 'Tools' ? 'active' : ''; ?>">Tools</a>
            </div>
        </div>

        <div class="products-grid">
            <?php if (empty($products)): ?>
                <p>No products available.</p>
            <?php else: ?>
                <?php foreach ($products as $index => $product): ?>
                    <div class="product-card stagger-item" 
                        data-delay="<?php echo ($index * 0.1); ?>"
                        data-product-id="<?php echo $product['id']; ?>"
                        data-product-name="<?php echo htmlspecialchars($product['name']); ?>"
                        data-product-price="<?php echo $product['price']; ?>"
                        data-product-image="<?php echo htmlspecialchars($product['image_url'] ?? '/aurora-beauty/public/assets/images/products/placeholder.jpg'); ?>"
                        data-product-category="<?php echo htmlspecialchars($product['category']); ?>">
    
                        <!-- Clickable product link (entire card except action buttons) -->
                        <a href="/aurora-beauty/?page=product-detail&id=<?php echo $product['id']; ?>" 
                        class="product-card-link"
                        style="text-decoration: none; color: inherit; display: block;">
                            
                            <div class="product-image">
                                <img src="<?php echo htmlspecialchars($product['image_url'] ?? '/aurora-beauty/public/assets/images/products/placeholder.jpg'); ?>" 
                                    alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                    onerror="this.src='/aurora-beauty/public/assets/images/products/placeholder.jpg'">
                                
                                <?php if ($product['id'] == 5): ?>
                                    <span class="product-badge new-price">New Price!</span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="product-info">
                                <div class="product-category"><?php echo htmlspecialchars($product['category']); ?></div>
                                <h3 class="product-title">
                                    <?php echo htmlspecialchars($product['name']); ?>
                                </h3>
                                <div class="product-price">
                                    <span class="current-price"><?php echo CURRENCY_SYMBOL . number_format($product['price'], 0); ?></span>
                                </div>
                                <div class="product-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                    <span>(42)</span>
                                </div>
                            </div>
                        </a>
                        
                        <!-- Action buttons (OUTSIDE the link, positioned absolute) -->
                        <div class="product-actions">
                            <button class="product-action-btn wishlist-btn" 
                                    data-product-id="<?php echo $product['id']; ?>"
                                    data-product-name="<?php echo htmlspecialchars($product['name']); ?>"
                                    data-product-price="<?php echo $product['price']; ?>"
                                    data-product-image="<?php echo htmlspecialchars($product['image_url'] ?? '/aurora-beauty/public/assets/images/products/placeholder.jpg'); ?>"
                                    type="button"
                                    title="Add to Wishlist">
                                <i class="far fa-heart"></i>
                            </button>
                            <a href="/aurora-beauty/?page=product-detail&id=<?php echo $product['id']; ?>" 
                            class="product-action-btn quick-view-btn" 
                            title="View Details">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                        
                        <!-- Add to Cart button (OUTSIDE the link) -->
                        <button class="add-to-cart-btn" data-product-id="<?php echo $product['id']; ?>">
                            <i class="fas fa-shopping-bag"></i> Add to Cart
                        </button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Wishlist is handled by wishlist-manager.js - just initialize buttons
    if (typeof window.wishlistManager !== 'undefined') {
        window.wishlistManager.initWishlistButtons();
        window.wishlistManager.updateHeaderCount();
    } else {
        // Wait for wishlist manager to load
        setTimeout(() => {
            if (typeof window.wishlistManager !== 'undefined') {
                window.wishlistManager.initWishlistButtons();
                window.wishlistManager.updateHeaderCount();
            }
        }, 500);
    }
    
    // Add to cart functionality - USE EVENT DELEGATION
    document.addEventListener('click', function(e) {
        // Handle add to cart button clicks
        const addToCartBtn = e.target.closest('.add-to-cart-btn');
        if (addToCartBtn) {
            e.preventDefault();
            e.stopPropagation();
            
            const productId = addToCartBtn.getAttribute('data-product-id');
            
            const overlay = document.createElement('div');
            overlay.className = 'loading-overlay active';
            overlay.innerHTML = '<div class="loader"></div>';
            document.body.appendChild(overlay);

            const formData = new FormData();
            formData.append('product_id', productId);
            formData.append('quantity', 1);

            fetch('/aurora-beauty/api/cart/add-to-cart.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                overlay.remove();
                if (data.success) {
                    showToast('Product added to cart!', 'success');
                    updateCartCount();
                } else {
                    showToast(data.message || 'Failed to add product to cart', 'error');
                }
            })
            .catch(error => {
                overlay.remove();
                console.error('Add to cart error:', error);
                showToast('An error occurred', 'error');
            });
        }
        
        // Handle wishlist button clicks
        const wishlistBtn = e.target.closest('.wishlist-btn');
        if (wishlistBtn) {
            e.preventDefault();
            e.stopPropagation();
            // Wishlist manager will handle this
        }
    }, true);
    
    // Update cart count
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
    
    // Toast function
    function showToast(message, type) {
        // Remove existing toasts
        document.querySelectorAll('.toast-notification').forEach(toast => toast.remove());
        
        const toast = document.createElement('div');
        toast.className = `toast-notification ${type}`;
        toast.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} toast-icon"></i> ${message}`;
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.classList.add('active');
        }, 100);
        
        setTimeout(() => {
            toast.classList.remove('active');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
    
    // Make functions available for inline calls
    window.updateCartCount = updateCartCount;
    window.showToast = showToast;
    
    // Trigger animations
    document.querySelectorAll('.stagger-item').forEach((item, index) => {
        setTimeout(() => {
            item.classList.add('animated');
        }, index * 100);
    });
    document.querySelectorAll('.fade-in').forEach(item => {
        item.classList.add('animated');
    });
    
    // Center grid if less than 4 products
    const productsGrid = document.querySelector('.products-grid');
    const productCards = document.querySelectorAll('.product-card');
    
    if (productCards.length < 4) {
        productsGrid.classList.add('center-grid');
    }
});
</script>

<?php
file_put_contents('C:/xampp/htdocs/aurora-beauty/debug.txt', date('Y-m-d H:i:s') . " - products.php loaded\n", FILE_APPEND);
include __DIR__ . '/../../includes/footer.php';
ob_end_flush();
?>