<?php
require_once 'config/database.php';

$pdo = getDBConnection();
$stmt = $pdo->query('SELECT id, title, cover_image FROM books LIMIT 5');
$rows = $stmt->fetchAll();

echo "Book Cover Image Analysis:\n";
echo str_repeat("=", 50) . "\n";

foreach ($rows as $row) {
    echo "ID: " . $row['id'] . "\n";
    echo "Title: " . $row['title'] . "\n";
    echo "Cover Image: " . ($row['cover_image'] ?? 'NULL') . "\n";
    echo str_repeat("-", 50) . "\n";
}
