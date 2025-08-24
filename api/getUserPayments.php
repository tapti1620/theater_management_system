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
    // Suppress any output before JSON response
    ob_start();
    
    // Start session if not already started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        throw new Exception('User must be logged in to view payments');
    }
    
    $pdo = getDBConnection();
    
    // Get user's payment history
    $stmt = $pdo->prepare("
        SELECT 
            p.id,
            p.booking_id,
            p.amount,
            p.payment_method,
            p.payment_status,
            p.payment_date,
            p.transaction_id,
            b.num_seats,
            b.total_amount,
            s.title as show_title,
            s.show_date,
            s.show_time
        FROM payments p
        JOIN bookings b ON p.booking_id = b.id
        JOIN shows s ON b.show_id = s.id
        WHERE b.user_id = ?
        ORDER BY p.payment_date DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $payments = $stmt->fetchAll();
    
    // Clean any output buffer
    ob_clean();
    
    // Return success response
    echo json_encode([
        'success' => true,
        'payments' => $payments
    ]);
    
} catch (Exception $e) {
    // Clean any output buffer
    ob_clean();
    
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
