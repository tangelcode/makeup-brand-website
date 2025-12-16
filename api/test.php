<?php
// aurora-beauty/api/test.php
echo "=== CONNECTION TEST ===<br>";

$config_path = $_SERVER['DOCUMENT_ROOT'] . '/aurora-beauty/config/config.php';
echo "Config path: $config_path<br>";
echo "Config exists: " . (file_exists($config_path) ? 'YES' : 'NO') . "<br>";

if (file_exists($config_path)) {
    require_once $config_path;
    echo "Config loaded<br>";
    
    require_once $_SERVER['DOCUMENT_ROOT'] . '/aurora-beauty/config/database.php';
    echo "Database class loaded<br>";
    
    try {
        $database = new Database();
        $db = $database->getConnection();
        echo "Database connected successfully!<br>";
        
        // Test users table
        $stmt = $db->query("SHOW TABLES LIKE 'users'");
        echo "Users table exists: " . ($stmt->rowCount() > 0 ? 'YES' : 'NO') . "<br>";
        
        if ($stmt->rowCount() > 0) {
            $stmt = $db->query("DESCRIBE users");
            $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
            echo "Users table columns: " . implode(', ', $columns) . "<br>";
        }
        
    } catch (Exception $e) {
        echo "DATABASE ERROR: " . $e->getMessage() . "<br>";
    }
} else {
    echo "CONFIG FILE NOT FOUND!<br>";
}
?>