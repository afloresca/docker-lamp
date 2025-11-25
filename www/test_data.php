<?php
require_once 'config/database.php';
echo "<h2>Database Data Test</h2>";

// Test categories
$stmt = $pdo->query("SELECT COUNT(*) as count FROM categories");
$cat_count = $stmt->fetch(PDO::FETCH_ASSOC);
echo "Categories in database: " . $cat_count['count'] . "<br>";

// Test products
$stmt = $pdo->query("SELECT COUNT(*) as count FROM products");
$prod_count = $stmt->fetch(PDO::FETCH_ASSOC);
echo "Products in database: " . $prod_count['count'] . "<br>";

// Show categories
$stmt = $pdo->query("SELECT * FROM categories");
echo "<h3>Categories:</h3>";
while ($category = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "ID: " . $category['id'] . " - " . $category['name'] . "<br>";
}

// Show products
$stmt = $pdo->query("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id");
echo "<h3>Products:</h3>";
while ($product = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "ID: " . $product['id'] . " - " . $product['name'] . " ($" . $product['price'] . ") - Category: " . $product['category_name'] . "<br>";
}
?>