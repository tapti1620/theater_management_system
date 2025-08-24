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
    $showId = $_GET['show_id'] ?? null;
    
    if (!$showId) {
        throw new Exception('Show ID is required');
    }
    
    $pdo = getDBConnection();
    
    // Get all pending and confirmed bookings for this show and extract booked seats
    $stmt = $pdo->prepare("
        SELECT selected_seats 
        FROM bookings 
        WHERE show_id = ? AND status IN ('pending','confirmed') AND selected_seats IS NOT NULL
    ");
    $stmt->execute([$showId]);
    $bookings = $stmt->fetchAll();
    
    $bookedSeats = [];
    
    foreach ($bookings as $booking) {
        if (!empty($booking['selected_seats'])) {
            $seats = json_decode($booking['selected_seats'], true);
            if (is_array($seats)) {
                $bookedSeats = array_merge($bookedSeats, $seats);
            }
        }
    }
    
    // Remove duplicates
    $bookedSeats = array_unique($bookedSeats);
    
    echo json_encode([
        'success' => true,
        'booked_seats' => $bookedSeats
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
