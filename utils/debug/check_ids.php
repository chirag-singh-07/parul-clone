<?php
require_once 'config/database.php';
header('Content-Type: text/html');
try {
    $pdo = getDBConnection();
    echo "<h1>Books Data</h1>";
    $books = $pdo->query("SELECT id, title FROM books LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
    if (empty($books)) {
        echo "No books found.";
    } else {
        echo "<table border='1'><tr><th>ID</th><th>Title</th></tr>";
        foreach ($books as $b) {
            echo "<tr><td>" . ($b['id'] ?? 'NULL') . "</td><td>" . $b['title'] . "</td></tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>