-- Create database
CREATE DATABASE IF NOT EXISTS ecomdb;
USE ecomdb;

-- Categories table
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    image VARCHAR(255),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Users table (for registered users)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NULL, -- NULL for guest users
    guest_email VARCHAR(255),
    guest_address TEXT,
    total DECIMAL(10,2) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Order items table
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT,
    product_id INT,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Admin users table
CREATE TABLE admin_users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Insert sample categories
INSERT INTO categories (name, image, description) VALUES
('Shoes', 'shoes.jpg', 'Comfortable and stylish shoes'),
('Boots', 'boots.jpg', 'Durable boots for all seasons'),
('Sandals', 'sandals.jpg', 'Lightweight sandals for summer'),
('Sneakers', 'sneakers.jpg', 'Sporty and casual sneakers');

-- Insert sample products
INSERT INTO products (category_id, name, description, price, image, stock) VALUES
(1, 'Classic Leather Shoes', 'Premium leather shoes for formal occasions', 89.99, 'leather-shoes.jpg', 50),
(1, 'Casual Loafers', 'Comfortable loafers for everyday wear', 59.99, 'loafers.jpg', 30),
(2, 'Winter Boots', 'Warm and waterproof winter boots', 119.99, 'winter-boots.jpg', 25),
(2, 'Hiking Boots', 'Durable boots for outdoor activities', 99.99, 'hiking-boots.jpg', 20),
(3, 'Beach Sandals', 'Lightweight sandals perfect for the beach', 29.99, 'beach-sandals.jpg', 100),
(3, 'Sport Sandals', 'Secure sandals for active wear', 49.99, 'sport-sandals.jpg', 40),
(4, 'Running Sneakers', 'High-performance running shoes', 79.99, 'running-sneakers.jpg', 60),
(4, 'Casual Sneakers', 'Trendy sneakers for casual outfits', 69.99, 'casual-sneakers.jpg', 45);

-- Insert admin user (username: admin, password: admin123)
INSERT INTO admin_users (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');