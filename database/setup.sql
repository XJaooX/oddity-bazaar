DROP DATABASE IF EXISTS oddity_bazaar;
CREATE DATABASE oddity_bazaar;
USE oddity_bazaar;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL
);
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL
);
INSERT INTO users (username, password, role)
VALUES ('admin', 'admin123', 'admin'),
    ('user1', 'user123', 'user');
INSERT INTO products (name, category, price, quantity)
VALUES ('Mystery Box', 'Oddities', 19.99, 10),
    ('Vintage Mask', 'Decor', 34.50, 5),
    ('Crystal Skull', 'Collectibles', 49.99, 3);