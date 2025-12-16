<?php
// aurora-beauty/admin/download-backup.php

require_once '../config/config.php';
require_once '../includes/session.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    header('HTTP/1.0 403 Forbidden');
    echo 'Access denied. Admin privileges required.';
    exit;
}

if (!isset($_GET['file']) || empty($_GET['file'])) {
    header('HTTP/1.0 400 Bad Request');
    echo 'No file specified';
    exit;
}

$backup_dir = '../backups/';
$requested_file = basename($_GET['file']); // Prevent directory traversal

// Validate file exists and is a .sql file
$file_path = $backup_dir . $requested_file;
if (!file_exists($file_path) || !preg_match('/\.sql$/', $requested_file)) {
    header('HTTP/1.0 404 Not Found');
    echo 'Backup file not found';
    exit;
}

// Serve the file for download
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $requested_file . '"');
header('Content-Length: ' . filesize($file_path));
readfile($file_path);
exit;
?>