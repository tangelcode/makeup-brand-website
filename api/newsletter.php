<?php
// aurora-beauty/api/newsletter.php

header('Content-Type: application/json');
require_once '../config/config.php';

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $email = isset($data['email']) ? $data['email'] : '';
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid email address'
        ]);
        exit;
    }
    
    // Check if email already exists
    $query = "SELECT id FROM newsletter_subscribers WHERE email = :email";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Email already subscribed'
        ]);
        exit;
    }
    
    // Insert new subscriber
    $query = "INSERT INTO newsletter_subscribers (email, subscribed_at) VALUES (:email, NOW())";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':email', $email);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Successfully subscribed to newsletter'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to subscribe'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}
?>