<?php
// aurora-beauty/pages/home.php

ob_start();
$page_title = "Luxury Beauty Products | Aurora Beauty";
include __DIR__ . '/../includes/header.php';

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    $stmt = $db->prepare("SELECT id, name, price, image_url, category FROM products WHERE id IN (1, 2, 3, 4, 6, 7) ORDER BY id");
    $stmt->execute();
    $featured_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    file_put_contents('C:/xampp/htdocs/aurora-beauty/errors.log', date('Y-m-d H:i:s') . " - Home Page Error: " . $e->getMessage() . "\n", FILE_APPEND);
    $featured_products = [];
}
?>

<style>
/* Optimized Aurora Beauty Home Page Styles with Pastel Color Palette */
:root {
    --primary-gradient: linear-gradient(135deg, #f4c7e0 0%, #b9e4e3 50%, #d8d0f5 100%); /* Pastel peach to mint to lilac */
    --secondary-gradient: linear-gradient(135deg, #d8d0f5 0%, #f4d4c7 100%); /* Lilac to soft peach */
    --pastel-peach: #fce4d6;
    --pastel-mint: #e0f7fa;
    --pastel-lilac: #e9e4f6;
    --pastel-lavender: #e6e0fa;
    --soft-white: #f5f6fa;
    --text-dark: #374151;
    --text-muted: #6b7280;
    --shadow-soft: 0 4px 15px rgba(0, 0, 0, 0.05);
    --shadow-hover: 0 8px 20px rgba(0, 0, 0, 0.08);
    --border-radius: 24px;
    --border-radius-sm: 16px;
}

/* Hero Section Optimization */
/* Clean Hero Section - Full Image Background with Left-Aligned Text */
/* Luxury Hero Section - Chic & Elegant */
.hero {
    background: linear-gradient(90deg, 
                rgba(0, 0, 0, 0.4) 0%, 
                rgba(0, 0, 0, 0.2) 40%,
                transparent 70%), 
                url('/aurora-beauty/public/assets/images/products/hero-product.jpeg') center/cover no-repeat fixed;
    min-height: 100vh;
    display: flex;
    align-items: flex-start;
    position: relative;
    overflow: hidden;
    padding-top: 115px;
}

/* Subtle elegance overlay */
.hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 15% 50%, rgba(244, 199, 224, 0.25) 0%, transparent 40%);
    pointer-events: none;
}

.hero .container {
    max-width: 1400px;
    width: 100%;
    margin: 0 auto;
    padding: 0 60px;
    position: relative;
    z-index: 2;
}

.hero-content {
    max-width: 650px;
    color: white;
}

.hero-content h1 {
    font-size: 3rem;
    font-weight: 600;
    color: white;
    margin-bottom: 1.5rem;
    line-height: 1.2;
    letter-spacing: -1px;
    text-shadow: 2px 4px 12px rgba(0, 0, 0, 0.3);
}

.hero-content p {
    font-size: 1rem;
    color: rgba(255, 255, 255, 0.95);
    margin-bottom: 2.5rem;
    line-height: 1.7;
    font-weight: 400;
    text-shadow: 1px 2px 8px rgba(0, 0, 0, 0.3);
    max-width: 500px;
}

.hero-buttons {
    display: flex;
    gap: 1.5rem;
    align-items: center;
    max-width: 500px;
}

.btn {
    padding: 1.1rem 3rem;
    border-radius: 2px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    font-size: 0.95rem;
    display: inline-block;
    text-transform: uppercase;
    letter-spacing: 2px;
    position: relative;
    overflow: hidden;
}

.btn::after {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(255, 255, 255, 0.1);
    transform: translateX(-100%);
    transition: transform 0.5s ease;
}

.btn:hover::after {
    transform: translateX(0);
}

.btn-primary {
    background: white;
    color: #1a1a1a;
    box-shadow: 0 10px 40px rgba(255, 255, 255, 0.2);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 50px rgba(255, 255, 255, 0.3);
    letter-spacing: 2.5px;
}

.btn-secondary {
    background: transparent;
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.8);
    padding: 1.1rem 3rem;
}

.btn-secondary:hover {
    background: rgba(255, 255, 255, 0.1);
    border-color: white;
    transform: translateY(-2px);
    letter-spacing: 2.5px;
}

.hero-image {
    display: none;
}

/* Responsive Design */
@media (max-width: 1200px) {
    .hero .container {
        padding: 0 60px;
    }
    
    .hero-content h1 {
        font-size: 4rem;
    }
}

@media (max-width: 968px) {
    .hero {
        min-height: 80vh;
    }
    
    .hero .container {
        padding: 0 40px;
    }
    
    .hero-content h1 {
        font-size: 3.5rem;
    }
    
    .hero-content p {
        font-size: 1.15rem;
    }
}

@media (max-width: 768px) {
    .hero {
        min-height: 70vh;
        background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
                    url('/aurora-beauty/public/assets/images/products/hero-product.jpeg') center/cover no-repeat;
    }
    
    .hero .container {
        padding: 0 30px;
        text-align: center;
        display: flex;
        justify-content: center;
    }
    
    .hero-content {
        max-width: 100%;
    }
    
    .hero-content h1 {
        font-size: 2.8rem;
        letter-spacing: -1px;
    }
    
    .hero-content p {
        font-size: 1.05rem;
        margin-bottom: 2.5rem;
    }
    
    .hero-buttons {
        justify-content: center;
        flex-wrap: wrap;
    }
}

@media (max-width: 480px) {
    .hero {
        min-height: 65vh;
    }
    
    .hero .container {
        padding: 0 25px;
    }
    
    .hero-content h1 {
        font-size: 2.2rem;
        margin-bottom: 1.5rem;
    }
    
    .hero-content p {
        font-size: 1rem;
        margin-bottom: 2rem;
        line-height: 1.6;
    }
    
    .hero-buttons {
        flex-direction: column;
        gap: 1rem;
        width: 100%;
    }
    
    .btn {
        width: 100%;
        padding: 1rem 2rem;
        font-size: 0.85rem;
    }
}

/* Section Styles */
.section {
    padding: 6rem 0; /* Increased padding for more space */
    position: relative;
    z-index: 1;
}

.section-header {
    text-align: center;
    margin-bottom: 3rem;
}

.section-title {
    font-size: clamp(1.8rem, 3vw, 2.5rem);
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 1rem;
}

.section-title::after {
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

.section-subtitle {
    font-size: 1.1rem;
    color: var(--text-muted);
    max-width: 700px;
    margin: 0 auto;
}

/* Product Grid Optimization */
.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 2.5rem;
    margin-bottom: 4rem;
    padding: 0 1rem;
}

.product-card {
    background: var(--soft-white);
    border: 1px solid var(--pastel-mint);
    border-radius: var(--border-radius);
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: var(--shadow-soft);
    position: relative; /* Add this */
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
    top: 8px;
    right: 8px;
    z-index: 10; /* Add this */
}

.product-card:hover {
    box-shadow: var(--shadow-hover);
    transform: translateY(-5px);
    cursor: pointer; /* Add this */
}

.product-card.animated {
    transform: translateY(0);
    opacity: 1;
    animation: slideInUp 0.5s ease forwards;
}

/* .product-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-hover);
} */

.product-image {
    position: relative;
    aspect-ratio: 1.2;
    background: var(--pastel-peach);
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.05);
}

.product-badge {
    position: absolute;
    top: 1rem;
    left: 1rem;
    background: var(--secondary-gradient);
    color: white;
    padding: 0.4rem 0.8rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    z-index: 2;
}

.product-actions {
    position: absolute;
    top: 1rem;
    right: 1rem;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    opacity: 0;
    transform: translateX(20px);
    transition: all 0.3s ease;
}

.product-card:hover .product-actions {
    opacity: 1;
    transform: translateX(0);
}

.product-action-btn {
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

.product-action-btn:hover {
    background: var(--pastel-lilac);
    color: white;
    transform: scale(1.1);
}

.product-info {
    padding: 1.5rem;
}

.product-category {
    font-size: 0.85rem;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.5rem;
}

.product-title {
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.8rem;
    line-height: 1.3;
}

.product-price .current-price {
    font-size: 1.3rem;
    font-weight: 700;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.product-rating {
    display: flex;
    align-items: center;
    gap: 0.3rem;
    margin: 0.8rem 0;
}

.product-rating .fas {
    color: #a5b4fc; /* Soft indigo for stars */
    font-size: 0.85rem;
}

.product-rating span {
    color: var(--text-muted);
    font-size: 0.85rem;
    margin-left: 0.5rem;
}

.add-to-cart-btn {
    width: 100%;
    background: var(--primary-gradient);
    color: white;
    border: none;
    padding: 0.8rem;
    border-radius: var(--border-radius-sm);
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.95rem;
    position: relative;
    z-index: 3;
}

.add-to-cart-btn:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-hover);
}

/* Wishlist button styles */
.wishlist-btn.active i {
    color: #f06292;
}

/* Categories Grid */
.categories-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 2rem;
}

.category-card {
    position: relative;
    border-radius: var(--border-radius);
    overflow: hidden;
    aspect-ratio: 4/3;
    transition: all 0.3s ease;
}

.category-card.animated {
    animation: slideInUp 0.5s ease forwards;
}

.category-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.category-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(45deg, rgba(0,0,0,0.3), transparent);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.3s ease;
}

.category-card:hover .category-overlay {
    background: linear-gradient(45deg, rgba(169, 189, 252, 0.6), rgba(216, 180, 230, 0.5));
}

.category-card:hover img {
    transform: scale(1.05);
}

.category-name {
    color: white;
    font-size: 1.4rem;
    font-weight: 700;
    text-shadow: 1px 1px 3px rgba(0,0,0,0.2);
}

/* Features Section */
.features-section {
    background: var(--pastel-mint);
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 2rem;
}

.feature-card {
    text-align: center;
    padding: 1.5rem;
    background: var(--soft-white);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-soft);
    transition: all 0.3s ease;
}

.feature-card.animated {
    animation: slideInUp 0.5s ease forwards;
}

.feature-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-hover);
}

.feature-icon {
    width: 60px;
    height: 60px;
    margin: 0 auto 1rem;
    background: var(--secondary-gradient);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    color: white;
    transition: transform 0.3s ease;
}

.feature-card:hover .feature-icon {
    transform: scale(1.05);
}

.feature-title {
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.8rem;
}

.feature-description {
    color: var(--text-muted);
    line-height: 1.6;
    font-size: 0.95rem;
}

/* Newsletter Section */
.newsletter-section {
    background: linear-gradient(135deg, var(--pastel-lilac), var(--pastel-mint));
    text-align: center;
}

.newsletter-content h2 {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 1rem;
}

.newsletter-content p {
    font-size: 1.1rem;
    color: var(--text-muted);
    margin-bottom: 2rem;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

.newsletter-form {
    display: flex;
    max-width: 450px;
    margin: 0 auto;
    background: var(--soft-white);
    border-radius: 50px;
    padding: 6px;
    box-shadow: var(--shadow-soft);
    gap: 6px;
}

.newsletter-form input {
    flex: 1;
    border: none;
    padding: 0.8rem 1.2rem;
    border-radius: 50px;
    font-size: 0.95rem;
    outline: none;
}

.newsletter-form button {
    background: var(--primary-gradient);
    color: white;
    border: none;
    padding: 0.8rem 1.8rem;
    border-radius: 50px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.newsletter-form button:hover {
    transform: scale(1.03);
    box-shadow: var(--shadow-hover);
}

/* Animations */
@keyframes slideInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeInImage {
    from { opacity: 0; }
    to { opacity: 1; }
}

/* Toast Notifications */
.toast-notification {
    position: fixed;
    top: 1.5rem;
    right: 1.5rem;
    background: var(--soft-white);
    border-radius: var(--border-radius-sm);
    padding: 0.8rem 1.2rem;
    box-shadow: var(--shadow-hover);
    display: flex;
    align-items: center;
    gap: 0.6rem;
    transform: translateX(400px);
    transition: transform 0.4s ease;
    z-index: 1000;
    border: 1px solid rgba(0,0,0,0.1);
    border-left: 3px solid;
}

.toast-notification.active {
    transform: translateX(0);
}

.toast-notification.success {
    border-left-color: #81c784;
    background: linear-gradient(135deg, rgba(129, 199, 132, 0.1), rgba(129, 199, 132, 0.05));
}

.toast-notification.error {
    border-left-color: #f06292;
    background: linear-gradient(135deg, rgba(240, 98, 146, 0.1), rgba(240, 98, 146, 0.05));
}

.toast-icon {
    font-size: 1rem;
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
    width: 40px;
    height: 40px;
    border: 3px solid #e5e7eb;
    border-top: 3px solid;
    border-image: var(--secondary-gradient) 1;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Responsive Design */
@media (max-width: 768px) {
    .hero .container {
        grid-template-columns: 1fr;
        gap: 2rem;
        text-align: center;
    }

    .hero-image img {
        max-height: 300px;
    }

    .products-grid,
    .categories-grid,
    .features-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
    }

    .newsletter-form {
        flex-direction: column;
        border-radius: var(--border-radius-sm);
        padding: 0.8rem;
    }

    .newsletter-form input,
    .newsletter-form button {
        border-radius: var(--border-radius-sm);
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
    .section {
        padding: 4rem 0;
    }

    .hero-content h1 {
        font-size: clamp(1.8rem, 3vw, 2.5rem);
    }

    .hero-content p {
        font-size: 1rem;
    }

    .btn {
        padding: 0.6rem 1.5rem;
        font-size: 0.9rem;
    }
}
</style>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content fade-in">
            <h1>Discover Your Natural Radiance</h1>
            <p>Luxury skincare and beauty products crafted with natural ingredients for radiant, healthy skin. Proudly made in Nepal with love and care for your beauty journey.</p>
            <div class="hero-buttons">
                <a href="?page=shop" class="btn btn-primary">Shop Now</a>
                <a href="?page=about" class="btn btn-secondary">Learn More</a>
            </div>
        </div>
        <div class="hero-image fade-in">
            <img src="/aurora-beauty/public/assets/images/products/hero-product.jpeg" alt="Aurora Beauty Product">
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="section" style="background: var(--soft-white);">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Featured Products</h2>
            <p class="section-subtitle">Our most loved products for radiant skin, carefully selected for your beauty routine</p>
        </div>
        <div class="products-grid">
            <?php if (empty($featured_products)): ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 3rem;">
                    <p style="font-size: 1.2rem; color: var(--text-muted);">No featured products available at the moment. Check back soon for amazing beauty products!</p>
                </div>
            <?php else: ?>
                <?php foreach ($featured_products as $index => $product): ?>
                <div class="product-card stagger-item" 
                    data-delay="<?php echo ($index * 0.1); ?>"
                    data-product-id="<?php echo $product['id']; ?>"
                    data-product-name="<?php echo htmlspecialchars($product['name']); ?>"
                    data-product-price="<?php echo $product['price']; ?>"
                    data-product-image="<?php echo htmlspecialchars($product['image_url'] ?? '/aurora-beauty/public/assets/images/products/placeholder.jpg'); ?>"
                    data-product-category="<?php echo htmlspecialchars($product['category']); ?>">
    
                    <!-- Clickable product link -->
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
                    
                    <!-- Action buttons OUTSIDE the link -->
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
                    
                    <!-- Add to Cart button OUTSIDE the link -->
                    <button class="add-to-cart-btn" data-product-id="<?php echo $product['id']; ?>">
                        <i class="fas fa-shopping-bag"></i> Add to Cart
                    </button>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="text-center" style="margin-top: 3rem;">
            <a href="?page=shop" class="btn btn-primary">View All Products</a>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="section" style="background: linear-gradient(135deg, var(--pastel-mint), var(--pastel-lilac));">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Shop By Category</h2>
            <p class="section-subtitle">Find the perfect products tailored to your unique skincare and beauty needs</p>
        </div>
        <div class="categories-grid">
            <?php 
            $categories = [
                ['name' => 'Skincare', 'image' => 'skincare.jpeg', 'url' => 'Skincare'],
                ['name' => 'Makeup', 'image' => 'makeup.jpeg', 'url' => 'Makeup'],
                ['name' => 'Body Care', 'image' => 'body-care.jpeg', 'url' => 'Body+Care'],
                ['name' => 'Tools', 'image' => 'tools.jpeg', 'url' => 'Tools']
            ];
            foreach ($categories as $index => $category): ?>
            <div class="category-card stagger-item" data-delay="<?php echo ($index * 0.1 + 0.1); ?>">
                <a href="?page=shop&category=<?php echo $category['url']; ?>">
                    <img src="/aurora-beauty/public/assets/images/categories/<?php echo $category['image']; ?>" alt="<?php echo $category['name']; ?>">
                    <div class="category-overlay">
                        <h3 class="category-name"><?php echo $category['name']; ?></h3>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="section features-section">
    <div class="container">
        <div class="features-grid">
            <?php 
            $features = [
                ['icon' => 'truck', 'title' => 'Free Shipping', 'description' => 'Free shipping on all orders over ' . CURRENCY_SYMBOL . '5000 across Nepal'],
                ['icon' => 'check-circle', 'title' => 'Cruelty Free', 'description' => 'All our products are 100% cruelty-free and ethically made'],
                ['icon' => 'leaf', 'title' => 'Natural Ingredients', 'description' => 'Crafted with premium natural and organic ingredients'],
                ['icon' => 'gift', 'title' => 'Gift Packaging', 'description' => 'Beautiful gift packaging available for special occasions']
            ];
            foreach ($features as $index => $feature): ?>
            <div class="feature-card stagger-item" data-delay="<?php echo ($index * 0.1 + 0.1); ?>">
                <div class="feature-icon">
                    <i class="fas fa-<?php echo $feature['icon']; ?>"></i>
                </div>
                <h3 class="feature-title"><?php echo $feature['title']; ?></h3>
                <p class="feature-description"><?php echo $feature['description']; ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="section newsletter-section">
    <div class="container">
        <div class="newsletter-content">
            <h2>Join Our Beauty Community</h2>
            <p>Subscribe to our newsletter for exclusive offers, skincare tips, and be the first to know about new product launches.</p>
            <form class="newsletter-form" id="newsletterForm">
                <input type="email" placeholder="Enter your email address" required id="emailInput">
                <button type="submit">Subscribe</button>
            </form>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Home page loaded');

    // Animation system
    const observerOptions = {
        threshold: 0.2,
        rootMargin: '0px 0px -20px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const delay = parseFloat(entry.target.dataset.delay) || 0;
                setTimeout(() => {
                    entry.target.classList.add('animated');
                }, delay * 1000);
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Observe stagger items
    document.querySelectorAll('.stagger-item').forEach(item => {
        observer.observe(item);
    });

    // Trigger hero animations
    document.querySelectorAll('.fade-in').forEach(item => {
        item.classList.add('animated');
    });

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
        // Check if the clicked element is an add-to-cart button
        const addToCartBtn = e.target.closest('.add-to-cart-btn');
        if (addToCartBtn) {
            e.preventDefault();
            e.stopPropagation();
            
            const productId = addToCartBtn.getAttribute('data-product-id');
            const originalText = addToCartBtn.innerHTML;
            addToCartBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
            addToCartBtn.disabled = true;

            const formData = new FormData();
            formData.append('product_id', productId);
            formData.append('quantity', 1);

            fetch('/aurora-beauty/api/cart/add-to-cart.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                addToCartBtn.innerHTML = originalText;
                addToCartBtn.disabled = false;
                
                if (data.success) {
                    showToast('Product added to cart successfully!', 'success');
                    updateCartCount();
                } else {
                    showToast(data.message || 'Failed to add product to cart', 'error');
                }
            })
            .catch(error => {
                addToCartBtn.innerHTML = originalText;
                addToCartBtn.disabled = false;
                showToast('An error occurred. Please try again.', 'error');
                console.error('Add to cart error:', error);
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

    // Newsletter form
    document.getElementById('newsletterForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const email = document.getElementById('emailInput').value;
        const button = this.querySelector('button');
        const originalText = button.textContent;
        
        if (!email) {
            showToast('Please enter a valid email address', 'error');
            return;
        }
        
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Subscribing...';
        button.disabled = true;
        
        setTimeout(() => {
            button.innerHTML = '<i class="fas fa-check"></i> Subscribed!';
            document.getElementById('emailInput').value = '';
            setTimeout(() => {
                button.innerHTML = originalText;
                button.disabled = false;
            }, 1500);
            showToast('Successfully subscribed to our newsletter!', 'success');
        }, 1000);
    });

    // Image lazy loading
    const imageObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.classList.add('fade-in-image');
                imageObserver.unobserve(img);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('img').forEach(img => {
        imageObserver.observe(img);
    });

    // Add fade-in-image styles
    const imageStyle = document.createElement('style');
    imageStyle.textContent = `
        .fade-in-image {
            animation: fadeInImage 0.5s ease-out;
        }
        @keyframes fadeInImage {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    `;
    document.head.appendChild(imageStyle);

    // Initialize cart count
    updateCartCount();
});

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

function showToast(message, type) {
    // Remove existing toasts to prevent stacking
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
    
    setTimeout(() => {
        toast.classList.add('active');
    }, 100);
    
    setTimeout(() => {
        toast.classList.remove('active');
        setTimeout(() => toast.remove(), 400);
    }, 3000);
}
</script>

<?php
file_put_contents('C:/xampp/htdocs/aurora-beauty/debug.txt', date('Y-m-d H:i:s') . " - home.php loaded\n", FILE_APPEND);
include __DIR__ . '/../includes/footer.php';
ob_end_flush();
?>