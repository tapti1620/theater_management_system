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
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Invalid JSON input');
    }
    
    $bookingId = $input['booking_id'] ?? null;
    $userId = $input['user_id'] ?? null;
    
    if (!$bookingId || !$userId) {
        throw new Exception('Booking ID and User ID are required');
    }
    
    $pdo = getDBConnection();
    
    // Get booking details
    $stmt = $pdo->prepare("
        SELECT b.*, s.show_date, s.show_time, s.seats_booked 
        FROM bookings b 
        JOIN shows s ON b.show_id = s.id 
        WHERE b.id = ? AND b.user_id = ?
    ");
    $stmt->execute([$bookingId, $userId]);
    $booking = $stmt->fetch();
    
    if (!$booking) {
        throw new Exception('Booking not found or access denied');
    }
    
    if ($booking['status'] !== 'confirmed') {
        throw new Exception('Only confirmed bookings can be cancelled');
    }
    
    // Check if booking can be cancelled (6 hours before show)
    $showDateTime = $booking['show_date'] . ' ' . $booking['show_time'];
    $showTime = new DateTime($showDateTime);
    $currentTime = new DateTime();
    $timeDifference = $currentTime->diff($showTime);
    
    if ($timeDifference->invert === 0 && $timeDifference->h < 6) {
        throw new Exception('Bookings can only be cancelled at least 6 hours before the show');
    }
    
    // Start transaction
    $pdo->beginTransaction();
    
    try {
        // Update booking status
        $stmt = $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ?");
        $stmt->execute([$bookingId]);
        
        // Update show seats
        $stmt = $pdo->prepare("UPDATE shows SET seats_booked = seats_booked - ? WHERE id = ?");
        $stmt->execute([$booking['num_seats'], $booking['show_id']]);
        
        $pdo->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Booking cancelled successfully'
        ]);
        
    } catch (Exception $e) {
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
