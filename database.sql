CREATE DATABASE IF NOT EXISTS our_bakery CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE our_bakery;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(40) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    badge VARCHAR(60) NOT NULL,
    image VARCHAR(500) NOT NULL
);

CREATE TABLE IF NOT EXISTS cake_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    occasion VARCHAR(40) NOT NULL,
    cake_size VARCHAR(60) NOT NULL,
    flavor VARCHAR(40) NOT NULL,
    date_needed DATE NOT NULL,
    customer_name VARCHAR(60) NOT NULL,
    phone VARCHAR(11) NOT NULL,
    delivery_method VARCHAR(20) NOT NULL,
    design TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (id, name, category, price, badge, image) VALUES
(1,'Butter Croissant','Pastries',65,'Best Seller','https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=600&q=80'),
(2,'Sourdough Loaf','Bread',110,'Fresh Daily','https://images.unsplash.com/photo-1509440159596-0249088772ff?w=600&q=80&auto=format&fit=crop'),
(3,'Strawberry Cake','Cakes',320,'Sweet Favorite','https://images.unsplash.com/photo-1464305795204-6f5bbfc7fb81?w=600&q=80'),
(4,'Cinnamon Roll','Pastries',80,'Cozy Classic','https://images.unsplash.com/photo-1509365465985-25d11c17e812?w=600&q=80'),
(5,'Chocolate Cake','Cakes',350,'Chocolate Lover','https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=600&q=80'),
(6,'Rustic Baguette','Bread',55,'Oven Fresh','https://images.unsplash.com/photo-1549931319-a545dcf3bc73?w=600&q=80'),
(7,'Blueberry Muffin','Pastries',70,'Morning Pick','https://images.unsplash.com/photo-1607958996333-41aef7caefaa?w=600&q=80'),
(8,'Vanilla Cupcake','Cakes',65,'Little Joy','https://images.unsplash.com/photo-1488477181946-6428a0291777?w=600&q=80')
ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), price=VALUES(price),
badge=VALUES(badge), image=VALUES(image);
