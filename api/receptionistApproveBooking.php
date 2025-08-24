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
	
	if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['receptionist', 'admin'])) {
		throw new Exception('Receptionist or admin access required');
	}
	
	$input = json_decode(file_get_contents('php://input'), true);
	if (!$input) {
		throw new Exception('Invalid JSON input');
	}
	
	$bookingId = $input['booking_id'] ?? null;
	$paymentMethod = $input['payment_method'] ?? 'cash';
	$transactionId = isset($input['transaction_id']) ? trim((string)$input['transaction_id']) : '';
	$referenceNumber = isset($input['reference_number']) ? trim((string)$input['reference_number']) : null;
	$notes = $input['notes'] ?? 'Approved by receptionist';
	
	$validMethods = ['cash', 'bkash', 'nagad', 'bank'];
	if (!$bookingId || !in_array($paymentMethod, $validMethods, true)) {
		throw new Exception('Booking ID and valid payment method are required');
	}
	
	$pdo = getDBConnection();

	// Ensure a unique, non-empty transaction ID if one wasn't provided
	if ($transactionId === '' || $transactionId === null) {
		$transactionId = 'RCPT' . date('YmdHis') . random_int(1000, 9999);
	}
	
	// Get booking details
	$stmt = $pdo->prepare("SELECT b.*, s.title AS show_title FROM bookings b JOIN shows s ON b.show_id = s.id WHERE b.id = ?");
	$stmt->execute([$bookingId]);
	$booking = $stmt->fetch(PDO::FETCH_ASSOC);
	
	if (!$booking) {
		throw new Exception('Booking not found');
	}
	if ($booking['status'] !== 'pending') {
		throw new Exception('Only pending bookings can be approved');
	}
	
	$pdo->beginTransaction();
	try {
		// Create payment record
		$stmt = $pdo->prepare("INSERT INTO payments (booking_id, payment_method, transaction_id, amount, reference_number, notes, payment_status) VALUES (?, ?, ?, ?, ?, ?, 'completed')");
		$stmt->execute([
			$bookingId,
			$paymentMethod,
			$transactionId,
			$booking['total_amount'],
			$referenceNumber,
			$notes
		]);
		
		// Mark booking as confirmed
		$stmt = $pdo->prepare("UPDATE bookings SET status = 'confirmed' WHERE id = ?");
		$stmt->execute([$bookingId]);
		
		$pdo->commit();
		ob_clean();
		echo json_encode([
			'success' => true,
			'message' => 'Booking approved and payment recorded',
			'booking_id' => (int)$bookingId,
			'payment_method' => $paymentMethod,
			'amount' => (float)$booking['total_amount']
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
