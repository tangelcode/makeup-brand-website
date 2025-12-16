<?php
// aurora-beauty/admin/backup-database.php

// Check if user is logged in and is admin
require_once '../config/config.php';
require_once '../includes/session.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    header('HTTP/1.0 403 Forbidden');
    echo 'Access denied. Admin privileges required.';
    exit;
}

// Only allow POST requests for backup creation
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.0 405 Method Not Allowed');
    echo 'Only POST method is allowed';
    exit;
}

$database = new Database();
$db = $database->getConnection();

// Get all table names
$tables = [];
$result = $db->query("SHOW TABLES");
while ($row = $result->fetch(PDO::FETCH_NUM)) {
    $tables[] = $row[0];
}

$return = "/*\n";
$return .= "Aurora Beauty Database Backup\n";
$return .= "Generated: " . date('Y-m-d H:i:s') . "\n";
$return .= "Database: " . DB_NAME . "\n";
$return .= "*/\n\n";

// Set UTF8 encoding
$return .= "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n";
$return .= "SET AUTOCOMMIT = 0;\n";
$return .= "START TRANSACTION;\n";
$return .= "SET time_zone = \"+00:00\";\n\n";
$return .= "/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;\n";
$return .= "/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;\n";
$return .= "/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;\n";
$return .= "/*!40101 SET NAMES utf8mb4 */;\n\n";

// Iterate through each table
foreach ($tables as $table) {
    // Add DROP TABLE statement
    $return .= "DROP TABLE IF EXISTS `$table`;\n";
    
    // Add CREATE TABLE statement
    $result2 = $db->query("SHOW CREATE TABLE `$table`");
    $row2 = $result2->fetch(PDO::FETCH_NUM);
    $return .= $row2[1] . ";\n\n";
    
    // Get table data
    $result3 = $db->query("SELECT * FROM `$table`");
    $numColumns = $result3->columnCount();
    
    // Add INSERT statements if table has data
    if ($result3->rowCount() > 0) {
        $return .= "/* Data for table `$table` */\n";
        
        while ($row = $result3->fetch(PDO::FETCH_NUM)) {
            $return .= "INSERT INTO `$table` VALUES(";
            for ($j = 0; $j < $numColumns; $j++) {
                if (isset($row[$j])) {
                    $value = addslashes($row[$j]);
                    $value = preg_replace("/\n/", "\\n", $value);
                    $return .= '"' . $value . '"';
                } else {
                    $return .= 'NULL';
                }
                if ($j < ($numColumns - 1)) {
                    $return .= ',';
                }
            }
            $return .= ");\n";
        }
        $return .= "\n";
    }
}

$return .= "/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;\n";
$return .= "/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;\n";
$return .= "/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;\n";

// Create backups directory if it doesn't exist
$backup_dir = '../backups/';
if (!file_exists($backup_dir)) {
    mkdir($backup_dir, 0755, true);
}

// Save backup file with secure permissions
$backup_file = $backup_dir . 'aurora_beauty_backup_' . date('Y-m-d_H-i-s') . '.sql';
if (file_put_contents($backup_file, $return)) {
    // Set secure file permissions (read/write for owner only)
    chmod($backup_file, 0600);
    
    // Output for download or redirect
    if (isset($_POST['download'])) {
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($backup_file) . '"');
        echo $return;
        exit;
    } else {
        // Redirect back to admin panel with success message
        $_SESSION['flash_message'] = [
            'type' => 'success',
            'message' => 'Database backup created successfully: ' . basename($backup_file)
        ];
        header('Location: database-backup.php');
        exit;
    }
} else {
    // Error handling
    $_SESSION['flash_message'] = [
        'type' => 'error',
        'message' => 'Failed to create backup file. Check directory permissions.'
    ];
    header('Location: database-backup.php');
    exit;
}
?>