<?php
session_start();
include 'config/database.php';

if (empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit;
}

try {
    $pdo->beginTransaction();
    
    // Calculate total
    $total = 0;
    $cart_items = [];
    
    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($product) {
            $subtotal = $product['price'] * $quantity;
            $total += $subtotal;
            $cart_items[] = [
                'product' => $product,
                'quantity' => $quantity
            ];
        }
    }
    
    // Process based on checkout type
    if ($_POST['checkout_type'] == 'guest') {
        // Insert order for guest
        $stmt = $pdo->prepare("INSERT INTO orders (guest_email, guest_address, total) VALUES (?, ?, ?)");
        $stmt->execute([
            $_POST['guest_email'],
            $_POST['guest_address'],
            $total
        ]);
        $order_id = $pdo->lastInsertId();
        
    } else { // registered user
        // Check if user exists, if not create
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$_POST['email']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            // Create new user
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, address) VALUES (?, ?, ?, ?)");
            $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmt->execute([
                $_POST['full_name'],
                $_POST['email'],
                $hashed_password,
                $_POST['address']
            ]);
            $user_id = $pdo->lastInsertId();
        } else {
            $user_id = $user['id'];
        }
        
        // Insert order
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total) VALUES (?, ?)");
        $stmt->execute([$user_id, $total]);
        $order_id = $pdo->lastInsertId();
    }
    
    // Insert order items
    foreach ($cart_items as $item) {
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $order_id,
            $item['product']['id'],
            $item['quantity'],
            $item['product']['price']
        ]);
        
        // Update stock
        $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
        $stmt->execute([$item['quantity'], $item['product']['id']]);
    }
    
    $pdo->commit();
    
    // Clear cart
    $_SESSION['cart'] = [];
    
    // Show success page
    include 'includes/header.php';
    echo "
    <div class='container'>
        <h1>Order Confirmed!</h1>
        <p>Thank you for your purchase. Your order ID is: <strong>#$order_id</strong></p>
        <p>Total amount: <strong>$$total</strong></p>
        <a href='index.php' class='btn'>Continue Shopping</a>
    </div>";
    include 'includes/footer.php';
    
} catch (Exception $e) {
    $pdo->rollBack();
    echo "Error processing order: " . $e->getMessage();
}
?>