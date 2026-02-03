<?php
/**
 * Toggle Favorite API Endpoint
 */

require_once '../../config/config.php';
require_once '../../config/database.php';
require_once '../../includes/session.php';

requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$bookId = (int) ($data['book_id'] ?? 0);

if ($bookId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid book ID']);
    exit;
}

try {
    $pdo = getDBConnection();
    $userId = $_SESSION['user_id'];

    // Check if already favorited
    $stmt = $pdo->prepare("SELECT id FROM favorites WHERE user_id = ? AND book_id = ?");
    $stmt->execute([$userId, $bookId]);

    if ($stmt->fetch()) {
        // Remove favorite
        $pdo->prepare("DELETE FROM favorites WHERE user_id = ? AND book_id = ?")->execute([$userId, $bookId]);
        $action = 'removed';
    } else {
        // Add favorite
        $pdo->prepare("INSERT INTO favorites (user_id, book_id) VALUES (?, ?)")->execute([$userId, $bookId]);
        $action = 'added';
    }

    echo json_encode(['success' => true, 'action' => $action]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Operation failed']);
}
