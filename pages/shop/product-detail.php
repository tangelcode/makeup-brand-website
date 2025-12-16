<?php
// aurora-beauty/pages/shop/product-detail.php - FIXED VERSION
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

// Check if product ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: /aurora-beauty/?page=shop');
    exit;
}

$product_id = intval($_GET['id']);

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Get product details
    $stmt = $db->prepare("
        SELECT id, name, description, price, image_url, category 
        FROM products 
        WHERE id = :id
    ");
    $stmt->bindParam(':id', $product_id, PDO::PARAM_INT);
    $stmt->execute();
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$product) {
        header('Location: /aurora-beauty/?page=shop');
        exit;
    }
        
    // Fix image URL if needed
    if (!empty($product['image_url'])) {
        // Check if it's already a full URL
        if (strpos($product['image_url'], 'http') === 0) {
            // Already a full URL, use as-is
            $product['image_url'] = $product['image_url'];
        } 
        // Check if it's a relative path starting with 'assets/'
        elseif (strpos($product['image_url'], 'assets/') === 0) {
            // It's already in the correct relative format
            $product['image_url'] = $product['image_url'];
        }
        // Check if it's just a filename
        elseif (strpos($product['image_url'], '/') === false) {
            // Just a filename, assume it's in products folder
            $product['image_url'] = 'assets/images/products/' . $product['image_url'];
        }
        // Otherwise, use as-is
    }
    
    // Get related products (same category)
    $related_stmt = $db->prepare("
        SELECT id, name, price, image_url, category 
        FROM products 
        WHERE category = :category AND id != :id 
        ORDER BY RAND() 
        LIMIT 4
    ");
    $related_stmt->bindParam(':category', $product['category']);
    $related_stmt->bindParam(':id', $product_id);
    $related_stmt->execute();
    $related_products = $related_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Fix related product image URLs
    foreach ($related_products as &$rp) {
        if (!empty($rp['image_url'])) {
            // Check if it's already a full URL
            if (strpos($rp['image_url'], 'http') === 0) {
                // Already a full URL, use as-is
                $rp['image_url'] = $rp['image_url'];
            } 
            // Check if it's a relative path starting with 'assets/'
            elseif (strpos($rp['image_url'], 'assets/') === 0) {
                // It's already in the correct relative format
                $rp['image_url'] = $rp['image_url'];
            }
            // Check if it's just a filename
            elseif (strpos($rp['image_url'], '/') === false) {
                // Just a filename, assume it's in products folder
                $rp['image_url'] = 'assets/images/products/' . $rp['image_url'];
            }
        }
    }
    $page_title = $product['name'] . " | Aurora Beauty";
    
} catch (Exception $e) {
    error_log("Product detail error: " . $e->getMessage());
    die("Error loading product: " . $e->getMessage());
}

// Now include header after all data is loaded
include __DIR__ . '/../../includes/header.php';
?>

<style>
/* ===========================================
   PRODUCT DETAIL STYLES - COHESIVE WITH SHOP
   =========================================== */
:root {
    --primary-gradient: linear-gradient(135deg, #f9b1c0 0%, #a8d5e2 50%, #d9c2f0 100%);
    --secondary-gradient: linear-gradient(135deg, #b8d8eb 0%, #d4b9e6 100%);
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

.product-detail-section {
    background: var(--pastel-blue);
    padding: 2rem 0;
    min-height: 100vh;
}

.breadcrumb {
    padding: 1rem 0;
    margin-bottom: 2rem;
    font-size: 0.9rem;
    color: var(--text-muted);
}

.breadcrumb a {
    color: var(--text-muted);
    text-decoration: none;
    transition: color 0.3s ease;
}

.breadcrumb a:hover {
    color: var(--text-dark);
}

.breadcrumb span {
    color: var(--text-dark);
    font-weight: 500;
}

/* Product Layout */
.product-detail-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    align-items: start;
    margin-bottom: 4rem;
}

/* Product Gallery */
.product-gallery {
    position: sticky;
    top: 2rem;
}

.product-main-image {
    background: var(--soft-white);
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--shadow-soft);
    margin-bottom: 1.5rem;
}

.product-main-image img {
    width: 100%;
    height: 500px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.product-thumbnails {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
}

.product-thumbnail {
    background: var(--soft-white);
    border-radius: var(--border-radius-sm);
    overflow: hidden;
    cursor: pointer;
    border: 2px solid transparent;
    transition: all 0.3s ease;
}

.product-thumbnail.active {
    border-color: var(--pastel-purple);
}

.product-thumbnail img {
    width: 100%;
    height: 80px;
    object-fit: cover;
}

/* Product Info */
.product-info-detail {
    padding: 2rem;
    background: var(--soft-white);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-soft);
}

.product-info-detail h1 {
    font-size: 2.2rem;
    font-weight: 400;
    color: var(--text-dark);
    margin-bottom: 1rem;
    line-height: 1.3;
}

.product-price-detail {
    margin-bottom: 1.5rem;
}

.current-price-detail {
    font-size: 2rem;
    font-weight: 700;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.product-rating-detail {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 2rem;
}

.stars {
    display: flex;
    gap: 0.2rem;
}

.stars .fas {
    color: #a5b4fc;
    font-size: 1.1rem;
}

.rating-count {
    color: var(--text-muted);
    font-size: 0.9rem;
}

.product-description {
    margin-bottom: 2rem;
}

.product-description p {
    color: var(--text-dark);
    line-height: 1.6;
    font-size: 1.1rem;
}

/* Product Options */
.product-options {
    margin-bottom: 2rem;
}

.option-group {
    margin-bottom: 1.5rem;
}

.option-label {
    display: block;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.8rem;
    font-size: 1rem;
}

.option-values {
    display: flex;
    gap: 0.8rem;
    flex-wrap: wrap;
}

.option-value {
    padding: 0.8rem 1.5rem;
    border: 2px solid var(--pastel-mint);
    border-radius: var(--border-radius-sm);
    cursor: pointer;
    transition: all 0.3s ease;
    background: var(--soft-white);
    color: var(--text-dark);
    font-weight: 500;
}

.option-value:hover {
    border-color: var(--pastel-purple);
}

.option-value.selected {
    background: var(--pastel-purple);
    border-color: var(--pastel-purple);
    color: var(--text-dark);
}

/* Actions */
.product-actions-detail {
    display: flex;
    gap: 1rem;
    margin-bottom: 2rem;
}

.add-to-cart-detail, .wishlist-btn-detail {
    flex: 1;
    padding: 1.2rem 2rem;
    border: none;
    border-radius: var(--border-radius-sm);
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.add-to-cart-detail {
    background: var(--primary-gradient);
    color: white;
}

.add-to-cart-detail:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-hover);
}

.wishlist-btn {
    background: var(--secondary-gradient);
    color: white;
    border: none;
    padding: 1.2rem 2rem;
    border-radius: var(--border-radius-sm);
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    box-shadow: var(--shadow-soft);
}

.wishlist-btn:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-hover);
}

/* Product Meta */
.product-meta {
    border-top: 1px solid var(--pastel-mint);
    padding-top: 2rem;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1rem;
    color: var(--text-muted);
}

.meta-item .fas {
    color: var(--pastel-purple);
    width: 20px;
}

/* Tabs */
.product-tabs {
    background: var(--soft-white);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-soft);
    margin-bottom: 4rem;
    overflow: hidden;
}

.tab-headers {
    display: flex;
    border-bottom: 1px solid var(--pastel-mint);
    background: var(--pastel-blue);
}

.tab-header {
    padding: 1.5rem 2rem;
    cursor: pointer;
    font-weight: 600;
    color: var(--text-muted);
    transition: all 0.3s ease;
    border-bottom: 3px solid transparent;
}

.tab-header:hover {
    color: var(--text-dark);
    background: var(--soft-white);
}

.tab-header.active {
    color: var(--text-dark);
    border-bottom-color: var(--pastel-purple);
    background: var(--soft-white);
}

.tab-content {
    padding: 2rem;
}

.tab-pane {
    display: none;
}

.tab-pane.active {
    display: block;
}

.tab-pane h3 {
    color: var(--text-dark);
    margin-bottom: 1rem;
    font-size: 1.4rem;
}

.tab-pane h4 {
    color: var(--text-dark);
    margin: 1.5rem 0 0.8rem 0;
}

.tab-pane p, .tab-pane li {
    color: var(--text-muted);
    line-height: 1.6;
    margin-bottom: 0.8rem;
}

.tab-pane ul, .tab-pane ol {
    padding-left: 1.5rem;
}

/* Related Products */
.related-products h2 {
    text-align: center;
    font-size: 2rem;
    font-weight: 400;
    color: var(--text-dark);
    margin-bottom: 3rem;
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 2rem;
}

.product-card {
    position: relative;
    background: var(--soft-white);
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--shadow-soft);
    transition: all 0.3s ease;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-hover);
}

.product-image {
    width: 100%;
    height: 280px;
    overflow: hidden;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.product-info {
    padding: 1.5rem;
}

.product-category {
    font-size: 0.85rem;
    color: var(--text-muted);
    margin-bottom: 0.5rem;
}

.product-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.8rem;
}

.product-price {
    font-size: 1.3rem;
    font-weight: 700;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.add-to-cart-btn {
    width: 100%;
    padding: 1rem;
    background: var(--primary-gradient);
    color: white;
    border: none;
    border-radius: var(--border-radius-sm);
    font-weight: 600;
    cursor: pointer;
    margin: 1rem;
    width: calc(100% - 2rem);
}

.product-actions {
    position: absolute;
    top: 1rem;
    right: 1rem;
}

.product-action-btn {
    width: 40px;
    height: 40px;
    background: white;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    box-shadow: var(--shadow-soft);
}

/* Toast */
.toast-notification {
    position: fixed;
    top: 2rem;
    right: 2rem;
    background: white;
    border-radius: 12px;
    padding: 1rem 1.5rem;
    box-shadow: var(--shadow-hover);
    display: flex;
    align-items: center;
    gap: 0.8rem;
    transform: translateX(400px);
    transition: transform 0.4s ease;
    z-index: 1000;
}

.toast-notification.active {
    transform: translateX(0);
}

.toast-notification.success {
    border-left: 4px solid #81c784;
}

.toast-notification.error {
    border-left: 4px solid #f06292;
}

/* Responsive */
@media (max-width: 1024px) {
    .product-detail-container {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .product-gallery {
        position: static;
    }
}

@media (max-width: 768px) {
    .product-actions-detail {
        flex-direction: column;
    }
    
    .tab-headers {
        flex-wrap: wrap;
    }
    
    .tab-header {
        flex: 1 1 50%;
    }
    
    .products-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }
}

@media (max-width: 480px) {
    .product-info-detail {
        padding: 1.5rem;
    }
    
    .product-info-detail h1 {
        font-size: 1.8rem;
    }
    
    .products-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<section class="product-detail-section">
    <div class="container">
        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <a href="?page=home">Home</a> / 
            <a href="?page=shop">Shop</a> / 
            <a href="?page=shop&category=<?php echo urlencode($product['category']); ?>"><?php echo htmlspecialchars($product['category']); ?></a> / 
            <span><?php echo htmlspecialchars($product['name']); ?></span>
        </div>

        <!-- Product Detail -->
        <div class="product-detail-container">
            <!-- Product Gallery -->
            <div class="product-gallery">
                <div class="product-main-image">
                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                         onerror="this.style.display='none'; this.parentElement.innerHTML='<div style=\'display:flex;align-items:center;justify-content:center;height:500px;background:#f0f0f0;color:#666;\'>Image not available</div>'">
                </div>
            </div>

            <!-- Product Info -->
            <div class="product-info-detail">
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                
                <div class="product-price-detail">
                    <span class="current-price-detail"><?php echo CURRENCY_SYMBOL . number_format($product['price'], 0); ?></span>
                </div>

                <div class="product-rating-detail">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <span class="rating-count">(42 reviews)</span>
                </div>

                <div class="product-description">
                    <p><?php echo htmlspecialchars($product['description']); ?></p>
                </div>

                <div class="product-actions-detail">
                    <button class="add-to-cart-detail" data-product-id="<?php echo $product['id']; ?>">
                        <i class="fas fa-shopping-bag"></i> Add to Cart
                    </button>
                    <button class="wishlist-btn" 
                            data-product-id="<?php echo $product['id']; ?>" 
                            data-product-name="<?php echo htmlspecialchars($product['name']); ?>" 
                            data-product-price="<?php echo $product['price']; ?>" 
                            data-product-image="<?php echo htmlspecialchars($product['image_url']); ?>">
                        <i class="far fa-heart"></i> Wishlist
                    </button>
                </div>

                <div class="product-meta">
                    <div class="meta-item">
                        <i class="fas fa-truck"></i>
                        <span>Free shipping on orders over <?php echo CURRENCY_SYMBOL; ?>5000</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-undo"></i>
                        <span>30-day return policy</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-check-circle"></i>
                        <span>In stock - Ready to ship</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Tabs -->
        <div class="product-tabs">
            <div class="tab-headers">
                <div class="tab-header active" data-tab="description">Description</div>
                <div class="tab-header" data-tab="how-to-use">How to Use</div>
                <div class="tab-header" data-tab="ingredients">Ingredients</div>
                <div class="tab-header" data-tab="shipping">Shipping</div>
            </div>

            <div class="tab-content">
                <div class="tab-pane active" id="description">
                    <h3>Product Description</h3>
                    <p><?php echo htmlspecialchars($product['description']); ?></p>
                    <p>Our luxurious <?php echo htmlspecialchars($product['name']); ?> is crafted with the finest ingredients to provide your skin with the nourishment it deserves.</p>
                </div>

                <div class="tab-pane" id="how-to-use">
                    <h3>How to Use</h3>
                    <ol>
                        <li>Start with clean, dry skin</li>
                        <li>Apply a small amount to face and neck</li>
                        <li>Gently massage using upward circular motions</li>
                        <li>Allow product to fully absorb</li>
                        <li>Use morning and night for best results</li>
                    </ol>
                </div>

                <div class="tab-pane" id="ingredients">
                    <h3>Ingredients</h3>
                    <ul>
                        <li><strong>Hyaluronic Acid:</strong> Provides intense hydration</li>
                        <li><strong>Vitamin E:</strong> Powerful antioxidant protection</li>
                        <li><strong>Natural Botanicals:</strong> Soothe and nourish skin</li>
                        <li><strong>Jojoba Oil:</strong> Mimics skin's natural oils</li>
                    </ul>
                </div>

                <div class="tab-pane" id="shipping">
                    <h3>Shipping Information</h3>
                    <ul>
                        <li><strong>Standard:</strong> 3-5 business days</li>
                        <li><strong>Express:</strong> 1-2 business days</li>
                        <li><strong>Free Shipping:</strong> Orders over <?php echo CURRENCY_SYMBOL; ?>5000</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <?php if (!empty($related_products)): ?>
        <div class="related-products">
            <h2>You Might Also Like</h2>
            <div class="products-grid">
                <?php foreach ($related_products as $rp): ?>
                <div class="product-card">
                    <a href="?page=product-detail&id=<?php echo $rp['id']; ?>" style="text-decoration: none; color: inherit;">
                        <div class="product-image">
                            <img src="<?php echo htmlspecialchars($rp['image_url']); ?>" 
                                 alt="<?php echo htmlspecialchars($rp['name']); ?>"
                                 onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'280\' height=\'280\'%3E%3Crect fill=\'%23f0f0f0\' width=\'280\' height=\'280\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' dominant-baseline=\'middle\' text-anchor=\'middle\' fill=\'%23999\' font-size=\'14\'%3ENo Image%3C/text%3E%3C/svg%3E'">
                        </div>
                        <div class="product-info">
                            <div class="product-category"><?php echo htmlspecialchars($rp['category']); ?></div>
                            <h3 class="product-title"><?php echo htmlspecialchars($rp['name']); ?></h3>
                            <div class="product-price">
                                <span class="current-price"><?php echo CURRENCY_SYMBOL . number_format($rp['price'], 0); ?></span>
                            </div>
                        </div>
                    </a>
                    <button class="add-to-cart-btn" data-product-id="<?php echo $rp['id']; ?>" onclick="event.stopPropagation();">
                        <i class="fas fa-shopping-bag"></i> Add to Cart
                    </button>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab functionality
    const tabHeaders = document.querySelectorAll('.tab-header');
    const tabPanes = document.querySelectorAll('.tab-pane');
    
    tabHeaders.forEach(header => {
        header.addEventListener('click', () => {
            const tabId = header.getAttribute('data-tab');
            tabHeaders.forEach(h => h.classList.remove('active'));
            tabPanes.forEach(p => p.classList.remove('active'));
            header.classList.add('active');
            document.getElementById(tabId).classList.add('active');
        });
    });
    
    // Add to cart - main product
    const addToCartBtn = document.querySelector('.add-to-cart-detail');
    if (addToCartBtn) {
        addToCartBtn.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            const originalText = this.innerHTML;
            
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
            this.disabled = true;
            
            const formData = new FormData();
            formData.append('product_id', productId);
            formData.append('quantity', 1);
            
            fetch('/aurora-beauty/api/cart/add-to-cart.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                this.innerHTML = originalText;
                this.disabled = false;
                
                if (data.success) {
                    showToast('Product added to cart!', 'success');
                    if (typeof updateCartCount === 'function') {
                        updateCartCount();
                    }
                } else {
                    showToast(data.message || 'Error adding to cart', 'error');
                }
            })
            .catch(error => {
                this.innerHTML = originalText;
                this.disabled = false;
                showToast('Error occurred', 'error');
                console.error('Cart error:', error);
            });
        });
    }
    
    // Add to cart - related products
    document.querySelectorAll('.add-to-cart-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const productId = this.getAttribute('data-product-id');
            const originalText = this.innerHTML;
            
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            this.disabled = true;
            
            const formData = new FormData();
            formData.append('product_id', productId);
            formData.append('quantity', 1);
            
            fetch('/aurora-beauty/api/cart/add-to-cart.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                this.innerHTML = originalText;
                this.disabled = false;
                
                if (data.success) {
                    showToast('Added to cart!', 'success');
                    if (typeof updateCartCount === 'function') {
                        updateCartCount();
                    }
                } else {
                    showToast(data.message || 'Error', 'error');
                }
            })
            .catch(error => {
                this.innerHTML = originalText;
                this.disabled = false;
                showToast('Error occurred', 'error');
            });
        });
    });
    
    // Toast function
    function showToast(message, type) {
        document.querySelectorAll('.toast-notification').forEach(t => t.remove());
        
        const toast = document.createElement('div');
        toast.className = `toast-notification ${type}`;
        toast.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
            ${message}
        `;
        document.body.appendChild(toast);
        
        setTimeout(() => toast.classList.add('active'), 100);
        setTimeout(() => {
            toast.classList.remove('active');
            setTimeout(() => toast.remove(), 400);
        }, 3000);
    }
    
    // Initialize wishlist if available
    if (typeof window.wishlistManager !== 'undefined') {
        window.wishlistManager.initWishlistButtons();
    }
});
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>