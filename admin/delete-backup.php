<?php
// aurora-beauty/admin/delete-backup.php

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

// Delete the file
if (unlink($file_path)) {
    $_SESSION['flash_message'] = [
        'type' => 'success',
        'message' => 'Backup file deleted successfully.'
    ];
} else {
    $_SESSION['flash_message'] = [
        'type' => 'error',
        'message' => 'Failed to delete backup file.'
    ];
}

header('Location: database-backup.php');
exit;
?>