<?php
require_once '../config/database.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Only allow GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    $pdo = getDBConnection();
    
    // Get payment methods (handle both with and without is_active column)
    try {
        $stmt = $pdo->prepare("SELECT * FROM payment_methods WHERE is_active = 1 ORDER BY id");
        $stmt->execute();
        $paymentMethods = $stmt->fetchAll();
    } catch (Exception $e) {
        // Fallback if is_active column doesn't exist
        $stmt = $pdo->prepare("SELECT * FROM payment_methods ORDER BY id");
        $stmt->execute();
        $paymentMethods = $stmt->fetchAll();
    }
    
    // Return success response
    echo json_encode([
        'success' => true,
        'payment_methods' => $paymentMethods
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error retrieving payment methods: ' . $e->getMessage()
    ]);
}
?>
