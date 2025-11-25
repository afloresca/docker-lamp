<?php
// Database setup script
$host = 'localhost:3306';
$username = 'admin';
$password = 'uoc2025';

try {
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS ecomdb");
    $pdo->exec("USE ecomdb");
    
    // Read and execute SQL file
    $sql = file_get_contents('ecomdb.sql');
    $pdo->exec($sql);
    
    echo "Database setup successfully!";
} catch(PDOException $e) {
    die("Database setup failed: " . $e->getMessage());
}
?>