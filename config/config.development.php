<?php
// aurora-beauty/config/config.development.php

// Site Configuration
define('SITE_NAME', 'Aurora Beauty (Development)');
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
define('ROOT_PATH', dirname(dirname(__FILE__)));
define('UPLOAD_PATH', ROOT_PATH . '/public/uploads/');

// Enable error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>