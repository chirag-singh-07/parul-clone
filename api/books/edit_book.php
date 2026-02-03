<?php
/**
 * Edit Book API Endpoint
 */

require_once '../../config/config.php';
require_once '../../config/database.php';
require_once '../../includes/session.php';
require_once '../../includes/functions.php';
require_once '../../includes/security.php';

requireAdmin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
$title = sanitizeInput($_POST['title'] ?? '');
$author = sanitizeInput($_POST['author'] ?? '');
$category_id = (int) ($_POST['category'] ?? 0);
$link = sanitizeInput($_POST['link'] ?? '');
$cover_url = sanitizeInput($_POST['cover_url'] ?? '');
$is_downloadable = isset($_POST['is_downloadable']) ? 1 : 0;

if ($id <= 0 || empty($title) || empty($author) || empty($category_id)) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

try {
    $pdo = getDBConnection();

    // Check if book exists
    $stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
    $stmt->execute([$id]);
    $book = $stmt->fetch();

    if (!$book) {
        echo json_encode(['success' => false, 'message' => 'Book not found']);
        exit;
    }

    // Handle updates
    $sql = "UPDATE books SET title = ?, author_name = ?, category_id = ?, cover_image = ?, is_downloadable = ?";
    $params = [$title, $author, $category_id, $cover_url, $is_downloadable];

    // Only update external link if type is 'link'
    if ($book['file_type'] === 'link') {
        $sql .= ", external_link = ?";
        $params[] = $link;
    }

    $sql .= " WHERE id = ?";
    $params[] = $id;

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    echo json_encode(['success' => true, 'message' => 'Resource updated successfully']);

} catch (Exception $e) {
    error_log("Edit Book Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
}
