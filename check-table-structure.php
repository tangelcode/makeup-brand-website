<?php
// aurora-beauty/check-table-structure.php

require_once 'config/config.php';
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

echo "<h1>Checking Products Table Structure</h1>";

try {
    // Check if products table exists and get its structure
    $stmt = $db->query("DESCRIBE products");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>Current Products Table Columns:</h2>";
    echo "<table border='1' cellpadding='8'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    
    foreach ($columns as $column) {
        echo "<tr>";
        echo "<td>{$column['Field']}</td>";
        echo "<td>{$column['Type']}</td>";
        echo "<td>{$column['Null']}</td>";
        echo "<td>{$column['Key']}</td>";
        echo "<td>{$column['Default']}</td>";
        echo "<td>{$column['Extra']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Check if category_id exists
    $has_category_id = false;
    foreach ($columns as $column) {
        if ($column['Field'] === 'category_id') {
            $has_category_id = true;
            break;
        }
    }
    
    if (!$has_category_id) {
        echo "<p style='color: red;'>❌ category_id column is missing from products table</p>";
        echo "<p><a href='fix-products-table.php'>Click here to fix the table structure</a></p>";
    } else {
        echo "<p style='color: green;'>✅ category_id column exists</p>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    echo "<p>The products table might not exist yet.</p>";
    echo "<p><a href='create-products-table.php'>Click here to create the products table</a></p>";
}
?>