<?php
require_once '../config/database.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
	exit(0);
}

try {
	session_start();
	if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['receptionist', 'admin'])) {
		http_response_code(403);
		echo json_encode(['success' => false, 'message' => 'Access denied']);
		exit;
	}
	
	$q = trim($_GET['q'] ?? '');
	if ($q === '') {
		echo json_encode(['success' => true, 'users' => []]);
		exit;
	}
	
	$pdo = getDBConnection();
	$stmt = $pdo->prepare("SELECT id, username, full_name, email FROM users WHERE username LIKE ? OR full_name LIKE ? OR email LIKE ? ORDER BY username LIMIT 10");
	$like = "%$q%";
	$stmt->execute([$like, $like, $like]);
	$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
	
	echo json_encode(['success' => true, 'users' => $rows]);
} catch (Exception $e) {
	http_response_code(400);
	echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
