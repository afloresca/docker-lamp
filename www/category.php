<?php
session_start();
include 'config/database.php';
include 'includes/header.php';

$category_id = $_GET['id'] ?? 1;
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$category_id]);
$category = $stmt->fetch(PDO::FETCH_ASSOC);

$products_stmt = $pdo->prepare("SELECT * FROM products WHERE category_id = ?");
$products_stmt->execute([$category_id]);
?>

<div class="container">
    <h1><?php echo $category['name']; ?></h1>
    <p><?php echo $category['description']; ?></p>
    
    <div class="products-grid">
        <?php while ($product = $products_stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <div class="product-card">
                <img src="images/products/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                <h3><?php echo $product['name']; ?></h3>
                <p class="price"><?php echo $product['price']; ?>€</p>
                <a href="product.php?id=<?php echo $product['id']; ?>" class="btn">View Details</a>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>