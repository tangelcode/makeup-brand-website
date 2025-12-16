<?php
// aurora-beauty/install.php

require_once 'config/config.php';
require_once 'config/database.php';

// Only allow this script to run in development environment
if (getenv('ENVIRONMENT') !== 'development') {
    die('This script can only run in development environment.');
}

$database = new Database();
$db = $database->getConnection();

// Read SQL file
$sql = file_get_contents('database/schema.sql');

try {
    // Execute SQL queries
    $db->exec($sql);
    echo "Database setup completed successfully!<br>";
    
    // Insert sample data
    $sample_data = file_get_contents('database/sample_data.sql');
    $db->exec($sample_data);
    echo "Sample data inserted successfully!<br>";
    
    echo "Installation completed. You can now <a href='index.php'>visit the website</a>.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>