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
	
	// Today's bookings (all statuses)
	$stmt = $pdo->prepare("SELECT COUNT(*) AS cnt FROM bookings WHERE DATE(booking_date) = CURDATE()");
	$stmt->execute();
	$todayBookings = (int)($stmt->fetch(PDO::FETCH_ASSOC)['cnt'] ?? 0);
	
	// Today's revenue (completed payments today)
	$stmt = $pdo->prepare("SELECT COALESCE(SUM(amount), 0) AS rev FROM payments WHERE payment_status = 'completed' AND DATE(payment_date) = CURDATE()");
	$stmt->execute();
	$todayRevenue = (float)($stmt->fetch(PDO::FETCH_ASSOC)['rev'] ?? 0);
	
	// Available shows (active shows today or in future)
	$stmt = $pdo->prepare("SELECT COUNT(*) AS cnt FROM shows WHERE status = 'active' AND show_date >= CURDATE()");
	$stmt->execute();
	$availableShows = (int)($stmt->fetch(PDO::FETCH_ASSOC)['cnt'] ?? 0);
	
	echo json_encode([
		'success' => true,
		'stats' => [
			'today_bookings' => $todayBookings,
			'today_revenue' => number_format($todayRevenue, 2),
			'available_shows' => $availableShows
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
