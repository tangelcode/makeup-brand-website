<?php
// test-search.php - Test search functionality
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Test search query
    $query = "serum"; // Change this to test different products
    $searchQuery = "%$query%";
    
    $stmt = $db->prepare("
        SELECT id, name, price, image_url, category 
        FROM products 
        WHERE name LIKE :query OR category LIKE :query
        LIMIT 10
    ");
    
    $stmt->bindParam(':query', $searchQuery);
    $stmt->execute();
    
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>Search Test Results for: '$query'</h2>";
    echo "<p>Found: " . count($products) . " products</p>";
    
    if (count($products) > 0) {
        foreach ($products as $product) {
            echo "<div style='border:1px solid #ccc; padding:10px; margin:10px;'>";
            echo "<strong>Name:</strong> " . $product['name'] . "<br>";
            echo "<strong>Category:</strong> " . $product['category'] . "<br>";
            echo "<strong>Price:</strong> " . $product['price'] . "<br>";
            echo "</div>";
        }
    } else {
        echo "<p>No products found. Available products:</p>";
        
        // Show all products to see what's available
        $allStmt = $db->query("SELECT name, category FROM products");
        $allProducts = $allStmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($allProducts as $product) {
            echo "<div>" . $product['name'] . " - " . $product['category'] . "</div>";
        }
    }
    
} catch (Exception $e) {
    echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
}
?>