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
    $pdo = getDBConnection();
    
    // Get total users
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM users");
    $stmt->execute();
    $totalUsers = $stmt->fetch()['total'];
    
    // Get total shows
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM shows");
    $stmt->execute();
    $totalShows = $stmt->fetch()['total'];
    
    // Get active shows
    $stmt = $pdo->prepare("SELECT COUNT(*) as active FROM shows WHERE status = 'active'");
    $stmt->execute();
    $activeShows = $stmt->fetch()['active'];
    
    // Get total bookings
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM bookings");
    $stmt->execute();
    $totalBookings = $stmt->fetch()['total'];
    
    // Get total revenue
    $stmt = $pdo->prepare("SELECT COALESCE(SUM(total_amount), 0) as total_revenue FROM bookings WHERE status = 'confirmed'");
    $stmt->execute();
    $totalRevenue = $stmt->fetch()['total_revenue'];
    
    // Get revenue by payment method
    $stmt = $pdo->prepare("
        SELECT 
            p.payment_method,
            COALESCE(SUM(b.total_amount), 0) as revenue
        FROM bookings b
        LEFT JOIN payments p ON b.id = p.booking_id
        WHERE b.status = 'confirmed' AND p.payment_status = 'completed'
        GROUP BY p.payment_method
    ");
    $stmt->execute();
    $revenueByMethod = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get recent bookings count (last 7 days)
    $stmt = $pdo->prepare("SELECT COUNT(*) as recent FROM bookings WHERE booking_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
    $stmt->execute();
    $recentBookings = $stmt->fetch()['recent'];
    
    // Get pending bookings count
    $stmt = $pdo->prepare("SELECT COUNT(*) as pending FROM bookings WHERE status = 'pending'");
    $stmt->execute();
    $pendingBookings = $stmt->fetch()['pending'];
    
    // Get active bookings count (confirmed bookings for future shows)
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as active 
        FROM bookings b 
        JOIN shows s ON b.show_id = s.id 
        WHERE b.status = 'confirmed' AND s.show_date >= CURDATE()
    ");
    $stmt->execute();
    $activeBookings = $stmt->fetch()['active'];
    
    // Get total spent (sum of all confirmed bookings)
    $stmt = $pdo->prepare("
        SELECT COALESCE(SUM(b.total_amount), 0) as total_spent 
        FROM bookings b 
        WHERE b.status = 'confirmed'
    ");
    $stmt->execute();
    $totalSpent = $stmt->fetch()['total_spent'];
    
    echo json_encode([
        'success' => true,
        'total_users' => (int)$totalUsers,
        'total_shows' => (int)$totalShows,
        'active_shows' => (int)$activeShows,
        'total_bookings' => (int)$totalBookings,
        'active_bookings' => (int)$activeBookings,
        'total_revenue' => number_format((float)$totalRevenue, 2),
        'total_spent' => number_format((float)$totalSpent, 2),
        'recent_bookings' => (int)$recentBookings,
        'pending_bookings' => (int)$pendingBookings,
        'revenue_by_method' => $revenueByMethod
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
