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
    
    $showId = $input['show_id'] ?? null;
    $userId = $input['user_id'] ?? null;
    $numSeats = $input['num_seats'] ?? null;
    $selectedSeats = $input['selected_seats'] ?? [];
    $customerDetails = $input['customer_details'] ?? [];
    
    // Validate required fields
    if (!$showId || !$userId || !$numSeats) {
        throw new Exception('Show ID, User ID, and number of seats are required');
    }
    
    if (count($selectedSeats) !== $numSeats) {
        throw new Exception('Number of selected seats must match the requested number');
    }
    
    $pdo = getDBConnection();
    
    // Get show details
    $stmt = $pdo->prepare("SELECT * FROM shows WHERE id = ? AND status = 'active'");
    $stmt->execute([$showId]);
    $show = $stmt->fetch();
    
    if (!$show) {
        throw new Exception('Show not found or not available');
    }
    
    // Check seat availability
    $availableSeats = $show['seats_total'] - $show['seats_booked'];
    if ($availableSeats < $numSeats) {
        throw new Exception('Not enough seats available');
    }
    
    // Validate selected seats
    foreach ($selectedSeats as $seat) {
        if ($seat < 1 || $seat > $show['seats_total']) {
            throw new Exception('Invalid seat selection');
        }
    }
    
    // Check for duplicate seat selections
    if (count($selectedSeats) !== count(array_unique($selectedSeats))) {
        throw new Exception('Duplicate seat selection detected');
    }
    
    // Calculate total amount
    $totalAmount = $numSeats * $show['price'];
    
    // Start transaction
    $pdo->beginTransaction();
    
    try {
        // Create booking with pending status
        $stmt = $pdo->prepare("
            INSERT INTO bookings (user_id, show_id, num_seats, total_amount, status) 
            VALUES (?, ?, ?, ?, 'pending')
        ");
        $stmt->execute([$userId, $showId, $numSeats, $totalAmount]);
        $bookingId = $pdo->lastInsertId();
        
        $pdo->commit();
        
        // Return success response with payment redirect
        echo json_encode([
            'success' => true,
            'message' => 'Booking created successfully. Please complete payment.',
            'booking_id' => $bookingId,
            'total_amount' => $totalAmount,
            'num_seats' => $numSeats,
            'requires_payment' => true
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
