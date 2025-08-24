<?php
require_once '../config/database.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

try {
    // Check if user is admin
    session_start();
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Access denied. Admin privileges required.']);
        exit;
    }

    $pdo = getDBConnection();
    
    // Get all bookings with user and show details
    $stmt = $pdo->prepare("
        SELECT 
            b.id,
            b.num_seats,
            b.total_amount,
            b.booking_date,
            b.status,
            u.id as user_id,
            u.username,
            u.full_name as user_name,
            u.email as user_email,
            s.id as show_id,
            s.title as show_title,
            s.show_date,
            s.show_time,
            p.payment_method,
            p.payment_status,
            p.transaction_id,
            p.reference_number
        FROM bookings b
        LEFT JOIN users u ON b.user_id = u.id
        LEFT JOIN shows s ON b.show_id = s.id
        LEFT JOIN payments p ON b.id = p.booking_id
        ORDER BY b.booking_date DESC
    ");
    $stmt->execute();
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Format the data for dashboard compatibility
    $formattedBookings = array_map(function($booking) {
        return [
            'id' => (int)$booking['id'],
            'seats' => (int)$booking['num_seats'],
            'total_amount' => number_format((float)$booking['total_amount'], 2),
            'booking_date' => $booking['booking_date'],
            'status' => $booking['status'],
            'customer_name' => $booking['user_name'] ?: $booking['username'],
            'show_title' => $booking['show_title'],
            'show_date' => $booking['show_date'],
            'show_time' => $booking['show_time'],
            'payment_method' => $booking['payment_method'],
            'payment_status' => $booking['payment_status']
        ];
    }, $bookings);
    
    echo json_encode([
        'success' => true,
        'bookings' => $formattedBookings
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error retrieving bookings: ' . $e->getMessage()
    ]);
}
?>
