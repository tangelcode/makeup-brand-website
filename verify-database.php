<?php
// aurora-beauty/verify-database.php

require_once 'config/config.php';
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

echo "<h1>Database Verification</h1>";

// Check all required tables
$required_tables = ['categories', 'products', 'users'];
$results = [];

foreach ($required_tables as $table) {
    try {
        $result = $db->query("SELECT COUNT(*) as count FROM $table");
        $count = $result->fetch(PDO::FETCH_ASSOC)['count'];
        $results[$table] = ["exists" => true, "count" => $count];
    } catch (PDOException $e) {
        $results[$table] = ["exists" => false, "error" => $e->getMessage()];
    }
}

echo "<h2>Table Status:</h2>";
echo "<table border='1' cellpadding='8'>";
echo "<tr><th>Table</th><th>Exists</th><th>Records</th><th>Status</th></tr>";

foreach ($results as $table => $info) {
    $status = $info['exists'] ? 
        "<span style='color: green;'>✓</span>" : 
        "<span style='color: red;'>✗ " . $info['error'] . "</span>";
    
    $count = $info['exists'] ? $info['count'] : 'N/A';
    
    echo "<tr>
        <td>$table</td>
        <td>" . ($info['exists'] ? 'Yes' : 'No') . "</td>
        <td>$count</td>
        <td>$status</td>
    </tr>";
}
echo "</table>";

// Check if products have category_id
if ($results['products']['exists']) {
    try {
        $stmt = $db->query("SELECT COUNT(*) as count FROM products WHERE category_id IS NOT NULL");
        $with_category = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        $stmt = $db->query("SELECT COUNT(*) as total FROM products");
        $total = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        echo "<p>Products with category_id: $with_category / $total</p>";
        
        if ($with_category > 0) {
            echo "<p style='color: green;'>✅ Products are properly linked to categories</p>";
        } else {
            echo "<p style='color: red;'>❌ No products have category_id set</p>";
        }
        
    } catch (PDOException $e) {
        echo "<p style='color: red;'>Error checking category_id: " . $e->getMessage() . "</p>";
    }
}

echo "<h2>Sample Data:</h2>";

// Show sample categories and products
try {
    $stmt = $db->query("SELECT c.id as category_id, c.name as category_name, 
                       p.id as product_id, p.name as product_name, p.price
                       FROM categories c
                       LEFT JOIN products p ON c.id = p.category_id
                       ORDER BY c.name, p.name");
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($data) > 0) {
        echo "<table border='1' cellpadding='8'>";
        echo "<tr><th>Category</th><th>Product</th><th>Price (NPR)</th></tr>";
        
        $current_category = '';
        foreach ($data as $row) {
            if ($current_category != $row['category_name']) {
                echo "<tr style='background-color: #f0f0f0;'>";
                echo "<td colspan='3'><strong>{$row['category_name']}</strong></td>";
                echo "</tr>";
                $current_category = $row['category_name'];
            }
            
            if ($row['product_id']) {
                echo "<tr>";
                echo "<td></td>";
                echo "<td>{$row['product_name']}</td>";
                echo "<td>Rs. " . number_format($row['price'], 2) . "</td>";
                echo "</tr>";
            }
        }
        echo "</table>";
    } else {
        echo "<p>No data found. Please run the fix scripts.</p>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error displaying data: " . $e->getMessage() . "</p>";
}
?>