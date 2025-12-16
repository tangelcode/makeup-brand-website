<?php
// aurora-beauty/pages/user/logout.php
require_once __DIR__ . '/../../config/config.php';

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Destroy all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Clear remember me cookie if set
if (isset($_COOKIE['remember_me'])) {
    setcookie('remember_me', '', time() - 3600, '/');
}

// Redirect to home page
header('Location: ?page=home');
exit;
?>