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
    
    $pdo = getDBConnection();
    
    // Get shows that are active and have available seats, ordered by date
    $stmt = $pdo->prepare("
        SELECT id, title, genre, description, show_date, show_time, duration, 
               price, seats_total, (seats_total - seats_booked) as available_seats, status
        FROM shows 
        WHERE status = 'active' 
        AND (seats_total - seats_booked) > 0 
        AND CONCAT(show_date, ' ', show_time) > NOW()
        ORDER BY show_date ASC, show_time ASC
    ");
    $stmt->execute();
    $shows = $stmt->fetchAll();
    
    // Clean any output buffer
    ob_clean();
    
    // Return success response
    echo json_encode([
        'success' => true,
        'shows' => $shows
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
