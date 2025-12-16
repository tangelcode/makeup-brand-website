<?php
// Define the base path first
define('BASE_PATH', dirname(__DIR__));

// Include configuration
require_once BASE_PATH . '/config/config.php';

// Check if required files exist before including them
$required_files = [
    BASE_PATH . '/includes/functions.php',
    BASE_PATH . '/includes/session.php',
    BASE_PATH . '/models/Product.php'
];

foreach ($required_files as $file) {
    if (!file_exists($file)) {
        die("Required file missing: " . basename($file));
    }
    require_once $file;
}

// Initialize session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set page metadata
$pageTitle = 'Aurora Beauty - Luxury Cosmetics Inspired by Aurora Borealis';
$pageDescription = 'Discover Aurora Beauty\'s ethereal collection of luxury cosmetics featuring dreamy pastels and light-catching formulas for natural luminosity.';

// --- START: NEW ROUTING LOGIC ---
// Get the requested page from the URL query string
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
// Debug: Log full query string
file_put_contents(BASE_PATH . '/debug.txt', date('Y-m-d H:i:s') . " - index.php Query String: " . $_SERVER['QUERY_STRING'] . ", GET: " . print_r($_GET, true) . "\n", FILE_APPEND);
// Define a map of allowed pages to their file paths
$pageMap = [
    'home'       => BASE_PATH . '/pages/home.php',
    'shop'       => BASE_PATH . '/pages/shop/products.php', // Note: Renamed from 'shop.php' to 'products.php' based on your tree structure
    'product'    => BASE_PATH . '/pages/shop/product-detail.php',
    'about'      => BASE_PATH . '/pages/about.php',
    'contact'    => BASE_PATH . '/pages/contact.php',
    'cart'       => BASE_PATH . '/pages/shop/cart.php',
    'checkout'   => BASE_PATH . '/pages/shop/checkout.php',
    'login'      => BASE_PATH . '/pages/user/login.php',
    'register'   => BASE_PATH . '/pages/user/register.php',
    'profile'    => BASE_PATH . '/pages/user/profile.php',
    'logout'     => BASE_PATH . '/pages/user/logout.php',
    '404'        => BASE_PATH . '/pages/404.php',
];

// Determine which page to load
$pageToLoad = $pageMap['home']; // Default to home
if (isset($pageMap[$page]) && file_exists($pageMap[$page])) {
    $pageToLoad = $pageMap[$page];
} else {
    // If the requested page doesn't exist, load the 404 page
    http_response_code(404);
    $pageToLoad = $pageMap['404'];
}
// --- END: NEW ROUTING LOGIC ---

// Initialize product model for pages that need it (like home, shop, etc.)
try {
    $productModel = new Product();
    // These variables will only be used by home.php, but it's fine to define them here
    $featuredProducts = [];
    $newArrivals = [];
    $bestSellers = [];

    if ($page === 'home') {
        $featuredProducts = $productModel->getFeaturedProducts(6);
        $newArrivals = $productModel->getNewArrivals(4);
        $bestSellers = $productModel->getBestSellers(4);
    }
} catch (Exception $e) {
    error_log("Product loading error: " . $e->getMessage());
}

// Include header
$headerPath = BASE_PATH . '/includes/header.php';
if (file_exists($headerPath)) {
    include $headerPath;
} else {
    // Fallback header
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo htmlspecialchars($pageTitle); ?></title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: linear-gradient(135deg, #ffeef7 0%, #f4f0ff 50%, #f0f8ff 100%); }
            .container { max-width: 1200px; margin: 0 auto; }
            .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; margin: 30px 0; }
            .product-card { border: 1px solid #ddd; padding: 15px; border-radius: 10px; background: white; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
            .btn { display: inline-block; padding: 10px 20px; background: #c8b6e8; color: white; text-decoration: none; border-radius: 5px; margin: 5px; }
            .btn:hover { background: #a8d5ff; }
            header { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
            section { background: white; padding: 30px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
            .hero { text-align: center; padding: 60px 30px; }
        </style>
    </head>
    <body>
    <div class="container">
        <header>
            <h1>Aurora Beauty</h1>
            <nav>
                <a href="<?= BASE_URL ?>" class="btn">Home</a>
                <a href="<?= BASE_URL ?>shop" class="btn">Shop</a>
                <a href="<?= BASE_URL ?>about" class="btn">About</a>
            </nav>
        </header>
        <main>
    <?php
}

// --- START: DYNAMIC PAGE INCLUDE ---
// Include the content of the determined page
if (file_exists($pageToLoad)) {
    include $pageToLoad;
}
// --- END: DYNAMIC PAGE INCLUDE ---

// Include footer
$footerPath = BASE_PATH . '/includes/footer.php';
if (file_exists($footerPath)) {
    // Define scripts needed for this page
    $pageScripts = ['home.js', 'products.js', 'cart.js'];
    include $footerPath;
} else {
    // Fallback footer
    ?>
    </main>
    <footer style="text-align: center; padding: 20px; margin-top: 40px; background: white; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
        <p>&copy; <?php echo date('Y'); ?> Aurora Beauty. All rights reserved.</p>
    </footer>
    </div>
    <script>
        // Basic JavaScript functionality
        function addToCart(productId) {
            alert('Product ' + productId + ' added to cart!');
        }
    </script>
    </body>
    </html>
    <?php
}
?>