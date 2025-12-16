<?php
// aurora-beauty/fix-products-table.php

require_once 'config/config.php';
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

echo "<h1>Fixing Products Table Structure</h1>";

try {
    // First check if categories table exists
    $stmt = $db->query("SHOW TABLES LIKE 'categories'");
    if ($stmt->rowCount() == 0) {
        echo "<p style='color: red;'>❌ Categories table doesn't exist. Creating it first...</p>";
        
        // Create categories table
        $db->exec("CREATE TABLE categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            description TEXT,
            image VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )");
        
        echo "<p style='color: green;'>✅ Categories table created successfully</p>";
        
        // Insert sample categories
        $db->exec("INSERT INTO categories (name, description) VALUES
        ('Skincare', 'Luxury skincare products for radiant skin'),
        ('Makeup', 'Premium makeup products for a flawless look'),
        ('Body Care', 'Nourishing body care products'),
        ('Tools', 'Beauty tools and accessories')");
        
        echo "<p style='color: green;'>✅ Sample categories inserted</p>";
    }
    
    // Check if products table exists
    $stmt = $db->query("SHOW TABLES LIKE 'products'");
    if ($stmt->rowCount() == 0) {
        echo "<p style='color: red;'>❌ Products table doesn't exist. Creating it...</p>";
        
        // Create products table with category_id
        $db->exec("CREATE TABLE products (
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
        )");
        
        echo "<p style='color: green;'>✅ Products table created with category_id</p>";
        
    } else {
        // Check if category_id column exists
        $stmt = $db->query("DESCRIBE products");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $has_category_id = false;
        foreach ($columns as $column) {
            if ($column['Field'] === 'category_id') {
                $has_category_id = true;
                break;
            }
        }
        
        if (!$has_category_id) {
            echo "<p style='color: orange;'>⚠️ Adding category_id column to existing products table...</p>";
            
            // Add category_id column
            $db->exec("ALTER TABLE products ADD COLUMN category_id INT AFTER price");
            
            // Add foreign key constraint
            $db->exec("ALTER TABLE products ADD CONSTRAINT fk_products_category 
                      FOREIGN KEY (category_id) REFERENCES categories(id)");
            
            echo "<p style='color: green;'>✅ category_id column added successfully</p>";
        } else {
            echo "<p style='color: green;'>✅ category_id column already exists</p>";
        }
    }
    
    // Now insert sample products
    echo "<p>Inserting sample products...</p>";
    
    $products = [
        [
            'name' => 'Crystal Glow Serum',
            'description' => 'A luxurious serum with hyaluronic acid and vitamin C for radiant skin',
            'price' => 2850.00,
            'category_id' => 1,
            'sku' => 'SKU001',
            'image' => '../public/assets/images/products/serum.jpg',
            'stock_quantity' => 50,
            'featured' => 1
        ],
        [
            'name' => 'Luminous Moisturizer',
            'description' => 'Hydrating moisturizer with natural ingredients for all skin types',
            'price' => 2200.00,
            'category_id' => 1,
            'sku' => 'SKU002',
            'image' => '../public/assets/images/products/moisturizer.jpg',
            'stock_quantity' => 75,
            'featured' => 1
        ],
        [
            'name' => 'Rose Quartz Facial Tool',
            'description' => 'Premium rose quartz facial roller for massage and skincare',
            'price' => 1800.00,
            'category_id' => 4,
            'sku' => 'SKU003',
            'image' => '../public/assets/images/products/tool.jpg',
            'stock_quantity' => 30,
            'featured' => 1
        ],
        [
            'name' => 'Lavender Sleep Mask',
            'description' => 'Soothing overnight mask with lavender extract for rejuvenated skin',
            'price' => 1500.00,
            'category_id' => 1,
            'sku' => 'SKU004',
            'image' => '../public/assets/images/products/mask.jpg',
            'stock_quantity' => 40,
            'featured' => 0
        ]
    ];
    
    $inserted = 0;
    foreach ($products as $product) {
        $stmt = $db->prepare("INSERT INTO products (name, description, price, category_id, sku, image, stock_quantity, featured) 
                             VALUES (:name, :description, :price, :category_id, :sku, :image, :stock_quantity, :featured)");
        
        $stmt->execute($product);
        $inserted++;
    }
    
    echo "<p style='color: green;'>✅ $inserted sample products inserted successfully</p>";
    echo "<p><a href='check-table-structure.php'>Check table structure again</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    
    // If there's a foreign key constraint error, show more details
    if (strpos($e->getMessage(), 'foreign key constraint') !== false) {
        echo "<p>Make sure the categories table exists and has records with IDs 1 and 4.</p>";
        echo "<p><a href='create-categories-table.php'>Create categories table first</a></p>";
    }
}
?>