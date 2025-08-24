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
    
    // Validate required fields
    $requiredFields = ['show_id', 'title', 'genre', 'description', 'show_date', 'show_time', 'duration', 'price', 'seats_total', 'status'];
    
    foreach ($requiredFields as $field) {
        if (!isset($input[$field]) || empty(trim($input[$field]))) {
            throw new Exception("Field '$field' is required");
        }
    }
    
    // Sanitize and validate input
    $showId = intval($input['show_id']);
    $title = trim($input['title']);
    $genre = trim($input['genre']);
    $description = trim($input['description']);
    $show_date = trim($input['show_date']);
    $show_time = trim($input['show_time']);
    $duration = intval($input['duration']);
    $price = floatval($input['price']);
    $seats_total = intval($input['seats_total']);
    $status = trim($input['status']);
    $director = isset($input['director']) ? trim($input['director']) : '';
    $cast = isset($input['cast']) ? trim($input['cast']) : '';
    
    // Validate data
    if ($showId <= 0) {
        throw new Exception('Valid show ID is required');
    }
    
    if (strlen($title) < 3 || strlen($title) > 255) {
        throw new Exception('Title must be between 3 and 255 characters');
    }
    
    if (strlen($description) < 10 || strlen($description) > 1000) {
        throw new Exception('Description must be between 10 and 1000 characters');
    }
    
    if ($duration < 30 || $duration > 300) {
        throw new Exception('Duration must be between 30 and 300 minutes');
    }
    
    if ($price <= 0 || $price > 500) {
        throw new Exception('Price must be between $0.01 and $500');
    }
    
    if ($seats_total < 10 || $seats_total > 1000) {
        throw new Exception('Total seats must be between 10 and 1000');
    }
    
    // Validate date
    $showDateTime = new DateTime($show_date . ' ' . $show_time);
    $currentDateTime = new DateTime();
    
    if ($showDateTime <= $currentDateTime) {
        throw new Exception('Show date and time must be in the future');
    }
    
    // Validate status
    $validStatuses = ['active', 'inactive', 'sold_out'];
    if (!in_array($status, $validStatuses)) {
        throw new Exception('Invalid status value');
    }
    
    $pdo = getDBConnection();
    
    // Check if show exists
    $stmt = $pdo->prepare("SELECT id, title, show_date, show_time FROM shows WHERE id = ?");
    $stmt->execute([$showId]);
    $existingShow = $stmt->fetch();
    
    if (!$existingShow) {
        throw new Exception('Show not found');
    }
    
    // Check if show has bookings and validate seat changes
    $stmt = $pdo->prepare("SELECT COUNT(*) as booking_count, SUM(num_seats) as total_booked_seats FROM bookings WHERE show_id = ? AND status IN ('confirmed', 'pending')");
    $stmt->execute([$showId]);
    $bookingInfo = $stmt->fetch();
    $bookingCount = $bookingInfo['booking_count'];
    $totalBookedSeats = $bookingInfo['total_booked_seats'] ?? 0;
    
    // If show has bookings, ensure we don't reduce total seats below booked seats
    if ($bookingCount > 0 && $seats_total < $totalBookedSeats) {
        throw new Exception("Cannot reduce total seats below {$totalBookedSeats} (currently booked seats)");
    }
    
    // Check if show with same title and date already exists (excluding current show)
    $stmt = $pdo->prepare("SELECT id FROM shows WHERE title = ? AND show_date = ? AND show_time = ? AND id != ?");
    $stmt->execute([$title, $show_date, $show_time, $showId]);
    
    if ($stmt->rowCount() > 0) {
        throw new Exception('A show with the same title, date, and time already exists');
    }
    
    // Update the show
    $stmt = $pdo->prepare("
        UPDATE shows SET 
            title = ?, genre = ?, description = ?, show_date = ?, show_time = ?, 
            duration = ?, price = ?, seats_total = ?, 
            status = ?, director = ?, cast = ?
        WHERE id = ?
    ");
    
    $stmt->execute([
        $title, $genre, $description, $show_date, $show_time, $duration,
        $price, $seats_total, $status,
        $director, $cast, $showId
    ]);
    
    if ($stmt->rowCount() === 0) {
        throw new Exception('No changes made to the show');
    }
    
    // Clean any output buffer
    ob_clean();
    
    // Return success response
    echo json_encode([
        'success' => true,
        'message' => 'Show updated successfully',
        'show' => [
            'id' => $showId,
            'title' => $title,
            'genre' => $genre,
            'show_date' => $show_date,
            'show_time' => $show_time,
            'duration' => $duration,
            'price' => $price,
            'seats_total' => $seats_total,
            'status' => $status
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
