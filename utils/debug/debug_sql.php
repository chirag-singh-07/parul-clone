<?php
require_once 'config/database.php';
header('Content-Type: text/html');
echo "<h1>Database Debugger</h1>";
try {
    $pdo = getDBConnection();

    function showTableInfo($pdo, $tableName)
    {
        echo "<h3>Table: $tableName</h3>";
        try {
            echo "<h4>Structure:</h4><table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
            $res = $pdo->query("DESCRIBE `$tableName`")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($res as $row) {
                echo "<tr>";
                foreach ($row as $val)
                    echo "<td>$val</td>";
                echo "</tr>";
            }
            echo "</table>";

            echo "<h4>Status:</h4>";
            $status = $pdo->query("SHOW TABLE STATUS LIKE '$tableName'")->fetch(PDO::FETCH_ASSOC);
            echo "Engine: " . $status['Engine'] . " | Collation: " . $status['Collation'] . "<br>";
        } catch (Exception $e) {
            echo "<p style='color:red'>Error showing table $tableName: " . $e->getMessage() . "</p>";
        }
    }

    showTableInfo($pdo, 'users');
    showTableInfo($pdo, 'books');
    showTableInfo($pdo, 'reviews');

    echo "<h3>Attempting to find Mismatches:</h3>";
    // Check if reviews exists
    $check = $pdo->query("SHOW TABLES LIKE 'reviews'")->fetch();
    if ($check) {
        echo "Table 'reviews' exists. Deleting it to start clean... ";
        $pdo->exec("DROP TABLE IF EXISTS reviews");
        echo "Deleted.<br>";
    }

} catch (Exception $e) {
    echo "<h2 style='color:red'>Global Error: " . $e->getMessage() . "</h2>";
}
?>
