<?php
// aurora-beauty/create-categories-table.php

require_once 'config/config.php';
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

echo "<h1>Creating Categories Table</h1>";

try {
    // Check if categories table already exists
    $stmt = $db->query("SHOW TABLES LIKE 'categories'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: orange;'>⚠️ Categories table already exists</p>";
    } else {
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
    }
    
    // Insert sample categories
    $categories = [
        ['Skincare', 'Luxury skincare products for radiant skin'],
        ['Makeup', 'Premium makeup products for a flawless look'],
        ['Body Care', 'Nourishing body care products'],
        ['Tools', 'Beauty tools and accessories']
    ];
    
    $inserted = 0;
    foreach ($categories as $category) {
        $stmt = $db->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        $stmt->execute([$category[0], $category[1]]);
        $inserted++;
    }
    
    echo "<p style='color: green;'>✅ $inserted sample categories inserted</p>";
    
    // Show the inserted categories
    $stmt = $db->query("SELECT * FROM categories");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>Current Categories:</h2>";
    echo "<table border='1' cellpadding='8'>";
    echo "<tr><th>ID</th><th>Name</th><th>Description</th></tr>";
    
    foreach ($categories as $category) {
        echo "<tr>";
        echo "<td>{$category['id']}</td>";
        echo "<td>{$category['name']}</td>";
        echo "<td>{$category['description']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<p><a href='fix-products-table.php'>Now fix the products table</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>