<?php
// aurora-beauty/create-tables.php

require_once 'config/config.php';
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// Tables to create in order
$tables = [
    "categories" => "CREATE TABLE IF NOT EXISTS categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        image VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )",
    
    "products" => "CREATE TABLE IF NOT EXISTS products (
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
    )",
    
    "users" => "CREATE TABLE IF NOT EXISTS users (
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
    )"
];

echo "<h1>Creating Tables</h1>";

foreach ($tables as $tableName => $sql) {
    try {
        echo "<p>Creating table: $tableName...</p>";
        $db->exec($sql);
        echo "<p style='color: green;'>✓ Table '$tableName' created successfully</p>";
    } catch (PDOException $e) {
        echo "<p style='color: red;'>Error creating table '$tableName': " . $e->getMessage() . "</p>";
    }
}

echo "<h2>Inserting Sample Data</h2>";

// Insert sample data
try {
    // Insert categories
    $db->exec("INSERT INTO categories (name, description) VALUES
    ('Skincare', 'Luxury skincare products for radiant skin'),
    ('Makeup', 'Premium makeup products for a flawless look'),
    ('Body Care', 'Nourishing body care products'),
    ('Tools', 'Beauty tools and accessories')");
    echo "<p style='color: green;'>✓ Categories inserted</p>";
    
    // Insert products
    $db->exec("INSERT INTO products (name, description, price, category_id, sku, image, stock_quantity, featured) VALUES
    ('Crystal Glow Serum', 'A luxurious serum with hyaluronic acid and vitamin C for radiant skin', 2850.00, 1, 'SKU001', '../public/assets/images/products/serum.jpg', 50, 1),
    ('Luminous Moisturizer', 'Hydrating moisturizer with natural ingredients for all skin types', 2200.00, 1, 'SKU002', '../public/assets/images/products/moisturizer.jpg', 75, 1),
    ('Rose Quartz Facial Tool', 'Premium rose quartz facial roller for massage and skincare', 1800.00, 4, 'SKU003', '../public/assets/images/products/tool.jpg', 30, 1)");
    echo "<p style='color: green;'>✓ Products inserted</p>";
    
    // Insert admin user
    $db->exec("INSERT INTO users (email, password, first_name, last_name, phone, role) VALUES
    ('admin@aurorabeauty.com.np', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'User', '9841000000', 'admin')");
    echo "<p style='color: green;'>✓ Admin user created</p>";
    
    echo "<h2 style='color: green;'>Database setup completed successfully!</h2>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error inserting data: " . $e->getMessage() . "</p>";
}
?>