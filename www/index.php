<?php
session_start();
include 'config/database.php';
include 'includes/header.php';
?>

<div class="container">
    <h1>Welcome to Our Online Store</h1>
    
    <div class="categories-grid">
        <?php
        $stmt = $pdo->query("SELECT * FROM categories");
        while ($category = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "
            <div class='category-card'>
                <img src='images/categories/{$category['image']}' alt='{$category['name']}'>
                <h3>{$category['name']}</h3>
                <p>{$category['description']}</p>
                <a href='category.php?id={$category['id']}' class='btn'>View Products</a>
            </div>";
        }
        ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>