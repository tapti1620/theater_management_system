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
    
    // Check if user is logged in and is admin
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Access denied. Admin privileges required.']);
        exit;
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    $bookingId = $input['booking_id'] ?? null;
    $paymentMethod = $input['payment_method'] ?? 'bank';
    $referenceNumber = $input['reference_number'] ?? '';
    $transactionId = $input['transaction_id'] ?? '';
    $notes = $input['notes'] ?? '';
    
    if (!$bookingId) {
        throw new Exception('Booking ID is required');
    }
    
    $pdo = getDBConnection();
    
    // Begin transaction
    $pdo->beginTransaction();
    
    try {
        // Get booking details
        $stmt = $pdo->prepare("
            SELECT b.*, s.price, s.seats_total, s.title as show_title
            FROM bookings b
            JOIN shows s ON b.show_id = s.id
            WHERE b.id = ? AND b.status = 'pending'
        ");
        $stmt->execute([$bookingId]);
        $booking = $stmt->fetch();
        
        if (!$booking) {
            throw new Exception('Booking not found or already processed');
        }
        
        // Update booking status to confirmed
        $stmt = $pdo->prepare("
            UPDATE bookings 
            SET status = 'confirmed'
            WHERE id = ?
        ");
        $stmt->execute([$bookingId]);
        
        // Update show seats (increase booked seats)
        $stmt = $pdo->prepare("
            UPDATE shows 
            SET seats_booked = seats_booked + ? 
            WHERE id = ?
        ");
        $stmt->execute([$booking['num_seats'], $booking['show_id']]);
        
        // Generate unique transaction ID if not provided
        if (empty($transactionId)) {
            $transactionId = 'ADMIN_' . time() . '_' . $bookingId;
        }
        
        // Record payment
        $stmt = $pdo->prepare("
            INSERT INTO payments (
                booking_id, 
                amount, 
                payment_method, 
                reference_number, 
                transaction_id, 
                payment_status, 
                payment_date, 
                notes
            ) VALUES (?, ?, ?, ?, ?, 'completed', NOW(), ?)
        ");
        $stmt->execute([
            $bookingId,
            $booking['total_amount'],
            $paymentMethod,
            $referenceNumber,
            $transactionId,
            $notes
        ]);
        
        // Commit transaction
        $pdo->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Booking approved successfully',
            'booking_id' => $bookingId,
            'transaction_id' => $transactionId
        ]);
        
    } catch (Exception $e) {
        // Rollback transaction on error
        $pdo->rollBack();
        throw $e;
    }
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
