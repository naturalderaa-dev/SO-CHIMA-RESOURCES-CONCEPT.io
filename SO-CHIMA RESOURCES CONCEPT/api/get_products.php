<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

$pdo = require_once __DIR__ . '/../config/database.php';

try {
    if (!$pdo) {
        echo json_encode([]);
        exit;
    }
    $stmt = $pdo->query("SELECT id, name, category, price, wholesale_price, old_price, image, unit, badge, stock FROM products ORDER BY id");
    $products = $stmt->fetchAll();

    foreach ($products as &$p) {
        $p['price'] = (float) $p['price'];
        $p['wholesale_price'] = $p['wholesale_price'] !== null ? (float) $p['wholesale_price'] : null;
        $p['old_price'] = $p['old_price'] !== null ? (float) $p['old_price'] : null;
        $p['stock'] = (int) $p['stock'];
    }

    echo json_encode($products);
} catch (Exception $e) {
    echo json_encode([]);
}
