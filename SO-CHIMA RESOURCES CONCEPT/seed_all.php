<?php
$pdo = require_once __DIR__ . '/config/database.php';
if (!$pdo) { die('<h2 style="color:red;">Database connection failed. Make sure MySQL is running and the database exists.</h2>'); }

try {
    $pexels = 'https://images.pexels.com/photos/';
    $pexelsSuffix = '/pexels-photo-{ID}.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop';
    function px($id) { global $pexels, $pexelsSuffix; return $pexels . $id . str_replace('{ID}', $id, $pexelsSuffix); }
    function unsplash($id) { return 'https://images.unsplash.com/photo-' . $id . '?w=400&h=400&fit=crop'; }
    $f = 'https://www.fmnfoods.com/wp-content/uploads/2020/06/';

    $allProducts = [
        [1, 'Golden Penny Spaghetti', 'food-staples', 950.00, 750.00, 1100.00, $f . 'GP-Spaghetti-500g.png', '500g pack', null, 120],
        [2, 'Dangote Macaroni', 'food-staples', 1000.00, 800.00, null, $f . 'GP-Macaroni-500g.jpg', '500g pack', null, 85],
        [3, 'Indomie Instant Noodles', 'food-staples', 4500.00, 3800.00, 5000.00, unsplash('1612927601601-6638404737ce'), '70g x 40 pack', 'Popular', 200],
        [4, 'Golden Penny Semovita', 'food-staples', 3950.00, 3200.00, null, $f . 'ball-semovita-large.jpg', '2kg pack', null, 60],
        [5, 'Ideal Garri', 'food-staples', 1250.00, 950.00, 1500.00, unsplash('1608219992759-8d74ed8d76eb'), '1kg pack', 'Sale', 150],
        [6, 'Mama Gold Wheat Flour', 'food-staples', 2800.00, 2200.00, null, $f . 'flour-prime-flour-large-1.jpg', '2kg pack', null, 90],
        [7, 'Golden Penny Corn Flour', 'food-staples', 2500.00, 1900.00, null, unsplash('1557926323-275da7f1b8f1'), '2kg pack', null, 75],
        [8, 'Milo Custard', 'food-staples', 2000.00, 1500.00, null, px(2067436), '1kg pack', null, 100],

        [9, 'Power Vegetable Oil', 'cooking-essentials', 7800.00, 6500.00, 8500.00, unsplash('1471479917193-f2c0b9fcee92'), '5 litres', 'Best Seller', 45],
        [10, 'Gino Palm Oil', 'cooking-essentials', 5200.00, 4200.00, null, unsplash('1474979266404-7eaacbcd87c5'), '4 litres', null, 35],
        [11, 'Gino Tomato Paste', 'cooking-essentials', 5000.00, 4200.00, null, unsplash('1592924357228-91a4daadcfea'), '400g x 12 carton', null, 80],
        [12, 'Sekin Curry Powder', 'cooking-essentials', 400.00, 300.00, null, unsplash('1587251717298-3e82ce5e5fd5'), '100g pack', null, 200],
        [13, 'Sekin Thyme', 'cooking-essentials', 350.00, 250.00, null, unsplash('1587139223877-04cb899fa3e7'), '50g pack', null, 180],
        [14, 'Maggi Seasoning Cubes', 'cooking-essentials', 2800.00, 2300.00, 3200.00, px(13428057), '400 cubes pack', 'Popular', 300],
        [15, 'Dangote Table Salt', 'cooking-essentials', 500.00, 350.00, null, px(18339330), '1kg pack', null, 250],
        [16, 'Corn Flour for Cooking', 'cooking-essentials', 1500.00, 1100.00, null, unsplash('1550583724-b2692b85b150'), '1kg pack', null, 110],

        [17, 'Nestle Milo', 'food-staples', 2500.00, 2000.00, 2900.00, unsplash('1558160074-4d7d8bdf4256'), '500g tin', null, 70],
        [18, 'Cadbury Bournvita', 'food-staples', 2300.00, 1800.00, null, unsplash('1561703771-2c7f8f36c4c2'), '500g tin', null, 55],
        [19, 'Peak Powdered Milk', 'food-staples', 2800.00, 2200.00, 3500.00, px(5947063), '400g pack', null, 90],
        [20, 'Lipton Yellow Label Tea', 'food-staples', 1200.00, 850.00, null, px(9119755), '50 tea bags', null, 60],
        [21, 'Nescafe Classic Coffee', 'food-staples', 2000.00, 1500.00, null, px(15499663), '200g jar', null, 40],
        [22, 'Ovaltine', 'food-staples', 2600.00, 2000.00, null, px(29044029), '500g tin', null, 30],
        [23, 'Chi Exotic Fruit Juice', 'food-staples', 600.00, 450.00, null, px(13516796), '1 litre', null, 140],
        [24, 'Eva Water', 'food-staples', 1800.00, 1400.00, null, px(8015765), '75cl x 12 carton', null, 200],

        [25, 'Omo Laundry Detergent', 'household-supplies', 2200.00, 1800.00, 2800.00, unsplash('1585421514284-efb74c2b69ba'), '2kg pack', 'Popular', 95],
        [26, 'Jik Bleach', 'household-supplies', 600.00, 450.00, null, px(12998424), '1 litre', null, 160],
        [27, 'Morning Fresh Dish Soap', 'household-supplies', 700.00, 500.00, null, px(15569178), '500ml bottle', null, 130],
        [28, 'Lux Toilet Soap', 'household-supplies', 1000.00, 750.00, null, px(7321663), '4 pack', null, 200],
        [29, 'Harpic Toilet Cleaner', 'household-supplies', 800.00, 600.00, null, px(35979966), '500ml bottle', null, 75],
        [30, 'Raid Insecticide Spray', 'household-supplies', 900.00, 700.00, null, px(6322810), '400ml can', null, 55],
        [31, 'Softa Toilet Roll', 'household-supplies', 1500.00, 1200.00, null, px(8091051), '10 rolls pack', null, 180],
        [32, 'Glade Air Freshener', 'household-supplies', 1200.00, 900.00, null, px(4546141), '360ml can', null, 40],

        [33, 'Fair & Lovely Cream', 'beauty-care', 1500.00, 1100.00, null, px(9951397), '75ml tube', null, 85],
        [34, 'Nivea Body Lotion', 'beauty-care', 2500.00, 1900.00, null, px(7622547), '400ml bottle', null, 40],
        [35, 'Close-Up Toothpaste', 'beauty-care', 500.00, 350.00, null, unsplash('15865119255-8a4c6376fe65f'), '100g tube', null, 220],
        [36, 'Colgate Toothpaste', 'beauty-care', 550.00, 400.00, null, unsplash('1546587348-d12660c30c50'), '100g tube', null, 180],
        [37, 'Rexona Deodorant', 'beauty-care', 1800.00, 1300.00, 2200.00, unsplash('1558961363-fa8fdf82db35'), '50ml roll-on', null, 65],
        [38, 'Vaseline Petroleum Jelly', 'beauty-care', 800.00, 550.00, null, unsplash('1474979266404-7eaacbcd87c5'), '100ml jar', null, 100],
        [39, 'Dettol Antiseptic', 'beauty-care', 1200.00, 850.00, null, unsplash('1587139223877-04cb899fa3e7'), '250ml bottle', null, 90],
        [40, 'Always Sanitary Pads', 'beauty-care', 700.00, 500.00, null, unsplash('1585421514284-efb74c2b69ba'), '10 pack', null, 150],

        [41, 'Pampers Baby Diapers', 'beauty-care', 3500.00, 2800.00, 4200.00, unsplash('1550583724-b2692b85b150'), '36 pack', 'Popular', 50],
        [42, 'Huggies Baby Wipes', 'beauty-care', 1500.00, 1100.00, null, unsplash('1557926323-275da7f1b8f1'), '48 pack', null, 70],
        [43, 'Nutribom Baby Cereal', 'beauty-care', 2000.00, 1500.00, null, unsplash('1558961363-fa8fdf82db35'), '400g pack', null, 35],
        [44, 'Cow & Gate Baby Milk', 'beauty-care', 4500.00, 3500.00, 5000.00, unsplash('1546587348-d12660c30c50'), '800g tin', null, 25],
        [45, 'Johnson Baby Oil', 'beauty-care', 1800.00, 1300.00, null, unsplash('15865119255-8a4c6376fe65f'), '200ml bottle', null, 60],
        [46, 'Johnson Baby Powder', 'beauty-care', 2200.00, 1600.00, null, unsplash('1585421514284-efb74c2b69ba'), '500g pack', null, 45],
        [47, 'Johnson Baby Shampoo', 'beauty-care', 1500.00, 1100.00, null, unsplash('1587139223877-04cb899fa3e7'), '200ml bottle', null, 50],
        [48, 'Johnson Baby Lotion', 'beauty-care', 2000.00, 1400.00, null, unsplash('1474979266404-7eaacbcd87c5'), '300ml bottle', null, 40],

        [49, 'Cabin Biscuits Family Pack', 'food-staples', 800.00, 600.00, null, px(2067436), '500g pack', null, 100],
        [50, 'Bigi Plantain Chips', 'food-staples', 500.00, 350.00, null, unsplash('1558160074-4d7d8bdf4256'), '100g pack', null, 80],
        [51, 'Roasted Groundnut', 'food-staples', 600.00, 400.00, null, unsplash('1561703771-2c7f8f36c4c2'), '500g pack', null, 120],
        [52, 'Golden Penny Chin Chin', 'food-staples', 700.00, 500.00, null, unsplash('1550583724-b2692b85b150'), '250g pack', null, 65],
        [53, 'Zam Coconut Chips', 'food-staples', 400.00, 250.00, null, unsplash('1474979266404-7eaacbcd87c5'), '100g pack', null, 45],
        [54, 'Bournvita Chocolate Bar', 'food-staples', 300.00, 200.00, null, unsplash('1587139223877-04cb899fa3e7'), '45g bar', null, 90],
        [55, 'Gala Sausage Roll', 'food-staples', 250.00, 180.00, null, px(18339330), '50g pack', 'Popular', 150],
        [56, 'Jif Peanut Butter', 'food-staples', 1500.00, 1100.00, null, unsplash('1557926323-275da7f1b8f1'), '400g jar', null, 30],

        [57, 'Pounded Yam Flour', 'food-staples', 3000.00, 2400.00, 3500.00, px(3636270), '2kg pack', 'Popular', 60],
        [58, 'Pure Natural Honey', 'food-staples', 2500.00, 1800.00, 3200.00, px(10181353), '500ml bottle', 'Natural', 25],
        [59, 'Tiger Nut Drink (Kunun Aya)', 'food-staples', 800.00, 600.00, null, px(3904653), '1 litre', null, 100],
        [60, 'Soya Milk Powder', 'food-staples', 3500.00, 2800.00, null, px(10181354), '500g pack', null, 40],

        [61, 'Knorr Seasoning Cubes', 'cooking-essentials', 2600.00, 2200.00, 3200.00, px(13428057), '400 cubes pack', 'Popular', 250],
        [62, 'Onga Seasoning', 'cooking-essentials', 1800.00, 1400.00, 2200.00, px(10368587), '1kg pack', null, 120],
        [63, 'Groundnut Oil', 'cooking-essentials', 4500.00, 3500.00, null, unsplash('1471479917193-f2c0b9fcee92'), '5 litres', null, 50],

        [64, 'Oral B Toothbrush', 'beauty-care', 500.00, 350.00, null, px(189648), '1 piece', null, 200],
        [65, 'Nivea Shaving Cream', 'beauty-care', 1500.00, 1100.00, null, px(7622547), '200ml tube', null, 70],
        [66, 'Dove Body Cream', 'beauty-care', 2000.00, 1500.00, 2500.00, px(2917383), '400ml bottle', null, 45],

        [67, 'Hypo Bleach', 'household-supplies', 500.00, 400.00, null, unsplash('1585421514284-efb74c2b69ba'), '1 litre', null, 180],
        [68, 'Klin Toilet Cleaner', 'household-supplies', 700.00, 550.00, 900.00, px(35979966), '500ml bottle', null, 90],
        [69, 'Mama Lemon Dish Wash', 'household-supplies', 1500.00, 1200.00, 2000.00, unsplash('1585421514284-efb74c2b69ba'), '1 litre', 'Popular', 110],
        [70, 'Good Mama Scour Pad', 'household-supplies', 300.00, 200.00, null, px(7321663), '5 pack', null, 300],
    ];

    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
    $pdo->exec("DELETE FROM order_items");
    $pdo->exec("DELETE FROM orders");
    $pdo->exec("DELETE FROM products");
    $pdo->exec("DELETE FROM categories");
    $pdo->exec("ALTER TABLE products AUTO_INCREMENT = 1");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

    $stmt = $pdo->query("SHOW COLUMNS FROM products LIKE 'wholesale_price'");
    if (!$stmt->fetch()) {
        $pdo->exec("ALTER TABLE products ADD COLUMN wholesale_price DECIMAL(10,2) DEFAULT NULL AFTER price");
    }
    $stmt = $pdo->query("SHOW COLUMNS FROM products LIKE 'stock'");
    if (!$stmt->fetch()) {
        $pdo->exec("ALTER TABLE products ADD COLUMN stock INT NOT NULL DEFAULT 100 AFTER badge");
    }

    $catStmt = $pdo->prepare("INSERT IGNORE INTO categories (id, label, sort_order) VALUES (?, ?, ?)");
    $categories = [
        ['food-staples', 'Food Staples', 1],
        ['cooking-essentials', 'Cooking Essentials', 2],
        ['beauty-care', 'Beauty & Care', 3],
        ['household-supplies', 'Household Supplies', 4],
    ];
    foreach ($categories as $c) {
        $catStmt->execute($c);
    }

    $stmt = $pdo->prepare("INSERT INTO products (id, name, category, price, wholesale_price, old_price, image, unit, badge, stock) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($allProducts as $p) {
        $stmt->execute($p);
    }
    $pdo->exec("ALTER TABLE products AUTO_INCREMENT = 71");

    echo "<h2>✓ All 70 products inserted successfully!</h2>";
    echo '<p><a href="index.html">Go to Website →</a></p>';
    echo '<p><a href="admin/login.php">Go to Admin Panel →</a></p>';

} catch (PDOException $e) {
    echo '<h2 style="color:red;">Failed</h2>';
    echo '<p>Error: ' . $e->getMessage() . '</p>';
}
