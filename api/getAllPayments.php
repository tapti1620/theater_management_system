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
    
    // Check if user is logged in and is admin
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        throw new Exception('Admin access required');
    }
    
    $pdo = getDBConnection();
    
    // Get all payments with customer and show information
    $stmt = $pdo->prepare("
        SELECT 
            p.id,
            p.booking_id,
            p.payment_method,
            p.transaction_id,
            p.amount,
            p.payment_status,
            p.payment_date,
            p.reference_number,
            u.username as customer_name,
            u.full_name as customer_full_name,
            u.email as customer_email,
            s.title as show_title,
            s.show_date,
            s.show_time,
            b.num_seats,
            b.total_amount as booking_amount,
            b.status as booking_status
        FROM payments p
        JOIN bookings b ON p.booking_id = b.id
        JOIN users u ON b.user_id = u.id
        JOIN shows s ON b.show_id = s.id
        ORDER BY p.payment_date DESC
    ");
    $stmt->execute();
    $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Format the payments data for dashboard compatibility
    $formattedPayments = array_map(function($payment) {
        return [
            'id' => (int)$payment['id'],
            'booking_id' => (int)$payment['booking_id'],
            'customer_name' => $payment['customer_full_name'] ?: $payment['customer_name'],
            'amount' => number_format((float)$payment['amount'], 2),
            'payment_method' => $payment['payment_method'],
            'status' => $payment['payment_status'] ?: 'pending',
            'payment_date' => $payment['payment_date'],
            'transaction_id' => $payment['transaction_id'],
            'reference_number' => $payment['reference_number'],
            'show_title' => $payment['show_title'],
            'booking_status' => $payment['booking_status']
        ];
    }, $payments);
    
    // Clean any output buffer
    ob_clean();
    
    // Return success response
    echo json_encode([
        'success' => true,
        'payments' => $formattedPayments,
        'count' => count($formattedPayments)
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
