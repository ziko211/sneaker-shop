-- ============================================================
-- SNEAKER SHOP DATABASE
-- Import this file into phpMyAdmin
-- ============================================================

CREATE DATABASE IF NOT EXISTS sneaker_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sneaker_shop;

-- --------------------------------------------------------
-- Table: users
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: admins
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: products
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(100) DEFAULT 'Sneakers',
    stock INT DEFAULT 50,
    sizes VARCHAR(255) NOT NULL DEFAULT 'US 6,US 7,US 8,US 9,US 10,US 11,US 12',
    colors VARCHAR(255) NOT NULL DEFAULT 'Black,White,Gray',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: orders
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    customer_name VARCHAR(150) NOT NULL,
    customer_email VARCHAR(150) NOT NULL,
    customer_address TEXT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(20) NOT NULL DEFAULT 'card',
    status ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: order_items
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    size VARCHAR(30) NOT NULL DEFAULT '',
    color VARCHAR(50) NOT NULL DEFAULT '',
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- SAMPLE DATA
-- ============================================================

-- Default admin: username=zakaria@gmail.com, password=12345
INSERT INTO admins (username, password) VALUES
('zakaria@gmail.com', '$2y$10$42demmsJ2f5WfNcjBHAUQObStSLesw4jCuAEYhbkE6N.8XJ4/pUJC');

-- Sample sneakers
INSERT INTO products (name, price, image, description, category, stock) VALUES
('Air Velocity Pro', 129.99, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&q=80', 'Experience unparalleled speed and comfort with the Air Velocity Pro. Engineered for athletes who demand the best, featuring responsive cushioning and a breathable mesh upper.', 'Running', 80),
('Urban Street Classic', 89.99, 'https://images.unsplash.com/photo-1608231387042-66d1773070a5?w=600&q=80', 'A timeless silhouette reimagined for the modern streets. The Urban Street Classic combines heritage design with contemporary materials for everyday style.', 'Lifestyle', 120),
('Boost Runner X', 149.99, 'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?w=600&q=80', 'Next-generation energy return technology meets premium craftsmanship. The Boost Runner X delivers an exceptional ride whether youre hitting the track or the gym.', 'Performance', 60),
('Shadow Low OG', 109.99, 'https://images.unsplash.com/photo-1584735175315-9d5df23be4f7?w=600&q=80', 'Inspired by the original 1985 design, the Shadow Low OG brings back iconic style with a modern twist. A must-have for sneaker collectors everywhere.', 'Retro', 45),
('NightCrawler Elite', 169.99, 'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=600&q=80', 'Designed for the night runners and urban explorers. Reflective details meet premium cushioning for the ultimate after-dark performance sneaker.', 'Running', 35),
('Cloud Drift Comfort', 119.99, 'https://images.unsplash.com/photo-1560769629-975ec94e6a86?w=600&q=80', 'Walk on clouds all day long. The Cloud Drift Comfort features our proprietary foam technology that molds to your foot for a truly personalized fit.', 'Lifestyle', 90),
('Thunder Strike Mid', 139.99, 'https://images.unsplash.com/photo-1600185365926-3a2ce3cdb9eb?w=600&q=80', 'High-top protection meets low-top agility. The Thunder Strike Mid offers ankle support without sacrificing speed, perfect for court and street alike.', 'Basketball', 55),
('Phantom Edge GTX', 159.99, 'https://images.unsplash.com/photo-1539185441755-769473a23570?w=600&q=80', 'Gore-Tex waterproof technology meets trail-ready outsole. The Phantom Edge GTX conquers any terrain in any weather, all while keeping your feet dry and comfortable.', 'Trail', 40),
('Blaze Fury 4', 179.99, 'https://images.unsplash.com/photo-1551107696-a4b0c5a0d9a2?w=600&q=80', 'Ignite your performance with the Blaze Fury 4. Carbon-fiber plate technology provides explosive energy return, while the lightweight knit upper keeps you locked in from start to finish.', 'Running', 50),
('Zenith Slip-On', 79.99, 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?w=600&q=80', 'Effortless style meets all-day comfort. The Zenith Slip-On features a stretch-knit collar and memory foam insole, making it the ultimate grab-and-go sneaker for busy lifestyles.', 'Lifestyle', 100),
('Apex Court King', 154.99, 'https://images.unsplash.com/photo-1579338559194-a162d19bf842?w=600&q=80', 'Dominate the hardwood with the Apex Court King. Multi-directional traction and responsive Zoom Air cushioning give you the edge on every crossover and contested layup.', 'Basketball', 40),
('Retro Wave 87', 99.99, 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=600&q=80', 'A love letter to the late 80s running scene. The Retro Wave 87 faithfully recreates the iconic mesh-and-suede silhouette with modern comfort upgrades hidden beneath the vintage exterior.', 'Retro', 70),
('Terrain Tracker Pro', 144.99, 'https://images.unsplash.com/photo-1551909269-6e97014e63a5?w=600&q=80', 'Built to eat miles on rugged trails. The Terrain Tracker Pro features aggressive Vibram lugs, a rock plate for underfoot protection, and a gusseted tongue to keep debris out.', 'Trail', 35),
('Halo React 3.0', 134.99, 'https://images.unsplash.com/photo-1587563871167-1ee9c731aefb?w=600&q=80', 'Float through your daily run on a full-length React foam midsole. The Halo React 3.0 delivers a plush yet responsive ride, paired with an engineered mesh upper for breathability.', 'Performance', 65),
('Street Monarch V2', 94.99, 'https://images.unsplash.com/photo-1603808033192-082d6919d3e1?w=600&q=80', 'The king of casual kicks returns. The Street Monarch V2 upgrades the beloved original with a premium tumbled leather upper, padded collar, and a chunky retro midsole.', 'Lifestyle', 110),
('Vortex Dunk High', 124.99, 'https://images.unsplash.com/photo-1612902456551-404b5c8e5f25?w=600&q=80', 'High-top heritage meets modern street style. The Vortex Dunk High sports bold color blocking, a padded tongue, and a classic vulcanized sole for board-feel and grip.', 'Skateboarding', 55),
('Aero Sprint Elite', 189.99, 'https://images.unsplash.com/photo-1605348532760-6753d2c43329?w=600&q=80', 'Race-day ready from box to finish line. The Aero Sprint Elite is our lightest racer ever, with a carbon-infused plate and ZoomX foam that turns every stride into forward propulsion.', 'Running', 30),
('Glacier Ice Low', 114.99, 'https://images.unsplash.com/photo-1491553895911-0055eca6402d?w=600&q=80', 'Cool tones and icy translucent outsoles make the Glacier Ice Low a head-turner. Premium nubuck and textile construction ensure durability without compromising on weight or style.', 'Lifestyle', 75),
('Titan Force Max', 164.99, 'https://images.unsplash.com/photo-1628253747716-0c4f5787d6b0?w=600&q=80', 'Maximum cushion for maximum impact. The Titan Force Max stacks a visible Air unit with ultra-plush foam for unrivaled step-in comfort on the court, the street, or anywhere in between.', 'Basketball', 45);

-- Sample users (password: password123)
INSERT INTO users (name, email, password) VALUES
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Jane Smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Sample orders
INSERT INTO orders (user_id, customer_name, customer_email, customer_address, total_price, status) VALUES
(1, 'John Doe', 'john@example.com', '123 Sneaker Lane, New York, NY 10001', 259.98, 'delivered'),
(2, 'Jane Smith', 'jane@example.com', '456 Shoe Street, Los Angeles, CA 90001', 149.99, 'processing');

INSERT INTO order_items (order_id, product_id, quantity, price) VALUES
(1, 1, 1, 129.99),
(1, 2, 1, 89.99),
(2, 3, 1, 149.99);
