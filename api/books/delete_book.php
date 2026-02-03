<?php
/**
 * Delete Book API Endpoint
 */

require_once '../../config/config.php';
require_once '../../config/database.php';
require_once '../../includes/session.php';
require_once '../../includes/functions.php';

requireAdmin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$id = (int) ($data['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid ID']);
    exit;
}

try {
    $pdo = getDBConnection();

    // Get file info to delete physical file
    $stmt = $pdo->prepare("SELECT file_path, file_type FROM books WHERE id = ?");
    $stmt->execute([$id]);
    $book = $stmt->fetch();

    if ($book && $book['file_type'] === 'pdf' && $book['file_path']) {
        $filePath = BOOK_UPLOAD_DIR . $book['file_path'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    // Delete record
    $stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
    $stmt->execute([$id]);

    echo json_encode(['success' => true, 'message' => 'Resource deleted successfully']);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Failed to delete resource']);
}
