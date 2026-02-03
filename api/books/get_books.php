<?php
/**
 * Get Books API Endpoint
 */

require_once '../../config/config.php';
require_once '../../config/database.php';
require_once '../../includes/session.php';
require_once '../../includes/security.php';

ini_set('display_errors', 0);
header('Content-Type: application/json');
ob_start();

try {
    $pdo = getDBConnection();

    // Get query parameters
    $search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
    $category = isset($_GET['category']) ? sanitizeInput($_GET['category']) : '';
    $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
    $limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 12;
    $offset = ($page - 1) * $limit;
    $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

    // Base WHERE clause
    $where = "WHERE 1=1";
    $params = [];

    if (!empty($search)) {
        $where .= " AND (b.title LIKE ? OR b.author_name LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }

    if (!empty($category)) {
        if (is_numeric($category)) {
            $where .= " AND b.category_id = ?";
            $params[] = $category;
        } else {
            $where .= " AND c.name LIKE ?";
            $params[] = "%$category%";
        }
    }

    // Get Total Count
    $countSql = "SELECT COUNT(*) as total FROM books b LEFT JOIN categories c ON b.category_id = c.id $where";
    $totalParams = $params; // Copy params for count query
    $countResult = fetchOne($countSql, $totalParams);
    $totalBooks = isset($countResult['total']) ? (int) $countResult['total'] : 0;
    $totalPages = $limit > 0 ? ceil($totalBooks / $limit) : 0;

    // Get Books
    $sql = "SELECT b.*, c.name as category_name,
            (SELECT COUNT(*) FROM favorites f WHERE f.book_id = b.id AND f.user_id = ?) as is_favorite
            FROM books b 
            LEFT JOIN categories c ON b.category_id = c.id
            $where
            ORDER BY b.id DESC LIMIT $limit OFFSET $offset";

    // Prepend userId to params for the main query subquery
    array_unshift($params, $userId);

    $books = fetchAll($sql, $params);

    // Get all categories for filter
    $categories = fetchAll("SELECT * FROM categories ORDER BY name ASC");

    ob_clean();
    echo json_encode([
        'success' => true,
        'books' => $books,
        'categories' => $categories,
        'pagination' => [
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_items' => $totalBooks
        ]
    ]);

} catch (Throwable $e) {
    ob_clean();
    error_log("Get Books Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
