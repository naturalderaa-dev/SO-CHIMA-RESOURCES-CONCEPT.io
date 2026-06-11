<?php
$host = getenv('DB_HOST') ?: 'localhost';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS') ?: '';
$dbname = getenv('DB_NAME') ?: 'sochima_db';

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$dbname`");

    $pdo->exec("CREATE TABLE IF NOT EXISTS admin_users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $stmt = $pdo->query("SELECT COUNT(*) FROM admin_users WHERE username = 'so-chima'");
    if ($stmt->fetchColumn() == 0) {
        $hash = password_hash('SOCHIMA', PASSWORD_DEFAULT);
        $pdo->prepare("INSERT INTO admin_users (username, password_hash) VALUES (?, ?)")->execute(['so-chima', $hash]);
    }

    $pdo->exec("CREATE TABLE IF NOT EXISTS categories (
        id VARCHAR(50) PRIMARY KEY,
        label VARCHAR(100) NOT NULL,
        sort_order INT DEFAULT 0
    )");

    $pdo->exec("INSERT IGNORE INTO categories (id, label, sort_order) VALUES
        ('food-staples', 'Food Staples', 1),
        ('cooking-essentials', 'Cooking Essentials', 2),
        ('beauty-care', 'Beauty & Care', 3),
        ('household-supplies', 'Household Supplies', 4)");

    $pdo->exec("CREATE TABLE IF NOT EXISTS wholesale_orders (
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
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS order_tracking (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        order_type ENUM('retail','wholesale') NOT NULL,
        status VARCHAR(50) NOT NULL,
        note TEXT DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS products (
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
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        customer_name VARCHAR(100) NOT NULL,
        phone VARCHAR(50) NOT NULL,
        address TEXT NOT NULL,
        town VARCHAR(100) NOT NULL,
        email VARCHAR(100) DEFAULT NULL,
        business_name VARCHAR(100) DEFAULT NULL,
        order_type ENUM('retail','wholesale') DEFAULT 'retail',
        notes TEXT DEFAULT NULL,
        subtotal DECIMAL(10,2) NOT NULL,
        delivery_fee DECIMAL(10,2) NOT NULL DEFAULT 0,
        total DECIMAL(10,2) NOT NULL,
        status ENUM('pending','confirmed','delivered','cancelled','processing','ready') DEFAULT 'pending',
        paid TINYINT(1) DEFAULT 0,
        delivered TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS order_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        product_id INT DEFAULT NULL,
        product_name VARCHAR(255) NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        qty INT NOT NULL,
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
    )");

    $pexels = 'https://images.pexels.com/photos/';
    $pexelsSuffix = '/pexels-photo-{ID}.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop';
    $f = 'https://www.fmnfoods.com/wp-content/uploads/2020/06/';

    $stmt = $pdo->query("SELECT COUNT(*) FROM products");
    if ($stmt->fetchColumn() == 0) {
        $products = [
            [1, 'Golden Penny Spaghetti', 'food-staples', 950.00, 750.00, 1100.00, $f . 'GP-Spaghetti-500g.png', '500g pack', null, 120],
            [2, 'Dangote Macaroni', 'food-staples', 1000.00, 800.00, null, $f . 'GP-Macaroni-500g.jpg', '500g pack', null, 85],
            [3, 'Indomie Instant Noodles', 'food-staples', 4500.00, 3800.00, 5000.00, 'https://images.unsplash.com/photo-1612927601601-6638404737ce?w=400&h=400&fit=crop', '70g x 40 pack', 'Popular', 200],
            [4, 'Golden Penny Semovita', 'food-staples', 3950.00, 3200.00, null, $f . 'ball-semovita-large.jpg', '2kg pack', null, 60],
            [5, 'Ideal Garri', 'food-staples', 1250.00, 950.00, 1500.00, 'https://images.unsplash.com/photo-1608219992759-8d74ed8d76eb?w=400&h=400&fit=crop', '1kg pack', 'Sale', 150],
            [6, 'Mama Gold Wheat Flour', 'food-staples', 2800.00, 2200.00, null, $f . 'flour-prime-flour-large-1.jpg', '2kg pack', null, 90],
            [7, 'Golden Penny Corn Flour', 'food-staples', 2500.00, 1900.00, null, 'https://images.unsplash.com/photo-1557926323-275da7f1b8f1?w=400&h=400&fit=crop', '2kg pack', null, 75],
            [8, 'Milo Custard', 'food-staples', 2000.00, 1500.00, null, $pexels . '2067436/pexels-photo-2067436.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '1kg pack', null, 100],

            [9, 'Power Vegetable Oil', 'cooking-essentials', 7800.00, 6500.00, 8500.00, 'https://images.unsplash.com/photo-1471479917193-f2c0b9fcee92?w=400&h=400&fit=crop', '5 litres', 'Best Seller', 45],
            [10, 'Gino Palm Oil', 'cooking-essentials', 5200.00, 4200.00, null, 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?w=400&h=400&fit=crop', '4 litres', null, 35],
            [11, 'Gino Tomato Paste', 'cooking-essentials', 5000.00, 4200.00, null, 'https://images.unsplash.com/photo-1592924357228-91a4daadcfea?w=400&h=400&fit=crop', '400g x 12 carton', null, 80],
            [12, 'Sekin Curry Powder', 'cooking-essentials', 400.00, 300.00, null, 'https://images.unsplash.com/photo-1587251717298-3e82ce5e5fd5?w=400&h=400&fit=crop', '100g pack', null, 200],
            [13, 'Sekin Thyme', 'cooking-essentials', 350.00, 250.00, null, 'https://images.unsplash.com/photo-1587139223877-04cb899fa3e7?w=400&h=400&fit=crop', '50g pack', null, 180],
            [14, 'Maggi Seasoning Cubes', 'cooking-essentials', 2800.00, 2300.00, 3200.00, $pexels . '13428057/pexels-photo-13428057.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '400 cubes pack', 'Popular', 300],
            [15, 'Dangote Table Salt', 'cooking-essentials', 500.00, 350.00, null, $pexels . '18339330/pexels-photo-18339330.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '1kg pack', null, 250],
            [16, 'Corn Flour for Cooking', 'cooking-essentials', 1500.00, 1100.00, null, 'https://images.unsplash.com/photo-1550583724-b2692b85b150?w=400&h=400&fit=crop', '1kg pack', null, 110],

            [17, 'Nestle Milo', 'food-staples', 2500.00, 2000.00, 2900.00, 'https://images.unsplash.com/photo-1558160074-4d7d8bdf4256?w=400&h=400&fit=crop', '500g tin', null, 70],
            [18, 'Cadbury Bournvita', 'food-staples', 2300.00, 1800.00, null, 'https://images.unsplash.com/photo-1561703771-2c7f8f36c4c2?w=400&h=400&fit=crop', '500g tin', null, 55],
            [19, 'Peak Powdered Milk', 'food-staples', 2800.00, 2200.00, 3500.00, $pexels . '5947063/pexels-photo-5947063.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '400g pack', null, 90],
            [20, 'Lipton Yellow Label Tea', 'food-staples', 1200.00, 850.00, null, $pexels . '9119755/pexels-photo-9119755.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '50 tea bags', null, 60],
            [21, 'Nescafe Classic Coffee', 'food-staples', 2000.00, 1500.00, null, $pexels . '15499663/pexels-photo-15499663.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '200g jar', null, 40],
            [22, 'Ovaltine', 'food-staples', 2600.00, 2000.00, null, $pexels . '29044029/pexels-photo-29044029.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '500g tin', null, 30],
            [23, 'Chi Exotic Fruit Juice', 'food-staples', 600.00, 450.00, null, $pexels . '13516796/pexels-photo-13516796.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '1 litre', null, 140],
            [24, 'Eva Water', 'food-staples', 1800.00, 1400.00, null, $pexels . '8015765/pexels-photo-8015765.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '75cl x 12 carton', null, 200],

            [25, 'Omo Laundry Detergent', 'household-supplies', 2200.00, 1800.00, 2800.00, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '2kg pack', 'Popular', 95],
            [26, 'Jik Bleach', 'household-supplies', 600.00, 450.00, null, $pexels . '12998424/pexels-photo-12998424.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '1 litre', null, 160],
            [27, 'Morning Fresh Dish Soap', 'household-supplies', 700.00, 500.00, null, $pexels . '15569178/pexels-photo-15569178.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '500ml bottle', null, 130],
            [28, 'Lux Toilet Soap', 'household-supplies', 1000.00, 750.00, null, $pexels . '7321663/pexels-photo-7321663.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '4 pack', null, 200],
            [29, 'Harpic Toilet Cleaner', 'household-supplies', 800.00, 600.00, null, $pexels . '35979966/pexels-photo-35979966.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '500ml bottle', null, 75],
            [30, 'Raid Insecticide Spray', 'household-supplies', 900.00, 700.00, null, $pexels . '6322810/pexels-photo-6322810.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '400ml can', null, 55],
            [31, 'Softa Toilet Roll', 'household-supplies', 1500.00, 1200.00, null, $pexels . '8091051/pexels-photo-8091051.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '10 rolls pack', null, 180],
            [32, 'Glade Air Freshener', 'household-supplies', 1200.00, 900.00, null, $pexels . '4546141/pexels-photo-4546141.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '360ml can', null, 40],

            [33, 'Fair & Lovely Cream', 'beauty-care', 1500.00, 1100.00, null, $pexels . '9951397/pexels-photo-9951397.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '75ml tube', null, 85],
            [34, 'Nivea Body Lotion', 'beauty-care', 2500.00, 1900.00, null, $pexels . '7622547/pexels-photo-7622547.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '400ml bottle', null, 40],
            [35, 'Close-Up Toothpaste', 'beauty-care', 500.00, 350.00, null, 'https://images.unsplash.com/photo-15865119255-8a4c6376fe65f?w=400&h=400&fit=crop', '100g tube', null, 220],
            [36, 'Colgate Toothpaste', 'beauty-care', 550.00, 400.00, null, 'https://images.unsplash.com/photo-1546587348-d12660c30c50?w=400&h=400&fit=crop', '100g tube', null, 180],
            [37, 'Rexona Deodorant', 'beauty-care', 1800.00, 1300.00, 2200.00, 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400&h=400&fit=crop', '50ml roll-on', null, 65],
            [38, 'Vaseline Petroleum Jelly', 'beauty-care', 800.00, 550.00, null, 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?w=400&h=400&fit=crop', '100ml jar', null, 100],
            [39, 'Dettol Antiseptic', 'beauty-care', 1200.00, 850.00, null, 'https://images.unsplash.com/photo-1587139223877-04cb899fa3e7?w=400&h=400&fit=crop', '250ml bottle', null, 90],
            [40, 'Always Sanitary Pads', 'beauty-care', 700.00, 500.00, null, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '10 pack', null, 150],

            [41, 'Pampers Baby Diapers', 'beauty-care', 3500.00, 2800.00, 4200.00, 'https://images.unsplash.com/photo-1550583724-b2692b85b150?w=400&h=400&fit=crop', '36 pack', 'Popular', 50],
            [42, 'Huggies Baby Wipes', 'beauty-care', 1500.00, 1100.00, null, 'https://images.unsplash.com/photo-1557926323-275da7f1b8f1?w=400&h=400&fit=crop', '48 pack', null, 70],
            [43, 'Nutribom Baby Cereal', 'beauty-care', 2000.00, 1500.00, null, 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400&h=400&fit=crop', '400g pack', null, 35],
            [44, 'Cow & Gate Baby Milk', 'beauty-care', 4500.00, 3500.00, 5000.00, 'https://images.unsplash.com/photo-1546587348-d12660c30c50?w=400&h=400&fit=crop', '800g tin', null, 25],
            [45, 'Johnson Baby Oil', 'beauty-care', 1800.00, 1300.00, null, 'https://images.unsplash.com/photo-15865119255-8a4c6376fe65f?w=400&h=400&fit=crop', '200ml bottle', null, 60],
            [46, 'Johnson Baby Powder', 'beauty-care', 2200.00, 1600.00, null, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '500g pack', null, 45],
            [47, 'Johnson Baby Shampoo', 'beauty-care', 1500.00, 1100.00, null, 'https://images.unsplash.com/photo-1587139223877-04cb899fa3e7?w=400&h=400&fit=crop', '200ml bottle', null, 50],
            [48, 'Johnson Baby Lotion', 'beauty-care', 2000.00, 1400.00, null, 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?w=400&h=400&fit=crop', '300ml bottle', null, 40],

            [49, 'Cabin Biscuits Family Pack', 'food-staples', 800.00, 600.00, null, $pexels . '2067436/pexels-photo-2067436.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '500g pack', null, 100],
            [50, 'Bigi Plantain Chips', 'food-staples', 500.00, 350.00, null, 'https://images.unsplash.com/photo-1558160074-4d7d8bdf4256?w=400&h=400&fit=crop', '100g pack', null, 80],
            [51, 'Roasted Groundnut', 'food-staples', 600.00, 400.00, null, 'https://images.unsplash.com/photo-1561703771-2c7f8f36c4c2?w=400&h=400&fit=crop', '500g pack', null, 120],
            [52, 'Golden Penny Chin Chin', 'food-staples', 700.00, 500.00, null, 'https://images.unsplash.com/photo-1550583724-b2692b85b150?w=400&h=400&fit=crop', '250g pack', null, 65],
            [53, 'Zam Coconut Chips', 'food-staples', 400.00, 250.00, null, 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?w=400&h=400&fit=crop', '100g pack', null, 45],
            [54, 'Bournvita Chocolate Bar', 'food-staples', 300.00, 200.00, null, 'https://images.unsplash.com/photo-1587139223877-04cb899fa3e7?w=400&h=400&fit=crop', '45g bar', null, 90],
            [55, 'Gala Sausage Roll', 'food-staples', 250.00, 180.00, null, $pexels . '18339330/pexels-photo-18339330.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '50g pack', 'Popular', 150],
            [56, 'Jif Peanut Butter', 'food-staples', 1500.00, 1100.00, null, 'https://images.unsplash.com/photo-1557926323-275da7f1b8f1?w=400&h=400&fit=crop', '400g jar', null, 30],

            [57, 'Pounded Yam Flour', 'food-staples', 3000.00, 2400.00, 3500.00, $pexels . '3636270/pexels-photo-3636270.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '2kg pack', 'Popular', 60],
            [58, 'Pure Natural Honey', 'food-staples', 2500.00, 1800.00, 3200.00, $pexels . '10181353/pexels-photo-10181353.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '500ml bottle', 'Natural', 25],
            [59, 'Tiger Nut Drink (Kunun Aya)', 'food-staples', 800.00, 600.00, null, $pexels . '3904653/pexels-photo-3904653.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '1 litre', null, 100],
            [60, 'Soya Milk Powder', 'food-staples', 3500.00, 2800.00, null, $pexels . '10181354/pexels-photo-10181354.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '500g pack', null, 40],

            [61, 'Knorr Seasoning Cubes', 'cooking-essentials', 2600.00, 2200.00, 3200.00, $pexels . '13428057/pexels-photo-13428057.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '400 cubes pack', 'Popular', 250],
            [62, 'Onga Seasoning', 'cooking-essentials', 1800.00, 1400.00, 2200.00, $pexels . '10368587/pexels-photo-10368587.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '1kg pack', null, 120],
            [63, 'Groundnut Oil', 'cooking-essentials', 4500.00, 3500.00, null, 'https://images.unsplash.com/photo-1471479917193-f2c0b9fcee92?w=400&h=400&fit=crop', '5 litres', null, 50],

            [64, 'Oral B Toothbrush', 'beauty-care', 500.00, 350.00, null, $pexels . '189648/pexels-photo-189648.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '1 piece', null, 200],
            [65, 'Nivea Shaving Cream', 'beauty-care', 1500.00, 1100.00, null, $pexels . '7622547/pexels-photo-7622547.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '200ml tube', null, 70],
            [66, 'Dove Body Cream', 'beauty-care', 2000.00, 1500.00, 2500.00, $pexels . '2917383/pexels-photo-2917383.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '400ml bottle', null, 45],

            [67, 'Hypo Bleach', 'household-supplies', 500.00, 400.00, null, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '1 litre', null, 180],
            [68, 'Klin Toilet Cleaner', 'household-supplies', 700.00, 550.00, 900.00, $pexels . '35979966/pexels-photo-35979966.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '500ml bottle', null, 90],
            [69, 'Mama Lemon Dish Wash', 'household-supplies', 1500.00, 1200.00, 2000.00, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '1 litre', 'Popular', 110],
            [70, 'Good Mama Scour Pad', 'household-supplies', 300.00, 200.00, null, $pexels . '7321663/pexels-photo-7321663.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop', '5 pack', null, 300],
        ];

        $stmt = $pdo->prepare("INSERT INTO products (id, name, category, price, wholesale_price, old_price, image, unit, badge, stock) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($products as $p) {
            $stmt->execute($p);
        }
        $pdo->exec("ALTER TABLE products AUTO_INCREMENT = 71");
    }

    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Setup Complete — SO-CHIMA</title>';
    echo '<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700;800&display=swap" rel="stylesheet">';
    echo '<style>body{font-family:"Quicksand",sans-serif;background:linear-gradient(135deg,#F5F0E8,#E8ECF1);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;}.card{background:#fff;border-radius:16px;padding:48px 40px;max-width:500px;width:100%;text-align:center;box-shadow:0 8px 32px rgba(11,29,58,0.1)}.logo{font-size:28px;font-weight:800;letter-spacing:2px;background:linear-gradient(135deg,#C9A84C,#8B7335,#C9A84C);-webkit-background-clip:text;-webkit-text-fill-color:transparent;margin-bottom:20px}h1{font-size:24px;color:#0B1D3A;margin-bottom:8px}p{color:#3A4A6B;font-size:15px;margin-bottom:8px;line-height:1.6}.btn{display:inline-block;background:linear-gradient(135deg,#C9A84C,#B8962E);color:#0B1D3A;padding:14px 32px;border-radius:999px;text-decoration:none;font-weight:700;font-size:15px;margin-top:16px;transition:opacity 0.2s}.btn:hover{opacity:0.9}.btn-outline{background:#0B1D3A;color:#F0E4B8;margin-left:12px}.actions{display:flex;justify-content:center;gap:12px;flex-wrap:wrap}</style>';
    echo '</head><body><div class="card">';
    echo '<div class="logo">SO-CHIMA</div>';
    echo '<h1>Setup Complete!</h1>';
    echo '<p>Database and tables created successfully with <strong>70 sample products</strong>.</p>';
    echo '<p style="font-size:13px;color:#9CA3AF">Admin login: <strong>so-chima</strong> / <strong>SOCHIMA</strong></p>';
    echo '<div class="actions">';
    echo '<a href="index.php" class="btn">Go to Store</a>';
    echo '<a href="admin/login.php" class="btn btn-outline">Admin Panel</a>';
    echo '</div></div></body></html>';

} catch (PDOException $e) {
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Setup Failed — SO-CHIMA</title>';
    echo '<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700;800&display=swap" rel="stylesheet">';
    echo '<style>body{font-family:"Quicksand",sans-serif;background:linear-gradient(135deg,#F5F0E8,#E8ECF1);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;}.card{background:#fff;border-radius:16px;padding:48px 40px;max-width:500px;width:100%;text-align:center;box-shadow:0 8px 32px rgba(11,29,58,0.1)}.logo{font-size:28px;font-weight:800;letter-spacing:2px;background:linear-gradient(135deg,#C9A84C,#8B7335,#C9A84C);-webkit-background-clip:text;-webkit-text-fill-color:transparent;margin-bottom:20px}h1{font-size:24px;color:#991B1B;margin-bottom:8px}p{color:#3A4A6B;font-size:15px;line-height:1.6}.error-box{background:#FEE2E2;color:#991B1B;border-radius:8px;padding:12px 16px;font-size:13px;margin:16px 0;word-break:break-word;text-align:left}.btn{display:inline-block;background:#0B1D3A;color:#F0E4B8;padding:14px 32px;border-radius:999px;text-decoration:none;font-weight:700;font-size:15px;margin-top:8px}</style>';
    echo '</head><body><div class="card">';
    echo '<div class="logo">SO-CHIMA</div>';
    echo '<h1>Setup Failed</h1>';
    echo '<div class="error-box">' . htmlspecialchars($e->getMessage()) . '</div>';
    echo '<p>Make sure MySQL is running. If using a remote database, set these environment variables:</p>';
    echo '<div class="error-box" style="background:#F5F0E8;color:#0B1D3A">';
    echo 'DB_HOST (default: localhost)<br>DB_USER (default: root)<br>DB_PASS (default: empty)<br>DB_NAME (default: sochima_db)';
    echo '</div>';
    echo '<a href="setup.php" class="btn">Try Again</a>';
    echo '</div></body></html>';
}
