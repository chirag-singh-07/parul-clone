<?php
/**
 * Add Book API Endpoint
 */

require_once '../../config/config.php';
require_once '../../config/database.php';
require_once '../../includes/session.php';
require_once '../../includes/functions.php';
require_once '../../includes/security.php';

// Only admins can add books
requireAdmin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$title = sanitizeInput($_POST['title'] ?? '');
$author = sanitizeInput($_POST['author'] ?? '');
$category_id = (int) ($_POST['category'] ?? 0);
$type = sanitizeInput($_POST['type'] ?? 'link');
$link = sanitizeInput($_POST['link'] ?? '');
$cover_url = sanitizeInput($_POST['cover_url'] ?? '');
$is_downloadable = isset($_POST['is_downloadable']) ? 1 : 0;

if (empty($title) || empty($author) || empty($category_id)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
    exit;
}

$file_path = null;
$cover_image = $cover_url;

// Handle File Upload
if ($type === 'file') {
    if (!isset($_FILES['file'])) {
        echo json_encode(['success' => false, 'message' => 'Please select a file to upload']);
        exit;
    }

    $upload = uploadFile($_FILES['file'], BOOK_UPLOAD_DIR, ALLOWED_EXTENSIONS);
    if (!$upload['success']) {
        echo json_encode(['success' => false, 'message' => $upload['message']]);
        exit;
    }

    $file_path = $upload['filename'];
}

// Handle Cover Upload (if provided)
if (isset($_FILES['cover']) && $_FILES['cover']['error'] === UPLOAD_ERR_OK) {
    // If user uploaded a cover file instead of URL
    $uploadCover = uploadFile($_FILES['cover'], COVER_UPLOAD_DIR, ALLOWED_IMAGE_EXTENSIONS);
    if ($uploadCover['success']) {
        $cover_image = BASE_URL . 'uploads/covers/' . $uploadCover['filename'];
    }
}

try {
    $pdo = getDBConnection();

    $sql = "INSERT INTO books (title, author_name, category_id, file_type, file_path, external_link, cover_image, is_downloadable) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $title,
        $author,
        $category_id,
        $type === 'file' ? 'pdf' : 'link',
        $file_path,
        $type === 'link' ? $link : null,
        $cover_image,
        $is_downloadable
    ]);

    echo json_encode(['success' => true, 'message' => 'Resource added successfully']);

} catch (Exception $e) {
    error_log("Add Book Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
}
