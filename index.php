<?php
// aurora-beauty/index.php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

$page = isset($_GET['page']) ? trim($_GET['page']) : 'home';

// Debug: Log GET parameters
file_put_contents('C:/xampp/htdocs/aurora-beauty/debug.txt', date('Y-m-d H:i:s') . " - index.php GET: " . print_r($_GET, true) . "\n", FILE_APPEND);

switch ($page) {
    case 'home':
        include __DIR__ . '/pages/home.php';
        break;
    case 'shop':
        include __DIR__ . '/pages/shop/products.php';
        break;
    case 'contact':
        include __DIR__ . '/pages/contact.php';
        break;
    case 'about':
        include __DIR__ . '/pages/about.php';
        break;
    case 'product-detail':
        include __DIR__ . '/pages/shop/product-detail.php';
        break;
    case 'cart':
        include __DIR__ . '/pages/shop/cart.php';
        break;
    case 'checkout':
        include __DIR__ . '/pages/shop/checkout.php';
        break;
    case 'track-order':
        include __DIR__ . '/pages/track-order.php';
        break;
    case 'privacy-policy':
        include __DIR__ . '/pages/privacy-policy.php';
        break;
    case 'login':
        include __DIR__ . '/pages/user/login.php';
        break;
    case 'register':
        include __DIR__ . '/pages/user/register.php';
        break;
    case 'profile':
        include __DIR__ . '/pages/user/profile.php';
        break;
    case 'wishlist':
        include __DIR__ . '/pages/shop/wishlist.php';
        break;
    case 'logout':
        include __DIR__ . '/pages/user/logout.php';
        break;
    default:
        include __DIR__ . '/pages/home.php';
        break;
}
