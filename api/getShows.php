<?php
require_once '../config/database.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

try {
    $pdo = getDBConnection();
    
    // Get filter parameters
    $search = $_GET['search'] ?? '';
    $genre = $_GET['genre'] ?? '';
    $date = $_GET['date'] ?? '';
    $priceMin = $_GET['price_min'] ?? '';
    $priceMax = $_GET['price_max'] ?? '';
    
    // Build the query
    $sql = "SELECT 
                s.*,
                (s.seats_total - s.seats_booked) as seats_available
            FROM shows s 
            WHERE s.status = 'active'";
    
    $params = [];
    
    // Add search filter
    if (!empty($search)) {
        $sql .= " AND (s.title LIKE ? OR s.description LIKE ?)";
        $searchTerm = "%$search%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }
    
    // Add genre filter
    if (!empty($genre)) {
        $sql .= " AND s.genre = ?";
        $params[] = $genre;
    }
    
    // Add date filter
    if (!empty($date)) {
        $sql .= " AND s.show_date = ?";
        $params[] = $date;
    }
    
    // Add price filters
    if (!empty($priceMin)) {
        $sql .= " AND s.price >= ?";
        $params[] = $priceMin;
    }
    
    if (!empty($priceMax) && $priceMax !== '+') {
        $sql .= " AND s.price <= ?";
        $params[] = $priceMax;
    }
    
    // Order by show date and time
    $sql .= " ORDER BY s.show_date ASC, s.show_time ASC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $shows = $stmt->fetchAll();
    
    // Format the response
    $formattedShows = array_map(function($show) {
        return [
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
            'image_url' => $show['image_url'] ?? null,
            'status' => $show['status']
        ];
    }, $shows);
    
    echo json_encode([
        'success' => true,
        'shows' => $formattedShows,
        'count' => count($formattedShows)
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
