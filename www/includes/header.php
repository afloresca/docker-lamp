<?php
// Include necessary files
include 'config/database.php';
include 'functions.php';
include 'auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>On Your Feet Store</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">
                <a href="index.php" style="color: white; text-decoration: none;">On Your Feet Store</a>
            </div>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="cart.php">Cart 
                    <?php 
                    $cart_count = getCartItemCount();
                    if ($cart_count > 0) {
                        echo '<span class="cart-count">' . $cart_count . '</span>';
                    }
                    ?>
                </a></li>
                <?php if (isAdminLoggedIn()): ?>
                    <li><a href="admin.php">Admin Panel</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="admin.php">Admin</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
    <main>