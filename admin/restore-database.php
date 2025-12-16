<?php
// aurora-beauty/admin/restore-database.php

// Check if user is logged in and is admin
require_once '../config/config.php';
require_once '../includes/session.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    header('HTTP/1.0 403 Forbidden');
    echo 'Access denied. Admin privileges required.';
    exit;
}

if (!isset($_GET['file'])) {
    $_SESSION['flash_message'] = [
        'type' => 'error',
        'message' => 'No backup file specified.'
    ];
    header('Location: database-backup.php');
    exit;
}

$file = basename($_GET['file']);
$backup_dir = '../backups/';
$file_path = $backup_dir . $file;

// Validate file path
if (!preg_match('/\.sql$/', $file) || !file_exists($file_path)) {
    $_SESSION['flash_message'] = [
        'type' => 'error',
        'message' => 'Invalid backup file.'
    ];
    header('Location: database-backup.php');
    exit;
}

$database = new Database();
$db = $database->getConnection();

// Read SQL file
$sql = file_get_contents($file_path);

try {
    // Disable foreign key checks during restore
    $db->exec('SET FOREIGN_KEY_CHECKS=0');
    
    // Execute SQL queries
    $db->exec($sql);
    
    // Enable foreign key checks
    $db->exec('SET FOREIGN_KEY_CHECKS=1');
    
    $_SESSION['flash_message'] = [
        'type' => 'success',
        'message' => 'Database restored successfully from: ' . $file
    ];
} catch (PDOException $e) {
    $_SESSION['flash_message'] = [
        'type' => 'error',
        'message' => 'Error restoring database: ' . $e->getMessage()
    ];
}

header('Location: database-backup.php');
exit;
?>