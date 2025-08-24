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
        throw new Exception('User must be logged in to create a booking');
    }
    
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Invalid JSON input');
    }
    
    // Validate required fields
    $requiredFields = ['show_id', 'num_seats'];
    
    foreach ($requiredFields as $field) {
        if (!isset($input[$field])) {
            throw new Exception("Field '$field' is required");
        }
    }
    
    // Sanitize and validate input
    $showId = intval($input['show_id']);
    $numSeats = intval($input['num_seats']);
    $selectedSeats = isset($input['selected_seats']) ? $input['selected_seats'] : [];
    
    // Validate show ID
    if ($showId <= 0) {
        throw new Exception('Valid show ID is required');
    }
    
    // Validate number of seats (maximum 5)
    if ($numSeats <= 0 || $numSeats > 5) {
        throw new Exception('Number of seats must be between 1 and 5');
    }
    
    $pdo = getDBConnection();
    
    // Check if show exists and is available
    $stmt = $pdo->prepare("
        SELECT id, title, price, seats_total, seats_booked, show_date, show_time 
        FROM shows 
        WHERE id = ? AND status = 'active' AND (seats_total - seats_booked) >= ?
    ");
    $stmt->execute([$showId, $numSeats]);
    $show = $stmt->fetch();
    
    if (!$show) {
        throw new Exception('Show not found or insufficient seats available');
    }
    
    // Check if show is in the future
    $showDateTime = new DateTime($show['show_date'] . ' ' . $show['show_time']);
    $currentDateTime = new DateTime();
    
    if ($showDateTime <= $currentDateTime) {
        throw new Exception('Cannot book tickets for past shows');
    }
    
    // Calculate total amount
    $totalAmount = $show['price'] * $numSeats;
    
    // Create booking
    $stmt = $pdo->prepare("
        INSERT INTO bookings (
            user_id, show_id, num_seats, total_amount, selected_seats, 
            booking_date, status
        ) VALUES (
            ?, ?, ?, ?, ?, NOW(), 'pending'
        )
    ");
    
    $selectedSeatsJson = json_encode($selectedSeats);
    
    $stmt->execute([
        $_SESSION['user_id'],
        $showId,
        $numSeats,
        $totalAmount,
        $selectedSeatsJson
    ]);
    
    $bookingId = $pdo->lastInsertId();
    
    // Update booked seats in shows table
    $stmt = $pdo->prepare("
        UPDATE shows 
        SET seats_booked = seats_booked + ?
        WHERE id = ?
    ");
    $stmt->execute([$numSeats, $showId]);
    
    // Clean any output buffer
    ob_clean();
    
    // Return success response
    echo json_encode([
        'success' => true,
        'message' => 'Booking created successfully. Please complete payment to confirm.',
        'booking' => [
            'id' => $bookingId,
            'show_title' => $show['title'],
            'num_seats' => $numSeats,
            'total_amount' => $totalAmount,
            'show_date' => $show['show_date'],
            'show_time' => $show['show_time'],
            'status' => 'pending'
        ]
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
