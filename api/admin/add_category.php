<?php
/**
 * Add Category API Endpoint
 */

require_once '../../config/config.php';
require_once '../../config/database.php';
require_once '../../includes/session.php';
require_once '../../includes/security.php';

requireAdmin();

ini_set('display_errors', 0);
header('Content-Type: application/json');
ob_start();

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Method not allowed', 405);
    }

    $name = sanitizeInput($_POST['name'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');

    if (empty($name)) {
        throw new Exception('Category name is required');
    }

    $pdo = getDBConnection();

    // Check duplicate
    $stmt = $pdo->prepare("SELECT id FROM categories WHERE name = ?");
    $stmt->execute([$name]);
    if ($stmt->fetch()) {
        throw new Exception('Category already exists');
    }

    $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
    $stmt->execute([$name, $description]);

    ob_clean();
    echo json_encode(['success' => true, 'message' => 'Category added successfully']);

} catch (Throwable $e) {
    ob_clean();
    if ($e->getCode() === 405)
        http_response_code(405);
    error_log("Add Category Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
