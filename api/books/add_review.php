<?php
/**
 * Add Review API Endpoint
 */

require_once '../../config/config.php';
require_once '../../config/database.php';
require_once '../../includes/session.php';
require_once '../../includes/security.php';

// Only logged in users can review
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please login to submit a review']);
    exit;
}

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get input
$bookId = (int) ($_POST['bookId'] ?? 0);
$rating = (int) ($_POST['rating'] ?? 0);
$comment = sanitizeInput($_POST['comment'] ?? '');
$userId = $_SESSION['user_id'];

if ($bookId <= 0 || $rating < 1 || $rating > 5) {
    echo json_encode(['success' => false, 'message' => 'Invalid input. Please provide a rating between 1 and 5.']);
    exit;
}

try {
    $pdo = getDBConnection();

    // Check if user already reviewed this book
    $stmt = $pdo->prepare("SELECT id FROM reviews WHERE user_id = ? AND book_id = ?");
    $stmt->execute([$userId, $bookId]);

    if ($stmt->fetch()) {
        // Update existing review
        $stmt = $pdo->prepare("UPDATE reviews SET rating = ?, comment = ?, created_at = NOW() WHERE user_id = ? AND book_id = ?");
        $stmt->execute([$rating, $comment, $userId, $bookId]);
        echo json_encode(['success' => true, 'message' => 'Review updated successfully']);
    } else {
        // Add new review
        $stmt = $pdo->prepare("INSERT INTO reviews (user_id, book_id, rating, comment) VALUES (?, ?, ?, ?)");
        $stmt->execute([$userId, $bookId, $rating, $comment]);
        echo json_encode(['success' => true, 'message' => 'Review submitted successfully']);
    }

} catch (Exception $e) {
    error_log("Add Review Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
}
