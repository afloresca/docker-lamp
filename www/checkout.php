<?php
session_start();
include 'config/database.php';
include 'includes/header.php';

if (empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit;
}

// Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $product_id => $quantity) {
    $stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    $total += $product['price'] * $quantity;
}
?>

<div class="container">
    <h1>Checkout</h1>
    
    <div class="checkout-options">
        <h2>Choose Checkout Method</h2>
        <div class="option-buttons">
            <button onclick="showGuestForm()" class="btn">Guest Checkout</button>
            <button onclick="showUserForm()" class="btn">Registered User</button>
        </div>
    </div>

    <!-- Guest Checkout Form -->
    <form id="guestForm" action="process_order.php" method="POST" style="display: none;">
        <h3>Guest Checkout</h3>
        <input type="hidden" name="checkout_type" value="guest">
        
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="guest_email" required>
        </div>
        
        <div class="form-group">
            <label>Shipping Address:</label>
            <textarea name="guest_address" required></textarea>
        </div>
        
        <div class="order-summary">
            <h4>Order Summary</h4>
            <p><strong>Total: $<?php echo $total; ?></strong></p>
        </div>
        
        <button type="submit" class="btn btn-primary">Place Order</button>
    </form>

    <!-- Registered User Form -->
    <form id="userForm" action="process_order.php" method="POST" style="display: none;">
        <h3>Registered User Checkout</h3>
        <input type="hidden" name="checkout_type" value="registered">
        
        <div class="form-group">
            <label>Full Name:</label>
            <input type="text" name="full_name" required>
        </div>
        
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>
        
        <div class="form-group">
            <label>Password:</label>
            <input type="password" name="password" required>
        </div>
        
        <div class="form-group">
            <label>Shipping Address:</label>
            <textarea name="address" required></textarea>
        </div>
        
        <div class="order-summary">
            <h4>Order Summary</h4>
            <p><strong>Total: $<?php echo $total; ?></strong></p>
        </div>
        
        <button type="submit" class="btn btn-primary">Place Order</button>
    </form>
</div>

<script>
function showGuestForm() {
    document.getElementById('guestForm').style.display = 'block';
    document.getElementById('userForm').style.display = 'none';
}

function showUserForm() {
    document.getElementById('guestForm').style.display = 'none';
    document.getElementById('userForm').style.display = 'block';
}
</script>

<?php include 'includes/footer.php'; ?>