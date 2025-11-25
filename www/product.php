<?php
session_start();
include 'config/database.php';
include 'includes/header.php';

$product_id = $_GET['id'] ?? 1;
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p 
                      LEFT JOIN categories c ON p.category_id = c.id 
                      WHERE p.id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<div class="container product-detail">
    <div class="product-image">
        <img src="images/products/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
    </div>
    <div class="product-info">
        <h1><?php echo $product['name']; ?></h1>
        <p class="category">Category: <?php echo $product['category_name']; ?></p>
        <p class="price">$<?php echo $product['price']; ?></p>
        <p class="description"><?php echo $product['description']; ?></p>
        <p class="stock">In Stock: <?php echo $product['stock']; ?></p>
        
        <form action="cart.php" method="POST">
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
            <input type="hidden" name="action" value="add">
            <label for="quantity">Quantity:</label>
            <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
            <button type="submit" class="btn btn-primary">Add to Cart</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>