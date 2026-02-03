<?php
/**
 * Export Data API
 */

require_once '../../config/config.php';
require_once '../../config/database.php';
require_once '../../includes/session.php';
require_once '../../includes/functions.php';

requireAdmin();

$type = $_GET['type'] ?? 'books';
$filename = $type . '_export_' . date('Y-m-d') . '.csv';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');
$pdo = getDBConnection();

if ($type === 'books') {
    fputcsv($output, ['ID', 'Title', 'Author', 'Category', 'Type', 'Views', 'Created At']);
    $sql = "SELECT b.id, b.title, b.author_name, c.name, b.file_type, b.views_count, b.created_at 
            FROM books b LEFT JOIN categories c ON b.category_id = c.id";
    $stmt = $pdo->query($sql);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($output, $row);
    }
} elseif ($type === 'users') {
    fputcsv($output, ['ID', 'Name', 'Email', 'Role', 'Status', 'Joined At']);
    $sql = "SELECT id, full_name, email, role, is_active, created_at FROM users WHERE role = 'student'";
    $stmt = $pdo->query($sql);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $row['is_active'] = $row['is_active'] ? 'Active' : 'Blocked';
        fputcsv($output, $row);
    }
} else {
    echo "Invalid type";
}

fclose($output);
exit;
