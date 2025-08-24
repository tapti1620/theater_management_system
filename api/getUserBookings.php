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

try {
    // Suppress any output before JSON response
    ob_start();
    
    // Start session if not already started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    $userId = $_GET['user_id'] ?? null;
    $bookingId = $_GET['booking_id'] ?? null;
    
    // If no user_id provided, get it from session
    if (!$userId && !$bookingId) {
        if (!isset($_SESSION['user_id'])) {
            throw new Exception('User not authenticated');
        }
        $userId = $_SESSION['user_id'];
    }
    
    $pdo = getDBConnection();
    
    if (!$pdo) {
        throw new Exception('Database connection failed');
    }
    
    // Build query based on parameters
    if ($bookingId) {
        // Get specific booking
        $sql = "SELECT 
                    b.id,
                    b.num_seats,
                    b.total_amount,
                    b.booking_date,
                    b.status,
                    s.id as show_id,
                    s.title as show_title,
                    s.description as show_description,
                    s.show_date,
                    s.show_time,
                    s.genre,
                    p.payment_method,
                    p.payment_status,
                    p.transaction_id,
                    p.reference_number
                FROM bookings b
                JOIN shows s ON b.show_id = s.id
                LEFT JOIN payments p ON b.id = p.booking_id
                WHERE b.id = ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$bookingId]);
        $bookings = $stmt->fetchAll();
    } else {
        // Get all user bookings
        $sql = "SELECT 
                    b.id,
                    b.num_seats,
                    b.total_amount,
                    b.booking_date,
                    b.status,
                    s.id as show_id,
                    s.title as show_title,
                    s.description as show_description,
                    s.show_date,
                    s.show_time,
                    s.genre,
                    p.payment_method,
                    p.payment_status,
                    p.transaction_id,
                    p.reference_number
                FROM bookings b
                JOIN shows s ON b.show_id = s.id
                LEFT JOIN payments p ON b.id = p.booking_id
                WHERE b.user_id = ?
                ORDER BY b.booking_date DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$userId]);
        $bookings = $stmt->fetchAll();
    }
    
    // Format the response
    $formattedBookings = array_map(function($booking) {
        return [
            'id' => (int)$booking['id'],
            'num_seats' => (int)$booking['num_seats'],
            'total_amount' => (float)$booking['total_amount'],
            'booking_date' => $booking['booking_date'],
            'status' => $booking['status'],
            'show_id' => isset($booking['show_id']) ? (int)$booking['show_id'] : null,
            'show_title' => $booking['show_title'],
            'show_description' => $booking['show_description'],
            'show_date' => $booking['show_date'],
            'show_time' => $booking['show_time'],
            'genre' => $booking['genre'],
            'payment_method' => $booking['payment_method'],
            'payment_status' => $booking['payment_status'],
            'transaction_id' => $booking['transaction_id'],
            'reference_number' => $booking['reference_number']
        ];
    }, $bookings);
    
    // Clean any output buffer
    ob_clean();
    
    echo json_encode([
        'success' => true,
        'bookings' => $formattedBookings,
        'count' => count($formattedBookings)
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
