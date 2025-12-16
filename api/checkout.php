<?php
// aurora-beauty/api/checkout.php - API ENDPOINT ONLY

header('Content-Type: application/json');

// Include with correct paths
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Payment.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../controllers/PaymentController.php';

// Check if session is already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Your existing API logic here (from the file you shared)
    $data = json_decode(file_get_contents('php://input'), true);
    
    // ... rest of your API code ...
    
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}
?>