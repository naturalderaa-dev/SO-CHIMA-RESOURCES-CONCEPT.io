CREATE DATABASE IF NOT EXISTS sochima_db;
USE sochima_db;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS admin_users;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE IF NOT EXISTS admin_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO admin_users (username, password_hash) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

CREATE TABLE IF NOT EXISTS categories (
  id VARCHAR(50) PRIMARY KEY,
  label VARCHAR(100) NOT NULL,
  sort_order INT DEFAULT 0
);

INSERT IGNORE INTO categories (id, label, sort_order) VALUES
('food-staples', 'Food Staples', 1),
('cooking-essentials', 'Cooking Essentials', 2),
('beauty-care', 'Beauty & Care', 3),
('household-supplies', 'Household Supplies', 4);

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  category VARCHAR(50) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  wholesale_price DECIMAL(10,2) DEFAULT NULL,
  old_price DECIMAL(10,2) DEFAULT NULL,
  image VARCHAR(500) DEFAULT NULL,
  unit VARCHAR(100) DEFAULT NULL,
  badge VARCHAR(100) DEFAULT NULL,
  stock INT NOT NULL DEFAULT 100,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (category) REFERENCES categories(id) ON DELETE RESTRICT
);

INSERT IGNORE INTO products (id, name, category, price, wholesale_price, old_price, image, unit, badge, stock) VALUES
(1, 'Golden Penny Spaghetti', 'food-staples', 950.00, 750.00, 1100.00, 'https://images.unsplash.com/photo-1551892374-ecf8754cf8b0?w=400&h=400&fit=crop', '500g pack', NULL, 120),
(2, 'Dangote Macaroni', 'food-staples', 1000.00, 800.00, NULL, 'https://images.unsplash.com/photo-1612874742237-6526221588e3?w=400&h=400&fit=crop', '500g pack', NULL, 100),
(3, 'Indomie Instant Noodles', 'food-staples', 4500.00, 3800.00, 5000.00, 'https://images.unsplash.com/photo-1612927601601-6638404737ce?w=400&h=400&fit=crop', '70g x 40 pack', 'Popular', 200),
(4, 'Golden Penny Semovita', 'food-staples', 3950.00, 3200.00, NULL, 'https://images.unsplash.com/photo-1598618446058-5dc0a52e25dd?w=400&h=400&fit=crop', '2kg pack', NULL, 100),
(5, 'Ideal Garri', 'food-staples', 1250.00, 950.00, 1500.00, 'https://images.unsplash.com/photo-1608219992759-8d74ed8d76eb?w=400&h=400&fit=crop', '1kg pack', 'Sale', 150),
(6, 'Mama Gold Wheat Flour', 'food-staples', 2800.00, 2200.00, NULL, 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=400&h=400&fit=crop', '2kg pack', NULL, 100),
(7, 'Golden Penny Corn Flour', 'food-staples', 2500.00, 1900.00, NULL, 'https://images.unsplash.com/photo-1557926323-275da7f1b8f1?w=400&h=400&fit=crop', '2kg pack', NULL, 100),
(8, 'Milo Custard', 'food-staples', 2000.00, 1500.00, NULL, 'https://images.unsplash.com/photo-1550583724-b2692b85b150?w=400&h=400&fit=crop', '1kg pack', NULL, 100),

(9, 'Power Vegetable Oil', 'cooking-essentials', 7800.00, 6500.00, 8500.00, 'https://images.unsplash.com/photo-1471479917193-f2c0b9fcee92?w=400&h=400&fit=crop', '5 litres', 'Best Seller', 45),
(10, 'Gino Palm Oil', 'cooking-essentials', 5200.00, 4200.00, NULL, 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?w=400&h=400&fit=crop', '4 litres', NULL, 100),
(11, 'Gino Tomato Paste', 'cooking-essentials', 5000.00, 4200.00, NULL, 'https://images.unsplash.com/photo-1592924357228-91a4daadcfea?w=400&h=400&fit=crop', '400g x 12 carton', NULL, 100),
(12, 'Sekin Curry Powder', 'cooking-essentials', 400.00, 300.00, NULL, 'https://images.unsplash.com/photo-1587251717298-3e82ce5e5fd5?w=400&h=400&fit=crop', '100g pack', NULL, 100),
(13, 'Sekin Thyme', 'cooking-essentials', 350.00, 250.00, NULL, 'https://images.unsplash.com/photo-1587139223877-04cb899fa3e7?w=400&h=400&fit=crop', '50g pack', NULL, 100),
(14, 'Maggi Seasoning Cubes', 'cooking-essentials', 2800.00, 2300.00, 3200.00, 'https://images.unsplash.com/photo-1587139223877-04cb899fa3e7?w=400&h=400&fit=crop', '400 cubes pack', 'Popular', 300),
(15, 'Dangote Table Salt', 'cooking-essentials', 500.00, 350.00, NULL, 'https://images.unsplash.com/photo-1587139223877-04cb899fa3e7?w=400&h=400&fit=crop', '1kg pack', NULL, 100),
(16, 'Corn Flour for Cooking', 'cooking-essentials', 1500.00, 1100.00, NULL, 'https://images.unsplash.com/photo-1557926323-275da7f1b8f1?w=400&h=400&fit=crop', '1kg pack', NULL, 100),

(17, 'Nestle Milo', 'food-staples', 2500.00, 2000.00, 2900.00, 'https://images.unsplash.com/photo-1550583724-b2692b85b150?w=400&h=400&fit=crop', '500g tin', NULL, 100),
(18, 'Cadbury Bournvita', 'food-staples', 2300.00, 1800.00, NULL, 'https://images.unsplash.com/photo-1550583724-b2692b85b150?w=400&h=400&fit=crop', '500g tin', NULL, 100),
(19, 'Peak Powdered Milk', 'food-staples', 2800.00, 2200.00, 3500.00, 'https://images.unsplash.com/photo-1550583724-b2692b85b150?w=400&h=400&fit=crop', '400g pack', NULL, 100),
(20, 'Lipton Yellow Label Tea', 'food-staples', 1200.00, 850.00, NULL, 'https://images.unsplash.com/photo-1558160074-4d7d8bdf4256?w=400&h=400&fit=crop', '50 tea bags', NULL, 100),
(21, 'Nescafe Classic Coffee', 'food-staples', 2000.00, 1500.00, NULL, 'https://images.unsplash.com/photo-1558160074-4d7d8bdf4256?w=400&h=400&fit=crop', '200g jar', NULL, 100),
(22, 'Ovaltine', 'food-staples', 2600.00, 2000.00, NULL, 'https://images.unsplash.com/photo-1550583724-b2692b85b150?w=400&h=400&fit=crop', '500g tin', NULL, 100),
(23, 'Chi Exotic Fruit Juice', 'food-staples', 600.00, 450.00, NULL, 'https://images.unsplash.com/photo-1561703771-2c7f8f36c4c2?w=400&h=400&fit=crop', '1 litre', NULL, 100),
(24, 'Eva Water', 'food-staples', 1800.00, 1400.00, NULL, 'https://images.unsplash.com/photo-1561703771-2c7f8f36c4c2?w=400&h=400&fit=crop', '75cl x 12 carton', NULL, 100),

(25, 'Omo Laundry Detergent', 'household-supplies', 2200.00, 1800.00, 2800.00, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '2kg pack', 'Popular', 95),
(26, 'Jik Bleach', 'household-supplies', 600.00, 450.00, NULL, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '1 litre', NULL, 100),
(27, 'Morning Fresh Dish Soap', 'household-supplies', 700.00, 500.00, NULL, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '500ml bottle', NULL, 100),
(28, 'Lux Toilet Soap', 'household-supplies', 1000.00, 750.00, NULL, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '4 pack', NULL, 100),
(29, 'Harpic Toilet Cleaner', 'household-supplies', 800.00, 600.00, NULL, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '500ml bottle', NULL, 100),
(30, 'Raid Insecticide Spray', 'household-supplies', 900.00, 700.00, NULL, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '400ml can', NULL, 100),
(31, 'Softa Toilet Roll', 'household-supplies', 1500.00, 1200.00, NULL, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '10 rolls pack', NULL, 100),
(32, 'Glade Air Freshener', 'household-supplies', 1200.00, 900.00, NULL, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '360ml can', NULL, 100),

(33, 'Fair & Lovely Cream', 'beauty-care', 1500.00, 1100.00, NULL, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '75ml tube', NULL, 100),
(34, 'Nivea Body Lotion', 'beauty-care', 2500.00, 1900.00, NULL, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '400ml bottle', NULL, 100),
(35, 'Close-Up Toothpaste', 'beauty-care', 500.00, 350.00, NULL, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '100g tube', NULL, 100),
(36, 'Colgate Toothpaste', 'beauty-care', 550.00, 400.00, NULL, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '100g tube', NULL, 100),
(37, 'Rexona Deodorant', 'beauty-care', 1800.00, 1300.00, 2200.00, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '50ml roll-on', NULL, 100),
(38, 'Vaseline Petroleum Jelly', 'beauty-care', 800.00, 550.00, NULL, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '100ml jar', NULL, 100),
(39, 'Dettol Antiseptic', 'beauty-care', 1200.00, 850.00, NULL, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '250ml bottle', NULL, 100),
(40, 'Always Sanitary Pads', 'beauty-care', 700.00, 500.00, NULL, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '10 pack', NULL, 100),

(41, 'Pampers Baby Diapers', 'beauty-care', 3500.00, 2800.00, 4200.00, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '36 pack', 'Popular', 50),
(42, 'Huggies Baby Wipes', 'beauty-care', 1500.00, 1100.00, NULL, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '48 pack', NULL, 100),
(43, 'Nutribom Baby Cereal', 'beauty-care', 2000.00, 1500.00, NULL, 'https://images.unsplash.com/photo-1550583724-b2692b85b150?w=400&h=400&fit=crop', '400g pack', NULL, 100),
(44, 'Cow & Gate Baby Milk', 'beauty-care', 4500.00, 3500.00, 5000.00, 'https://images.unsplash.com/photo-1550583724-b2692b85b150?w=400&h=400&fit=crop', '800g tin', NULL, 100),
(45, 'Johnson Baby Oil', 'beauty-care', 1800.00, 1300.00, NULL, 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?w=400&h=400&fit=crop', '200ml bottle', NULL, 100),
(46, 'Johnson Baby Powder', 'beauty-care', 2200.00, 1600.00, NULL, 'https://images.unsplash.com/photo-1550583724-b2692b85b150?w=400&h=400&fit=crop', '500g pack', NULL, 100),
(47, 'Johnson Baby Shampoo', 'beauty-care', 1500.00, 1100.00, NULL, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '200ml bottle', NULL, 100),
(48, 'Johnson Baby Lotion', 'beauty-care', 2000.00, 1400.00, NULL, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '300ml bottle', NULL, 100),

(49, 'Cabin Biscuits Family Pack', 'food-staples', 800.00, 600.00, NULL, 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400&h=400&fit=crop', '500g pack', NULL, 100),
(50, 'Bigi Plantain Chips', 'food-staples', 500.00, 350.00, NULL, 'https://images.unsplash.com/photo-1586511925558-a4c6376fe65f?w=400&h=400&fit=crop', '100g pack', NULL, 100),
(51, 'Roasted Groundnut', 'food-staples', 600.00, 400.00, NULL, 'https://images.unsplash.com/photo-1546587348-d12660c30c50?w=400&h=400&fit=crop', '500g pack', NULL, 100),
(52, 'Golden Penny Chin Chin', 'food-staples', 700.00, 500.00, NULL, 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400&h=400&fit=crop', '250g pack', NULL, 100),
(53, 'Zam Coconut Chips', 'food-staples', 400.00, 250.00, NULL, 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400&h=400&fit=crop', '100g pack', NULL, 100),
(54, 'Bournvita Chocolate Bar', 'food-staples', 300.00, 200.00, NULL, 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400&h=400&fit=crop', '45g bar', NULL, 100),
(55, 'Gala Sausage Roll', 'food-staples', 250.00, 180.00, NULL, 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400&h=400&fit=crop', '50g pack', 'Popular', 150),
(56, 'Jif Peanut Butter', 'food-staples', 1500.00, 1100.00, NULL, 'https://images.unsplash.com/photo-1546587348-d12660c30c50?w=400&h=400&fit=crop', '400g jar', NULL, 100),

(57, 'Pounded Yam Flour', 'food-staples', 3000.00, 2400.00, 3500.00, 'https://images.pexels.com/photos/3636270/pexels-photo-3636270.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '2kg pack', 'Popular', 60),
(58, 'Pure Natural Honey', 'food-staples', 2500.00, 1800.00, 3200.00, 'https://images.pexels.com/photos/10181353/pexels-photo-10181353.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '500ml bottle', 'Natural', 25),
(59, 'Tiger Nut Drink (Kunun Aya)', 'food-staples', 800.00, 600.00, NULL, 'https://images.pexels.com/photos/3904653/pexels-photo-3904653.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '1 litre', NULL, 100),
(60, 'Soya Milk Powder', 'food-staples', 3500.00, 2800.00, NULL, 'https://images.pexels.com/photos/10181354/pexels-photo-10181354.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '500g pack', NULL, 40),

(61, 'Knorr Seasoning Cubes', 'cooking-essentials', 2600.00, 2200.00, 3200.00, 'https://images.pexels.com/photos/13428057/pexels-photo-13428057.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '400 cubes pack', 'Popular', 250),
(62, 'Onga Seasoning', 'cooking-essentials', 1800.00, 1400.00, 2200.00, 'https://images.pexels.com/photos/10368587/pexels-photo-10368587.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '1kg pack', NULL, 120),
(63, 'Groundnut Oil', 'cooking-essentials', 4500.00, 3500.00, NULL, 'https://images.unsplash.com/photo-1471479917193-f2c0b9fcee92?w=400&h=400&fit=crop', '5 litres', NULL, 50),

(64, 'Oral B Toothbrush', 'beauty-care', 500.00, 350.00, NULL, 'https://images.pexels.com/photos/189648/pexels-photo-189648.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '1 piece', NULL, 200),
(65, 'Nivea Shaving Cream', 'beauty-care', 1500.00, 1100.00, NULL, 'https://images.pexels.com/photos/7622547/pexels-photo-7622547.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '200ml tube', NULL, 70),
(66, 'Dove Body Cream', 'beauty-care', 2000.00, 1500.00, 2500.00, 'https://images.pexels.com/photos/2917383/pexels-photo-2917383.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '400ml bottle', NULL, 45),

(67, 'Hypo Bleach', 'household-supplies', 500.00, 400.00, NULL, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '1 litre', NULL, 180),
(68, 'Klin Toilet Cleaner', 'household-supplies', 700.00, 550.00, 900.00, 'https://images.pexels.com/photos/35979966/pexels-photo-35979966.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '500ml bottle', NULL, 90),
(69, 'Mama Lemon Dish Wash', 'household-supplies', 1500.00, 1200.00, 2000.00, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '1 litre', 'Popular', 110),
(70, 'Good Mama Scour Pad', 'household-supplies', 300.00, 200.00, NULL, 'https://images.pexels.com/photos/7321663/pexels-photo-7321663.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '5 pack', NULL, 300);

ALTER TABLE products AUTO_INCREMENT = 71;

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(100) NOT NULL,
  phone VARCHAR(50) NOT NULL,
  address TEXT NOT NULL,
  town VARCHAR(100) NOT NULL,
  email VARCHAR(100) DEFAULT NULL,
  business_name VARCHAR(100) DEFAULT NULL,
  order_type ENUM('retail','wholesale') DEFAULT 'retail',
  subtotal DECIMAL(10,2) NOT NULL,
  delivery_fee DECIMAL(10,2) NOT NULL DEFAULT 0,
  total DECIMAL(10,2) NOT NULL,
  status ENUM('pending','confirmed','delivered','cancelled','processing','ready') DEFAULT 'pending',
  notes TEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT DEFAULT NULL,
  product_name VARCHAR(255) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  qty INT NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS wholesale_orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_no VARCHAR(20) NOT NULL UNIQUE,
  full_name VARCHAR(100) NOT NULL,
  business_name VARCHAR(100) DEFAULT NULL,
  phone VARCHAR(50) NOT NULL,
  email VARCHAR(100) DEFAULT NULL,
  delivery_address TEXT NOT NULL,
  items JSON NOT NULL,
  notes TEXT DEFAULT NULL,
  total DECIMAL(10,2) NOT NULL DEFAULT 0,
  status ENUM('pending-review','quote-sent','payment-confirmed','processing','ready-delivery','delivered','cancelled') DEFAULT 'pending-review',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS order_tracking (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  order_type ENUM('retail','wholesale') NOT NULL,
  status VARCHAR(50) NOT NULL,
  note TEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);
