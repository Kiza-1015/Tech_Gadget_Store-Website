-- Tech Gadget Store Database
CREATE DATABASE IF NOT EXISTS tech_gadget_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tech_gadget_store;

CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer','admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    category_id INT,
    stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    shipping_address TEXT,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS order_items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS cart (
    cart_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (user_id, product_id)
);

CREATE TABLE IF NOT EXISTS contact_messages (
    message_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed Categories
INSERT INTO categories (name) VALUES
('Laptops'),('Headphones'),('Gaming Accessories'),('Phones'),('Keyboards'),('Monitors'),('Tablets'),('Cameras');

-- Seed Admin User (password: admin123)
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@techstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Seed Sample Products
INSERT INTO products (name, description, price, image, category_id, stock) VALUES
('MacBook Pro 14"', 'Apple M3 Pro chip, 18GB RAM, 512GB SSD', 1999.99, 'macbook.jpg', 1, 15),
('Sony WH-1000XM5', 'Industry-leading noise cancellation headphones', 349.99, 'sony_wh.jpg', 2, 30),
('Razer DeathAdder V3', 'Ergonomic gaming mouse, 30K DPI sensor', 69.99, 'razer_mouse.jpg', 3, 50),
('iPhone 15 Pro', 'Apple A17 Pro chip, 256GB, Titanium design', 1199.99, 'iphone15.jpg', 4, 20),
('Logitech MX Keys', 'Advanced wireless illuminated keyboard', 109.99, 'mx_keys.jpg', 5, 40),
('Samsung 27" 4K Monitor', 'IPS panel, 144Hz, USB-C connectivity', 499.99, 'samsung_monitor.jpg', 6, 12),
('iPad Pro 12.9"', 'M2 chip, Liquid Retina XDR display', 1099.99, 'ipad_pro.jpg', 7, 18),
('Sony A7 IV Camera', 'Full-frame mirrorless, 33MP, 4K video', 2499.99, 'sony_a7.jpg', 8, 8),
('Dell XPS 15', 'Intel Core i7, 16GB RAM, NVIDIA RTX 4060', 1599.99, 'dell_xps.jpg', 1, 10),
('AirPods Pro 2', 'Adaptive Transparency, Personalized Spatial Audio', 249.99, 'airpods_pro.jpg', 2, 60);
