<?php
// aurora-beauty/includes/functions.php

// Sanitize input data
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Redirect to a page
function redirect($page) {
    header("Location: " . SITE_URL . "/index.php?page=" . $page);
    exit();
}

// Format price
function formatPrice($price) {
    return 'Rs.' . number_format($price, 2);
}

// Get user IP address
function getClientIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

// Generate CSRF token
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Validate CSRF token
function validateCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Add to cart function
function addToCart($product_id, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

// Remove from cart function
function removeFromCart($product_id) {
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
}

// Update cart quantity
function updateCartQuantity($product_id, $quantity) {
    if ($quantity <= 0) {
        removeFromCart($product_id);
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

// Get cart total items
function getCartItemCount() {
    $count = 0;
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $quantity) {
            $count += $quantity;
        }
    }
    return $count;
}

// Get cart total price
function getCartTotal($products = []) {
    $total = 0;
    if (isset($_SESSION['cart']) && !empty($products)) {
        foreach ($_SESSION['cart'] as $product_id => $quantity) {
            if (isset($products[$product_id])) {
                $total += $products[$product_id]['price'] * $quantity;
            }
        }
    }
    return $total;
}

// Send email function
function sendEmail($to, $subject, $message, $headers = '') {
    if (empty($headers)) {
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: " . SITE_EMAIL . "\r\n";
    }
    
    return mail($to, $subject, $message, $headers);
}

// Generate random string
function generateRandomString($length = 10) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

// Validate email format
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Get pagination parameters
function getPaginationParams($current_page, $items_per_page, $total_items) {
    $total_pages = ceil($total_items / $items_per_page);
    $current_page = max(1, min($current_page, $total_pages));
    $offset = ($current_page - 1) * $items_per_page;
    
    return [
        'current_page' => $current_page,
        'total_pages' => $total_pages,
        'offset' => $offset,
        'items_per_page' => $items_per_page
    ];
}

// Generate pagination HTML
function generatePagination($current_page, $total_pages, $url_pattern = '?page=shop&p=') {
    if ($total_pages <= 1) return '';
    
    $html = '<div class="pagination">';
    
    // Previous button
    if ($current_page > 1) {
        $html .= '<a href="' . $url_pattern . ($current_page - 1) . '" class="pagination-item prev">Previous</a>';
    }
    
    // Page numbers
    $start = max(1, $current_page - 2);
    $end = min($total_pages, $start + 4);
    
    if ($end - $start < 4) {
        $start = max(1, $end - 4);
    }
    
    for ($i = $start; $i <= $end; $i++) {
        $active = $i == $current_page ? ' active' : '';
        $html .= '<a href="' . $url_pattern . $i . '" class="pagination-item' . $active . '">' . $i . '</a>';
    }
    
    // Next button
    if ($current_page < $total_pages) {
        $html .= '<a href="' . $url_pattern . ($current_page + 1) . '" class="pagination-item next">Next</a>';
    }
    
    $html .= '</div>';
    
    return $html;
}
// Get Nepal provinces
function getNepalProvinces() {
    return [
        '1' => 'Province 1',
        '2' => 'Province 2',
        '3' => 'Bagmati Province',
        '4' => 'Gandaki Province',
        '5' => 'Lumbini Province',
        '6' => 'Karnali Province',
        '7' => 'Sudurpashchim Province'
    ];
}

// Get Nepal districts (sample)
function getNepalDistricts($province = null) {
    $districts = [
        '1' => [
            '11' => 'Bhojpur',
            '12' => 'Dhankuta',
            '13' => 'Ilam',
            '14' => 'Jhapa',
            '15' => 'Khotang',
            '16' => 'Morang',
            '17' => 'Okhaldhunga',
            '18' => 'Panchthar',
            '19' => 'Sankhuwasabha',
            '110' => 'Solukhumbu',
            '111' => 'Sunsari',
            '112' => 'Taplejung',
            '113' => 'Terhathum',
            '114' => 'Udayapur'
        ],
        '2' => [
            '21' => 'Parsa',
            '22' => 'Bara',
            '23' => 'Rautahat',
            '24' => 'Sarlahi',
            '25' => 'Dhanusha',
            '26' => 'Siraha',
            '27' => 'Mahottari',
            '28' => 'Saptari'
        ],
        '3' => [
            '31' => 'Sindhuli',
            '32' => 'Ramechhap',
            '33' => 'Dolakha',
            '34' => 'Bhaktapur',
            '35' => 'Dhading',
            '36' => 'Kathmandu',
            '37' => 'Kavrepalanchok',
            '38' => 'Lalitpur',
            '39' => 'Nuwakot',
            '310' => 'Rasuwa',
            '311' => 'Sindhupalchok',
            '312' => 'Chitwan',
            '313' => 'Makwanpur'
        ],
        // Add other provinces...
    ];
    
    if ($province && isset($districts[$province])) {
        return $districts[$province];
    }
    
    return $districts;
}
function formatFileSize($bytes) {
    if ($bytes == 0) return '0 Bytes';
    
    $k = 1024;
    $sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
    $i = floor(log($bytes) / log($k));
    
    return number_format($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
}
?>