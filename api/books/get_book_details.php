<?php
/**
 * Get Book Details API Endpoint
 */

require_once '../../config/config.php';
require_once '../../config/database.php';
require_once '../../includes/session.php';
require_once '../../includes/functions.php';
require_once '../../includes/security.php';

header('Content-Type: application/json');

$bookId = (int) ($_GET['id'] ?? 0);
$userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

if ($bookId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid book ID']);
    exit;
}

try {
    $pdo = getDBConnection();

    // Fetch book basic info
    $stmt = $pdo->prepare("SELECT b.*, c.name as category_name FROM books b LEFT JOIN categories c ON b.category_id = c.id WHERE b.id = ?");
    $stmt->execute([$bookId]);
    $book = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$book) {
        echo json_encode(['success' => false, 'message' => 'Book not found']);
        exit;
    }

    // Check if favorited
    $isFavorite = false;
    if ($userId > 0) {
        $stmt = $pdo->prepare("SELECT id FROM favorites WHERE user_id = ? AND book_id = ?");
        $stmt->execute([$userId, $bookId]);
        $isFavorite = (bool) $stmt->fetch();
    }

    // Fetch Reviews
    $stmt = $pdo->prepare("SELECT r.*, u.full_name, u.profile_picture FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.book_id = ? ORDER BY r.created_at DESC");
    $stmt->execute([$bookId]);
    $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Calculate Rating
    $avgRating = 0;
    if (count($reviews) > 0) {
        $totalRating = array_reduce($reviews, function ($acc, $curr) {
            return $acc + $curr['rating']; }, 0);
        $avgRating = round($totalRating / count($reviews), 1);
    }

    echo json_encode([
        'success' => true,
        'book' => $book,
        'is_favorite' => $isFavorite,
        'avg_rating' => $avgRating,
        'reviews' => $reviews,
        'total_reviews' => count($reviews)
    ]);

} catch (Exception $e) {
    error_log("Get Book Details Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
}
