CREATE DATABASE IF NOT EXISTS shop_db CHARACTER SET utf8 COLLATE utf8_general_ci;

USE shop_db;

CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    p_name VARCHAR(100) NOT NULL,
    p_price DECIMAL(10,2) NOT NULL,
    p_qty INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (p_name, p_price, p_qty) VALUES
('ASUS ROG Strix Gaming Laptop', 45990.00, 8),
('Logitech MX Master 3S Mouse', 3590.00, 3),
('Mechanical Keyboard RGB', 2490.00, 12),
('Samsung 27" 144Hz Monitor', 8900.00, 5),
('Kingston NVMe SSD 1TB', 2890.00, 2);
