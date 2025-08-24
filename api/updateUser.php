<?php
require_once '../config/database.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    // Check if user is admin
    session_start();
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Access denied. Admin privileges required.']);
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        throw new Exception('Invalid JSON input');
    }

    $userId = $input['user_id'] ?? null;
    $fullName = $input['full_name'] ?? null;
    $email = $input['email'] ?? null;
    $phone = $input['phone'] ?? null;
    $role = $input['role'] ?? null;
    $password = $input['password'] ?? null;

    if (!$userId) {
        throw new Exception('User ID is required');
    }

    $pdo = getDBConnection();

    // Check if user exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    if (!$stmt->fetch()) {
        throw new Exception('User not found');
    }

    // Check if email is already taken by another user
    if ($email) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $userId]);
        if ($stmt->fetch()) {
            throw new Exception('Email is already taken by another user');
        }
    }

    // Validate role
    if ($role && !in_array($role, ['customer', 'receptionist', 'admin'])) {
        throw new Exception('Invalid role');
    }

    // Build update query
    $updateFields = [];
    $params = [];

    if ($fullName !== null) {
        $updateFields[] = "full_name = ?";
        $params[] = $fullName;
    }

    if ($email !== null) {
        $updateFields[] = "email = ?";
        $params[] = $email;
    }

    if ($phone !== null) {
        $updateFields[] = "phone = ?";
        $params[] = $phone;
    }

    if ($role !== null) {
        $updateFields[] = "role = ?";
        $params[] = $role;
    }

    if ($password !== null) {
        $updateFields[] = "password = ?";
        $params[] = password_hash($password, PASSWORD_DEFAULT);
    }

    if (empty($updateFields)) {
        throw new Exception('No fields to update');
    }

    $params[] = $userId;
    $sql = "UPDATE users SET " . implode(', ', $updateFields) . " WHERE id = ?";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    echo json_encode([
        'success' => true,
        'message' => 'User updated successfully'
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
