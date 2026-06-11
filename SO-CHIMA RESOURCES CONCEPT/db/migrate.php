<?php
$pdo = require_once __DIR__ . '/../config/database.php';
if (!$pdo) { echo "Database connection failed.\n"; exit; }

$migrations = [
    "ALTER TABLE orders MODIFY COLUMN status ENUM('pending','confirmed','delivered','cancelled','processing','ready') DEFAULT 'pending'",
    "ALTER TABLE orders ADD COLUMN IF NOT EXISTS email VARCHAR(100) DEFAULT NULL AFTER town",
    "ALTER TABLE orders ADD COLUMN IF NOT EXISTS business_name VARCHAR(100) DEFAULT NULL AFTER email",
    "ALTER TABLE orders ADD COLUMN IF NOT EXISTS order_type ENUM('retail','wholesale') DEFAULT 'retail' AFTER business_name",
    "ALTER TABLE orders ADD COLUMN IF NOT EXISTS notes TEXT DEFAULT NULL AFTER total",
];

$success = true;
foreach ($migrations as $sql) {
    try {
        $pdo->exec($sql);
        echo "OK: $sql\n";
    } catch (Exception $e) {
        if (strpos($e->getMessage(), 'Duplicate column') === false && strpos($e->getMessage(), 'check the manual') === false) {
            echo "ERR: " . $e->getMessage() . "\n";
            $success = false;
        } else {
            echo "SKIP (exists): $sql\n";
        }
    }
}

$tables = [
    "CREATE TABLE IF NOT EXISTS wholesale_orders (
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
    )",
    "CREATE TABLE IF NOT EXISTS order_tracking (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        order_type ENUM('retail','wholesale') NOT NULL,
        status VARCHAR(50) NOT NULL,
        note TEXT DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
];

foreach ($tables as $sql) {
    try {
        $pdo->exec($sql);
        echo "OK: Table created\n";
    } catch (Exception $e) {
        echo "ERR: " . $e->getMessage() . "\n";
        $success = false;
    }
}

if ($success) {
    echo "\nMigration completed successfully!\n";
} else {
    echo "\nMigration completed with some errors.\n";
}
