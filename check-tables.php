<?php
// aurora-beauty/check-tables.php

require_once 'config/config.php';
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

echo "<h1>Database Tables Check</h1>";

// Check if tables exist
$tables = ['categories', 'products', 'users', 'orders', 'order_items'];
$results = [];

foreach ($tables as $table) {
    try {
        $result = $db->query("SELECT COUNT(*) as count FROM $table");
        $count = $result->fetch(PDO::FETCH_ASSOC)['count'];
        $results[$table] = ["exists" => true, "count" => $count];
    } catch (PDOException $e) {
        $results[$table] = ["exists" => false, "error" => $e->getMessage()];
    }
}

echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Table</th><th>Exists</th><th>Record Count</th><th>Status</th></tr>";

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

// Test database connection
try {
    $db->query("SELECT 1");
    echo "<p style='color: green;'>✓ Database connection successful</p>";
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Database connection failed: " . $e->getMessage() . "</p>";
}
?>