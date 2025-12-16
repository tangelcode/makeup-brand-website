<?php
// aurora-beauty/install-database.php

require_once 'config/config.php';
require_once 'config/database.php';

// Only allow this script to run in development environment
if (getenv('ENVIRONMENT') !== 'development') {
    die('This script can only run in development environment.');
}

$database = new Database();
$db = $database->getConnection();

// SQL statements to execute in correct order
$sqlStatements = [
    "-- Create categories table
    CREATE TABLE IF NOT EXISTS categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        image VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    );",
    
    "-- Create products table
    CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        price DECIMAL(10,2) NOT NULL,
        category_id INT,
        sku VARCHAR(100),
        image VARCHAR(255),
        images TEXT,
        in_stock BOOLEAN DEFAULT true,
        stock_quantity INT DEFAULT 0,
        featured BOOLEAN DEFAULT false,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (category_id) REFERENCES categories(id)
    );",
    
    "-- Create users table
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        first_name VARCHAR(100),
        last_name VARCHAR(100),
        phone VARCHAR(20),
        address TEXT,
        city VARCHAR(100),
        district VARCHAR(100),
        province VARCHAR(100),
        postal_code VARCHAR(20),
        country VARCHAR(100) DEFAULT 'Nepal',
        role ENUM('admin', 'customer') DEFAULT 'customer',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    );",
    
    "-- Insert sample categories
    INSERT INTO categories (name, description) VALUES
    ('Skincare', 'Luxury skincare products for radiant skin'),
    ('Makeup', 'Premium makeup products for a flawless look'),
    ('Body Care', 'Nourishing body care products'),
    ('Tools', 'Beauty tools and accessories');",
    
    "-- Insert sample products with Nepal pricing
    INSERT INTO products (name, description, price, category_id, sku, image, stock_quantity, featured) VALUES
    ('Crystal Glow Serum', 'A luxurious serum with hyaluronic acid and vitamin C for radiant skin', 2850.00, 1, 'SKU001', '../public/assets/images/products/serum.jpg', 50, 1),
    ('Luminous Moisturizer', 'Hydrating moisturizer with natural ingredients for all skin types', 2200.00, 1, 'SKU002', '../public/assets/images/products/moisturizer.jpg', 75, 1),
    ('Rose Quartz Facial Tool', 'Premium rose quartz facial roller for massage and skincare', 1800.00, 4, 'SKU003', '../public/assets/images/products/tool.jpg', 30, 1),
    ('Lavender Sleep Mask', 'Soothing overnight mask with lavender extract for rejuvenated skin', 1500.00, 1, 'SKU004', '../public/assets/images/products/mask.jpg', 40, 0),
    ('Himalayan Clay Mask', 'Purifying clay mask with Himalayan minerals for deep cleansing', 1200.00, 1, 'SKU005', '../public/assets/images/products/clay-mask.jpg', 60, 0),
    ('Saffron Brightening Cream', 'Skin brightening cream with saffron extract and vitamin E', 2500.00, 1, 'SKU006', '../public/assets/images/products/saffron-cream.jpg', 35, 1),
    ('Jasmine Body Lotion', 'Nourishing body lotion with jasmine fragrance for soft skin', 950.00, 3, 'SKU007', '../public/assets/images/products/body-lotion.jpg', 80, 0),
    ('Herbal Face Wash', 'Gentle face wash with herbal extracts for daily cleansing', 850.00, 1, 'SKU008', '../public/assets/images/products/face-wash.jpg', 100, 0),
    ('Luxury Makeup Brush Set', 'Premium set of makeup brushes for professional application', 3200.00, 4, 'SKU009', '../public/assets/images/products/brushes.jpg', 25, 1),
    ('Natural Lipstick Set', 'Set of 3 natural ingredient lipsticks in trending shades', 1650.00, 2, 'SKU010', '../public/assets/images/products/lipstick.jpg', 45, 0);",
    
    "-- Create admin user (password: admin123)
    INSERT INTO users (email, password, first_name, last_name, phone, role) VALUES
    ('admin@aurorabeauty.com.np', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'User', '9841000000', 'admin');"
];

echo "<h1>Database Installation</h1>";

try {
    // Execute each SQL statement
    foreach ($sqlStatements as $sql) {
        echo "<p>Executing: " . substr($sql, 0, 50) . "...</p>";
        $db->exec($sql);
        echo "<p style='color: green;'>✓ Success</p>";
    }
    
    echo "<h2 style='color: green;'>Installation completed successfully!</h2>";
    echo "<p>You can now <a href='index.php'>visit the website</a>.</p>";
    echo "<p>Admin login: admin@aurorabeauty.com.np / admin123</p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>