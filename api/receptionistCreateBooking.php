<?php
require_once '../config/database.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
	exit(0);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	http_response_code(405);
	echo json_encode(['success' => false, 'message' => 'Method not allowed']);
	exit;
}

try {
	ob_start();
	if (session_status() === PHP_SESSION_NONE) {
		session_start();
	}
	if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['receptionist','admin'])) {
		throw new Exception('Receptionist or admin access required');
	}
	$input = json_decode(file_get_contents('php://input'), true);
	if (!$input) {
		throw new Exception('Invalid JSON input');
	}
	$showId = $input['show_id'] ?? null;
	$userId = $input['user_id'] ?? null;
	$selectedSeats = $input['selected_seats'] ?? [];
	$numSeats = $input['num_seats'] ?? null;
	
	if (!$showId || !$userId) {
		throw new Exception('Show ID and User ID are required');
	}
	
	// Handle two scenarios:
	// 1. Specific seats are selected (for seat selection flow)
	// 2. Only number of seats is provided (for walk-in customers)
	if (is_array($selectedSeats) && count($selectedSeats) > 0) {
		// Scenario 1: Specific seats selected
		$selectedSeats = array_values(array_unique($selectedSeats));
		$numSeats = count($selectedSeats);
	} elseif ($numSeats && $numSeats > 0) {
		// Scenario 2: Only number of seats provided (walk-in customers)
		$selectedSeats = []; // Empty array for walk-in customers
	} else {
		throw new Exception('Either selected seats or number of seats is required');
	}
	$pdo = getDBConnection();
	
	// Validate show
	$stmt = $pdo->prepare("SELECT id, title, price, seats_total, seats_booked, status, show_date, show_time FROM shows WHERE id = ? AND status = 'active'");
	$stmt->execute([$showId]);
	$show = $stmt->fetch(PDO::FETCH_ASSOC);
	if (!$show) {
		throw new Exception('Show not available');
	}
	$available = (int)$show['seats_total'] - (int)$show['seats_booked'];
	if ($available < $numSeats) {
		throw new Exception('Insufficient available seats');
	}
	// Only validate specific seats if they are provided
	if (!empty($selectedSeats)) {
		// Ensure selected seats are not already booked (pending or confirmed)
		$chk = $pdo->prepare("SELECT selected_seats FROM bookings WHERE show_id = ? AND status IN ('pending','confirmed') AND selected_seats IS NOT NULL");
		$chk->execute([$showId]);
		$bookedSet = [];
		foreach ($chk->fetchAll(PDO::FETCH_ASSOC) as $row) {
			if (!empty($row['selected_seats'])) {
				$ss = json_decode($row['selected_seats'], true);
				if (is_array($ss)) $bookedSet = array_merge($bookedSet, $ss);
			}
		}
		$bookedSet = array_unique($bookedSet);
		$conflicts = array_intersect($selectedSeats, $bookedSet);
		if (!empty($conflicts)) {
			throw new Exception('Some selected seats are no longer available: '.implode(', ', $conflicts));
		}
	}
	
	$totalAmount = $numSeats * (float)$show['price'];
	
	$pdo->beginTransaction();
	try {
		$stmt = $pdo->prepare("INSERT INTO bookings (user_id, show_id, num_seats, total_amount, selected_seats, booking_date, status) VALUES (?, ?, ?, ?, ?, NOW(), 'pending')");
		$stmt->execute([$userId, $showId, $numSeats, $totalAmount, json_encode($selectedSeats)]);
		$bookingId = $pdo->lastInsertId();
		// increment seats_booked
		$upd = $pdo->prepare("UPDATE shows SET seats_booked = seats_booked + ? WHERE id = ?");
		$upd->execute([$numSeats, $showId]);
		$pdo->commit();
		ob_clean();
		echo json_encode([
			'success' => true,
			'booking_id' => (int)$bookingId,
			'num_seats' => $numSeats,
			'total_amount' => number_format($totalAmount, 2)
		]);
	} catch (Exception $e) {
		$pdo->rollBack();
		throw $e;
	}
} catch (Exception $e) {
	ob_clean();
	http_response_code(400);
	echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
