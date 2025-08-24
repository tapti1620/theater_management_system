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
    $userId = $_GET['user_id'] ?? null;
    
    if (!$userId) {
        throw new Exception('User ID is required');
    }
    
    $pdo = getDBConnection();
    
    // Get total bookings
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM bookings WHERE user_id = ?");
    $stmt->execute([$userId]);
    $totalBookings = $stmt->fetch()['total'];
    
    // Get active bookings (confirmed and in the future)
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as active
        FROM bookings b
        JOIN shows s ON b.show_id = s.id
        WHERE b.user_id = ? AND b.status = 'confirmed' AND s.show_date >= CURDATE()
    ");
    $stmt->execute([$userId]);
    $activeBookings = $stmt->fetch()['active'];
    
    // Get total spent
    $stmt = $pdo->prepare("SELECT COALESCE(SUM(total_amount), 0) as total_spent FROM bookings WHERE user_id = ? AND status = 'confirmed'");
    $stmt->execute([$userId]);
    $totalSpent = $stmt->fetch()['total_spent'];
    
    echo json_encode([
        'success' => true,
        'stats' => [
            'total_bookings' => (int)$totalBookings,
            'active_bookings' => (int)$activeBookings,
            'total_spent' => number_format((float)$totalSpent, 2)
        ]
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
