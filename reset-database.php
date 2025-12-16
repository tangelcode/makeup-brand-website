<?php
// aurora-beauty/reset-database.php

require_once 'config/config.php';
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

echo "<h1>Resetting Database</h1>";

// List of tables to drop (in reverse order to respect foreign keys)
$tables = ['order_items', 'orders', 'payments', 'wishlists', 'reviews', 'products', 'categories', 'users', 'newsletter_subscribers', 'remember_tokens', 'coupons'];

try {
    // Disable foreign key checks
    $db->exec("SET FOREIGN_KEY_CHECKS = 0");
    
    // Drop all tables
    foreach ($tables as $table) {
        try {
            $db->exec("DROP TABLE IF EXISTS $table");
            echo "<p>Dropped table: $table</p>";
        } catch (PDOException $e) {
            echo "<p style='color: orange;'>Could not drop $table: " . $e->getMessage() . "</p>";
        }
    }
    
    // Enable foreign key checks
    $db->exec("SET FOREIGN_KEY_CHECKS = 1");
    
    echo "<p style='color: green;'>✅ All tables dropped successfully</p>";
    echo "<p><a href='create-categories-table.php'>Now create categories table</a></p>";
    echo "<p><a href='fix-products-table.php'>Or go directly to create products table</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>