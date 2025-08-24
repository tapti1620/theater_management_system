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
    
    // Start session if not already started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Check if user is logged in and is admin
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        throw new Exception('Access denied. Admin privileges required.');
    }
    
    $showId = intval($_GET['show_id'] ?? 0);
    
    if ($showId <= 0) {
        throw new Exception('Valid show ID is required');
    }
    
    $pdo = getDBConnection();
    
    // Get show details
    $stmt = $pdo->prepare("
        SELECT id, title, genre, description, show_date, show_time, duration, 
               price, seats_total, seats_booked, status, 
               director, cast, created_at
        FROM shows 
        WHERE id = ?
    ");
    $stmt->execute([$showId]);
    $show = $stmt->fetch();
    
    if (!$show) {
        throw new Exception('Show not found');
    }
    
    // Clean any output buffer
    ob_clean();
    
    // Return success response
    echo json_encode([
        'success' => true,
        'show' => $show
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
