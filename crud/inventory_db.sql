CREATE DATABASE IF NOT EXISTS inventory_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE inventory_db;

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_name VARCHAR(255) NOT NULL,
  brand_name VARCHAR(255) NOT NULL,
  price DECIMAL(12,2) NOT NULL DEFAULT 0,
  stock_qty INT NOT NULL DEFAULT 0,
  image VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO products (product_name, brand_name, price, stock_qty, image) VALUES
('AirPods Pro', 'Apple', 249.00, 30, NULL),
('iPhone 15 Pro Max', 'Apple', 1280.00, 50, NULL),
('Galaxy Buds 2', 'Samsung', 149.00, 40, NULL),
('Galaxy S23 Ultra', 'Samsung', 1199.00, 25, NULL),
('WH-1000XM5 Headphones', 'Sony', 399.00, 20, NULL),
('PlayStation 5', 'Sony', 499.00, 15, NULL),
('MacBook Air M2', 'Apple', 1199.00, 18, NULL),
('ThinkPad X1 Carbon', 'Lenovo', 1399.00, 10, NULL),
('ROG Strix Gaming Laptop', 'ASUS', 1599.00, 12, NULL),
('Surface Laptop 5', 'Microsoft', 1299.00, 14, NULL),
('iPad Pro 12.9', 'Apple', 1099.00, 22, NULL),
('Galaxy Tab S9', 'Samsung', 899.00, 17, NULL),
('Logitech MX Master 3 Mouse', 'Logitech', 99.00, 60, NULL),
('Razer BlackWidow Keyboard', 'Razer', 179.00, 35, NULL),
('Dell UltraSharp 27 Monitor', 'Dell', 549.00, 28, NULL);