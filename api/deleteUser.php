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
    // Check if user is admin
    session_start();
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Access denied. Admin privileges required.']);
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        throw new Exception('Invalid JSON input');
    }

    $userId = $input['user_id'] ?? null;

    if (!$userId) {
        throw new Exception('User ID is required');
    }

    // Prevent admin from deleting themselves
    if ($userId == $_SESSION['user_id']) {
        throw new Exception('You cannot delete your own account');
    }

    $pdo = getDBConnection();

    // Check if user exists
    $stmt = $pdo->prepare("SELECT id, role FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    if (!$user) {
        throw new Exception('User not found');
    }

    // Check if user has any confirmed bookings
    $stmt = $pdo->prepare("SELECT COUNT(*) as booking_count FROM bookings WHERE user_id = ? AND status = 'confirmed'");
    $stmt->execute([$userId]);
    $bookingCount = $stmt->fetch()['booking_count'];

    if ($bookingCount > 0) {
        throw new Exception('Cannot delete user with confirmed bookings. Please cancel their bookings first.');
    }

    // Start transaction
    $pdo->beginTransaction();

    try {
        // Delete pending bookings
        $stmt = $pdo->prepare("DELETE FROM bookings WHERE user_id = ? AND status = 'pending'");
        $stmt->execute([$userId]);

        // Delete user
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$userId]);

        $pdo->commit();

        echo json_encode([
            'success' => true,
            'message' => 'User deleted successfully'
        ]);

    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
