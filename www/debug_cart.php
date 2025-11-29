<?php
session_start();
echo "<h2>Cart Debug Information</h2>";

echo "<h3>Session Data:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<h3>POST Data (if any):</h3>";
echo "<pre>";
print_r($_POST);
echo "</pre>";

// Test adding a product directly
if (isset($_GET['test_add'])) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    $_SESSION['cart'][1] = 2; // Add product ID 1 with quantity 2
    echo "<p>Added test product to cart</p>";
    print_r($_SESSION);
}

// Test clearing cart
if (isset($_GET['clear'])) {
    $_SESSION['cart'] = [];
    echo "<p>Cart cleared</p>";
}
?>