<?php
session_start();
include 'config/database.php';
include 'includes/auth.php';

// Require admin authentication
requireAdminAuth();

include 'includes/header.php';

// Get orders
$orders_stmt = $pdo->query("
    SELECT o.*, u.full_name, u.email as user_email 
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    ORDER BY o.order_date DESC
");
?>

<div class="container">
    <h1>Orders Administration</h1>
    <p>Welcome, <?php echo $_SESSION['admin_username'] ?? 'Admin'; ?>!</p>
    
    <table class="orders-table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Type</th>
                <th>Total</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($order = $orders_stmt->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td>#<?php echo $order['id']; ?></td>
                    <td>
                        <?php 
                        if ($order['user_id']) {
                            echo $order['full_name'] . " (" . $order['user_email'] . ")";
                        } else {
                            echo "Guest (" . $order['guest_email'] . ")";
                        }
                        ?>
                    </td>
                    <td><?php echo $order['user_id'] ? 'Registered' : 'Guest'; ?></td>
                    <td><?php echo formatPrice($order['total']); ?></td>
                    <td><?php echo date('M j, Y g:i A', strtotime($order['order_date'])); ?></td>
                    <td>
                        <span class="status-<?php echo $order['status']; ?>">
                            <?php echo ucfirst($order['status']); ?>
                        </span>
                    </td>
                    <td>
                        <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn">View Details</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    
    <?php if ($orders_stmt->rowCount() == 0): ?>
        <p>No orders found.</p>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>