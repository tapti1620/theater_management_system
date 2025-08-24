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
	
	$stmt = $pdo->prepare("SELECT 
		b.id,
		b.booking_date,
		b.num_seats,
		b.total_amount,
		b.status,
		b.show_id,
		s.title AS show_title,
		u.username AS customer_name
	FROM bookings b
	JOIN shows s ON b.show_id = s.id
	JOIN users u ON b.user_id = u.id
	ORDER BY b.booking_date DESC
	LIMIT 10");
	$stmt->execute();
	$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
	
	echo json_encode([
		'success' => true,
		'bookings' => $rows,
		'count' => count($rows)
	]);
} catch (Exception $e) {
	http_response_code(400);
	echo json_encode([
		'success' => false,
		'message' => $e->getMessage()
	]);
}
?>
