-- MySQL schema for Golden Eggs & Chicks Farm E-commerce

CREATE DATABASE IF NOT EXISTS ecommerce_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ecommerce_db;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(50) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    address TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'admin',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL UNIQUE,
    slug VARCHAR(140) NOT NULL UNIQUE,
    description TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    name VARCHAR(180) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    short_description VARCHAR(255) NOT NULL,
    description TEXT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    sku VARCHAR(100) NOT NULL UNIQUE,
    rating DECIMAL(3,2) NOT NULL DEFAULT 0.00,
    image_url VARCHAR(255) NULL,
    availability ENUM('In Stock','Low Stock','Out of Stock') NOT NULL DEFAULT 'In Stock',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    order_number VARCHAR(120) NOT NULL UNIQUE,
    total_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    tax_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    shipping_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    payment_method ENUM('Cash on Delivery','M-Pesa','Bank Transfer') NOT NULL,
    status ENUM('Pending','Processing','Delivered','Canceled','Completed') NOT NULL DEFAULT 'Pending',
    delivery_address TEXT NOT NULL,
    phone VARCHAR(50) NOT NULL,
    notes TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE order_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    total_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE cart (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE ON UPDATE CASCADE,
    UNIQUE KEY user_product_unique (user_id, product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE payments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    payment_method ENUM('Cash on Delivery','M-Pesa','Bank Transfer') NOT NULL,
    amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status ENUM('Pending','Paid','Failed','Refunded') NOT NULL DEFAULT 'Pending',
    transaction_reference VARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE contacts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(50) NULL,
    subject VARCHAR(200) NULL,
    message TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE newsletter (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL UNIQUE,
    subscribed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE reviews (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    rating TINYINT UNSIGNED NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO admins (username, email, password_hash, full_name) VALUES
('admin', 'admin@goldeneggsfarm.com', '$2y$10$examplehashexamplehashexamplehashexamplehashexamplehash', 'Site Administrator');

INSERT INTO categories (name, slug, description) VALUES
('Fresh Eggs', 'eggs', 'Fresh table eggs from healthy pasture-raised hens.'),
('Fertilized Eggs', 'fertilized', 'Carefully handled fertilized eggs for hatching and breeding.'),
('Day-old Chicks', 'chicks', 'Healthy day-old chicks ready for your poultry farm.'),
('Broilers', 'broilers', 'Broiler chickens raised for meat production.'),
('Layers', 'layers', 'Egg-laying hens selected for high-quality production.'),
('Feed', 'feed', 'High-nutrition feed for poultry growth and health.'),
('Poultry Equipment', 'equipment', 'Essential poultry tools, feeders, and housing supplies.');

INSERT INTO products (category_id, name, slug, short_description, description, price, stock, sku, rating, image_url, availability) VALUES
(1, 'Farm Fresh Egg Carton', 'farm-fresh-egg-carton', 'Carton of 12 fresh eggs from pasture-raised hens.', 'Delicious, nutritious farm fresh eggs delivered to your doorstep with care and quality.', 12.99, 120, 'EGG-001', 4.8, 'assets/images/product-1.jpg', 'In Stock'),
(2, 'Fertilized Hatching Eggs', 'fertilized-hatching-eggs', 'Premium fertilized eggs for your next hatch.', 'Perfectly collected and stored fertilized eggs for reliable incubation and healthy chicks.', 24.50, 60, 'EGG-002', 4.6, 'assets/images/product-2.jpg', 'In Stock'),
(3, 'Day-old Layer Chicks', 'day-old-layer-chicks', 'Healthy day-old layer chicks for your flock.', 'Strong and vibrant layer chicks ready to begin their farm life in your coop.', 18.75, 35, 'CHICK-001', 4.7, 'assets/images/product-3.jpg', 'Low Stock'),
(4, 'Broiler Starter Kit', 'broiler-starter-kit', 'Starter broiler chicks for meat production.', 'High-quality broilers selected for rapid growth and robust health.', 22.00, 40, 'BROILER-001', 4.5, 'assets/images/product-4.jpg', 'In Stock'),
(5, 'Layer Feed Bag', 'layer-feed-bag', 'Balanced feed for egg-laying hens.', 'A premium layer feed blend formulated for strong egg production and healthy birds.', 15.00, 85, 'FEED-001', 4.9, 'assets/images/product-5.jpg', 'In Stock'),
(6, 'Poultry Waterer', 'poultry-waterer', 'Durable waterer for chickens and poultry.', 'A reliable and easy-to-clean poultry waterer designed for farm use.', 14.50, 70, 'EQP-001', 4.8, 'assets/images/product-6.jpg', 'In Stock');
