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
        throw new Exception('Access denied. Admin privileges required.');
    }
    
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Invalid JSON input');
    }
    
    $showId = intval($input['show_id'] ?? 0);
    
    if ($showId <= 0) {
        throw new Exception('Valid show ID is required');
    }
    
    $pdo = getDBConnection();
    
    // Check if show exists
    $stmt = $pdo->prepare("SELECT id, title, show_date, show_time FROM shows WHERE id = ?");
    $stmt->execute([$showId]);
    $show = $stmt->fetch();
    
    if (!$show) {
        throw new Exception('Show not found');
    }
    
    // Check if show has any bookings
    $stmt = $pdo->prepare("SELECT COUNT(*) as booking_count FROM bookings WHERE show_id = ?");
    $stmt->execute([$showId]);
    $bookingCount = $stmt->fetch()['booking_count'];
    
    if ($bookingCount > 0) {
        throw new Exception("Cannot delete show. It has {$bookingCount} booking(s). Please cancel all bookings first.");
    }
    
    // Delete the show
    $stmt = $pdo->prepare("DELETE FROM shows WHERE id = ?");
    $stmt->execute([$showId]);
    
    if ($stmt->rowCount() === 0) {
        throw new Exception('Failed to delete show');
    }
    
    // Clean any output buffer
    ob_clean();
    
    // Return success response
    echo json_encode([
        'success' => true,
        'message' => 'Show deleted successfully',
        'deleted_show' => [
            'id' => $showId,
            'title' => $show['title'],
            'show_date' => $show['show_date'],
            'show_time' => $show['show_time']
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
