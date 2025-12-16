<?php
// aurora-beauty/admin/database-backup.php

// Check if user is logged in and is admin
require_once '../config/config.php';
require_once '../includes/session.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    header('HTTP/1.0 403 Forbidden');
    echo 'Access denied. Admin privileges required.';
    exit;
}

$page_title = "Database Backup | Admin Panel";
include '../includes/header.php';

// Get list of existing backups
$backup_dir = '../backups/';
$backups = [];
if (file_exists($backup_dir)) {
    $files = scandir($backup_dir, SCANDIR_SORT_DESCENDING);
    foreach ($files as $file) {
        if (preg_match('/\.sql$/', $file)) {
            $file_path = $backup_dir . $file;
            $backups[] = [
                'name' => $file,
                'size' => filesize($file_path),
                'modified' => filemtime($file_path),
                'path' => $file_path
            ];
        }
    }
}
?>

<div class="container">
    <div class="admin-header">
        <h1>Database Backup</h1>
        <p>Create and manage database backups</p>
    </div>

    <div class="admin-content">
        <div class="card">
            <div class="card-header">
                <h2>Create New Backup</h2>
            </div>
            <div class="card-body">
                <p>Click the button below to create a complete backup of the database.</p>
                <form action="backup-database.php" method="POST">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-database"></i> Create Backup
                    </button>
                    <div class="form-check mt-3">
                        <input type="checkbox" class="form-check-input" id="downloadBackup" name="download">
                        <label class="form-check-label" for="downloadBackup">Download immediately after creation</label>
                    </div>
                </form>
            </div>
        </div>

        <?php if (!empty($backups)): ?>
        <div class="card mt-4">
            <div class="card-header">
                <h2>Existing Backups</h2>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>File Name</th>
                                <th>Size</th>
                                <th>Date Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($backups as $backup): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($backup['name']); ?></td>
                                <td><?php echo formatFileSize($backup['size']); ?></td>
                                <td><?php echo date('Y-m-d H:i:s', $backup['modified']); ?></td>
                                <td>
                                    <a href="download-backup.php?file=<?php echo rawurlencode($backup['name']); ?>" 
                                       class="btn btn-sm btn-success">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                    <a href="restore-database.php?file=<?php echo rawurlencode($backup['name']); ?>" 
                                       class="btn btn-sm btn-warning"
                                       onclick="return confirm('Are you sure you want to restore from this backup? This will overwrite current data.')">
                                        <i class="fas fa-undo"></i> Restore
                                    </a>
                                    <a href="delete-backup.php?file=<?php echo rawurlencode($backup['name']); ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Are you sure you want to delete this backup?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="alert alert-info mt-4">
            <i class="fas fa-info-circle"></i> No backup files found.
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>