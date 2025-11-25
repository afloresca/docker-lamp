<?php
echo "<h2>MySQL Connection Test</h2>";

// Test different connection methods
$methods = [
    ['type' => 'TCP with port', 'dsn' => "mysql:host=localhost;port=3306;dbname=ecomdb"],
    ['type' => 'TCP without port', 'dsn' => "mysql:host=localhost;dbname=ecomdb"],
    ['type' => 'Socket MAMP', 'dsn' => "mysql:unix_socket=/Applications/MAMP/tmp/mysql/mysql.sock;dbname=ecomdb"],
    ['type' => 'Socket standard', 'dsn' => "mysql:unix_socket=/var/run/mysqld/mysqld.sock;dbname=ecomdb"]
];

$username = 'admin';
$password = 'uoc2025';

foreach ($methods as $method) {
    echo "<h3>Testing: {$method['type']}</h3>";
    try {
        $pdo = new PDO($method['dsn'], $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "<span style='color: green;'>✓ SUCCESS: Connected using {$method['type']}</span><br>";
        
        // Test query
        $stmt = $pdo->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        echo "Tables found: " . count($tables) . "<br>";
        break;
        
    } catch(PDOException $e) {
        echo "<span style='color: red;'>✗ FAILED: {$e->getMessage()}</span><br>";
    }
}

// Check if MySQL is running
echo "<h3>System Check</h3>";
echo "PHP Version: " . phpversion() . "<br>";

// Check if we can connect to MySQL port
$mysql_port = @fsockopen('localhost', 3306, $errno, $errstr, 5);
if ($mysql_port) {
    echo "MySQL port 3306: <span style='color: green;'>✓ Open</span><br>";
    fclose($mysql_port);
} else {
    echo "MySQL port 3306: <span style='color: red;'>✗ Closed or not responding</span><br>";
}

// Check PDO MySQL driver
if (in_array('mysql', PDO::getAvailableDrivers())) {
    echo "PDO MySQL driver: <span style='color: green;'>✓ Installed</span><br>";
} else {
    echo "PDO MySQL driver: <span style='color: red;'>✗ Not installed</span><br>";
}
?>