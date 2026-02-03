<?php
require_once 'config/database.php';
try {
    $pdo = getDBConnection();
    $sql = file_get_contents('add_reviews_table.sql');
    $pdo->exec($sql);
    echo "Reviews table created successfully\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
