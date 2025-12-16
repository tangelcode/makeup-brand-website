<?php
// aurora-beauty/config/config.php

// Define root path
define('ROOT_PATH', dirname(dirname(__FILE__)));

// Site Configuration
define('SITE_NAME', 'Aurora Beauty');
define('SITE_URL', 'http://localhost/aurora-beauty');
define('SITE_EMAIL', 'info@aurorabeauty.com.np');
define('CURRENCY', 'NPR');
define('CURRENCY_SYMBOL', 'Rs.');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'aurora_beauty');
define('DB_USER', 'root');
define('DB_PASS', '');

// Path Configuration
define('INCLUDES_PATH', ROOT_PATH . '/includes');
define('PAGES_PATH', ROOT_PATH . '/pages');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('UPLOAD_PATH', PUBLIC_PATH . '/uploads');

// Stripe Configuration
define('STRIPE_PUBLISHABLE_KEY', 'pk_test_your_key_here');
define('STRIPE_SECRET_KEY', 'sk_test_your_key_here');
define('STRIPE_WEBHOOK_SECRET', 'whsec_your_webhook_secret_here');

// Enable error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Auto-load classes
spl_autoload_register(function($class_name) {
    $models = ROOT_PATH . '/models/' . $class_name . '.php';
    $controllers = ROOT_PATH . '/controllers/' . $class_name . '.php';
    
    if (file_exists($models)) {
        require_once $models;
    } elseif (file_exists($controllers)) {
        require_once $controllers;
    }
});
?>