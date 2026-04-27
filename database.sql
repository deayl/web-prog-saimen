CREATE DATABASE IF NOT EXISTS amanah_coffee;
USE amanah_coffee;

CREATE TABLE admins (
  admin_id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE products (
  product_id INT AUTO_INCREMENT PRIMARY KEY,
  product_name VARCHAR(100) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  image VARCHAR(255),
  status VARCHAR(20) DEFAULT 'Available'
);

CREATE TABLE orders (
  order_id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(100) NOT NULL,
  customer_phone VARCHAR(30) NOT NULL,
  subtotal DECIMAL(10,2) NOT NULL,
  order_status VARCHAR(30) DEFAULT 'Pending',
  order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE order_items (
  item_id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  product_name VARCHAR(100) NOT NULL,
  quantity INT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE
);

CREATE TABLE messages (
  message_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  subject VARCHAR(150),
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admins (username, password)
VALUES ('admin', MD5('admin123'));

INSERT INTO products (product_name, description, price, stock, image, status)
VALUES
('Coffee Cappuccino', 'Bold espresso with warm milk foam.', 12.90, 20, 'images/menu-1.jpg', 'Available'),
('Creamy Latte', 'Smooth, creamy, and easy to drink.', 13.90, 20, 'images/menu-2.jpg', 'Available'),
('Caramel Macchiato', 'Sweet caramel with rich espresso.', 15.90, 20, 'images/menu-3.jpg', 'Available'),
('Americano', 'Clean black coffee for focus.', 9.90, 20, 'images/menu-4.jpg', 'Available');