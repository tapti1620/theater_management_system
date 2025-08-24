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
    
    // Check if user is logged in and is admin
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        throw new Exception('Admin access required');
    }
    
    $adminId = $_SESSION['user_id'];
    
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Invalid JSON input');
    }
    
    $bookingId = $input['booking_id'] ?? null;
    $cancelReason = $input['reason'] ?? 'Admin cancelled booking';
    $refundPercentage = $input['refund_percentage'] ?? 100; // Default to 100% refund for admin cancellation
    
    if (!$bookingId) {
        throw new Exception('Booking ID is required');
    }
    
    $pdo = getDBConnection();
    
    // Get booking details with show information
    $stmt = $pdo->prepare("
        SELECT b.*, s.show_date, s.show_time, p.id as payment_id, p.amount as payment_amount, u.username as customer_name
        FROM bookings b
        JOIN shows s ON b.show_id = s.id
        LEFT JOIN payments p ON b.id = p.booking_id
        JOIN users u ON b.user_id = u.id
        WHERE b.id = ?
    ");
    $stmt->execute([$bookingId]);
    $booking = $stmt->fetch();
    
    if (!$booking) {
        throw new Exception('Booking not found');
    }
    
    if ($booking['status'] !== 'confirmed') {
        throw new Exception('Only confirmed bookings can be cancelled');
    }
    
    $refundAmount = ($booking['payment_amount'] * $refundPercentage) / 100;
    
    // Start transaction
    $pdo->beginTransaction();
    
    try {
        // Update booking status to cancelled
        $stmt = $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ?");
        $stmt->execute([$bookingId]);
        
        // Update show seats (subtract the cancelled seats)
        $stmt = $pdo->prepare("UPDATE shows SET seats_booked = seats_booked - ? WHERE id = ?");
        $stmt->execute([$booking['num_seats'], $booking['show_id']]);
        
        // Create refund record if there's a refund
        if ($refundAmount > 0) {
            $stmt = $pdo->prepare("
                INSERT INTO refunds (booking_id, payment_id, refund_amount, refund_percentage, refund_reason, refund_status, processed_by)
                VALUES (?, ?, ?, ?, ?, 'completed', ?)
            ");
            $stmt->execute([
                $bookingId,
                $booking['payment_id'],
                $refundAmount,
                $refundPercentage,
                $cancelReason,
                $adminId
            ]);
        }
        
        $pdo->commit();
        
        // Clean any output buffer
        ob_clean();
        
        // Return success response
        echo json_encode([
            'success' => true,
            'message' => 'Booking cancelled successfully by admin',
            'refund_amount' => $refundAmount,
            'refund_percentage' => $refundPercentage,
            'customer_name' => $booking['customer_name'],
            'booking_id' => $bookingId,
            'cancelled_by' => 'admin'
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
