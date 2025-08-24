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
    $showId = $_GET['id'] ?? null;
    
    if (!$showId) {
        throw new Exception('Show ID is required');
    }
    
    $pdo = getDBConnection();
    
    // Get show details
    $sql = "SELECT 
                *,
                (seats_total - seats_booked) as seats_available
            FROM shows 
            WHERE id = ? AND status = 'active'";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$showId]);
    $show = $stmt->fetch();
    
    if (!$show) {
        throw new Exception('Show not found or not available');
    }
    
    // Format the response
    $formattedShow = [
        'id' => (int)$show['id'],
        'title' => $show['title'],
        'description' => $show['description'],
        'genre' => $show['genre'],
        'duration' => (int)$show['duration'],
        'show_date' => $show['show_date'],
        'show_time' => $show['show_time'],
        'price' => (float)$show['price'],
        'seats_total' => (int)$show['seats_total'],
        'seats_booked' => (int)$show['seats_booked'],
        'seats_available' => (int)$show['seats_available'],
        'status' => $show['status']
    ];
    
    echo json_encode([
        'success' => true,
        'show' => $formattedShow
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
