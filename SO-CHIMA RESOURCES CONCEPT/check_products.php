<?php
$pdo = require_once __DIR__ . '/config/database.php';
if (!$pdo) { echo "Database not available\n"; exit; }
$count = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$byCat = $pdo->query("SELECT category, COUNT(*) as cnt FROM products GROUP BY category ORDER BY category")->fetchAll();
echo "Total products: $count\n";
foreach ($byCat as $r) echo "{$r['category']}: {$r['cnt']}\n";
