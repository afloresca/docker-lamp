<?php
/**
 * Authentication and authorization functions
 */

/**
 * Check if admin is logged in
 * If not, show login form
 */
function requireAdminAuth() {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        // Check if login form was submitted
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username']) && isset($_POST['password'])) {
            $username = sanitizeInput($_POST['username']);
            $password = sanitizeInput($_POST['password']);
            
            if (verifyAdminCredentials($username, $password)) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $username;
                return; // Authentication successful
            } else {
                $error = "Invalid username or password";
            }
        }
        
        // Show login form
        showAdminLoginForm($error ?? '');
        exit;
    }
}

/**
 * Verify admin credentials
 */
function verifyAdminCredentials($username, $password) {
    global $pdo;
    
    // For simplicity, we're using hardcoded credentials
    // In a real application, you would verify against the database
    $valid_username = 'admin';
    $valid_password = 'admin123'; // In production, this should be hashed
    
    return $username === $valid_username && $password === $valid_password;
}

/**
 * Display admin login form
 */
function showAdminLoginForm($error = '') {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Login - Online Store</title>
        <link rel="stylesheet" href="../css/style.css">
        <style>
            .login-container {
                max-width: 400px;
                margin: 100px auto;
                padding: 20px;
                border: 1px solid #ddd;
                border-radius: 5px;
                background: white;
            }
            .login-container h2 {
                text-align: center;
                margin-bottom: 20px;
            }
            .error {
                color: #dc3545;
                text-align: center;
                margin-bottom: 15px;
            }
        </style>
    </head>
    <body>
        <div class="login-container">
            <h2>Admin Login</h2>
            
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
            </form>
            
            <div style="text-align: center; margin-top: 15px;">
                <p><strong>Default Credentials:</strong></p>
                <p>Username: admin</p>
                <p>Password: admin123</p>
            </div>
        </div>
    </body>
    </html>
    <?php
}

/**
 * Admin logout
 */
function adminLogout() {
    unset($_SESSION['admin_logged_in']);
    unset($_SESSION['admin_username']);
    session_destroy();
}

/**
 * Check if user is logged in as admin
 */
function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/**
 * Create user account (for registered checkout)
 */
function createUser($pdo, $full_name, $email, $password, $address) {
    // Check if user already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->fetch()) {
        return ['success' => false, 'message' => 'User already exists with this email'];
    }
    
    // Create new user
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, address) VALUES (?, ?, ?, ?)");
    
    try {
        $stmt->execute([$full_name, $email, $hashed_password, $address]);
        return ['success' => true, 'user_id' => $pdo->lastInsertId()];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Error creating user: ' . $e->getMessage()];
    }
}

/**
 * Verify user credentials (for future login system)
 */
function verifyUserCredentials($pdo, $email, $password) {
    $stmt = $pdo->prepare("SELECT id, password FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && password_verify($password, $user['password'])) {
        return ['success' => true, 'user_id' => $user['id']];
    }
    
    return ['success' => false, 'message' => 'Invalid email or password'];
}
?>