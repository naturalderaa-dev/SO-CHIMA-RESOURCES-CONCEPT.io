<?php
$pdo = require_once __DIR__ . '/config/database.php';
if (!$pdo) { die('<h2 style="color:red;">Database connection failed.</h2>'); }

try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM products");
    $count = (int) $stmt->fetchColumn();

    if ($count >= 100) {
        echo "<h2>✓ Database already has $count products. No seeding needed.</h2>";
        exit;
    }

    $newProducts = [
        [21, 'Fresh Spinach', 'food-staples', 300, null, 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?w=400&h=400&fit=crop', '1 bunch', 'Fresh'],
        [22, 'Cabbage', 'food-staples', 500, 650, 'https://images.unsplash.com/photo-1518611012118-696072aa579a?w=400&h=400&fit=crop', '1 head', null],
        [23, 'Carrots', 'food-staples', 400, null, 'https://images.unsplash.com/photo-1582515073490-39981397c445?w=400&h=400&fit=crop', '1 bunch', null],
        [24, 'Green Bell Peppers', 'food-staples', 800, null, 'https://images.unsplash.com/photo-1563565375-f3fdfdbefa83?w=400&h=400&fit=crop', '1 kg', null],
        [25, 'Cucumber', 'food-staples', 300, null, 'https://images.unsplash.com/photo-1603088742728-e6a35f74ae05?w=400&h=400&fit=crop', '1 piece', 'Fresh'],
        [26, 'Sweet Potatoes', 'food-staples', 1200, 1500, 'https://images.unsplash.com/photo-1596081427882-2b23a6c6d262?w=400&h=400&fit=crop', '1 paint bucket', null],
        [27, 'Irish Potatoes', 'food-staples', 1500, 1800, 'https://images.unsplash.com/photo-1518977676601-b53f82aba655?w=400&h=400&fit=crop', '1 paint bucket', null],
        [28, 'Pumpkin Leaves (Ugu)', 'food-staples', 200, null, 'https://images.unsplash.com/photo-1592417817098-8fd3d9eb14a5?w=400&h=400&fit=crop', '1 bunch', 'Fresh'],
        [29, 'Bitter Leaf', 'food-staples', 150, null, 'https://images.unsplash.com/photo-1615484477778-ca3b77940c25?w=400&h=400&fit=crop', '1 bunch', null],
        [30, 'Okro', 'food-staples', 500, null, 'https://images.unsplash.com/photo-1425543103986-22abb7d7e8d2?w=400&h=400&fit=crop', '1 paint rubber', null],
        [31, 'Pineapple', 'food-staples', 800, 1000, 'https://images.unsplash.com/photo-1589820296156-2454bb8a6ad1?w=400&h=400&fit=crop', '1 piece', 'Sweet'],
        [32, 'Watermelon', 'food-staples', 1500, 2000, 'https://images.unsplash.com/photo-1561703771-2c7f8f36c4c2?w=400&h=400&fit=crop', '1 piece', null],
        [33, 'Bananas', 'food-staples', 600, null, 'https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?w=400&h=400&fit=crop', '1 bunch', null],
        [34, 'Oranges', 'food-staples', 1000, null, 'https://images.unsplash.com/photo-1582979512210-99b6a53386f9?w=400&h=400&fit=crop', '1 paint bucket', null],
        [35, 'Mangoes', 'food-staples', 800, null, 'https://images.unsplash.com/photo-1553279768-865429fa0078?w=400&h=400&fit=crop', '1 paint bucket', 'Seasonal'],
        [36, 'Garden Egg Leaves', 'food-staples', 150, null, 'https://images.unsplash.com/photo-1592417817098-8fd3d9eb14a5?w=400&h=400&fit=crop', '1 bunch', 'Fresh'],
        [37, 'White Rice (Mama Gold)', 'food-staples', 2800, null, 'https://images.unsplash.com/photo-1586201375761-83865001e31c?w=400&h=400&fit=crop', '5 kg', null],
        [38, 'Beans (White)', 'food-staples', 2000, null, 'https://images.unsplash.com/photo-1551464274-0e2ec7ffaeda?w=400&h=400&fit=crop', '1 paint bucket', null],
        [39, 'Corn Flour', 'food-staples', 1200, null, 'https://images.unsplash.com/photo-1557926323-275da7f1b8f1?w=400&h=400&fit=crop', '2 kg', null],
        [40, 'Wheat Flour', 'food-staples', 1100, null, 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=400&h=400&fit=crop', '2 kg', null],
        [41, 'Macaroni', 'food-staples', 1300, null, 'https://images.unsplash.com/photo-1612874742237-6526221588e3?w=400&h=400&fit=crop', '1 carton', null],
        [42, 'Couscous', 'food-staples', 1000, 1300, 'https://images.unsplash.com/photo-1585995497523-e0ae9b88eb39?w=400&h=400&fit=crop', '1 kg', null],
        [43, 'Noodles (Indomie)', 'food-staples', 2400, 3000, 'https://images.unsplash.com/photo-1612927601601-6638404737ce?w=400&h=400&fit=crop', '1 carton', 'Popular'],
        [44, 'Pounded Yam Flour', 'food-staples', 2500, 3000, 'https://images.unsplash.com/photo-1598618446058-5dc0a52e25dd?w=400&h=400&fit=crop', '2 kg', null],
        [45, 'Millet', 'food-staples', 1800, null, 'https://images.unsplash.com/photo-1551464274-0e2ec7ffaeda?w=400&h=400&fit=crop', '1 paint bucket', null],
        [46, 'Guinea Corn', 'food-staples', 1500, null, 'https://images.unsplash.com/photo-1557926323-275da7f1b8f1?w=400&h=400&fit=crop', '1 paint bucket', null],
        [47, 'Smoked Fish', 'food-staples', 2500, null, 'https://images.unsplash.com/photo-1599084993091-1cb5c072bcc0?w=400&h=400&fit=crop', '1 kg', 'Smoked'],
        [48, 'Frozen Chicken', 'food-staples', 3800, 4500, 'https://images.unsplash.com/photo-1587593810167-a84920ea0781?w=400&h=400&fit=crop', '1 whole', null],
        [49, 'Turkey', 'food-staples', 8000, 9500, 'https://images.unsplash.com/photo-1587593810167-a84920ea0781?w=400&h=400&fit=crop', '1 whole', 'Premium'],
        [50, 'Beef (Round)', 'food-staples', 2800, null, 'https://images.unsplash.com/photo-1597869868870-5c6e5e7b52f9?w=400&h=400&fit=crop', '1 kg', 'Fresh'],
        [51, 'Goat Meat', 'food-staples', 3200, null, 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400&h=400&fit=crop', '1 kg', null],
        [52, 'Snails', 'food-staples', 3500, 4000, 'https://images.unsplash.com/photo-1597869868870-5c6e5e7b52f9?w=400&h=400&fit=crop', '1 kg', 'Delicacy'],
        [53, 'Stockfish', 'food-staples', 4000, 5000, 'https://images.unsplash.com/photo-1599084993091-1cb5c072bcc0?w=400&h=400&fit=crop', '1 kg', null],
        [54, 'Dried Fish (Bonga)', 'food-staples', 1200, null, 'https://images.unsplash.com/photo-1599084993091-1cb5c072bcc0?w=400&h=400&fit=crop', '1 paint rubber', null],
        [55, 'Crayfish', 'food-staples', 800, null, 'https://images.unsplash.com/photo-1599084993091-1cb5c072bcc0?w=400&h=400&fit=crop', '1 paint rubber', null],
        [56, 'Cow Leg', 'food-staples', 2000, null, 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400&h=400&fit=crop', '1 kg', null],
        [57, 'Vegetable Oil', 'cooking-essentials', 2800, 3500, 'https://images.unsplash.com/photo-1471479917193-f2c0b9fcee92?w=400&h=400&fit=crop', '5 litres', null],
        [58, 'Olive Oil', 'cooking-essentials', 1500, 2000, 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?w=400&h=400&fit=crop', '1 litre', 'Premium'],
        [59, 'Butter', 'cooking-essentials', 800, null, 'https://images.unsplash.com/photo-1589985270826-4b7bb135bc9d?w=400&h=400&fit=crop', '250 g', null],
        [60, 'Margarine', 'cooking-essentials', 700, 900, 'https://images.unsplash.com/photo-1589985270826-4b7bb135bc9d?w=400&h=400&fit=crop', '500 g', null],
        [61, 'Coconut Oil', 'cooking-essentials', 1200, null, 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?w=400&h=400&fit=crop', '500 ml', null],
        [62, 'Soya Oil', 'cooking-essentials', 2500, null, 'https://images.unsplash.com/photo-1471479917193-f2c0b9fcee92?w=400&h=400&fit=crop', '5 litres', null],
        [63, 'Palm Kernel Oil', 'cooking-essentials', 1800, null, 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?w=400&h=400&fit=crop', '2 litres', null],
        [64, 'Milo', 'food-staples', 2200, 2800, 'https://images.unsplash.com/photo-1550583724-b2692b85b150?w=400&h=400&fit=crop', '500 g', null],
        [65, 'Bournvita', 'food-staples', 2000, 2500, 'https://images.unsplash.com/photo-1550583724-b2692b85b150?w=400&h=400&fit=crop', '500 g', null],
        [66, 'Ovaltine', 'food-staples', 2300, null, 'https://images.unsplash.com/photo-1550583724-b2692b85b150?w=400&h=400&fit=crop', '500 g', null],
        [67, 'Coffee (Nescafe)', 'food-staples', 1800, null, 'https://images.unsplash.com/photo-1558160074-4d7d8bdf4256?w=400&h=400&fit=crop', '200 g', null],
        [68, 'Cocoa Powder', 'food-staples', 1200, null, 'https://images.unsplash.com/photo-1550583724-b2692b85b150?w=400&h=400&fit=crop', '250 g', null],
        [69, 'Pure Honey', 'food-staples', 1500, 2000, 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?w=400&h=400&fit=crop', '500 ml', 'Natural'],
        [70, 'Zobo Leaves', 'food-staples', 200, null, 'https://images.unsplash.com/photo-1558160074-4d7d8bdf4256?w=400&h=400&fit=crop', '1 pack', null],
        [71, 'Evaporated Milk (Peak)', 'food-staples', 3000, null, 'https://images.unsplash.com/photo-1550583724-b2692b85b150?w=400&h=400&fit=crop', '12 tins', null],
        [72, 'Fruit Juice (Chi)', 'food-staples', 500, null, 'https://images.unsplash.com/photo-1558160074-4d7d8bdf4256?w=400&h=400&fit=crop', '1 litre', null],
        [73, 'Washing Soap', 'household-supplies', 300, null, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '1 pack', null],
        [74, 'Dish Soap', 'household-supplies', 500, null, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '1 litre', null],
        [75, 'Toilet Soap (Lux)', 'household-supplies', 400, null, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '1 pack', null],
        [76, 'Bleach (Jik)', 'household-supplies', 400, null, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '1 litre', null],
        [77, 'Insecticide (Raid)', 'household-supplies', 600, null, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '1 can', null],
        [78, 'Air Freshener', 'household-supplies', 700, null, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '1 can', null],
        [79, 'Toilet Paper', 'household-supplies', 1200, 1500, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '1 pack (10 rolls)', null],
        [80, 'Facial Tissue', 'household-supplies', 500, null, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '1 pack', null],
        [81, 'Floor Cleaner', 'household-supplies', 600, null, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '1 litre', null],
        [82, 'Baby Diapers', 'household-supplies', 1800, 2200, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '1 pack', null],
        [83, 'Sanitary Pads', 'household-supplies', 600, null, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '1 pack', null],
        [84, 'Sponge', 'household-supplies', 200, null, 'https://images.unsplash.com/photo-1585421514284-efb74c2b69ba?w=400&h=400&fit=crop', '1 pack', null],
        [85, 'Biscuits (Cabin)', 'food-staples', 300, null, 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400&h=400&fit=crop', '1 pack', null],
        [86, 'Gala Sausage Roll', 'food-staples', 200, null, 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400&h=400&fit=crop', '1 piece', 'Popular'],
        [87, 'Puff-Puff Mix', 'food-staples', 400, null, 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400&h=400&fit=crop', '1 pack', null],
        [88, 'Chin Chin', 'food-staples', 500, null, 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400&h=400&fit=crop', '1 pack', null],
        [89, 'Groundnuts', 'food-staples', 300, null, 'https://images.unsplash.com/photo-1546587348-d12660c30c50?w=400&h=400&fit=crop', '1 paint rubber', null],
        [90, 'Plantain Chips', 'food-staples', 500, null, 'https://images.unsplash.com/photo-1586511925558-a4c6376fe65f?w=400&h=400&fit=crop', '1 pack', null],
        [91, 'Fruit Cake', 'food-staples', 1000, 1300, 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400&h=400&fit=crop', '1 loaf', null],
        [92, 'Meat Pie', 'food-staples', 400, null, 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400&h=400&fit=crop', '1 piece', null],
        [93, 'Samosa', 'food-staples', 300, null, 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400&h=400&fit=crop', '1 piece', null],
        [94, 'Spring Rolls', 'food-staples', 300, null, 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400&h=400&fit=crop', '1 piece', null],
        [95, 'Popcorn', 'food-staples', 300, null, 'https://images.unsplash.com/photo-1546587348-d12660c30c50?w=400&h=400&fit=crop', '1 pack', null],
        [96, 'Chocolate Bar', 'food-staples', 500, 650, 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400&h=400&fit=crop', '1 piece', null],
        [97, 'Doughnuts', 'food-staples', 200, null, 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400&h=400&fit=crop', '1 piece', 'Fresh'],
        [98, 'Coconut Chips', 'food-staples', 400, null, 'https://images.unsplash.com/photo-1546587348-d12660c30c50?w=400&h=400&fit=crop', '1 pack', null],
        [99, 'Peanut Butter', 'food-staples', 1200, null, 'https://images.unsplash.com/photo-1546587348-d12660c30c50?w=400&h=400&fit=crop', '500 g', null],
        [100, 'Candy (Mint)', 'food-staples', 200, null, 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400&h=400&fit=crop', '1 pack', null],
        [101, 'Tea Tree', 'household-supplies', 3000, null, 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400&h=400&fit=crop', '1 can', null],
    ];

    $stmt = $pdo->prepare("INSERT IGNORE INTO products (id, name, category, price, old_price, image, unit, badge) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $upd = $pdo->prepare("UPDATE products SET stock = 100 WHERE stock IS NULL OR stock = 0");
    $upd->execute();
    $inserted = 0;
    foreach ($newProducts as $p) {
        $stmt->execute($p);
        if ($stmt->rowCount() > 0) $inserted++;
    }

    echo "<h2>✓ Seed Complete!</h2>";
    echo "<p>Inserted <strong>$inserted</strong> new products (skipped existing ones).</p>";

    $stmt = $pdo->query("SELECT COUNT(*) FROM products");
    echo "<p>Total products in database: <strong>" . $stmt->fetchColumn() . "</strong></p>";
    echo '<p><a href="index.html">Go to Website →</a></p>';
    echo '<p><a href="admin/login.php">Go to Admin Panel →</a></p>';

} catch (PDOException $e) {
    echo '<h2 style="color:red;">Seed Failed</h2>';
    echo '<p>Error: ' . $e->getMessage() . '</p>';
}
