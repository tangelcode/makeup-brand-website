<?php
// aurora-beauty/config/config.production.php

// Site Configuration
define('SITE_NAME', 'Aurora Beauty');
define('SITE_URL', 'https://www.aurorabeauty.com.np');
define('SITE_EMAIL', 'info@aurorabeauty.com.np');
define('CURRENCY', 'NPR');
define('CURRENCY_SYMBOL', 'Rs.');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'aurora_beauty');
define('DB_USER', 'aurora_user');
define('DB_PASS', 'secure_password_here');

// Path Configuration
define('ROOT_PATH', dirname(dirname(__FILE__)));
define('UPLOAD_PATH', ROOT_PATH . '/public/uploads/');

// Disable error reporting for production
error_reporting(0);
ini_set('display_errors', 0);

// Start session with secure settings
if (session_status() == PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 86400,
        'path' => '/',
        'domain' => '.aurorabeauty.com.np',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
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