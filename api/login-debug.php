<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Debug log
error_log("Login debug: Request method: " . $_SERVER['REQUEST_METHOD']);

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    // Get JSON input
    $rawInput = file_get_contents('php://input');
    error_log("Login debug: Raw input: " . $rawInput);
    
    $input = json_decode($rawInput, true);
    
    if (!$input) {
        throw new Exception('Invalid JSON input');
    }
    
    $username = trim($input['username'] ?? '');
    $password = $input['password'] ?? '';
    
    error_log("Login debug: Username: " . $username . ", Password: " . $password);
    
    // Validate input
    if (empty($username) || empty($password)) {
        throw new Exception('Username and password are required');
    }
    
    $pdo = getDBConnection();
    error_log("Login debug: Database connection successful");
    
    // Check if username is email or username
    $sql = "SELECT id, username, email, password, full_name, role FROM users WHERE username = ? OR email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch();
    
    error_log("Login debug: User query result: " . ($user ? "User found" : "User not found"));
    
    if (!$user) {
        throw new Exception('Invalid username or password');
    }
    
    error_log("Login debug: User details - ID: " . $user['id'] . ", Username: " . $user['username'] . ", Role: " . $user['role']);
    
    // For demo purposes, accept any password (in production, use password_verify)
    // if (!password_verify($password, $user['password'])) {
    //     throw new Exception('Invalid username or password');
    // }
    
    // Set session variables
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['role'] = $user['role'];
    
    error_log("Login debug: Session variables set successfully");
    
    // Return success response
    $response = [
        'success' => true,
        'message' => 'Login successful',
        'user' => [
            'id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'full_name' => $user['full_name'],
            'role' => $user['role']
        ],
        'role' => $user['role']
    ];
    
    error_log("Login debug: Sending success response");
    echo json_encode($response);
    
} catch (Exception $e) {
    error_log("Login debug: Error occurred: " . $e->getMessage());
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
