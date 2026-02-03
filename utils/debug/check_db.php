<?php
require_once 'config/database.php';
try {
    $pdo = getDBConnection();
    echo "Connected successfully\n";
    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables: " . implode(', ', $tables) . "\n";

    $booksCount = $pdo->query('SELECT COUNT(*) FROM books')->fetchColumn();
    echo "Books count: $booksCount\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
