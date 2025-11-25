<?php
session_start();
include 'config/database.php';
include 'includes/auth.php';

// Require admin authentication
requireAdminAuth();

$order_id = $_GET['id'] ?? 0;

// Get order details using our function
$order = getOrderDetails($pdo, $order_id);

if (!$order) {
    die("Order not found.");
}

include 'includes/header.php';
?>

<div class="container">
    <h1>Order Details #<?php echo $order['id']; ?></h1>
    <a href="admin.php" class="btn">← Back to Orders</a>
    
    <div class="order-info" style="margin: 20px 0; padding: 20px; border: 1px solid #ddd; border-radius: 5px;">
        <h2>Customer Information</h2>
        <?php if ($order['user_id']): ?>
            <p><strong>Name:</strong> <?php echo $order['full_name']; ?></p>
            <p><strong>Email:</strong> <?php echo $order['user_email']; ?></p>
            <p><strong>Address:</strong> <?php echo nl2br($order['user_address']); ?></p>
            <p><strong>Type:</strong> Registered User</p>
        <?php else: ?>
            <p><strong>Email:</strong> <?php echo $order['guest_email']; ?></p>
            <p><strong>Address:</strong> <?php echo nl2br($order['guest_address']); ?></p>
            <p><strong>Type:</strong> Guest</p>
        <?php endif; ?>
        
        <p><strong>Order Date:</strong> <?php echo date('F j, Y g:i A', strtotime($order['order_date'])); ?></p>
        <p><strong>Status:</strong> <?php echo ucfirst($order['status']); ?></p>
    </div>
    
    <div class="order-items">
        <h2>Order Items</h2>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($order['items'] as $item): ?>
                    <tr>
                        <td>
                            <?php echo $item['name']; ?>
                        </td>
                        <td><?php echo formatPrice($item['price']); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" style="text-align: right;"><strong>Total:</strong></td>
                    <td><strong><?php echo formatPrice($order['total']); ?></strong></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>