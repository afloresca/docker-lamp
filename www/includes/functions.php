<?php
/**
 * Utility functions for the e-commerce store
 */

/**
 * Get product by ID
 */
function getProductById($pdo, $product_id) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Get category by ID
 */
function getCategoryById($pdo, $category_id) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$category_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Get all categories
 */
function getAllCategories($pdo) {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Get products by category
 */
function getProductsByCategory($pdo, $category_id) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE category_id = ? ORDER BY name");
    $stmt->execute([$category_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Calculate cart total
 */
function calculateCartTotal($pdo, $cart) {
    $total = 0;
    if (!empty($cart)) {
        $placeholders = str_repeat('?,', count($cart) - 1) . '?';
        $stmt = $pdo->prepare("SELECT id, price FROM products WHERE id IN ($placeholders)");
        $stmt->execute(array_keys($cart));
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($products as $product) {
            $total += $product['price'] * $cart[$product['id']];
        }
    }
    return $total;
}

/**
 * Get cart items with details
 */
function getCartItems($pdo, $cart) {
    $items = [];
    if (!empty($cart)) {
        $placeholders = str_repeat('?,', count($cart) - 1) . '?';
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
        $stmt->execute(array_keys($cart));
        
        while ($product = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $items[] = [
                'product' => $product,
                'quantity' => $cart[$product['id']],
                'subtotal' => $product['price'] * $cart[$product['id']]
            ];
        }
    }
    return $items;
}

/**
 * Format price with currency
 */
function formatPrice($price) {
    return number_format($price, 2) . ' €';
}

/**
 * Get cart item count
 */
function getCartItemCount() {
    if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        return array_sum($_SESSION['cart']);
    }
    return 0;
}

/**
 * Add product to cart
 */
function addToCart($product_id, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

/**
 * Remove product from cart
 */
function removeFromCart($product_id) {
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
}

/**
 * Update cart quantity
 */
function updateCartQuantity($product_id, $quantity) {
    if (isset($_SESSION['cart'][$product_id])) {
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$product_id]);
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
    }
}

/**
 * Clear cart
 */
function clearCart() {
    $_SESSION['cart'] = [];
}

/**
 * Validate email format
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Get order details by ID
 */
function getOrderDetails($pdo, $order_id) {
    // Get order info
    $stmt = $pdo->prepare("
        SELECT o.*, u.full_name, u.email as user_email, u.address as user_address 
        FROM orders o 
        LEFT JOIN users u ON o.user_id = u.id 
        WHERE o.id = ?
    ");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$order) {
        return null;
    }
    
    // Get order items
    $items_stmt = $pdo->prepare("
        SELECT oi.*, p.name, p.image 
        FROM order_items oi 
        JOIN products p ON oi.product_id = p.id 
        WHERE oi.order_id = ?
    ");
    $items_stmt->execute([$order_id]);
    $order['items'] = $items_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return $order;
}

/**
 * Check if user is admin
 */
function isAdmin() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/**
 * Sanitize input data
 */
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

/**
 * Redirect to URL
 */
function redirect($url) {
    header("Location: $url");
    exit;
}
?>