<?php
/**
 * Manage User API Endpoint (Block/Delete)
 */

require_once '../../config/config.php';
require_once '../../config/database.php';
require_once '../../includes/session.php';

requireAdmin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$userId = (int) ($data['id'] ?? 0);
$action = $data['action'] ?? '';

if ($userId <= 0 || !in_array($action, ['toggle_status', 'delete'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

try {
    $pdo = getDBConnection();

    // Prevent deleting self or other admins
    $check = $pdo->prepare("SELECT role FROM users WHERE id = ?");
    $check->execute([$userId]);
    $user = $check->fetch();

    if (!$user || $user['role'] === 'admin') {
        echo json_encode(['success' => false, 'message' => 'Cannot modify this user']);
        exit;
    }

    if ($action === 'delete') {
        // Delete user (cascade will handle history/favorites)
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$userId]);
        $message = 'User deleted successfully';
    } else {
        // Toggle active status
        $pdo->prepare("UPDATE users SET is_active = NOT is_active WHERE id = ?")->execute([$userId]);
        $message = 'User status updated';
    }

    echo json_encode(['success' => true, 'message' => $message]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Operation failed']);
}
