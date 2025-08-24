<?php
require_once '../config/database.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    // Start session if not already started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Debug session info
    error_log("createWalkInUser.php - Session status: " . session_status());
    error_log("createWalkInUser.php - Session data: " . json_encode($_SESSION));
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Debug logging
    error_log("createWalkInUser.php - Input received: " . json_encode($input));
    
    $name = $input['name'] ?? '';
    $email = $input['email'] ?? '';
    
    error_log("createWalkInUser.php - Name: '$name', Email: '$email'");
    
    if (empty($name)) {
        throw new Exception('Customer name is required');
    }
    
    $pdo = getDBConnection();
    
    // Generate a unique username
    $username = 'walkin_' . strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $name)) . '_' . time();
    
    // Generate a unique email if not provided or if it's the default walkin@theater.com
    if (empty($email) || $email === 'walkin@theater.com') {
        $email = 'walkin_' . time() . '@theater.com';
    }
    
    // Generate a random password
    $password = 'walkin_' . bin2hex(random_bytes(4));
    
    // Create user
    $stmt = $pdo->prepare("
        INSERT INTO users (username, email, password, full_name, role, created_at) 
        VALUES (?, ?, ?, ?, 'customer', NOW())
    ");
    
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    error_log("createWalkInUser.php - Attempting to insert user with username: '$username'");
    
    $stmt->execute([
        $username,
        $email,
        $hashedPassword,
        $name
    ]);
    
    $userId = $pdo->lastInsertId();
    
    error_log("createWalkInUser.php - User created successfully with ID: $userId");
    
    echo json_encode([
        'success' => true,
        'user_id' => $userId,
        'username' => $username,
        'message' => 'Walk-in customer created successfully'
    ]);
    
} catch (Exception $e) {
    error_log("createWalkInUser.php - Error: " . $e->getMessage());
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
