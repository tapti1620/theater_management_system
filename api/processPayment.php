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
    // Suppress any output before JSON response
    ob_start();
    
    // Start session if not already started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        throw new Exception('User must be logged in to process payment');
    }
    
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Invalid JSON input');
    }
    
    $bookingId = $input['booking_id'] ?? null;
    $paymentMethod = $input['payment_method'] ?? null;
    $transactionId = $input['transaction_id'] ?? null;
    $referenceNumber = $input['reference_number'] ?? null;
    $accountNumber = $input['account_number'] ?? null;
    $accountName = $input['account_name'] ?? null;
    $notes = $input['notes'] ?? null;
    
    // Validate required fields
    if (!$bookingId || !$paymentMethod) {
        throw new Exception('Booking ID and payment method are required');
    }
    
    // Validate payment method
    $validMethods = ['bkash', 'nagad', 'bank'];
    if (!in_array($paymentMethod, $validMethods)) {
        throw new Exception('Invalid payment method');
    }
    
    $pdo = getDBConnection();
    
    // Get booking details
    $stmt = $pdo->prepare("
        SELECT b.*, s.title as show_title, s.show_date, s.show_time 
        FROM bookings b 
        JOIN shows s ON b.show_id = s.id 
        WHERE b.id = ?
    ");
    $stmt->execute([$bookingId]);
    $booking = $stmt->fetch();
    
    if (!$booking) {
        throw new Exception('Booking not found');
    }
    
    if ($booking['status'] !== 'pending') {
        throw new Exception('Booking is not in pending status');
    }
    
    // Generate transaction ID if not provided
    if (!$transactionId) {
        $transactionId = 'TXN' . date('YmdHis') . rand(1000, 9999);
    }
    
    // Start transaction
    $pdo->beginTransaction();
    
    try {
        // Create payment record
        $stmt = $pdo->prepare("
            INSERT INTO payments (booking_id, payment_method, transaction_id, amount, reference_number, account_number, account_name, notes, payment_status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'completed')
        ");
        $stmt->execute([
            $bookingId, 
            $paymentMethod, 
            $transactionId, 
            $booking['total_amount'],
            $referenceNumber,
            $accountNumber,
            $accountName,
            $notes
        ]);
        
        // Update booking status to confirmed
        $stmt = $pdo->prepare("UPDATE bookings SET status = 'confirmed' WHERE id = ?");
        $stmt->execute([$bookingId]);
        
        $pdo->commit();
        
        // Clean any output buffer
        ob_clean();
        
        // Return success response
        echo json_encode([
            'success' => true,
            'message' => 'Payment processed successfully',
            'transaction_id' => $transactionId,
            'booking_id' => $bookingId,
            'amount' => $booking['total_amount'],
            'payment_method' => $paymentMethod
        ]);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
    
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
