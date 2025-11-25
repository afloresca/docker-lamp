<?php
require_once 'config/database.php';

echo "<h2>Database Connection Test</h2>";

try {
    // Test connection
    $stmt = $pdo->query("SELECT DATABASE() as db");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<span style='color: green;'>✓ Connected to database: " . $result['db'] . "</span><br>";
    
    // Test tables
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables found: " . count($tables) . "<br>";
    
    foreach ($tables as $table) {
        echo "- $table<br>";
    }
    
} catch (PDOException $e) {
    echo "<span style='color: red;'>✗ Error: " . $e->getMessage() . "</span><br>";
}
?>